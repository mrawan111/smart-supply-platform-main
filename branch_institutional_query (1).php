<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstitutionalWork extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'pricing_type',
        'parent_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get all branches that have this institutional work
     */
    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(
            OrganizationBranch::class,
            'branch_institutional_works',
            'institutional_work_id',
            'organization_branch_id'
        )
        ->withTimestamps()
        ->withPivot(['created_at', 'updated_at', 'deleted_at'])
        ->wherePivotNull('deleted_at');
    }

    /**
     * Get employees assigned to this institutional work
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'employee_institutional_works',
            'institutional_work_id',
            'user_id'
        )
        ->withTimestamps()
        ->withPivot(['created_at', 'updated_at', 'deleted_at'])
        ->wherePivotNull('deleted_at');
    }

    /**
     * Get parent institutional work
     */
    public function parent()
    {
        return $this->belongsTo(InstitutionalWork::class, 'parent_id');
    }

    /**
     * Get child institutional works
     */
    public function children()
    {
        return $this->hasMany(InstitutionalWork::class, 'parent_id');
    }

    /**
     * Scope: Get branches with products that have specific institutional work
     */
    public function scopeWithBranchProducts($query, $institutionalWorkId = null)
    {
        $workId = $institutionalWorkId ?? $this->id;
        
        return $query->whereHas('branches.products', function ($q) use ($workId) {
            $q->where('institutional_work_id', $workId);
        });
    }
}

// ============================================
// Usage Examples
// ============================================

/**
 * Example 1: Get all branches that have a specific institutional work
 */
function getBranchesWithInstitutionalWork($institutionalWorkId)
{
    $institutionalWork = InstitutionalWork::with([
        'branches' => function ($query) {
            $query->select([
                'organization_branches.id',
                'organization_branches.name',
                'organization_branches.city',
                'organization_branches.address',
                'organization_branches.phone',
                'organization_branches.is_active'
            ])
            ->where('organization_branches.status', 'active');
        },
        'branches.organization' => function ($query) {
            $query->select('id', 'name', 'organization_number');
        }
    ])->findOrFail($institutionalWorkId);

    return $institutionalWork->branches;
}

/**
 * Example 2: Get branches with products for user's institutional works
 */
function getUserBranchesWithInstitutionalWorks($userId)
{
    $user = User::with([
        'institutionalWorks.branches' => function ($query) {
            $query->with([
                'products' => function ($q) {
                    $q->select('products.*')
                      ->where('status', 'active')
                      ->with('category', 'brand');
                }
            ]);
        }
    ])->findOrFail($userId);

    // Get unique branches across all institutional works
    $branches = collect();
    
    foreach ($user->institutionalWorks as $work) {
        $branches = $branches->merge($work->branches);
    }

    return $branches->unique('id')->values();
}

/**
 * Example 3: Query to see which branches have institutional works
 * with products and coverage
 */
function getBranchesWithInstitutionalWorkDetails()
{
    return DB::table('organization_branches as ob')
        ->select([
            'ob.id as branch_id',
            'ob.name as branch_name',
            'ob.city',
            'ob.address',
            'o.name as organization_name',
            
            // Institutional Works Count
            DB::raw('COUNT(DISTINCT iw.id) as institutional_works_count'),
            
            // Institutional Works List
            DB::raw('GROUP_CONCAT(DISTINCT iw.title SEPARATOR " | ") as institutional_works'),
            
            // Products Count
            DB::raw('COUNT(DISTINCT pv.product_children_id) as products_count'),
            
            // Weekly Coverage Count
            DB::raw('COUNT(DISTINCT wc.id) as coverage_count'),
            
            // Coverage Days
            DB::raw('GROUP_CONCAT(DISTINCT 
                CASE wc.day_of_week
                    WHEN 1 THEN "Saturday"
                    WHEN 2 THEN "Sunday"
                    WHEN 3 THEN "Monday"
                    WHEN 4 THEN "Tuesday"
                    WHEN 5 THEN "Wednesday"
                    WHEN 6 THEN "Thursday"
                    WHEN 7 THEN "Friday"
                END
                ORDER BY wc.day_of_week 
                SEPARATOR ", "
            ) as coverage_days')
        ])
        ->join('organizations as o', 'ob.organization_id', '=', 'o.id')
        ->leftJoin('branch_institutional_works as biw', function ($join) {
            $join->on('ob.id', '=', 'biw.organization_branch_id')
                 ->whereNull('biw.deleted_at');
        })
        ->leftJoin('institutional_works as iw', function ($join) {
            $join->on('biw.institutional_work_id', '=', 'iw.id')
                 ->whereNull('iw.deleted_at')
                 ->where('iw.is_active', 1);
        })
        ->leftJoin('products_view as pv', function ($join) {
            $join->on('ob.id', '=', 'pv.branch_id');
        })
        ->leftJoin('weekly_coverages as wc', function ($join) {
            $join->on('ob.id', '=', 'wc.branch_id')
                 ->whereNull('wc.deleted_at')
                 ->where('wc.is_active', 1);
        })
        ->whereNull('ob.deleted_at')
        ->where('ob.status', 'active')
        ->groupBy([
            'ob.id',
            'ob.name',
            'ob.city',
            'ob.address',
            'o.name'
        ])
        ->having('institutional_works_count', '>', 0)
        ->orderBy('ob.name')
        ->get();
}

