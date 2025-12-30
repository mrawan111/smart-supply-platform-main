<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductView extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'products_view';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'unique_row_id';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        // UNIQUE IDENTIFIERS
        'unique_row_id' => 'integer',
        'product_id' => 'integer',
        'organization_id' => 'integer',
        'branch_id' => 'integer',
        'warehouse_id' => 'integer',
        
        // PRODUCT DETAILS
        'product_price' => 'decimal:2',
        'product_price_discount' => 'decimal:2',
        'discount' => 'decimal:2',
        'is_feature' => 'boolean',
        'product_attributes' => 'array',
        'product_created_at' => 'datetime',
        'product_updated_at' => 'datetime',
        
        // CATEGORY & BRAND
        'category_id' => 'integer',
        'brand_id' => 'integer',
        
        // BRANCH DETAILS
        'branch_city_id' => 'integer',
        'branch_latitude' => 'decimal:10',
        'branch_longitude' => 'decimal:10',
        
        // BRANCH MANAGER
        'branch_manager_id' => 'integer',
        
        // WAREHOUSE DETAILS
        'warehouse_branch_id' => 'integer',
        'warehouse_latitude' => 'decimal:10',
        'warehouse_longitude' => 'decimal:10',
        
        // STOCK INFORMATION
        'stock_quantity' => 'integer',
        'stock_min_threshold' => 'integer',
        'stock_last_updated' => 'datetime',
        'is_out_of_stock' => 'boolean',
        'is_low_stock' => 'boolean',
        'stock_percentage' => 'decimal:2',
        
        // STOCK SUMMARY - ALL WAREHOUSES
        'product_total_stock_all_warehouses' => 'integer',
        'product_warehouses_count' => 'integer',
        'product_lowest_warehouse_stock' => 'integer',
        'product_highest_warehouse_stock' => 'integer',
        'product_average_warehouse_stock' => 'decimal:2',
        
        // STOCK SUMMARY - BRANCH WAREHOUSES
        'product_branch_total_stock' => 'integer',
        'product_branch_warehouses_count' => 'integer',
        
        // INSTITUTIONAL WORKS
        'institutional_works_count' => 'integer',
        'institutional_works_collection' => 'array',
        
        // FINANCIAL CALCULATIONS
        'warehouse_inventory_value' => 'decimal:2',
        'product_total_inventory_value' => 'decimal:2',
        'product_branch_inventory_value' => 'decimal:2',
        
        // SAME PRODUCT IN OTHER BRANCHES
        'product_in_branches_count' => 'integer',
        
        // SKU VARIANTS
        'sku_variant_count' => 'integer',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [];

    // ============================================
    // QUERY SCOPES
    // ============================================

    /**
     * Scope for filtering by product status
     */
    public function scopeActive($query)
    {
        return $query->where('product_status', 'active');
    }

    /**
     * Scope for filtering by stock status
     */
    public function scopeStockStatus($query, $status)
    {
        return $query->where('stock_status', $status);
    }

    /**
     * Scope for out of stock products
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('is_out_of_stock', 1);
    }

    /**
     * Scope for low stock products
     */
    public function scopeLowStock($query)
    {
        return $query->where('is_low_stock', 1);
    }

    /**
     * Scope for in stock products
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_status', 'IN_STOCK');
    }

    /**
     * Scope for filtering by branch
     */
    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    /**
     * Scope for filtering by warehouse
     */
    public function scopeForWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    /**
     * Scope for filtering by category
     */
    public function scopeForCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope for filtering by brand
     */
    public function scopeForBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }

    /**
     * Scope for filtering by organization
     */
    public function scopeForOrganization($query, $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    /**
     * Scope for searching products
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('product_name', 'LIKE', "%{$search}%")
              ->orWhere('sku', 'LIKE', "%{$search}%")
              ->orWhere('product_description', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope for featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_feature', 1);
    }

    /**
     * Scope for products with institutional works
     */
    public function scopeWithInstitutionalWorks($query)
    {
        return $query->where('institutional_works_count', '>', 0);
    }

    // ============================================
    // ATTRIBUTE ACCESSORS - ARRAYS
    // ============================================

    /**
     * Get other warehouse IDs as array
     */
    public function getOtherWarehouseIdsArrayAttribute()
    {
        if (empty($this->other_warehouse_ids)) {
            return [];
        }
        return array_map('intval', explode(',', $this->other_warehouse_ids));
    }

    /**
     * Get other warehouse names as array
     */
    public function getOtherWarehouseNamesArrayAttribute()
    {
        if (empty($this->other_warehouse_names)) {
            return [];
        }
        return explode(' | ', $this->other_warehouse_names);
    }

    /**
     * Get other warehouse quantities as structured array
     */
    public function getOtherWarehouseQuantitiesArrayAttribute()
    {
        if (empty($this->other_warehouse_quantities)) {
            return [];
        }
        $quantities = explode(' | ', $this->other_warehouse_quantities);
        return array_map(function($item) {
            $parts = explode(':', $item);
            return [
                'warehouse' => $parts[0] ?? '',
                'quantity' => isset($parts[1]) ? (int)$parts[1] : 0
            ];
        }, $quantities);
    }

    /**
     * Get other warehouse cities as array
     */
    public function getOtherWarehouseCitiesArrayAttribute()
    {
        if (empty($this->other_warehouse_cities)) {
            return [];
        }
        return explode(' | ', $this->other_warehouse_cities);
    }

    /**
     * Get other warehouses with all details combined
     */
    public function getOtherWarehousesDetailedAttribute()
    {
        $ids = $this->other_warehouse_ids_array;
        $names = $this->other_warehouse_names_array;
        $quantities = $this->other_warehouse_quantities_array;
        $cities = $this->other_warehouse_cities_array;

        $result = [];
        foreach ($ids as $index => $id) {
            $result[] = [
                'id' => $id,
                'name' => $names[$index] ?? '',
                'quantity' => $quantities[$index]['quantity'] ?? 0,
                'city' => $cities[$index] ?? '',
            ];
        }
        return $result;
    }

    /**
     * Get institutional work IDs as array
     */
    public function getInstitutionalWorkIdsArrayAttribute()
    {
        if (empty($this->institutional_work_ids)) {
            return [];
        }
        return array_map('intval', explode(',', $this->institutional_work_ids));
    }

    /**
     * Get institutional work titles as array
     */
    public function getInstitutionalWorkTitlesArrayAttribute()
    {
        if (empty($this->institutional_work_titles)) {
            return [];
        }
        return explode(' | ', $this->institutional_work_titles);
    }

    /**
     * Get institutional work descriptions as array
     */
    public function getInstitutionalWorkDescriptionsArrayAttribute()
    {
        if (empty($this->institutional_work_descriptions)) {
            return [];
        }
        return explode(' | ', $this->institutional_work_descriptions);
    }

    /**
     * Get institutional work pricing types as array
     */
    public function getInstitutionalWorkPricingTypesArrayAttribute()
    {
        if (empty($this->institutional_work_pricing_types)) {
            return [];
        }
        return explode(' | ', $this->institutional_work_pricing_types);
    }

    /**
     * Get parent work titles as array
     */
    public function getParentWorkTitlesArrayAttribute()
    {
        if (empty($this->parent_work_titles)) {
            return [];
        }
        return explode(' | ', $this->parent_work_titles);
    }

    /**
     * Get institutional works with all details combined
     */
    public function getInstitutionalWorksDetailedAttribute()
    {
        $ids = $this->institutional_work_ids_array;
        $titles = $this->institutional_work_titles_array;
        $descriptions = $this->institutional_work_descriptions_array;
        $pricingTypes = $this->institutional_work_pricing_types_array;
        $parentTitles = $this->parent_work_titles_array;

        $result = [];
        foreach ($ids as $index => $id) {
            $result[] = [
                'id' => $id,
                'title' => $titles[$index] ?? '',
                'description' => $descriptions[$index] ?? '',
                'pricing_type' => $pricingTypes[$index] ?? '',
                'parent_title' => $parentTitles[$index] ?? '',
            ];
        }
        return $result;
    }

    /**
     * Get product branch IDs as array
     */
    public function getProductBranchIdsArrayAttribute()
    {
        if (empty($this->product_branch_ids)) {
            return [];
        }
        return array_map('intval', explode(',', $this->product_branch_ids));
    }

    /**
     * Get product branch names as array
     */
    public function getProductBranchNamesArrayAttribute()
    {
        if (empty($this->product_branch_names)) {
            return [];
        }
        return explode(' | ', $this->product_branch_names);
    }

    /**
     * Get product branch cities as array
     */
    public function getProductBranchCitiesArrayAttribute()
    {
        if (empty($this->product_branch_cities)) {
            return [];
        }
        return explode(' | ', $this->product_branch_cities);
    }

    /**
     * Get product branch SKUs as array
     */
    public function getProductBranchSkusArrayAttribute()
    {
        if (empty($this->product_branch_skus)) {
            return [];
        }
        return explode(' | ', $this->product_branch_skus);
    }

    /**
     * Get product branches with all details combined
     */
    public function getProductBranchesDetailedAttribute()
    {
        $ids = $this->product_branch_ids_array;
        $names = $this->product_branch_names_array;
        $cities = $this->product_branch_cities_array;
        $skus = $this->product_branch_skus_array;

        $result = [];
        foreach ($ids as $index => $id) {
            $result[] = [
                'id' => $id,
                'name' => $names[$index] ?? '',
                'city' => $cities[$index] ?? '',
                'sku' => $skus[$index] ?? '',
            ];
        }
        return $result;
    }

    /**
     * Get SKU variant IDs as array
     */
    public function getSkuVariantIdsArrayAttribute()
    {
        if (empty($this->sku_variant_ids)) {
            return [];
        }
        return array_map('intval', explode(',', $this->sku_variant_ids));
    }

    /**
     * Get SKU variant prices as array
     */
    public function getSkuVariantPricesArrayAttribute()
    {
        if (empty($this->sku_variant_prices)) {
            return [];
        }
        return array_map('floatval', explode(',', $this->sku_variant_prices));
    }

    /**
     * Get SKU variant attributes as array
     */
    public function getSkuVariantAttributesArrayAttribute()
    {
        if (empty($this->sku_variant_attributes)) {
            return [];
        }
        return explode(' | ', $this->sku_variant_attributes);
    }

    /**
     * Get SKU variants with all details combined
     */
    public function getSkuVariantsDetailedAttribute()
    {
        $ids = $this->sku_variant_ids_array;
        $prices = $this->sku_variant_prices_array;
        $attributes = $this->sku_variant_attributes_array;

        $result = [];
        foreach ($ids as $index => $id) {
            $result[] = [
                'id' => $id,
                'price' => $prices[$index] ?? 0,
                'attributes' => $attributes[$index] ?? '',
            ];
        }
        return $result;
    }

    // ============================================
    // ATTRIBUTE ACCESSORS - FORMATTED VALUES
    // ============================================

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->product_price, 2);
    }

    /**
     * Get formatted discount price
     */
    public function getFormattedDiscountPriceAttribute()
    {
        return number_format($this->product_price_discount ?? 0, 2);
    }

    /**
     * Get formatted warehouse inventory value
     */
    public function getFormattedInventoryValueAttribute()
    {
        return number_format($this->warehouse_inventory_value, 2);
    }

    /**
     * Get formatted total inventory value
     */
    public function getFormattedTotalInventoryValueAttribute()
    {
        return number_format($this->product_total_inventory_value, 2);
    }

    /**
     * Get formatted branch inventory value
     */
    public function getFormattedBranchInventoryValueAttribute()
    {
        return number_format($this->product_branch_inventory_value, 2);
    }

    /**
     * Get price with currency symbol
     */
    public function getPriceWithCurrencyAttribute($currency = '$')
    {
        return $currency . number_format($this->product_price, 2);
    }

    /**
     * Get stock status badge color
     */
    public function getStockStatusColorAttribute()
    {
        return match($this->stock_status) {
            'IN_STOCK' => 'green',
            'LOW_STOCK' => 'orange',
            'OUT_OF_STOCK' => 'red',
            default => 'gray',
        };
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Check if product is available
     */
    public function isAvailable()
    {
        return $this->stock_quantity > 0 && $this->product_status === 'active';
    }

    /**
     * Check if needs restock
     */
    public function needsRestock()
    {
        return $this->stock_quantity < $this->stock_min_threshold;
    }

    /**
     * Check if product is in stock
     */
    public function inStock()
    {
        return $this->stock_status === 'IN_STOCK';
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentage()
    {
        if (!$this->product_price_discount || $this->product_price <= 0) {
            return 0;
        }
        return round((($this->product_price - $this->product_price_discount) / $this->product_price) * 100, 2);
    }

    /**
     * Get final price (with discount if available)
     */
    public function getFinalPrice()
    {
        return $this->product_price_discount ?? $this->product_price;
    }

    /**
     * Check if product has discount
     */
    public function hasDiscount()
    {
        return !empty($this->product_price_discount) && $this->product_price_discount < $this->product_price;
    }

    /**
     * Check if product is featured
     */
    public function isFeatured()
    {
        return $this->is_feature == 1;
    }

    /**
     * Check if product has institutional works
     */
    public function hasInstitutionalWorks()
    {
        return $this->institutional_works_count > 0;
    }

    /**
     * Check if product has multiple warehouses
     */
    public function hasMultipleWarehouses()
    {
        return $this->product_warehouses_count > 1;
    }

    /**
     * Check if product has multiple branches
     */
    public function hasMultipleBranches()
    {
        return $this->product_in_branches_count > 1;
    }

    /**
     * Check if product has variants
     */
    public function hasVariants()
    {
        return $this->sku_variant_count > 1;
    }

    // ============================================
    // STATIC QUERY METHODS
    // ============================================

    /**
     * Get all products with optional filters
     */
    public static function getAllProducts(array $filters = [])
    {
        return self::applyFilters(self::query(), $filters)->get();
    }

    /**
     * Get all products with pagination
     */
    public static function getAllProductsPaginated(array $filters = [], int $perPage = 15)
    {
        return self::applyFilters(self::query(), $filters)->paginate($perPage);
    }

    /**
     * Get all low stock products
     */
    public static function getAllLowStock(?int $branchId = null)
    {
        $query = self::lowStock();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get();
    }

    /**
     * Get all out of stock products
     */
    public static function getAllOutOfStock(?int $branchId = null)
    {
        $query = self::outOfStock();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get();
    }

    /**
     * Get all in stock products
     */
    public static function getAllInStock(?int $branchId = null)
    {
        $query = self::inStock();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get();
    }

    /**
     * Get all products by branch
     */
    public static function getAllByBranch(int $branchId)
    {
        return self::forBranch($branchId)->get();
    }

    /**
     * Get all products by warehouse
     */
    public static function getAllByWarehouse(int $warehouseId)
    {
        return self::forWarehouse($warehouseId)->get();
    }

    /**
     * Get all products by category
     */
    public static function getAllByCategory(int $categoryId)
    {
        return self::forCategory($categoryId)->get();
    }

    /**
     * Get all products by brand
     */
    public static function getAllByBrand(int $brandId)
    {
        return self::forBrand($brandId)->get();
    }

    /**
     * Get all products by organization
     */
    public static function getAllByOrganization(int $organizationId)
    {
        return self::forOrganization($organizationId)->get();
    }

    /**
     * Get all products by SKU
     */
    public static function getAllBySku(string $sku)
    {
        return self::where('sku', $sku)->get();
    }

    /**
     * Get all featured products
     */
    public static function getAllFeatured(array $filters = [])
    {
        return self::applyFilters(self::featured(), $filters)->get();
    }

    /**
     * Get all products grouped by warehouse
     */
    public static function getAllGroupedByWarehouse(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get()->groupBy('warehouse_id');
    }

    /**
     * Get all products grouped by category
     */
    public static function getAllGroupedByCategory(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get()->groupBy('category_id');
    }

    /**
     * Get all products grouped by brand
     */
    public static function getAllGroupedByBrand(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get()->groupBy('brand_id');
    }

    /**
     * Get all products grouped by branch
     */
    public static function getAllGroupedByBranch(?int $organizationId = null)
    {
        $query = self::query();
        if ($organizationId) {
            $query->forOrganization($organizationId);
        }
        return $query->get()->groupBy('branch_id');
    }

    /**
     * Get all products with total inventory value
     */
    public static function getAllWithInventoryValue(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }
        $products = $query->get();
        
        return [
            'products' => $products,
            'total_value' => $products->sum('warehouse_inventory_value'),
            'total_quantity' => $products->sum('stock_quantity'),
            'count' => $products->count(),
            'unique_products' => $products->unique('product_id')->count(),
        ];
    }

    /**
     * Get all unique products (one row per product_id)
     */
    public static function getAllUniqueProducts(array $filters = [])
    {
        return self::applyFilters(self::query(), $filters)
            ->get()
            ->unique('product_id')
            ->values();
    }

    /**
     * Get all products needing restock
     */
    public static function getAllNeedingRestock(?int $branchId = null)
    {
        $query = self::where('stock_quantity', '<', DB::raw('stock_min_threshold'))
                     ->where('stock_quantity', '>', 0);
        if ($branchId) {
            $query->forBranch($branchId);
        }
        return $query->get();
    }

    /**
     * Get stock summary for all products
     */
    public static function getStockSummary(?int $branchId = null, ?int $organizationId = null)
    {
        $query = self::query();
        
        if ($branchId) {
            $query->forBranch($branchId);
        }
        
        if ($organizationId) {
            $query->forOrganization($organizationId);
        }

        $products = $query->get();

        return [
            'total_products' => $products->unique('product_id')->count(),
            'total_stock_locations' => $products->count(),
            'in_stock' => $products->where('stock_status', 'IN_STOCK')->count(),
            'low_stock' => $products->where('stock_status', 'LOW_STOCK')->count(),
            'out_of_stock' => $products->where('stock_status', 'OUT_OF_STOCK')->count(),
            'total_inventory_value' => $products->sum('warehouse_inventory_value'),
            'total_units' => $products->sum('stock_quantity'),
            'average_stock_per_product' => $products->avg('stock_quantity'),
            'total_warehouses' => $products->unique('warehouse_id')->count(),
            'total_branches' => $products->unique('branch_id')->count(),
        ];
    }

    /**
     * Get all products with custom select fields
     */
    public static function getAllWithSelect(array $fields, array $filters = [])
    {
        return self::applyFilters(self::select($fields), $filters)->get();
    }

    /**
     * Get all products ordered by specific column
     */
    public static function getAllOrdered(string $column = 'product_name', string $direction = 'asc', array $filters = [])
    {
        return self::applyFilters(self::query(), $filters)
            ->orderBy($column, $direction)
            ->get();
    }

    /**
     * Get top products by stock quantity
     */
    public static function getTopByStock(int $limit = 10, array $filters = [])
    {
        return self::applyFilters(self::query(), $filters)
            ->orderBy('stock_quantity', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top products by inventory value
     */
    public static function getTopByValue(int $limit = 10, array $filters = [])
    {
        return self::applyFilters(self::query(), $filters)
            ->orderBy('warehouse_inventory_value', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get products with institutional works
     */
    public static function getAllWithInstitutionalWorks(array $filters = [])
    {
        return self::applyFilters(self::withInstitutionalWorks(), $filters)->get();
    }

    /**
     * Get category statistics
     */
    public static function getCategoryStats(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }

        $products = $query->get()->groupBy('category_id');
        
        return $products->map(function ($items, $categoryId) {
            return [
                'category_id' => $categoryId,
                'category_name' => $items->first()->category_name,
                'product_count' => $items->unique('product_id')->count(),
                'total_stock' => $items->sum('stock_quantity'),
                'total_value' => $items->sum('warehouse_inventory_value'),
                'in_stock' => $items->where('stock_status', 'IN_STOCK')->count(),
                'low_stock' => $items->where('stock_status', 'LOW_STOCK')->count(),
                'out_of_stock' => $items->where('stock_status', 'OUT_OF_STOCK')->count(),
            ];
        })->values();
    }

    /**
     * Get brand statistics
     */
    public static function getBrandStats(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }

        $products = $query->get()->groupBy('brand_id');
        
        return $products->map(function ($items, $brandId) {
            return [
                'brand_id' => $brandId,
                'brand_name' => $items->first()->brand_name,
                'product_count' => $items->unique('product_id')->count(),
                'total_stock' => $items->sum('stock_quantity'),
                'total_value' => $items->sum('warehouse_inventory_value'),
                'in_stock' => $items->where('stock_status', 'IN_STOCK')->count(),
                'low_stock' => $items->where('stock_status', 'LOW_STOCK')->count(),
                'out_of_stock' => $items->where('stock_status', 'OUT_OF_STOCK')->count(),
            ];
        })->values();
    }

    /**
     * Get warehouse statistics
     */
    public static function getWarehouseStats(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }

        $products = $query->get()->groupBy('warehouse_id');
        
        return $products->map(function ($items, $warehouseId) {
            return [
                'warehouse_id' => $warehouseId,
                'warehouse_name' => $items->first()->warehouse_name,
                'warehouse_code' => $items->first()->warehouse_code,
                'product_count' => $items->count(),
                'unique_products' => $items->unique('product_id')->count(),
                'total_stock' => $items->sum('stock_quantity'),
                'total_value' => $items->sum('warehouse_inventory_value'),
                'in_stock' => $items->where('stock_status', 'IN_STOCK')->count(),
                'low_stock' => $items->where('stock_status', 'LOW_STOCK')->count(),
                'out_of_stock' => $items->where('stock_status', 'OUT_OF_STOCK')->count(),
            ];
        })->values();
    }

    /**
     * Get branch statistics
     */
    public static function getBranchStats(?int $organizationId = null)
    {
        $query = self::query();
        if ($organizationId) {
            $query->forOrganization($organizationId);
        }

        $products = $query->get()->groupBy('branch_id');
        
        return $products->map(function ($items, $branchId) {
            return [
                'branch_id' => $branchId,
                'branch_name' => $items->first()->branch_name,
                'branch_city' => $items->first()->branch_city,
                'branch_state' => $items->first()->branch_state,
                'product_count' => $items->count(),
                'unique_products' => $items->unique('product_id')->count(),
                'total_warehouses' => $items->unique('warehouse_id')->count(),
                'total_stock' => $items->sum('stock_quantity'),
                'total_value' => $items->sum('warehouse_inventory_value'),
                'in_stock' => $items->where('stock_status', 'IN_STOCK')->count(),
                'low_stock' => $items->where('stock_status', 'LOW_STOCK')->count(),
                'out_of_stock' => $items->where('stock_status', 'OUT_OF_STOCK')->count(),
            ];
        })->values();
    }

    /**
     * Search products with advanced filters
     */
    public static function advancedSearch(array $params)
    {
        $query = self::query();

        // Text search
        if (!empty($params['search'])) {
            $query->search($params['search']);
        }

        // Price range
        if (!empty($params['min_price'])) {
            $query->where('product_price', '>=', $params['min_price']);
        }
        if (!empty($params['max_price'])) {
            $query->where('product_price', '<=', $params['max_price']);
        }

        // Stock range
        if (!empty($params['min_stock'])) {
            $query->where('stock_quantity', '>=', $params['min_stock']);
        }
        if (!empty($params['max_stock'])) {
            $query->where('stock_quantity', '<=', $params['max_stock']);
        }

        // Stock status
        if (!empty($params['stock_status'])) {
            if (is_array($params['stock_status'])) {
                $query->whereIn('stock_status', $params['stock_status']);
            } else {
                $query->stockStatus($params['stock_status']);
            }
        }

        // Featured
        if (isset($params['is_feature'])) {
            $query->where('is_feature', $params['is_feature']);
        }

        // Has discount
        if (!empty($params['has_discount'])) {
            $query->whereNotNull('product_price_discount')
                  ->where('product_price_discount', '>', 0)
                  ->whereRaw('product_price_discount < product_price');
        }

        // Category IDs
        if (!empty($params['category_ids'])) {
            $query->whereIn('category_id', (array)$params['category_ids']);
        }

        // Brand IDs
        if (!empty($params['brand_ids'])) {
            $query->whereIn('brand_id', (array)$params['brand_ids']);
        }

        // Branch IDs
        if (!empty($params['branch_ids'])) {
            $query->whereIn('branch_id', (array)$params['branch_ids']);
        }

        // Warehouse IDs
        if (!empty($params['warehouse_ids'])) {
            $query->whereIn('warehouse_id', (array)$params['warehouse_ids']);
        }

        // Organization ID
        if (!empty($params['organization_id'])) {
            $query->forOrganization($params['organization_id']);
        }

        // Has institutional works
        if (!empty($params['has_institutional_works'])) {
            $query->withInstitutionalWorks();
        }

        // Has variants
        if (!empty($params['has_variants'])) {
            $query->where('sku_variant_count', '>', 1);
        }

        // Sort
        if (!empty($params['sort_by'])) {
            $direction = $params['sort_direction'] ?? 'asc';
            $query->orderBy($params['sort_by'], $direction);
        }

        // Pagination or get all
        if (!empty($params['paginate'])) {
            $perPage = $params['per_page'] ?? 15;
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Get products expiring soon (low stock warnings)
     */
    public static function getStockAlerts(?int $branchId = null, ?int $organizationId = null)
    {
        $query = self::query();
        
        if ($branchId) {
            $query->forBranch($branchId);
        }
        
        if ($organizationId) {
            $query->forOrganization($organizationId);
        }

        $products = $query->get();

        return [
            'critical' => $products->where('stock_status', 'OUT_OF_STOCK'),
            'warning' => $products->where('stock_status', 'LOW_STOCK'),
            'needs_restock' => $products->filter(function($product) {
                return $product->needsRestock();
            }),
            'summary' => [
                'critical_count' => $products->where('stock_status', 'OUT_OF_STOCK')->count(),
                'warning_count' => $products->where('stock_status', 'LOW_STOCK')->count(),
                'affected_products' => $products->whereIn('stock_status', ['OUT_OF_STOCK', 'LOW_STOCK'])->unique('product_id')->count(),
            ]
        ];
    }

    /**
     * Get products by price range
     */
    public static function getByPriceRange(float $minPrice, float $maxPrice, array $filters = [])
    {
        $query = self::where('product_price', '>=', $minPrice)
                     ->where('product_price', '<=', $maxPrice);
        
        return self::applyFilters($query, $filters)->get();
    }

    /**
     * Get discounted products
     */
    public static function getDiscountedProducts(array $filters = [])
    {
        $query = self::whereNotNull('product_price_discount')
                     ->where('product_price_discount', '>', 0)
                     ->whereRaw('product_price_discount < product_price');
        
        return self::applyFilters($query, $filters)->get();
    }

    /**
     * Get products comparison by SKU
     */
    public static function compareProductsBySku(string $sku)
    {
        $products = self::where('sku', $sku)->get();

        return [
            'sku' => $sku,
            'total_variants' => $products->count(),
            'products' => $products,
            'price_range' => [
                'min' => $products->min('product_price'),
                'max' => $products->max('product_price'),
                'avg' => $products->avg('product_price'),
            ],
            'stock_summary' => [
                'total_stock' => $products->sum('stock_quantity'),
                'total_warehouses' => $products->unique('warehouse_id')->count(),
                'total_branches' => $products->unique('branch_id')->count(),
            ],
            'availability' => [
                'in_stock' => $products->where('stock_status', 'IN_STOCK')->count(),
                'low_stock' => $products->where('stock_status', 'LOW_STOCK')->count(),
                'out_of_stock' => $products->where('stock_status', 'OUT_OF_STOCK')->count(),
            ]
        ];
    }

    /**
     * Get inventory turnover data
     */
    public static function getInventoryTurnover(?int $branchId = null)
    {
        $query = self::query();
        if ($branchId) {
            $query->forBranch($branchId);
        }

        $products = $query->get();
        
        return $products->map(function($product) {
            return [
                'product_id' => $product->product_id,
                'product_name' => $product->product_name,
                'sku' => $product->sku,
                'warehouse_id' => $product->warehouse_id,
                'warehouse_name' => $product->warehouse_name,
                'stock_quantity' => $product->stock_quantity,
                'min_threshold' => $product->stock_min_threshold,
                'inventory_value' => $product->warehouse_inventory_value,
                'stock_percentage' => $product->stock_percentage,
                'days_to_threshold' => $product->stock_quantity > 0 && $product->stock_min_threshold > 0 
                    ? round(($product->stock_quantity / $product->stock_min_threshold) * 30)
                    : 0,
            ];
        });
    }

    /**
     * Get multi-location product details
     */
    public static function getMultiLocationProduct(int $productId)
    {
        $locations = self::where('product_id', $productId)->get();

        if ($locations->isEmpty()) {
            return null;
        }

        $firstProduct = $locations->first();

        return [
            'product' => [
                'id' => $firstProduct->product_id,
                'name' => $firstProduct->product_name,
                'sku' => $firstProduct->sku,
                'description' => $firstProduct->product_description,
                'price' => $firstProduct->product_price,
                'discount_price' => $firstProduct->product_price_discount,
                'category' => [
                    'id' => $firstProduct->category_id,
                    'name' => $firstProduct->category_name,
                ],
                'brand' => [
                    'id' => $firstProduct->brand_id,
                    'name' => $firstProduct->brand_name,
                ],
            ],
            'locations' => $locations->map(function($location) {
                return [
                    'warehouse' => [
                        'id' => $location->warehouse_id,
                        'name' => $location->warehouse_name,
                        'code' => $location->warehouse_code,
                        'address' => $location->warehouse_address,
                    ],
                    'branch' => [
                        'id' => $location->branch_id,
                        'name' => $location->branch_name,
                        'city' => $location->branch_city,
                    ],
                    'stock' => [
                        'quantity' => $location->stock_quantity,
                        'min_threshold' => $location->stock_min_threshold,
                        'status' => $location->stock_status,
                        'percentage' => $location->stock_percentage,
                    ],
                    'value' => $location->warehouse_inventory_value,
                ];
            }),
            'summary' => [
                'total_locations' => $locations->count(),
                'total_stock' => $locations->sum('stock_quantity'),
                'total_value' => $locations->sum('warehouse_inventory_value'),
                'warehouses_count' => $locations->unique('warehouse_id')->count(),
                'branches_count' => $locations->unique('branch_id')->count(),
            ]
        ];
    }

    /**
     * Get products requiring attention (alerts dashboard)
     */
    public static function getProductsRequiringAttention(?int $branchId = null, ?int $organizationId = null)
    {
        $query = self::query();
        
        if ($branchId) {
            $query->forBranch($branchId);
        }
        
        if ($organizationId) {
            $query->forOrganization($organizationId);
        }

        $products = $query->get();

        return [
            'out_of_stock' => [
                'count' => $products->where('stock_status', 'OUT_OF_STOCK')->count(),
                'products' => $products->where('stock_status', 'OUT_OF_STOCK')->take(10),
                'lost_value' => $products->where('stock_status', 'OUT_OF_STOCK')->sum('product_price'),
            ],
            'low_stock' => [
                'count' => $products->where('stock_status', 'LOW_STOCK')->count(),
                'products' => $products->where('stock_status', 'LOW_STOCK')->take(10),
                'at_risk_value' => $products->where('stock_status', 'LOW_STOCK')->sum('warehouse_inventory_value'),
            ],
            'overstocked' => [
                'count' => $products->where('stock_percentage', '>', 200)->count(),
                'products' => $products->where('stock_percentage', '>', 200)->take(10),
                'tied_up_value' => $products->where('stock_percentage', '>', 200)->sum('warehouse_inventory_value'),
            ],
            'no_movement' => [
                'products' => $products->where('stock_quantity', $products->max('stock_quantity'))->take(10),
            ]
        ];
    }

    /**
     * Export products to array format
     */
    public static function exportProducts(array $filters = [], array $columns = [])
    {
        $products = self::getAllProducts($filters);

        if (empty($columns)) {
            $columns = [
                'sku',
                'product_name',
                'category_name',
                'brand_name',
                'product_price',
                'stock_quantity',
                'stock_status',
                'warehouse_name',
                'branch_name',
            ];
        }

        return $products->map(function($product) use ($columns) {
            $data = [];
            foreach ($columns as $column) {
                $data[$column] = $product->$column;
            }
            return $data;
        })->toArray();
    }

    // ============================================
    // FETCH BY UNIQUE_ROW_ID
    // ============================================

    /**
     * Find by unique row ID
     */
    public static function findByUniqueId(int $uniqueRowId)
    {
        return self::where('unique_row_id', $uniqueRowId)->first();
    }

    /**
     * Find multiple by unique row IDs
     */
    public static function findByUniqueIds(array $uniqueRowIds)
    {
        return self::whereIn('unique_row_id', $uniqueRowIds)->get();
    }

    /**
     * Get product with full details by unique row ID
     */
    public static function getProductFullDetails(int $uniqueRowId)
    {
        $product = self::findByUniqueId($uniqueRowId);

        if (!$product) {
            return null;
        }

        return [
            'product' => [
                'id' => $product->product_id,
                'sku' => $product->sku,
                'name' => $product->product_name,
                'description' => $product->product_description,
                'price' => $product->product_price,
                'discount_price' => $product->product_price_discount,
                'discount_percentage' => $product->getDiscountPercentage(),
                'final_price' => $product->getFinalPrice(),
                'unit' => $product->product_unit,
                'image' => $product->product_image,
                'status' => $product->product_status,
                'attributes' => $product->product_attributes,
                'is_featured' => $product->is_feature,
                'created_at' => $product->product_created_at,
                'updated_at' => $product->product_updated_at,
            ],
            'category' => [
                'id' => $product->category_id,
                'name' => $product->category_name,
                'description' => $product->category_description,
            ],
            'brand' => [
                'id' => $product->brand_id,
                'name' => $product->brand_name,
                'description' => $product->brand_description,
            ],
            'current_location' => [
                'warehouse' => [
                    'id' => $product->warehouse_id,
                    'name' => $product->warehouse_name,
                    'code' => $product->warehouse_code,
                    'address' => $product->warehouse_address,
                    'phone' => $product->warehouse_phone,
                    'latitude' => $product->warehouse_latitude,
                    'longitude' => $product->warehouse_longitude,
                ],
                'branch' => [
                    'id' => $product->branch_id,
                    'name' => $product->branch_name,
                    'description' => $product->branch_description,
                    'city' => $product->branch_city,
                    'state' => $product->branch_state,
                    'country' => $product->branch_country,
                    'address' => $product->branch_address,
                    'postal_code' => $product->branch_postal_code,
                    'latitude' => $product->branch_latitude,
                    'longitude' => $product->branch_longitude,
                    'phone' => $product->branch_phone,
                    'email' => $product->branch_email,
                    'contact_info' => $product->branch_contact_info,
                    'status' => $product->branch_status,
                ],
                'manager' => [
                    'id' => $product->branch_manager_id,
                    'name' => $product->branch_manager_name,
                    'email' => $product->branch_manager_email,
                ],
                'stock' => [
                    'quantity' => $product->stock_quantity,
                    'min_threshold' => $product->stock_min_threshold,
                    'status' => $product->stock_status,
                    'percentage' => $product->stock_percentage,
                    'is_out_of_stock' => $product->is_out_of_stock,
                    'is_low_stock' => $product->is_low_stock,
                    'last_updated' => $product->stock_last_updated,
                ],
                'inventory_value' => $product->warehouse_inventory_value,
            ],
            'other_warehouses' => $product->other_warehouses_detailed,
            'institutional_works' => $product->institutional_works_detailed,
            'product_branches' => $product->product_branches_detailed,
            'sku_variants' => $product->sku_variants_detailed,
            'summary' => [
                'total_stock_all_warehouses' => $product->product_total_stock_all_warehouses,
                'warehouses_count' => $product->product_warehouses_count,
                'lowest_warehouse_stock' => $product->product_lowest_warehouse_stock,
                'highest_warehouse_stock' => $product->product_highest_warehouse_stock,
                'average_warehouse_stock' => $product->product_average_warehouse_stock,
                'branch_total_stock' => $product->product_branch_total_stock,
                'branch_warehouses_count' => $product->product_branch_warehouses_count,
                'total_inventory_value' => $product->product_total_inventory_value,
                'branch_inventory_value' => $product->product_branch_inventory_value,
                'in_branches_count' => $product->product_in_branches_count,
                'variant_count' => $product->sku_variant_count,
                'institutional_works_count' => $product->institutional_works_count,
            ],
            'availability' => [
                'is_available' => $product->isAvailable(),
                'needs_restock' => $product->needsRestock(),
                'in_stock' => $product->inStock(),
                'has_discount' => $product->hasDiscount(),
                'is_featured' => $product->isFeatured(),
                'has_institutional_works' => $product->hasInstitutionalWorks(),
                'has_multiple_warehouses' => $product->hasMultipleWarehouses(),
                'has_multiple_branches' => $product->hasMultipleBranches(),
                'has_variants' => $product->hasVariants(),
            ],
        ];
    }

    // ============================================
    // LOCATION-BASED QUERIES (GEOSPATIAL)
    // ============================================

    /**
     * Get products by closest warehouse location
     * Uses Haversine formula for distance calculation
     */
    public static function getByClosestWarehouse(float $latitude, float $longitude, ?int $radius = null, array $filters = [])
    {
        $query = self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(warehouse_latitude)) * 
                    cos(radians(warehouse_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(warehouse_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->whereNotNull('warehouse_latitude')
            ->whereNotNull('warehouse_longitude');

        // Apply radius filter if specified
        if ($radius) {
            $query->havingRaw('distance_km <= ?', [$radius]);
        }

        $query = self::applyFilters($query, $filters);

        return $query->orderBy('distance_km', 'asc')->get();
    }

    /**
     * Get products by closest branch location
     */
    public static function getByClosestBranch(float $latitude, float $longitude, ?int $radius = null, array $filters = [])
    {
        $query = self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(branch_latitude)) * 
                    cos(radians(branch_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(branch_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->whereNotNull('branch_latitude')
            ->whereNotNull('branch_longitude');

        // Apply radius filter if specified
        if ($radius) {
            $query->havingRaw('distance_km <= ?', [$radius]);
        }

        $query = self::applyFilters($query, $filters);

        return $query->orderBy('distance_km', 'asc')->get();
    }

    /**
     * Get nearest available product (in stock)
     */
    public static function getNearestAvailableProduct(int $productId, float $latitude, float $longitude, ?int $radius = 50)
    {
        return self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(warehouse_latitude)) * 
                    cos(radians(warehouse_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(warehouse_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->where('product_id', $productId)
            ->where('stock_status', 'IN_STOCK')
            ->whereNotNull('warehouse_latitude')
            ->whereNotNull('warehouse_longitude')
            ->havingRaw('distance_km <= ?', [$radius])
            ->orderBy('distance_km', 'asc')
            ->first();
    }

    /**
     * Get warehouses within radius with product availability
     */
    public static function getWarehousesInRadius(float $latitude, float $longitude, int $radius = 10, array $filters = [])
    {
        $query = self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(warehouse_latitude)) * 
                    cos(radians(warehouse_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(warehouse_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->whereNotNull('warehouse_latitude')
            ->whereNotNull('warehouse_longitude')
            ->havingRaw('distance_km <= ?', [$radius]);

        $query = self::applyFilters($query, $filters);

        $products = $query->orderBy('distance_km', 'asc')->get();

        // Group by warehouse
        return $products->groupBy('warehouse_id')->map(function($items) {
            $first = $items->first();
            return [
                'warehouse_id' => $first->warehouse_id,
                'warehouse_name' => $first->warehouse_name,
                'warehouse_code' => $first->warehouse_code,
                'warehouse_address' => $first->warehouse_address,
                'distance_km' => $first->distance_km,
                'latitude' => $first->warehouse_latitude,
                'longitude' => $first->warehouse_longitude,
                'products_count' => $items->count(),
                'in_stock_count' => $items->where('stock_status', 'IN_STOCK')->count(),
                'total_stock' => $items->sum('stock_quantity'),
                'total_value' => $items->sum('warehouse_inventory_value'),
                'products' => $items->values(),
            ];
        })->values();
    }

    /**
     * Get branches within radius with product availability
     */
    public static function getBranchesInRadius(float $latitude, float $longitude, int $radius = 10, array $filters = [])
    {
        $query = self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(branch_latitude)) * 
                    cos(radians(branch_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(branch_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->whereNotNull('branch_latitude')
            ->whereNotNull('branch_longitude')
            ->havingRaw('distance_km <= ?', [$radius]);

        $query = self::applyFilters($query, $filters);

        $products = $query->orderBy('distance_km', 'asc')->get();

        // Group by branch
        return $products->groupBy('branch_id')->map(function($items) {
            $first = $items->first();
            return [
                'branch_id' => $first->branch_id,
                'branch_name' => $first->branch_name,
                'branch_city' => $first->branch_city,
                'branch_address' => $first->branch_address,
                'distance_km' => $first->distance_km,
                'latitude' => $first->branch_latitude,
                'longitude' => $first->branch_longitude,
                'warehouses_count' => $items->unique('warehouse_id')->count(),
                'products_count' => $items->count(),
                'in_stock_count' => $items->where('stock_status', 'IN_STOCK')->count(),
                'total_stock' => $items->sum('stock_quantity'),
                'total_value' => $items->sum('warehouse_inventory_value'),
                'products' => $items->values(),
            ];
        })->values();
    }

    /**
     * Find alternative warehouses for out-of-stock product
     */
    public static function findAlternativeWarehouses(int $uniqueRowId, float $latitude, float $longitude, int $radius = 50)
    {
        $product = self::findByUniqueId($uniqueRowId);

        if (!$product || $product->stock_status === 'IN_STOCK') {
            return null;
        }

        // Find same product in other warehouses within radius
        $alternatives = self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(warehouse_latitude)) * 
                    cos(radians(warehouse_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(warehouse_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->where('product_id', $product->product_id)
            ->where('unique_row_id', '!=', $uniqueRowId)
            ->where('stock_status', 'IN_STOCK')
            ->whereNotNull('warehouse_latitude')
            ->whereNotNull('warehouse_longitude')
            ->havingRaw('distance_km <= ?', [$radius])
            ->orderBy('distance_km', 'asc')
            ->get();

        return [
            'original_product' => $product,
            'alternatives' => $alternatives,
            'closest' => $alternatives->first(),
            'summary' => [
                'alternatives_found' => $alternatives->count(),
                'total_available_stock' => $alternatives->sum('stock_quantity'),
                'nearest_distance_km' => $alternatives->first()->distance_km ?? null,
            ]
        ];
    }

    /**
     * Get product availability map (all locations with distances)
     */
    public static function getProductAvailabilityMap(int $productId, float $latitude, float $longitude)
    {
        $locations = self::query()
            ->selectRaw("
                *,
                (6371 * acos(
                    cos(radians(?)) * 
                    cos(radians(warehouse_latitude)) * 
                    cos(radians(warehouse_longitude) - radians(?)) + 
                    sin(radians(?)) * 
                    sin(radians(warehouse_latitude))
                )) AS distance_km
            ", [$latitude, $longitude, $latitude])
            ->where('product_id', $productId)
            ->whereNotNull('warehouse_latitude')
            ->whereNotNull('warehouse_longitude')
            ->orderBy('distance_km', 'asc')
            ->get();

        return [
            'product_id' => $productId,
            'product_name' => $locations->first()->product_name ?? null,
            'user_location' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ],
            'total_locations' => $locations->count(),
            'in_stock_locations' => $locations->where('stock_status', 'IN_STOCK')->count(),
            'total_available_stock' => $locations->where('stock_status', 'IN_STOCK')->sum('stock_quantity'),
            'nearest_location' => $locations->first(),
            'locations' => $locations->map(function($location) {
                return [
                    'warehouse' => [
                        'id' => $location->warehouse_id,
                        'name' => $location->warehouse_name,
                        'address' => $location->warehouse_address,
                        'latitude' => $location->warehouse_latitude,
                        'longitude' => $location->warehouse_longitude,
                    ],
                    'branch' => [
                        'id' => $location->branch_id,
                        'name' => $location->branch_name,
                        'city' => $location->branch_city,
                    ],
                    'stock' => [
                        'quantity' => $location->stock_quantity,
                        'status' => $location->stock_status,
                    ],
                    'distance_km' => round($location->distance_km, 2),
                    'distance_miles' => round($location->distance_km * 0.621371, 2),
                ];
            }),
        ];
    }

    // ============================================
    // PRIVATE HELPER METHODS
    // ============================================

    /**
     * Apply filters to query
     */
    private static function applyFilters($query, array $filters)
    {
        if (isset($filters['branch_id'])) {
            $query->forBranch($filters['branch_id']);
        }

        if (isset($filters['warehouse_id'])) {
            $query->forWarehouse($filters['warehouse_id']);
        }

        if (isset($filters['category_id'])) {
            $query->forCategory($filters['category_id']);
        }

        if (isset($filters['brand_id'])) {
            $query->forBrand($filters['brand_id']);
        }

        if (isset($filters['organization_id'])) {
            $query->forOrganization($filters['organization_id']);
        }

        if (isset($filters['stock_status'])) {
            $query->stockStatus($filters['stock_status']);
        }

        if (isset($filters['search'])) {
            $query->search($filters['search']);
        }

        if (isset($filters['is_feature'])) {
            $query->where('is_feature', $filters['is_feature']);
        }

        return $query;
    }


 /**
     * Get localized product name
     */
    public function getLocalizedNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->product_name[$locale] ?? $this->product_name['en'] ?? '';
    }

    /**
     * Get localized product description
     */
    public function getLocalizedDescriptionAttribute()
    {
        $locale = app()->getLocale();
        return $this->product_description[$locale] ?? $this->product_description['en'] ?? '';
    }

    /**
     * Get localized category name
     */
    public function getLocalizedCategoryNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->category_name[$locale] ?? $this->category_name['en'] ?? '';
    }

    /**
     * Get localized brand name
     */
    public function getLocalizedBrandNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->brand_name[$locale] ?? $this->brand_name['en'] ?? '';
    }

    /**
     * Get localized branch name
     */
    public function getLocalizedBranchNameAttribute()
    {
        $locale = app()->getLocale();
        return $this->branch_name[$locale] ?? $this->branch_name['en'] ?? '';
    }

    /**
     * Get final price after discount
     */
    public function getFinalPriceAttribute()
    {
        if ($this->has_discount) {
            return $this->product_price - $this->discount_amount;
        }
        return $this->product_price;
    }

    /**
     * Check if product is available
     */
    public function getIsAvailableAttribute()
    {
        return !$this->is_out_of_stock && $this->product_status === 'active';
    }

    /**
     * Get stock status label and class
     */
    public function getStockStatusInfoAttribute()
    {
        if ($this->is_out_of_stock) {
            return [
                'status' => 'out_of_stock',
                'label' => 'Out of Stock',
                'class' => 'bg-red-500 text-white'
            ];
        } elseif ($this->is_low_stock) {
            return [
                'status' => 'low_stock',
                'label' => 'Low Stock',
                'class' => 'bg-yellow-500 text-white'
            ];
        } else {
            return [
                'status' => 'in_stock',
                'label' => 'In Stock',
                'class' => 'bg-green-500 text-white'
            ];
        }
    }

    /**
     * Scope: Filter by organization
     */
    public function scopeByOrganization($query, $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    /**
     * Scope: Filter by branch
     */
    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    /**
     * Scope: Filter by warehouse
     */
    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    /**
     * Scope: Filter by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Filter by brand
     */
    public function scopeByBrand($query, $brandId)
    {
        return $query->where('brand_id', $brandId);
    }
 
    /**
     * Scope: Products with discount
     */
    public function scopeWithDiscount($query)
    {
        return $query->where('has_discount', true);
    }
 

    /**
     * Scope: Price range filter
     */
    public function scopePriceRange($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('product_price', [$minPrice, $maxPrice]);
    }

    /**
     * Scope: Sort by newest
     */
    public function scopeNewest($query)
    {
        return $query->orderBy('product_created_at', 'desc');
    }

    /**
     * Scope: Sort by price
     */
    public function scopeSortByPrice($query, $direction = 'asc')
    {
        return $query->orderBy('product_price', $direction);
    }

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


}