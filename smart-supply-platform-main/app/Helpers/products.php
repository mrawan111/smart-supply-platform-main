<?php

use App\Models\ProductView;

use Illuminate\Support\Facades\Cache;

if (!function_exists('product_view')) {

    /**
     * Get ProductView record by product_id (cached)
     *
     * @param int $productId
     * @return \App\Models\ProductView|null
     */
    function product_view($productId)
    {
        return Cache::remember("product_view_{$productId}", 3600, function () use ($productId) {
            return ProductView::where('product_id', $productId)->first();
        });
    }
}


// ============================================
// PRODUCT VIEW HELPER FUNCTIONS
// ============================================

if (!function_exists('get_product_by_id')) {
    /**
     * الحصول على منتج واحد بواسطة معرف الصف الفريد
     * Get single product by unique row ID
     *
     * @param int $uniqueRowId
     * @return ProductView|null
     */
    function get_product_by_id(int $uniqueRowId): ?ProductView
    {
        return ProductView::findByUniqueId($uniqueRowId);
    }
}

if (!function_exists('get_product_full_details')) {
    /**
     * الحصول على تفاصيل المنتج الكاملة مع جميع العلاقات
     * Get complete product details with all relationships
     *
     * @param int $uniqueRowId
     * @return array|null
     */
    function get_product_full_details(int $uniqueRowId): ?array
    {
        return ProductView::getProductFullDetails($uniqueRowId);
    }
}

if (!function_exists('get_all_products')) {
    /**
     * الحصول على جميع المنتجات مع فلاتر اختيارية
     * Get all products with optional filters
     *
     * @param array $filters
     * @param bool $paginate
     * @param int $perPage
     * @return \Illuminate\Support\Collection|\Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    function get_all_products(array $filters = [], bool $paginate = false, int $perPage = 15)
    {
        if ($paginate) {
            return ProductView::getAllProductsPaginated($filters, $perPage);
        }
        return ProductView::getAllProducts($filters);
    }
}

if (!function_exists('get_products_by_branch')) {
    /**
     * الحصول على جميع المنتجات في فرع معين
     * Get all products in a specific branch
     *
     * @param int $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_products_by_branch(int $branchId)
    {
        return ProductView::getAllByBranch($branchId);
    }
}

if (!function_exists('get_products_by_warehouse')) {
    /**
     * الحصول على جميع المنتجات في مستودع معين
     * Get all products in a specific warehouse
     *
     * @param int $warehouseId
     * @return \Illuminate\Support\Collection
     */
    function get_products_by_warehouse(int $warehouseId)
    {
        return ProductView::getAllByWarehouse($warehouseId);
    }
}

if (!function_exists('get_products_by_category')) {
    /**
     * الحصول على جميع المنتجات في فئة معينة
     * Get all products in a specific category
     *
     * @param int $categoryId
     * @return \Illuminate\Support\Collection
     */
    function get_products_by_category(int $categoryId)
    {
        return ProductView::getAllByCategory($categoryId);
    }
}

if (!function_exists('get_products_by_brand')) {
    /**
     * الحصول على جميع المنتجات لعلامة تجارية معينة
     * Get all products for a specific brand
     *
     * @param int $brandId
     * @return \Illuminate\Support\Collection
     */
    function get_products_by_brand(int $brandId)
    {
        return ProductView::getAllByBrand($brandId);
    }
}

if (!function_exists('get_products_by_sku')) {
    /**
     * الحصول على جميع المنتجات بنفس رمز SKU (جميع المتغيرات)
     * Get all products with same SKU (all variants)
     *
     * @param string $sku
     * @return \Illuminate\Support\Collection
     */
    function get_products_by_sku(string $sku)
    {
        return ProductView::getAllBySku($sku);
    }
}

