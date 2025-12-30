<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'attributes' => 'array',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function warehouseTransfers()
    {
        return $this->hasMany(WarehouseTransfer::class);
    }
    public function offers()
{
    return $this->belongsToMany(Offer::class, 'offer_product')
                ->using(OfferProduct::class)
                ->withPivot(['custom_discount_percentage', 'custom_discount_amount'])
                ->withTimestamps();
}
}