/**
 * Example 4: Get products filtered by user's institutional works
 */
function getProductsByUserInstitutionalWorks($userId)
{
    // Get user's institutional work IDs
    $institutionalWorkIds = DB::table('employee_institutional_works')
        ->where('user_id', $userId)
        ->whereNull('deleted_at')
        ->pluck('institutional_work_id')
        ->toArray();

    if (empty($institutionalWorkIds)) {
        return collect();
    }

    // Get branches that have these institutional works
    $branchIds = DB::table('branch_institutional_works')
        ->whereIn('institutional_work_id', $institutionalWorkIds)
        ->whereNull('deleted_at')
        ->pluck('organization_branch_id')
        ->toArray();

    // Get products from products_view for these branches
    return DB::table('products_view')
        ->whereIn('branch_id', $branchIds)
        ->where('product_status', 'active')
        ->where('stock_quantity', '>', 0)
        ->select([
            'unique_row_id',
            'product_id',
            'product_children_id',
            'sku',
            'product_name',
            'product_price',
            'discount',
            'product_image',
            'category_name',
            'brand_name',
            'branch_name',
            'branch_city',
            'stock_quantity',
            'stock_status',
            // Institutional Works
            'institutional_works_count',
            'institutional_work_titles',
            'institutional_works_collection',
            // Coverage
            'branch_coverage_count',
            'branch_coverage_days',
            'branch_coverage_collection'
        ])
        ->orderBy('product_name')
        ->get();
}

/**
 * Example 5: Controller method to display branches with institutional works
 */
class BranchController extends Controller
{
    public function indexWithInstitutionalWorks(Request $request)
    {
        $query = OrganizationBranch::query()
            ->with([
                'organization:id,name,organization_number',
                'institutionalWorks' => function ($q) {
                    $q->where('is_active', 1)
                      ->select('institutional_works.*')
                      ->withCount('employees');
                },
                'weeklyCoverages' => function ($q) {
                    $q->where('is_active', 1)
                      ->orderBy('day_of_week')
                      ->orderBy('coverage_from');
                }
            ])
            ->whereHas('institutionalWorks')
            ->where('status', 'active');

        // Filter by institutional work if provided
        if ($request->has('institutional_work_id')) {
            $query->whereHas('institutionalWorks', function ($q) use ($request) {
                $q->where('institutional_works.id', $request->institutional_work_id);
            });
        }

        // Filter by city
        if ($request->has('city')) {
            $query->where('city', $request->city);
        }

        $branches = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $branches,
            'message' => 'Branches with institutional works retrieved successfully'
        ]);
    }

    public function productsWithInstitutionalWork($branchId)
    {
        $branch = OrganizationBranch::with([
            'institutionalWorks' => function ($q) {
                $q->where('is_active', 1);
            }
        ])->findOrFail($branchId);

        $products = DB::table('products_view')
            ->where('branch_id', $branchId)
            ->where('product_status', 'active')
            ->whereNotNull('institutional_works_collection')
            ->select([
                'product_children_id',
                'sku',
                'product_name',
                'product_price',
                'product_image',
                'stock_quantity',
                'institutional_works_count',
                'institutional_work_titles',
                'institutional_works_collection'
            ])
            ->get()
            ->map(function ($product) {
                $product->institutional_works = json_decode($product->institutional_works_collection, true);
                return $product;
            });

        return response()->json([
            'success' => true,
            'branch' => $branch,
            'products' => $products
        ]);
    }
}

/**
 * Example 6: API Resource for Branch with Institutional Works
 */
class BranchWithInstitutionalWorkResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'city' => $this->city,
            'address' => $this->address,
            'phone' => $this->phone,
            'status' => $this->status,
            
            'organization' => [
                'id' => $this->organization->id,
                'name' => $this->organization->name,
            ],
            
            'institutional_works' => $this->institutionalWorks->map(function ($work) {
                return [
                    'id' => $work->id,
                    'title' => $work->title,
                    'description' => $work->description,
                    'pricing_type' => $work->pricing_type,
                    'employees_count' => $work->employees_count ?? 0,
                    'parent' => $work->parent ? [
                        'id' => $work->parent->id,
                        'title' => $work->parent->title,
                    ] : null,
                ];
            }),
            
            'weekly_coverages' => $this->weeklyCoverages->map(function ($coverage) {
                return [
                    'id' => $coverage->id,
                    'day' => $coverage->day_of_week,
                    'day_name' => $this->getDayName($coverage->day_of_week),
                    'from' => $coverage->coverage_from,
                    'to' => $coverage->coverage_to,
                    'address' => $coverage->address,
                    'distance' => $coverage->distance,
                    'location' => [
                        'latitude' => $coverage->latitude,
                        'longitude' => $coverage->longitude,
                    ],
                ];
            }),
            
            'stats' => [
                'institutional_works_count' => $this->institutionalWorks->count(),
                'coverage_days_count' => $this->weeklyCoverages->count(),
            ]
        ];
    }

    private function getDayName($dayOfWeek)
    {
        $days = [
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday',
        ];
        
        return $days[$dayOfWeek] ?? 'Unknown';
    }
}