if (!function_exists('get_low_stock_products')) {
    /**
     * الحصول على جميع المنتجات ذات المخزون المنخفض
     * Get all low stock products
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_low_stock_products(?int $branchId = null)
    {
        return ProductView::getAllLowStock($branchId);
    }
}

if (!function_exists('get_out_of_stock_products')) {
    /**
     * الحصول على جميع المنتجات غير المتوفرة
     * Get all out of stock products
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_out_of_stock_products(?int $branchId = null)
    {
        return ProductView::getAllOutOfStock($branchId);
    }
}

if (!function_exists('get_in_stock_products')) {
    /**
     * الحصول على جميع المنتجات المتوفرة
     * Get all in stock products
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_in_stock_products(?int $branchId = null)
    {
        return ProductView::getAllInStock($branchId);
    }
}

if (!function_exists('get_featured_products')) {
    /**
     * الحصول على جميع المنتجات المميزة
     * Get all featured products
     *
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    function get_featured_products(array $filters = [])
    {
        return ProductView::getAllFeatured($filters);
    }
}

if (!function_exists('search_products')) {
    /**
     * البحث المتقدم عن المنتجات
     * Advanced product search
     *
     * @param array $params
     * @return \Illuminate\Support\Collection|\Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    function search_products(array $params)
    {
        return ProductView::advancedSearch($params);
    }
}

if (!function_exists('get_stock_summary')) {
    /**
     * الحصول على ملخص المخزون
     * Get stock summary
     *
     * @param int|null $branchId
     * @param int|null $organizationId
     * @return array
     */
    function get_stock_summary(?int $branchId = null, ?int $organizationId = null): array
    {
        return ProductView::getStockSummary($branchId, $organizationId);
    }
}

if (!function_exists('get_stock_alerts')) {
    /**
     * الحصول على تنبيهات المخزون
     * Get stock alerts
     *
     * @param int|null $branchId
     * @param int|null $organizationId
     * @return array
     */
    function get_stock_alerts(?int $branchId = null, ?int $organizationId = null): array
    {
        return ProductView::getStockAlerts($branchId, $organizationId);
    }
}

if (!function_exists('get_products_requiring_attention')) {
    /**
     * الحصول على المنتجات التي تحتاج إلى اهتمام
     * Get products requiring attention
     *
     * @param int|null $branchId
     * @param int|null $organizationId
     * @return array
     */
    function get_products_requiring_attention(?int $branchId = null, ?int $organizationId = null): array
    {
        return ProductView::getProductsRequiringAttention($branchId, $organizationId);
    }
}

if (!function_exists('get_category_stats')) {
    /**
     * الحصول على إحصائيات الفئات
     * Get category statistics
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_category_stats(?int $branchId = null)
    {
        return ProductView::getCategoryStats($branchId);
    }
}

if (!function_exists('get_brand_stats')) {
    /**
     * الحصول على إحصائيات العلامات التجارية
     * Get brand statistics
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_brand_stats(?int $branchId = null)
    {
        return ProductView::getBrandStats($branchId);
    }
}

if (!function_exists('get_warehouse_stats')) {
    /**
     * الحصول على إحصائيات المستودعات
     * Get warehouse statistics
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_warehouse_stats(?int $branchId = null)
    {
        return ProductView::getWarehouseStats($branchId);
    }
}

if (!function_exists('get_branch_stats')) {
    /**
     * الحصول على إحصائيات الفروع
     * Get branch statistics
     *
     * @param int|null $organizationId
     * @return \Illuminate\Support\Collection
     */
    function get_branch_stats(?int $organizationId = null)
    {
        return ProductView::getBranchStats($organizationId);
    }
}

// ============================================
// LOCATION-BASED HELPERS (الدوال المعتمدة على الموقع)
// ============================================

if (!function_exists('get_products_near_location')) {
    /**
     * الحصول على المنتجات القريبة من موقع معين (بواسطة المستودع)
     * إذا لم يكن للمنتجات مواقع، يتم إرجاع جميع المنتجات
     * Get products near a location (by warehouse)
     * If products don't have locations, return all products
     *
     * @param float|null $latitude خط العرض
     * @param float|null $longitude خط الطول
     * @param int|null $radius نصف القطر بالكيلومتر
     * @param array $filters فلاتر إضافية
     * @return \Illuminate\Support\Collection
     */
    function get_products_near_location(?float $latitude = null, ?float $longitude = null, ?int $radius = null, array $filters = [])
    {
        // إذا لم يتم توفير الإحداثيات، يتم إرجاع جميع المنتجات
        // If coordinates not provided, return all products
        if ($latitude === null || $longitude === null) {
            return get_all_products($filters);
        }

        try {
            $products = ProductView::getByClosestWarehouse($latitude, $longitude, $radius, $filters);
            
            // إذا لم يتم العثور على منتجات بمواقع، يتم إرجاع جميع المنتجات
            // If no products with locations found, return all products
            if ($products->isEmpty()) {
                return get_all_products($filters);
            }
            
            return $products;
        } catch (\Exception $e) {
            // في حالة حدوث خطأ، يتم إرجاع جميع المنتجات
            // On error, return all products
            return get_all_products($filters);
        }
    }
}

