<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferProduct extends Model
{
    protected $table = 'offer_product';

    protected $fillable = [
        'offer_id',
        'product_id',
        'custom_discount_percentage',
        'custom_discount_amount',
        'custom_price',
        'custom_qty',
         'product_childern_id',
    ];

    protected $casts = [
        'custom_discount_percentage' => 'float',
        'custom_discount_amount' => 'float',
    ];

    /**
     * Relationships
     */
    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Helpers
     */

    // ✅ Calculate the final discount value (percentage or fixed)
    public function getDiscountLabelAttribute(): string
    {
        if ($this->custom_discount_percentage) {
            return $this->custom_discount_percentage . '%';
        }

        if ($this->custom_discount_amount) {
            return number_format($this->custom_discount_amount, 2) . ' EGP';
        }

        return '—';
    }

    // ✅ Check if a custom discount exists
    public function hasCustomDiscount(): bool
    {
        return !empty($this->custom_discount_percentage) || !empty($this->custom_discount_amount);
    }

//     public function product()
// {
//     return $this->belongsTo(Product::class, 'product_id');
// }

public function offers()
{
    return $this->belongsToMany(
        Offer::class,
        'offer_products',
        'product_childern_id',
        'offer_id'
    )
    ->withPivot([
        'custom_discount_percentage',
        'custom_discount_amount',
        'custom_price'
    ])
    ->withTimestamps();
}
}
