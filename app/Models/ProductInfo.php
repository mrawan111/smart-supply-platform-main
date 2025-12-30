<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
/**
 * ProductInfo View Model
 * Read-only model for the product_infos database view
 */
class ProductInfo extends Model
{
    use HasFactory;

    protected $table = 'product_infos';
    public $timestamps = false;
    public $incrementing = false;
      protected $primaryKey = 'unique_row_id';
 
    protected $guarded = [];

    // This is a view, so we disable write operations
    // protected $guarded = ['*'];

    protected $casts = [
        'stock_id' => 'integer',
        'product_id' => 'integer',
        'product_childern_id' => 'integer',
        'organization_id' => 'integer',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'has_discount' => 'boolean',
        'product_price_before_discount' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'category_id' => 'integer',
        'brand_id' => 'integer',
        'branch_city_id' => 'integer',
        'branch_manager_id' => 'integer',
        'warehouse_branch_id' => 'integer',
        'stock_quantity' => 'integer',
        'stock_min_threshold' => 'integer',
        'stock_last_updated' => 'datetime',
        'is_out_of_stock' => 'boolean',
        'is_low_stock' => 'boolean',
        'stock_percentage' => 'decimal:2',
        'branch_coverage_count' => 'integer',
        'coverage_collection' => 'array',
        'product_total_stock_all_warehouses' => 'integer',
        'product_warehouses_count' => 'integer',
        'product_lowest_warehouse_stock' => 'integer',
        'product_highest_warehouse_stock' => 'integer',
        'product_average_warehouse_stock' => 'decimal:2',
        'product_branch_total_stock' => 'integer',
        'product_branch_warehouses_count' => 'integer',
        'institutional_works_count' => 'integer',
        'institutional_works_collection' => 'array',
        'warehouse_inventory_value' => 'decimal:2',
        'product_total_inventory_value' => 'decimal:2',
        'product_branch_inventory_value' => 'decimal:2',
        'parent_product_variants_count' => 'integer',
        'product_in_branches_count' => 'integer',
    ];

    // Relationships to actual tables
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productChildren()
    {
        return $this->belongsTo(ProductChildren::class, 'product_childern_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function branch()
    {
        return $this->belongsTo(OrganizationBranch::class, 'branch_id');
    }

    // Scopes
    public function scopeInStock($query)
    {
        return $query->where('stock_status', 'IN_STOCK');
    }

    public function scopeLowStock($query)
    {
        return $query->where('stock_status', 'LOW_STOCK');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_status', 'OUT_OF_STOCK');
    }

    public function scopeWithDiscount($query)
    {
        return $query->where('has_discount', true);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }
}