if (!function_exists('get_branches_near_location')) {
    /**
     * الحصول على الفروع القريبة من موقع معين
     * إذا لم يكن للفروع مواقع، يتم إرجاع جميع المنتجات
     * Get branches near a location
     * If branches don't have locations, return all products
     *
     * @param float|null $latitude خط العرض
     * @param float|null $longitude خط الطول
     * @param int|null $radius نصف القطر بالكيلومتر
     * @param array $filters فلاتر إضافية
     * @return \Illuminate\Support\Collection
     */
    function get_branches_near_location(?float $latitude = null, ?float $longitude = null, ?int $radius = null, array $filters = [])
    {
        // إذا لم يتم توفير الإحداثيات، يتم إرجاع جميع المنتجات
        // If coordinates not provided, return all products
        if ($latitude === null || $longitude === null) {
            return get_all_products($filters);
        }

        try {
            $products = ProductView::getByClosestBranch($latitude, $longitude, $radius, $filters);
            
            // إذا لم يتم العثور على منتجات بمواقع، يتم إرجاع جميع المنتجات
            // If no products with locations found, return all products
            if ($products->isEmpty()) {
                return get_all_products($filters);
            }
            
            return $products;
        } catch (\Exception $e) {
            // في حالة حدوث خطأ، يتم إرجاع جميع المنتجات
            // On error, return all products
            return get_all_products($filters);
        }
    }
}

if (!function_exists('find_nearest_product')) {
    /**
     * العثور على أقرب مستودع يحتوي على المنتج (متوفر)
     * Find nearest warehouse with product (in stock)
     *
     * @param int $productId معرف المنتج
     * @param float $latitude خط العرض
     * @param float $longitude خط الطول
     * @param int $radius نصف القطر بالكيلومتر
     * @return ProductView|null
     */
    function find_nearest_product(int $productId, float $latitude, float $longitude, int $radius = 50): ?ProductView
    {
        return ProductView::getNearestAvailableProduct($productId, $latitude, $longitude, $radius);
    }
}

if (!function_exists('get_warehouses_in_radius')) {
    /**
     * الحصول على جميع المستودعات ضمن نطاق معين
     * إذا لم يكن للمستودعات مواقع، يتم إرجاع جميع المنتجات مجمعة حسب المستودع
     * Get all warehouses within radius
     * If warehouses don't have locations, return all products grouped by warehouse
     *
     * @param float|null $latitude خط العرض
     * @param float|null $longitude خط الطول
     * @param int $radius نصف القطر بالكيلومتر
     * @param array $filters فلاتر إضافية
     * @return \Illuminate\Support\Collection
     */
    function get_warehouses_in_radius(?float $latitude = null, ?float $longitude = null, int $radius = 10, array $filters = [])
    {
        // إذا لم يتم توفير الإحداثيات، يتم إرجاع جميع المنتجات مجمعة حسب المستودع
        // If coordinates not provided, return all products grouped by warehouse
        if ($latitude === null || $longitude === null) {
            return ProductView::getAllGroupedByWarehouse($filters['branch_id'] ?? null);
        }

        try {
            $warehouses = ProductView::getWarehousesInRadius($latitude, $longitude, $radius, $filters);
            
            // إذا لم يتم العثور على مستودعات بمواقع، يتم إرجاع جميع المنتجات
            // If no warehouses with locations found, return all products grouped
            if ($warehouses->isEmpty()) {
                return ProductView::getAllGroupedByWarehouse($filters['branch_id'] ?? null);
            }
            
            return $warehouses;
        } catch (\Exception $e) {
            // في حالة حدوث خطأ، يتم إرجاع جميع المنتجات
            // On error, return all products grouped by warehouse
            return ProductView::getAllGroupedByWarehouse($filters['branch_id'] ?? null);
        }
    }
}

