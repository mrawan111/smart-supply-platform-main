<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stock extends Model
{
    use HasFactory, SoftDeletes;

    //make boot create automatic  organization_id    value is             $organizationId = get_user_organization()->organization_id;



    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'min_threshold',
        'negotiation',
        'organization_id',
        'product_childern_id',
    ];
// "product_id":17,"product_childern_id":29,
    protected $casts = [
        'quantity' => 'integer',
        'min_threshold' => 'integer',
    ];

     protected static function booted()
    {
        static::creating(function ($model) {
            // Only set if empty
            if (empty($model->organization_id)) {
                $org = get_user_organization();

                if ($org && isset($org->organization_id)) {
                    $model->organization_id = $org->organization_id;
                }
            }
        });
    }
    /**
     * Get the product that owns the stock.
     */
    // public function product()
    // {
    //     return ProductView::where('product_id',$this->product_id)
    //        ->first();
    //     // return $this->belongsTo(ProductView::class,'product_id');
    //     // return $this->belongsTo(Product::class);
    // }
public function product()
{
    return $this->belongsTo(ProductView::class, 'product_id', 'product_id');
}

   
    // productChildern
     public function productChildern()
    {
        return $this->belongsTo(ProductChildern::class, 'product_childern_id');
    }
    /**
     * Get the warehouse that owns the stock.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouses::class);
    }

    /**
     * Get the stock movements for the stock.
     */
    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Check if stock is low.
     */
    public function isLowStock()
    {
        return $this->quantity <= $this->min_threshold;
    }

    /**
     * Scope a query to only include low stock items.
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= min_threshold');
    }

    /**
     * Scope a query to filter by warehouse.
     */
    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }
      public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

}