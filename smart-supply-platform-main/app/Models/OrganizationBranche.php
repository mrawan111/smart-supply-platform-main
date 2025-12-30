<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationBranche extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'contact_info' => 'array'
    ];
    public static function generateUniqueNumber($length)
        {
            do {
                $number = str_pad(rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
            } while (self::where('branche_number', $number)->exists());

            return $number;
        }

        protected static function boot()
        {
            parent::boot();

            static::creating(function ($user) {

                // Random length between 3 and 8 digits
                $length = rand(3, 8);

                // Generate unique number with the chosen length
                $user->branche_number = self::generateUniqueNumber($length);
            });
        }
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
      public function branch_city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
    // cityRelation
      public function cityRelation()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
      public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }
//   ->with(['city', 'manager'])
    public function warehouses()
    {
        return $this->hasMany(Warehouse::class, 'branch_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'branch_id');
    }
  /**
     * Get all employees in this branch
     */
    public function employees()
    {
        return $this->hasMany(OrganizationUser::class, 'branch_id');
    }

    /**
     * Scope a query to only include active branches
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include inactive branches
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Get the branch name in current locale
     */
    public function getNameAttribute($value)
    {
        if (is_string($value)) {
            return $value;
        }
        
        $names = json_decode($value, true);
        $locale = app()->getLocale();
        
        return $names[$locale] ?? $names['ar'] ?? $names['en'] ?? 'N/A';
    }

    /**
     * Get the full address
     */
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->country,
            $this->postal_code,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Check if branch has coordinates
     */
    public function hasCoordinates()
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    /**
     * Get map URL
     */
    public function getMapUrlAttribute()
    {
        if ($this->hasCoordinates()) {
            return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
        }
        
        return null;
    }




    public function institutionalWorks()
    {
        return $this->hasMany(BranchInstitutionalWork::class, 'organization_branch_id');
    }

   

}