if (!function_exists('get_branches_in_radius')) {
    /**
     * الحصول على جميع الفروع ضمن نطاق معين
     * إذا لم يكن للفروع مواقع، يتم إرجاع جميع المنتجات مجمعة حسب الفرع
     * Get all branches within radius
     * If branches don't have locations, return all products grouped by branch
     *
     * @param float|null $latitude خط العرض
     * @param float|null $longitude خط الطول
     * @param int $radius نصف القطر بالكيلومتر
     * @param array $filters فلاتر إضافية
     * @return \Illuminate\Support\Collection
     */
    function get_branches_in_radius(?float $latitude = null, ?float $longitude = null, int $radius = 10, array $filters = [])
    {
        // إذا لم يتم توفير الإحداثيات، يتم إرجاع جميع المنتجات مجمعة حسب الفرع
        // If coordinates not provided, return all products grouped by branch
        if ($latitude === null || $longitude === null) {
            return ProductView::getAllGroupedByBranch($filters['organization_id'] ?? null);
        }

        try {
            $branches = ProductView::getBranchesInRadius($latitude, $longitude, $radius, $filters);
            
            // إذا لم يتم العثور على فروع بمواقع، يتم إرجاع جميع المنتجات
            // If no branches with locations found, return all products grouped
            if ($branches->isEmpty()) {
                return ProductView::getAllGroupedByBranch($filters['organization_id'] ?? null);
            }
            
            return $branches;
        } catch (\Exception $e) {
            // في حالة حدوث خطأ، يتم إرجاع جميع المنتجات
            // On error, return all products grouped by branch
            return ProductView::getAllGroupedByBranch($filters['organization_id'] ?? null);
        }
    }
}

if (!function_exists('find_alternative_warehouses')) {
    /**
     * البحث عن مستودعات بديلة للمنتج غير المتوفر
     * Find alternative warehouses for out-of-stock product
     *
     * @param int $uniqueRowId معرف الصف الفريد
     * @param float $latitude خط العرض
     * @param float $longitude خط الطول
     * @param int $radius نصف القطر بالكيلومتر
     * @return array|null
     */
    function find_alternative_warehouses(int $uniqueRowId, float $latitude, float $longitude, int $radius = 50): ?array
    {
        return ProductView::findAlternativeWarehouses($uniqueRowId, $latitude, $longitude, $radius);
    }
}

if (!function_exists('get_product_availability_map')) {
    /**
     * الحصول على خريطة توفر المنتج في جميع المواقع
     * Get product availability map across all locations
     *
     * @param int $productId معرف المنتج
     * @param float $latitude خط العرض
     * @param float $longitude خط الطول
     * @return array
     */
    function get_product_availability_map(int $productId, float $latitude, float $longitude): array
    {
        return ProductView::getProductAvailabilityMap($productId, $latitude, $longitude);
    }
}

// ============================================
// ANALYSIS & COMPARISON HELPERS (دوال التحليل والمقارنة)
// ============================================

if (!function_exists('compare_products_by_sku')) {
    /**
     * مقارنة جميع متغيرات المنتج بنفس رمز SKU
     * Compare all product variants with same SKU
     *
     * @param string $sku
     * @return array
     */
    function compare_products_by_sku(string $sku): array
    {
        return ProductView::compareProductsBySku($sku);
    }
}

if (!function_exists('get_multi_location_product')) {
    /**
     * الحصول على تفاصيل المنتج في جميع المواقع
     * Get product details across all locations
     *
     * @param int $productId
     * @return array|null
     */
    function get_multi_location_product(int $productId): ?array
    {
        return ProductView::getMultiLocationProduct($productId);
    }
}

if (!function_exists('get_inventory_turnover')) {
    /**
     * الحصول على بيانات دوران المخزون
     * Get inventory turnover data
     *
     * @param int|null $branchId
     * @return \Illuminate\Support\Collection
     */
    function get_inventory_turnover(?int $branchId = null)
    {
        return ProductView::getInventoryTurnover($branchId);
    }
}

