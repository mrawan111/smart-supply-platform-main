<?php

use App\Models\CartWishlist;
use Illuminate\Support\Facades\Cache;

// ============================================
// CART & WISHLIST HELPER FUNCTIONS
// ============================================

if (!function_exists('add_to_cart')) {
    /**
     * إضافة منتج إلى السلة
     * Add a product to the cart
     *
     * @param int $clientId
     * @param int $productId
     * @param int $quantity
     * @param float|null $price
     * @param int|null $stockId
     * @param array|null $meta
     * @return CartWishlist
     */
    function add_to_cart(
        int $clientId,
        int $productId,
        int $quantity = 1,
        ?float $price = null,
        ?int $stockId = null,
        ?array $meta = null
    ): CartWishlist {
        return CartWishlist::updateOrCreate(
            [
                'user_id' => $clientId,
                'product_id' => $productId,
                'type' => 'cart',
            ],
            [
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $price ? $price * $quantity : null,
                'stock_id' => $stockId,
                'meta' => $meta,
            ]
        );
    }
}

if (!function_exists('add_to_wishlist')) {
    /**
     * إضافة منتج إلى قائمة الأمنيات
     * Add a product to the wishlist
     *
     * @param int $clientId
     * @param int $stockId
     * @param int $productId
     * @return CartWishlist
     */
    function add_to_wishlist(int $clientId, int $stockId, int $productId): CartWishlist
    {
        // Clear cache when adding to wishlist
        Cache::forget("user_wishlist_{$clientId}");
        Cache::forget("wishlist_check_{$clientId}_{$productId}");
        
        return CartWishlist::firstOrCreate([
            'user_id' => $clientId,
            'product_id' => $productId,
            'stock_id' => $stockId,
            'type' => 'wishlist',
        ]);
    }
}

if (!function_exists('remove_from_cart')) {
    /**
     * حذف منتج من السلة
     * Remove a product from the cart
     *
     * @param int $clientId
     * @param int $productId
     * @return bool
     */
    function remove_from_cart(int $clientId, int $productId): bool
    {
        return (bool) CartWishlist::where([
            'user_id' => $clientId,
            'product_id' => $productId,
            'type' => 'cart',
        ])->delete();
    }
}

if (!function_exists('remove_from_wishlist')) {
    /**
     * حذف منتج من قائمة الأمنيات
     * Remove a product from the wishlist
     *
     * @param int $clientId
     * @param int $productId
     * @return bool
     */
    function remove_from_wishlist(int $clientId, int $productId): bool
    {
        // Clear cache when removing from wishlist
        Cache::forget("user_wishlist_{$clientId}");
        Cache::forget("wishlist_check_{$clientId}_{$productId}");
        
        return (bool) CartWishlist::where([
            'user_id' => $clientId,
            'product_id' => $productId,
            'type' => 'wishlist',
        ])->delete();
    }
}

if (!function_exists('get_user_cart')) {
    /**
     * الحصول على جميع عناصر السلة الخاصة بالمستخدم
     * Get all cart items for a user
     *
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function get_user_cart(int $clientId)
    {
        return CartWishlist::where('user_id', $clientId)
            ->where('type', 'cart')
            ->with('product')
            ->get();
    }
}

if (!function_exists('get_user_wishlist')) {
    /**
     * الحصول على جميع عناصر قائمة الأمنيات الخاصة بالمستخدم
     * Get all wishlist items for a user
     *
     * @param int $clientId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function get_user_wishlist(int $clientId)
    {
        return Cache::remember(
            "user_wishlist_{$clientId}",
            300, // 5 minutes cache
            function () use ($clientId) {
                return CartWishlist::where('user_id', $clientId)
                    ->where('type', 'wishlist')
                    ->with('product')
                    ->get();
            }
        );
    }
}

if (!function_exists('check_in_wishlist')) {
    /**
     * التحقق من وجود منتج في قائمة الأمنيات
     * Check if a product exists in the user's wishlist
     *
     * @param int $clientId
     * @param int $productId
     * @return bool
     */
    function check_in_wishlist(int $clientId, int $productId): bool
    {
        return Cache::remember(
            "wishlist_check_{$clientId}_{$productId}",
            300, // 5 minutes cache
            function () use ($clientId, $productId) {
                return CartWishlist::where([
                    'user_id' => $clientId,
                    'product_id' => $productId,
                    'type' => 'wishlist',
                ])->exists();
            }
        );
    }
}

if (!function_exists('get_wishlist_count')) {
    /**
     * الحصول على عدد عناصر قائمة الأمنيات
     * Get the count of wishlist items for a user
     *
     * @param int $clientId
     * @return int
     */
    function get_wishlist_count(int $clientId): int
    {
        return Cache::remember(
            "wishlist_count_{$clientId}",
            300, // 5 minutes cache
            function () use ($clientId) {
                return CartWishlist::where('user_id', $clientId)
                    ->where('type', 'wishlist')
                    ->count();
            }
        );
    }
}

if (!function_exists('get_cart_count')) {
    /**
     * الحصول على عدد عناصر السلة
     * Get the count of cart items for a user
     *
     * @param int $clientId
     * @return int
     */
    function get_cart_count(int $clientId): int
    {
        return Cache::remember(
            "cart_count_{$clientId}",
            60, // 1 minute cache
            function () use ($clientId) {
                return CartWishlist::where('user_id', $clientId)
                    ->where('type', 'cart')
                    ->count();
            }
        );
    }
}

if (!function_exists('clear_user_cart')) {
    /**
     * مسح جميع عناصر السلة للمستخدم
     * Clear all cart items for a user
     *
     * @param int $clientId
     * @return bool
     */
    function clear_user_cart(int $clientId): bool
    {
        Cache::forget("cart_count_{$clientId}");
        
        return (bool) CartWishlist::where('user_id', $clientId)
            ->where('type', 'cart')
            ->delete();
    }
}

if (!function_exists('clear_user_wishlist')) {
    /**
     * مسح جميع عناصر قائمة الأمنيات للمستخدم
     * Clear all wishlist items for a user
     *
     * @param int $clientId
     * @return bool
     */
    function clear_user_wishlist(int $clientId): bool
    {
        Cache::forget("user_wishlist_{$clientId}");
        Cache::forget("wishlist_count_{$clientId}");
        
        // Clear all individual product checks
        $products = CartWishlist::where('user_id', $clientId)
            ->where('type', 'wishlist')
            ->pluck('product_id');
        
        foreach ($products as $productId) {
            Cache::forget("wishlist_check_{$clientId}_{$productId}");
        }
        
        return (bool) CartWishlist::where('user_id', $clientId)
            ->where('type', 'wishlist')
            ->delete();
    }
}

if (!function_exists('move_to_cart_from_wishlist')) {
    /**
     * نقل منتج من قائمة الأمنيات إلى السلة
     * Move a product from wishlist to cart
     *
     * @param int $clientId
     * @param int $productId
     * @param int $quantity
     * @param float $price
     * @param int|null $stockId
     * @param array|null $meta
     * @return CartWishlist|null
     */
    function move_to_cart_from_wishlist(
        int $clientId,
        int $productId,
        int $quantity = 1,
        float $price = 0,
        ?int $stockId = null,
        ?array $meta = null
    ): ?CartWishlist {
        // Remove from wishlist
        if (remove_from_wishlist($clientId, $productId)) {
            // Add to cart
            return add_to_cart($clientId, $productId, $quantity, $price, $stockId, $meta);
        }
        
        return null;
    }
}