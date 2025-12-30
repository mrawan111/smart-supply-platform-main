<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = ['id']; // or use $fillable for explicit whitelisting
     // Generate unique random number with dynamic length
  public static function generateUniqueNumber($length)
    {
        do {
            $number = str_pad(rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
        } while (self::where('number', $number)->exists());

        return $number;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {

            // Random length between 3 and 8 digits
            $length = rand(3, 8);

            // Generate unique number with the chosen length
            $user->number = self::generateUniqueNumber($length);
        });
    }
    protected $casts = [
        'name' => 'array',
        'company_name' => 'array',
        'business_description' => 'array',
        'preferences' => 'array',
        'settings' => 'array',
        'notification_preferences' => 'array',
        'kyc_notes' => 'string',
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'identity_verified_at' => 'datetime',
        'two_factor_confirmed_at' => 'datetime',
        'plan_expires_at' => 'datetime',
        'api_last_used' => 'datetime',
        'terms_accepted_at' => 'datetime',
        'privacy_accepted_at' => 'datetime',
        'first_purchase_at' => 'datetime',
        'last_purchase_at' => 'datetime',
        'last_login' => 'datetime',
        'locked_until' => 'datetime',
        'wallet' => 'decimal:2',
        'credit_limit' => 'decimal:2',
        'used_this_month' => 'decimal:2',
        'total_spent' => 'decimal:2',
        'referral_earnings' => 'decimal:2',
        'metadata' => 'array',
        'custom_fields' => 'array',
        'audit_log' => 'array',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'email_code',
        'phone_code',
        'api_token',
    ];

    // Relationships

    // organizations this user owns
    public function ownedOrganizations()
    {
        return $this->hasMany(Organization::class, 'owner_id');
    }

    // organizations where user is member (pivot)
    public function organizations()
    {
        return $this->belongsToMany(Organization::class, 'organization_users')
                    ->using(OrganizationUser::class)
                    ->withPivot(['branch_id', 'supplier_role_id', 'status'])
                    ->withTimestamps();
    }

    // OrganizationUser pivot rows
    public function organizationMemberships()
    {
        return $this->hasMany(OrganizationUser::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }
    // s

 

    /**
     * Get all active organizations for the user
     */
    public function activeOrganizations()
    {
        return $this->belongsToMany(
            Organization::class,
            'organization_users',
            'user_id',
            'organization_id'
        )
        ->wherePivot('status', 'active')
        ->withPivot(['branch_id', 'supplier_role_id', 'status'])
        ->withTimestamps();
    }

    /**
     * Get the organization_users records for this user
     */
    public function organizationUsers()
    {
        return $this->hasMany(OrganizationUser::class, 'user_id');
    }
// organization_users
  public function organization_users()
    {
        return $this->hasMany(OrganizationUser::class, 'user_id');
    }

    /**
     * Get active organization user records
     */
    public function activeOrganizationUsers()
    {
        return $this->hasMany(OrganizationUser::class, 'user_id')
            ->where('status', 'active');
    }

    /**
     * Get branches that this user manages
     */
    public function managedBranches()
    {
        return $this->hasMany(OrganizationBranche::class, 'manager_id');
    }

    /**
     * Get the current organization for the user
     * Returns the first active organization
     */
    public function currentOrganization()
    {
        return $this->activeOrganizations()->first();
    }

    /**
     * Get the current organization ID
     */
    public function currentOrganizationId()
    {
        $organization = $this->currentOrganization();
        return $organization ? $organization->id : null;
    }

    /**
     * Check if user belongs to a specific organization
     */
    public function belongsToOrganization($organizationId)
    {
        return $this->organizations()->where('organization_id', $organizationId)->exists();
    }

    /**
     * Check if user is active in a specific organization
     */
    public function isActiveInOrganization($organizationId)
    {
        return $this->activeOrganizations()->where('organization_id', $organizationId)->exists();
    }

    /**
     * Get the branch the user belongs to in a specific organization
     */
    public function branchInOrganization($organizationId)
    {
        $orgUser = $this->organizationUsers()
            ->where('organization_id', $organizationId)
            ->where('status', 'active')
            ->first();

        return $orgUser ? $orgUser->branch : null;
    }
    // e

        /**
     * User's favorite products
     */
    public function favorites()
    {
        return $this->belongsToMany(Product::class, 'user_favorites')
            ->withTimestamps()
            ->withPivot('id');
    }

   public function institutionalWorks()
    {
        return $this->hasMany(EmployeeInstitutionalWork::class);
    }
}