if (!function_exists('get_products_with_inventory_value')) {
    /**
     * الحصول على المنتجات مع قيمة المخزون الإجمالية
     * Get products with total inventory value
     *
     * @param int|null $branchId
     * @return array
     */
    function get_products_with_inventory_value(?int $branchId = null): array
    {
        return ProductView::getAllWithInventoryValue($branchId);
    }
}

if (!function_exists('get_discounted_products')) {
    /**
     * الحصول على جميع المنتجات المخفضة
     * Get all discounted products
     *
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    function get_discounted_products(array $filters = [])
    {
        return ProductView::getDiscountedProducts($filters);
    }
}

if (!function_exists('get_products_by_price_range')) {
    /**
     * الحصول على المنتجات ضمن نطاق سعر معين
     * Get products within price range
     *
     * @param float $minPrice الحد الأدنى للسعر
     * @param float $maxPrice الحد الأقصى للسعر
     * @param array $filters فلاتر إضافية
     * @return \Illuminate\Support\Collection
     */
    function get_products_by_price_range(float $minPrice, float $maxPrice, array $filters = [])
    {
        return ProductView::getByPriceRange($minPrice, $maxPrice, $filters);
    }
}

if (!function_exists('get_top_products_by_stock')) {
    /**
     * الحصول على أعلى المنتجات من حيث المخزون
     * Get top products by stock quantity
     *
     * @param int $limit
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    function get_top_products_by_stock(int $limit = 10, array $filters = [])
    {
        return ProductView::getTopByStock($limit, $filters);
    }
}

if (!function_exists('get_top_products_by_value')) {
    /**
     * الحصول على أعلى المنتجات من حيث القيمة
     * Get top products by inventory value
     *
     * @param int $limit
     * @param array $filters
     * @return \Illuminate\Support\Collection
     */
    function get_top_products_by_value(int $limit = 10, array $filters = [])
    {
        return ProductView::getTopByValue($limit, $filters);
    }
}

// ============================================
// UTILITY HELPERS (دوال مساعدة)
// ============================================

if (!function_exists('export_products')) {
    /**
     * تصدير المنتجات إلى مصفوفة
     * Export products to array
     *
     * @param array $filters
     * @param array $columns
     * @return array
     */
    function export_products(array $filters = [], array $columns = []): array
    {
        return ProductView::exportProducts($filters, $columns);
    }
}

if (!function_exists('check_product_availability')) {
    /**
     * التحقق من توفر المنتج
     * Check product availability
     *
     * @param int $uniqueRowId
     * @return bool
     */
    function check_product_availability(int $uniqueRowId): bool
    {
        $product = get_product_by_id($uniqueRowId);
        return $product ? $product->isAvailable() : false;
    }
}

if (!function_exists('calculate_product_discount')) {
    /**
     * حساب نسبة الخصم للمنتج
     * Calculate product discount percentage
     *
     * @param int $uniqueRowId
     * @return float
     */
    function calculate_product_discount(int $uniqueRowId): float
    {
        $product = get_product_by_id($uniqueRowId);
        return $product ? $product->getDiscountPercentage() : 0;
    }
}

if (!function_exists('get_product_final_price')) {
    /**
     * الحصول على السعر النهائي للمنتج (مع الخصم إن وجد)
     * Get product final price (with discount if available)
     *
     * @param int $uniqueRowId
     * @return float|null
     */
    function get_product_final_price(int $uniqueRowId): ?float
    {
        $product = get_product_by_id($uniqueRowId);
        return $product ? $product->getFinalPrice() : null;
    }
}

if (!function_exists('format_product_price')) {
    /**
     * تنسيق سعر المنتج
     * Format product price
     *
     * @param int $uniqueRowId
     * @param string $currency
     * @return string|null
     */
    function format_product_price(int $uniqueRowId, string $currency = '$'): ?string
    {
        $product = get_product_by_id($uniqueRowId);
        return $product ? $currency . $product->formatted_price : null;
    }
}

// ============================================
// USER-SPECIFIC HELPERS (دوال خاصة بالمستخدم)
// ============================================

