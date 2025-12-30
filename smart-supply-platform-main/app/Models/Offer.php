<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Offer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'branch_id',
        'title',
        'description',
        'discount_percentage',
        'discount_amount',
        'min_order_amount',
        'total_price',
        'start_date',
        'end_date',
        'status',
        'image',
        'meta',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'meta' => 'array',
    ];
 

    /**
     * Get the organization that owns the offer.
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get the branch that owns the offer.
     */
    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }

    /**
     * Get the products associated with the offer.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'offer_products')
            ->withPivot('custom_discount_percentage', 'custom_discount_amount')
            ->withTimestamps();
    }

    /**
     * Check if offer is currently active and valid.
     */
    public function isValid()
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = Carbon::now();

        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }

        if ($this->end_date && $now->gt($this->end_date)) {
            return false;
        }

        return true;
    }

    /**
     * Check if offer has expired.
     */
    public function hasExpired()
    {
        if (!$this->end_date) {
            return false;
        }

        return Carbon::now()->gt($this->end_date);
    }

    /**
     * Calculate discount for a given amount.
     */
    public function calculateDiscount($amount)
    {
        $discount = 0;

        if ($this->discount_percentage) {
            $discount = $amount * ($this->discount_percentage / 100);
        } elseif ($this->discount_amount) {
            $discount = $this->discount_amount;
        }

        return min($discount, $amount); // Discount cannot exceed amount
    }

    /**
     * Calculate discount for a specific product.
     */
    public function calculateProductDiscount($productId, $amount)
    {
        $product = $this->products()->find($productId);

        if (!$product) {
            return 0;
        }

        $discount = 0;

        // Use custom product discount if available
        if ($product->pivot->custom_discount_percentage) {
            $discount = $amount * ($product->pivot->custom_discount_percentage / 100);
        } elseif ($product->pivot->custom_discount_amount) {
            $discount = $product->pivot->custom_discount_amount;
        } else {
            // Fallback to offer-level discount
            $discount = $this->calculateDiscount($amount);
        }

        return min($discount, $amount);
    }

    /**
     * Check if order qualifies for the offer.
     */
    public function qualifies($orderAmount)
    {
        if ($this->min_order_amount && $orderAmount < $this->min_order_amount) {
            return false;
        }

        return $this->isValid();
    }

    /**
     * Scope a query to only include active offers.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include valid offers.
     */
    public function scopeValid($query)
    {
        $now = Carbon::now();
        
        return $query->where('status', 'active')
            ->where(function($q) use ($now) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $now);
            })
            ->where(function($q) use ($now) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $now);
            });
    }

    /**
     * Scope a query to filter by branch.
     */
    public function scopeByBranch($query, $branchId)
    {
        return $query->where(function($q) use ($branchId) {
            $q->where('branch_id', $branchId)
              ->orWhereNull('branch_id');
        });
    }

    /**
     * Auto-update status to expired if end date has passed.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($offer) {
            if ($offer->end_date && Carbon::now()->gt($offer->end_date)) {
                $offer->status = 'expired';
            }
        });
    }



    public function productChildren()
{
    return $this->belongsToMany(
        ProductChildern::class,
        'offer_products',
        'offer_id',
        'product_childern_id'
    )
    ->withPivot([
        'custom_discount_percentage',
        'custom_discount_amount',
        'custom_price',
        'product_id'
    ])
    ->withTimestamps();
}

// Keep existing products relationship for reference
// public function products()
// {
//     return $this->belongsToMany(Product::class, 'offer_products')
//         ->withPivot([
//             'product_childern_id',
//             'custom_discount_percentage',
//             'custom_discount_amount',
//             'custom_price'
//         ])
//         ->withTimestamps();
// }


}