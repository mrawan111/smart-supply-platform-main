<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'name' => 'json',
        'description' => 'json',
        'settings' => 'json',
    ];

    // 👇 Automatically include this attribute when model is converted to JSON
    protected $appends = ['review_count'];
    public static function generateUniqueNumber($length)
        {
            do {
                $number = str_pad(rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
            } while (self::where('organization_number', $number)->exists());

            return $number;
        }

        protected static function boot()
        {
            parent::boot();

            static::creating(function ($user) {

                // Random length between 3 and 8 digits
                $length = rand(3, 8);

                // Generate unique number with the chosen length
                $user->organization_number = self::generateUniqueNumber($length);
            });
        }
    /**
     * Accessor for review count.
     */
    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }

    /**
     * Booted method to trigger events.
     */
    protected static function booted()
    {
        static::created(function ($organization) {
            // 1️⃣ Create default supplier roles
            if (function_exists('create_supplier_roles')) {
                create_supplier_roles($organization->id);
            }

            // 2️⃣ Create default branch
            $branch_id = function_exists('create_default_branch')
                ? create_default_branch($organization->id)
                : null;

            // 3️⃣ Get the SuperAdmin role
            $superAdminRole = \App\Models\SupplierRole::where([
                'organization_id' => $organization->id,
                'key' => 'superadmin',
            ])->first();

            // 4️⃣ Assign creator (authenticated user) to organization
            if ($superAdminRole && \Illuminate\Support\Facades\Auth::check()) {
                if (function_exists('assign_user_to_organization')) {
                    assign_user_to_organization(
                        $organization->id,
                        \Illuminate\Support\Facades\Auth::id(),
                        $superAdminRole->id,
                        $branch_id,
                        'active'
                    );
                }
            }
        });
    }

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function branches()
    {
        return $this->hasMany(OrganizationBranche::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'organization_users')
                    ->using(OrganizationUser::class)
                    ->withPivot(['branch_id', 'supplier_role_id', 'status'])
                    ->withTimestamps();
    }

public function all_products()
{
    return $this->hasMany(ProductView::class);
}
// ProductView
// ProductChildern
public function products()
{
    return $this->hasMany(ProductView::class)->where('product_status', 'active');
}

    public function supplierRoles()
    {
        return $this->hasMany(SupplierRole::class);
    }
    // roles

    public function roles()
    {
        return $this->hasMany(SupplierRole::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function jobs()
    {
        return $this->hasMany(JobOffer::class);
    }

    public function all_reviews()
    {
        return $this->hasMany(OrganizationReview::class);
    }
    public function reviews()
    {
    return $this->hasMany(OrganizationReview::class)->where('status', 'approved');
    }

            // 'organizationUsers.user',
            // 'organizationUsers.branch',

 public function organizationUsers()
    {
        return $this->hasMany(OrganizationUser::class);
    }
    // policies
    public function policies()
    {
        return $this->hasMany(OrganizationPolicy::class);
    } 
    //   socialMedia
       public function socialMedia()
    {
        return $this->hasMany(OrganizationSocialMedia::class);
    } 
    // jobOffers

    public function jobOffers()
    {
        return $this->hasMany(JobOffer::class);
    }
    

    // ssd


/**
 * Get all user organization numbers for this user
 */
public function userOrganizationNumbers()
{
    return $this->hasMany(UserOrganizationNumber::class);
}

/**
 * Get all organizations associated with this user
 */
public function organizations()
{
    return $this->belongsToMany(Organization::class, 'user_organization_numbers')
        ->withPivot('number', 'status', 'reason_for_rejected')
        ->withTimestamps();
}

/**
 * Get approved organizations only
 */
public function approvedOrganizations()
{
    return $this->belongsToMany(Organization::class, 'user_organization_numbers')
        ->wherePivot('status', 'approvel')
        ->withPivot('number', 'status')
        ->withTimestamps();
}

/**
 * Check if user has access to an organization
 */
public function hasOrganizationAccess($organizationId): bool
{
    return $this->userOrganizationNumbers()
        ->where('organization_id', $organizationId)
        ->where('status', 'approvel')
        ->exists();
}

/**
 * Get user's organization number for a specific organization
 */
public function getOrganizationNumber($organizationId): ?string
{
    $userOrg = $this->userOrganizationNumbers()
        ->where('organization_id', $organizationId)
        ->where('status', 'approvel')
        ->first();

    return $userOrg ? $userOrg->number : null;
}

}
