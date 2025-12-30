<?php

namespace App\Livewire\Customer;

use App\Models\AdvOrder;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductInfo as PrInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Dashboard extends Component
{
    // Search & Filters
    public $searchQuery = '';
    public $searchPerformed = false;
    public $suggestions = [];
    public $searchResults = [];
    public $groupedProducts = [];
    public $resultsCount = 0;

    // Advanced Filters
    public $showAdvancedFilters = false;
    public $selectedCategory = '';
    public $selectedBrand = '';
    public $priceRange = '';
    public $sortBy = 'best_discount';
    public $inStockOnly = false;
    public $onSaleOnly = false;
    public $newArrivalsOnly = false;

    // Location-based Search
    public $searchByLocation = false;
    public $userLatitude = null;
    public $userLongitude = null;
    public $maxDistance = null;

    // Institutional Works Filter
    public $filterByInstitutionalWorks = false;
    public $selectedInstitutionalWork = '';
    public $userInstitutionalWorks = [];

    // Day of Week Filter
    public $selectedDayOfWeek = null;

    // Order Cart
    public $selectedProducts = [];
    public $offerPrices = [];
    public $offerDiscounts = [];
    public $offerQuantities = [];

    // Other
    public $showComparison = false;
    public $categories = [];
    public $brands = [];
    public $user;

    public function mount()
    {
        $this->user = Auth::user();
        $this->loadFilterOptions();
        $this->loadUserInstitutionalWorks();
        $this->getUserLocation();
    }

    /**
     * Load Categories and Brands for Filters
     */
    public function loadFilterOptions()
    {
        $this->categories = Category::where('status', 'active')->get();
        $this->brands = Brand::where('status', 'active')->get();
    }

    /**
     * Load User's Institutional Works
     */
    public function loadUserInstitutionalWorks()
    {
        if (!$this->user) {
            $this->userInstitutionalWorks = collect([]);
            return;
        }

        try {
            // Use Eloquent relationship if available
            // if (method_exists($this->user, 'institutionalWorks')) {
                $this->userInstitutionalWorks = $this->user->institutionalWorks()
                    ->whereNull('employee_institutional_works.deleted_at')
                    ->get();
            // } else {
            //     dd('s');
            //     // Fallback to query builder
            //     $this->userInstitutionalWorks = DB::table('employee_institutional_works')
            //         ->join('institutional_works', 'employee_institutional_works.institutional_work_id', '=', 'institutional_works.id')
            //         ->where('employee_institutional_works.user_id', $this->user->id)
            //         ->whereNull('employee_institutional_works.deleted_at')
            //         ->whereNull('institutional_works.deleted_at')
            //         ->select('institutional_works.*')
            //         ->get();
            // }

            // dd($this->userInstitutionalWorks);
        } catch (\Exception $e) {
            \Log::error('Error loading institutional works: ' . $e->getMessage());
            $this->userInstitutionalWorks = collect([]);
        }
    }

    /**
     * Get User's Current Location
     */
    public function getUserLocation()
    {
        if ($this->user && $this->user->latitude && $this->user->longitude) {
            $this->userLatitude = $this->user->latitude;
            $this->userLongitude = $this->user->longitude;
        }
    }

    /**
     * Set User Location from Browser
     */
    public function setUserLocation($latitude, $longitude)
    {
        $this->userLatitude = $latitude;
        $this->userLongitude = $longitude;
        $this->searchByLocation = true;
        
        if ($this->searchPerformed) {
            $this->performSearch();
        }
    }

    /**
     * Calculate Distance between two coordinates (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        if (!$lat1 || !$lon1 || !$lat2 || !$lon2) {
            return null;
        }

        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) + 
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;
        
        return round($distance, 2);
    }

    /**
     * Apply Institutional Works Filter to Query
     */
    private function applyInstitutionalWorksFilter($query)
    {
        // dd($selectedDayOfWeek);
        if (!$this->filterByInstitutionalWorks || $this->userInstitutionalWorks->isEmpty()) {
            return;
        }

        $institutionalWorkIds = $this->userInstitutionalWorks->pluck('institutional_work_id')->toArray();

        $query->where(function($q) use ($institutionalWorkIds) {
            // Match any of user's institutional works OR products without restrictions
            foreach ($institutionalWorkIds as $workId) {
                $q->orWhereRaw("FIND_IN_SET(?, institutional_work_ids)", [$workId]);
            }
            // Include products available to all (no institutional restrictions)
            $q->orWhereNull('institutional_work_ids')
              ->orWhere('institutional_work_ids', '');
        });
    }

    /**
     * Apply Specific Institutional Work Filter to Query
     */
    private function applySpecificInstitutionalWorkFilter($query)
    {
        if (!$this->selectedInstitutionalWork) {
            return;
        }

        $query->where(function($q) {
            $q->whereRaw("FIND_IN_SET(?, institutional_work_ids)", [$this->selectedInstitutionalWork])
              ->orWhereNull('institutional_work_ids')
              ->orWhere('institutional_work_ids', '');
        });
    }

    /**
     * Apply Day of Week Filter to Query
     */
    private function applyDayOfWeekFilter($query)
    {
        if (!$this->selectedDayOfWeek) {
            return;
        }
 
        $dayName = $this->getDayName($this->selectedDayOfWeek);
        
        $query->where(function($q) use ($dayName) {
            $q->whereRaw("FIND_IN_SET(?, REPLACE(REPLACE(branch_coverage_days, ' | ', ','), ' ', ''))", [$dayName])
              ->orWhereNull('branch_coverage_days')
              ->orWhere('branch_coverage_days', '');
        });

           dd($query);  

    }

    /**
     * Live Search Suggestions
     */
    public function updatedSearchQuery($value)
    {
        $this->suggestions = [];

        if (strlen($value) < 2) {
            return;
        }

        try {
            $query = PrInfo::where(function($q) use ($value) {
                $searchTerm = trim($value);
                $q->where('parent_product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_sku', 'LIKE', "%{$searchTerm}%");
            });

            // Apply institutional works filter
            $this->applyInstitutionalWorksFilter($query);

            $this->suggestions = $query->select([
                'product_id',
                'unique_row_id',
                'product_name',
                'parent_product_name',
                'product_price',
                'discount',
                'discount_percentage',
                'discount_amount',
                'has_discount',
                'stock_quantity',
                'stock_status',
                'product_image',
                'sku',
                'category_name',
                'negotiation',
                'organization_name',
                'organization_number',
                'organization_id',
                'branch_id',
                'branch_name',
                'branch_latitude',
                'branch_longitude',
                'brand_name'
            ])
            ->orderByRaw('CASE WHEN has_discount = 1 THEN discount_percentage ELSE 0 END DESC')
            ->take(8)
            ->get()
            ->map(function($item) {
                // Add distance if user location is available
                if ($this->userLatitude && $this->userLongitude && $item->branch_latitude && $item->branch_longitude) {
                    $item->distance_km = $this->calculateDistance(
                        $this->userLatitude,
                        $this->userLongitude,
                        $item->branch_latitude,
                        $item->branch_longitude
                    );
                } else {
                    $item->distance_km = null;
                }
                return $item;
            });
        } catch (\Exception $e) {
            \Log::error('Search suggestions error: ' . $e->getMessage());
            $this->suggestions = [];
        }
    }

    /**
     * Perform Advanced Search with Product Grouping
     */
    public function performSearch()
    {
        // dd($this->selectedDayOfWeek);
        $this->searchPerformed = true;
        
        try {
            $query = PrInfo::query();

            // Text Search
            if ($this->searchQuery) {
                $searchTerm = trim($this->searchQuery);
                $query->where(function($q) use ($searchTerm) {
                    $q->where('parent_product_name->en', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('parent_product_name->ar', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('product_name->ar', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('parent_sku', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Apply Institutional Works Filters
            $this->applyInstitutionalWorksFilter($query);
            $this->applySpecificInstitutionalWorkFilter($query);

            // Apply Day of Week Filter
            $this->applyDayOfWeekFilter($query);

            // Category Filter
            if ($this->selectedCategory) {
                $query->where('category_id', $this->selectedCategory);
            }

            // Brand Filter
            if ($this->selectedBrand) {
                $query->where('brand_id', $this->selectedBrand);
            }

            // Price Range Filter
            if ($this->priceRange) {
                $this->applyPriceRangeFilter($query);
            }

            // Stock Filter
            if ($this->inStockOnly) {
                $query->where('stock_status', '!=', 'OUT_OF_STOCK')
                      ->where('stock_quantity', '>', 0);
            }

            // Sale Filter
            if ($this->onSaleOnly) {
                $query->where('has_discount', 1)
                      ->where('discount', '>', 0);
            }

            // New Arrivals Filter
            if ($this->newArrivalsOnly) {
                $query->where('product_children_created_at', '>=', now()->subDays(30));
            }

            // Select Fields
            $query->select([
                'product_id',
                'unique_row_id',
                'product_name',
                'parent_product_name',
                'product_price',
                'discount',
                'discount_percentage',
                'discount_amount',
                'has_discount',
                'product_price_before_discount',
                'stock_quantity',
                'stock_status',
                'product_image',
                'sku',
                'parent_sku',
                'category_name',
                'brand_name',
                'organization_name',
                'organization_number',
                'organization_id',
                'branch_id',
                'branch_name',
                'branch_latitude',
                'branch_longitude',
                'branch_address',
                'warehouse_name',
                'negotiation',
                'branch_coverage_addresses',
                'branch_coverage_distances',
                'branch_coverage_times',
                'branch_coverage_locations',
                'branch_coverage_days',
                'branch_coverage_collection',
                'institutional_work_ids',
                'institutional_work_titles',
                'product_children_created_at'
            ]);

            // Get Results
            $results = $query->take(500)->get();

            // Add distance calculation and apply distance filter
            if ($this->searchByLocation && $this->userLatitude && $this->userLongitude) {
                $results = $results->map(function($item) {
                    if ($item->branch_latitude && $item->branch_longitude) {
                        $item->distance_km = $this->calculateDistance(
                            $this->userLatitude,
                            $this->userLongitude,
                            $item->branch_latitude,
                            $item->branch_longitude
                        );
                    } else {
                        $item->distance_km = null;
                    }
                    return $item;
                });

                // Filter by max distance if specified
                if ($this->maxDistance) {
                    $results = $results->filter(function($item) {
                        return $item->distance_km !== null && $item->distance_km <= $this->maxDistance;
                    })->values();
                }
            }

            // Group Products and Compare
            $this->groupedProducts = $this->groupAndCompareProducts($results);
            $this->searchResults = $this->applySortingToGroupedProducts();
            $this->resultsCount = count($this->searchResults);
            $this->suggestions = [];

            $this->dispatch('searchPerformed', [
                'query' => $this->searchQuery,
                'resultsCount' => $this->resultsCount
            ]);
        } catch (\Exception $e) {
            \Log::error('Search error: ' . $e->getMessage());
            session()->flash('error', 'An error occurred while searching. Please try again.');
            $this->searchResults = [];
            $this->resultsCount = 0;
        }
    }

    /**
     * Get Day Name from Number
     */
    private function getDayName($dayNumber)
    {
        $days = [
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday'
        ];
        return $days[$dayNumber] ?? '';
    }

    /**
     * Parse Coverage Collection JSON
     */
    private function parseCoverageCollection($coverageJson)
    {
        if (!$coverageJson) {
            return [];
        }
        
        try {
            $decoded = json_decode($coverageJson, true);
            return is_array($decoded) ? $decoded : [];
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get Coverage Details for Product
     */
    public function getCoverageDetails($product)
    {
        $coverages = $this->parseCoverageCollection($product->branch_coverage_collection);
        
        if ($this->userLatitude && $this->userLongitude && !empty($coverages)) {
            foreach ($coverages as &$coverage) {
                if (isset($coverage['latitude']) && isset($coverage['longitude'])) {
                    $coverage['calculated_distance'] = $this->calculateDistance(
                        $this->userLatitude,
                        $this->userLongitude,
                        $coverage['latitude'],
                        $coverage['longitude']
                    );
                }
            }
        }
        
        return $coverages;
    }

    /**
     * Group Products by Name and Compare
     */
    private function groupAndCompareProducts($products)
    {
        $grouped = [];

        foreach ($products as $product) {
            $productName = localize($product->product_name);
            
            if (!isset($grouped[$productName])) {
                $grouped[$productName] = [
                    'name' => $productName,
                    'variants' => [],
                    'best_discount' => null,
                    'best_price' => null,
                    'closest_distance' => null,
                    'total_variants' => 0
                ];
            }

            // Calculate final price
            $finalPrice = $product->has_discount && $product->discount > 0 
                ? $product->product_price - $product->discount 
                : $product->product_price;

            $variant = [
                'product' => $product,
                'final_price' => $finalPrice,
                'discount_percentage' => $product->discount_percentage ?? 0,
                'savings' => $product->discount ?? 0,
                'distance_km' => $product->distance_km ?? null,
                'is_best_discount' => false,
                'is_best_price' => false,
                'is_closest' => false,
                'coverage_details' => $this->getCoverageDetails($product)
            ];

            $grouped[$productName]['variants'][] = $variant;
            $grouped[$productName]['total_variants']++;
        }

        // Mark best deals in each group
        foreach ($grouped as &$group) {
            if (count($group['variants']) > 1) {
                $maxDiscount = max(array_column($group['variants'], 'discount_percentage'));
                $minPrice = min(array_column($group['variants'], 'final_price'));
                $distances = array_filter(array_column($group['variants'], 'distance_km'));
                $minDistance = !empty($distances) ? min($distances) : null;

                foreach ($group['variants'] as &$variant) {
                    if ($variant['discount_percentage'] == $maxDiscount && $maxDiscount > 0) {
                        $variant['is_best_discount'] = true;
                        $group['best_discount'] = $maxDiscount;
                    }
                    if ($variant['final_price'] == $minPrice) {
                        $variant['is_best_price'] = true;
                        $group['best_price'] = $minPrice;
                    }
                    if ($minDistance && $variant['distance_km'] == $minDistance) {
                        $variant['is_closest'] = true;
                        $group['closest_distance'] = $minDistance;
                    }
                }
            }
        }

        return $grouped;
    }

    /**
     * Apply Sorting to Grouped Products
     */
    private function applySortingToGroupedProducts()
    {
        $results = [];

        foreach ($this->groupedProducts as $group) {
            $variants = collect($group['variants']);

            switch ($this->sortBy) {
                case 'best_discount':
                    $variants = $variants->sortByDesc('discount_percentage');
                    break;
                case 'price_low':
                    $variants = $variants->sortBy('final_price');
                    break;
                case 'price_high':
                    $variants = $variants->sortByDesc('final_price');
                    break;
                case 'distance':
                    $variants = $variants->sortBy(function($variant) {
                        return $variant['distance_km'] ?? PHP_INT_MAX;
                    });
                    break;
                default:
                    $variants = $variants->sortByDesc('discount_percentage');
            }

            foreach ($variants->values() as $variant) {
                $results[] = $variant;
            }
        }

        return collect($results);
    }

    /**
     * Apply Price Range Filter
     */
    private function applyPriceRangeFilter($query)
    {
        switch ($this->priceRange) {
            case '0-100':
                $query->whereBetween('product_price', [0, 100]);
                break;
            case '100-500':
                $query->whereBetween('product_price', [100, 500]);
                break;
            case '500-1000':
                $query->whereBetween('product_price', [500, 1000]);
                break;
            case '1000-5000':
                $query->whereBetween('product_price', [1000, 5000]);
                break;
            case '5000+':
                $query->where('product_price', '>=', 5000);
                break;
        }
    }

    /**
     * Add Product to Order
     */
    public function addToOrder($productId, $quantity = 1)
    {
        try {
            $product = PrInfo::where('product_id', $productId)->first();

            if (!$product) {
                session()->flash('error', translate_inc('product_not_found'));
                return;
            }

            if ($product->stock_quantity < $quantity) {
                session()->flash('error', translate_inc('insufficient_stock'));
                return;
            }

            $finalPrice = $product->has_discount && $product->discount > 0 
                ? $product->product_price - $product->discount 
                : $product->product_price;

            $this->selectedProducts[$productId] = [
                'product_id' => $product->product_id,
                'name' => localize($product->product_name),
                'sku' => $product->sku,
                'organization_id' => $product->organization_id,
                'branch_id' => $product->branch_id,
                'original_price' => $product->product_price,
                'original_discount' => $product->discount ?? 0,
                'offer_price' => $finalPrice,
                'offer_discount' => 0,
                'quantity' => $quantity,
                'negotiation' => $product->negotiation ?? 0,
                'stock_available' => $product->stock_quantity
            ];

            $this->offerQuantities[$productId] = $quantity;
            session()->flash('success', translate_inc('product_added_to_order'));
        } catch (\Exception $e) {
            \Log::error('Add to order error: ' . $e->getMessage());
            session()->flash('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Update Offer
     */
    public function updateOffer($productId, $type, $value)
    {
        if (!isset($this->selectedProducts[$productId])) {
            return;
        }

        if ($type === 'quantity') {
            $maxQty = $this->selectedProducts[$productId]['stock_available'];
            $qty = min(max(1, intval($value)), $maxQty);
            $this->selectedProducts[$productId]['quantity'] = $qty;
            $this->offerQuantities[$productId] = $qty;
        }
    }

    /**
     * Remove from Order
     */
    public function removeFromOrder($productId)
    {
        unset($this->selectedProducts[$productId]);
        unset($this->offerQuantities[$productId]);
        session()->flash('success', translate_inc('product_removed_from_order'));
    }

    /**
     * Submit Order
     */
    public function submitOrder()
    {
        if (empty($this->selectedProducts)) {
            session()->flash('error', translate_inc('please_add_at_least_one_product'));
            return;
        }

        DB::beginTransaction();
        try {
            foreach ($this->selectedProducts as $product) {
                $orderNumber = 'ORD-' . strtoupper(Str::random(8)) . '-' . time();
                
                AdvOrder::create([
                    'organization_id' => $product['organization_id'] ?? null,
                    'branch_id' => $product['branch_id'] ?? null,
                    'user_id' => Auth::id(),
                    'product_id' => $product['product_id'],
                    'order_number' => $orderNumber,
                    'price' => $product['original_price'],
                    'discount' => $product['original_discount'],
                    'offer_price' => $product['offer_price'],
                    'offer_discount' => $product['offer_discount'],
                    'quantity' => $product['quantity'],
                    'ip' => request()->ip(),
                    'status' => 'pending'
                ]);
            }

            DB::commit();
            session()->flash('success', translate_inc('order_submitted_successfully'));
            $this->reset(['selectedProducts', 'offerQuantities']);
            
            return redirect()->route('customer.purchase-request.previous');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Submit order error: ' . $e->getMessage());
            session()->flash('error', translate_inc('error_submitting_order'));
        }
    }

    /**
     * Toggle Advanced Filters
     */
    public function toggleAdvancedFilters()
    {
        $this->showAdvancedFilters = !$this->showAdvancedFilters;
    }

    /**
     * Toggle Comparison View
     */
    public function toggleComparison()
    {
        $this->showComparison = !$this->showComparison;
    }

    /**
     * Clear Search
     */
    public function clearSearch()
    {
        $this->searchQuery = '';
        $this->suggestions = [];
        $this->searchResults = [];
        $this->searchPerformed = false;
        $this->groupedProducts = [];
        $this->resultsCount = 0;
    }

    /**
     * Reset Filters
     */
    public function resetFilters()
    {
        $this->selectedCategory = '';
        $this->selectedBrand = '';
        $this->priceRange = '';
        $this->sortBy = 'best_discount';
        $this->inStockOnly = false;
        $this->onSaleOnly = false;
        $this->newArrivalsOnly = false;
        $this->filterByInstitutionalWorks = false;
        $this->selectedInstitutionalWork = '';
        $this->selectedDayOfWeek = null;
        $this->maxDistance = null;
        $this->searchByLocation = false;

        if ($this->searchPerformed) {
            $this->performSearch();
        }
    }

    /**
     * Get Total Order Value
     */
    public function getTotalOrderValue()
    {
        return collect($this->selectedProducts)->sum(function ($product) {
            return $product['offer_price'] * $product['quantity'];
        });
    }

    /**
     * Get Total Savings
     */
    public function getTotalSavings()
    {
        return collect($this->selectedProducts)->sum(function ($product) {
            $originalTotal = $product['original_price'] * $product['quantity'];
            $offerTotal = $product['offer_price'] * $product['quantity'];
            return $originalTotal - $offerTotal;
        });
    }

    /**
     * Render Component
     */
    public function render()
    {
        return view('livewire.customer.dashboard', [
            'user' => $this->user,
            'categories' => $this->categories,
            'brands' => $this->brands,
            'userInstitutionalWorks' => $this->userInstitutionalWorks,
            'suggestions' => $this->suggestions,
            'searchResults' => $this->searchResults,
            'groupedProducts' => $this->groupedProducts,
            'totalOrderValue' => $this->getTotalOrderValue(),
            'totalSavings' => $this->getTotalSavings(),
        ])->layout('components.layouts.customer');
    }
}