if (!function_exists('get_user_branch_products')) {
    /**
     * الحصول على منتجات فرع المستخدم الحالي
     * Get current user's branch products
     *
     * @param int|null $userId
     * @return \Illuminate\Support\Collection|null
     */
    function get_user_branch_products(?int $userId = null)
    {
        $userOrg = get_user_organization($userId);
        
        if (!$userOrg || !$userOrg->branch_id) {
            return collect([]);
        }

        return get_products_by_branch($userOrg->branch_id);
    }
}

if (!function_exists('get_user_organization_products')) {
    /**
     * الحصول على منتجات منظمة المستخدم الحالي
     * Get current user's organization products
     *
     * @param int|null $userId
     * @return \Illuminate\Support\Collection|null
     */
    function get_user_organization_products(?int $userId = null)
    {
        $userOrg = get_user_organization($userId);
        
        if (!$userOrg || !$userOrg->organization_id) {
            return collect([]);
        }

        return get_all_products(['organization_id' => $userOrg->organization_id]);
    }
}

if (!function_exists('get_user_branch_stock_alerts')) {
    /**
     * الحصول على تنبيهات المخزون لفرع المستخدم
     * Get stock alerts for user's branch
     *
     * @param int|null $userId
     * @return array|null
     */
    function get_user_branch_stock_alerts(?int $userId = null): ?array
    {
        $userOrg = get_user_organization($userId);
        
        if (!$userOrg || !$userOrg->branch_id) {
            return null;
        }

        return get_stock_alerts($userOrg->branch_id);
    }
}

if (!function_exists('get_user_branch_summary')) {
    /**
     * الحصول على ملخص مخزون فرع المستخدم
     * Get user's branch stock summary
     *
     * @param int|null $userId
     * @return array|null
     */
    function get_user_branch_summary(?int $userId = null): ?array
    {
        $userOrg = get_user_organization($userId);
        
        if (!$userOrg || !$userOrg->branch_id) {
            return null;
        }

        return get_stock_summary($userOrg->branch_id);
    }
}



// Categories of Helpers:
// 1. Basic Product Queries (استعلامات المنتجات الأساسية)

// get_product_by_id() - Get single product
// get_product_full_details() - Full details with relationships
// get_all_products() - All products with filters
// get_products_by_branch/warehouse/category/brand/sku()

// 2. Stock Status (حالة المخزون)

// get_low_stock_products()
// get_out_of_stock_products()
// get_in_stock_products()
// get_featured_products()

// 3. Search & Stats (البحث والإحصائيات)

// search_products() - Advanced search
// get_stock_summary()
// get_stock_alerts()
// get_products_requiring_attention()
// get_category_stats(), get_brand_stats(), etc.

// 4. Location-Based (المعتمدة على الموقع)

// get_products_near_location()
// get_branches_near_location()
// find_nearest_product()
// get_warehouses_in_radius()
// get_branches_in_radius()
// find_alternative_warehouses()
// get_product_availability_map()

// 5. Analysis & Comparison (التحليل والمقارنة)

// compare_products_by_sku()
// get_multi_location_product()
// get_inventory_turnover()
// get_products_with_inventory_value()
// get_discounted_products()
// get_products_by_price_range()
// get_top_products_by_stock/value()

// 6. Utility Helpers (دوال مساعدة)

// export_products()
// check_product_availability()
// calculate_product_discount()
// get_product_final_price()
// format_product_price()

// 7. User-Specific (خاصة بالمستخدم)

// get_user_branch_products()
// get_user_organization_products()
// get_user_branch_stock_alerts()
// get_user_branch_summary()





// // With location - shows nearby products
// $products = get_products_near_location(30.0444, 31.2357, radius: 10);

// // Without location - shows all products
// $products = get_products_near_location(null, null);
// $products = get_products_near_location(); // Same

// // No location data in DB - automatically returns all
// $products = get_products_near_location(30.0444, 31.2357);
// // If DB has no lat/long, returns all products

// // With filters still work
// $products = get_products_near_location(
//     latitude: null, 
//     longitude: null,
//     filters: ['category_id' => 5, 'stock_status' => 'IN_STOCK']
// );