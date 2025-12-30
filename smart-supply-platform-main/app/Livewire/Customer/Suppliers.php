<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\Organization;
use App\Models\Offer;
use App\Models\JobOffer;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class Suppliers extends Component
{
    public $featuredVendors = [];
    public $user;

    // Cache durations in seconds
    const CACHE_SHORT = 300;       // 5 minutes - Semi-frequent data
    const CACHE_MEDIUM = 1800;     // 30 minutes - Moderate changes
    const CACHE_LONG = 3600;       // 1 hour - Rarely changing data
    const CACHE_VERY_LONG = 7200;  // 2 hours - Very static data

    public function mount()
    {
        $this->user = Auth::user();
        $this->loadFeaturedVendors();
    }

    /**
     * Refresh all vendors data by clearing cache
     */
    public function refreshVendors()
    {
        $this->clearVendorsCache();
        $this->loadFeaturedVendors();
        $this->dispatch('vendors-refreshed');
    }

    /**
     * Clear all vendor-related caches
     */
    private function clearVendorsCache()
    {
        // Clear main vendors cache
        Cache::forget('all_featured_vendors');
        
        // Clear individual vendor caches
        $vendorIds = Organization::where('status', 'approved')->pluck('id');
        
        foreach ($vendorIds as $vendorId) {
            Cache::forget("vendor_rating_{$vendorId}");
            Cache::forget("vendor_reviews_{$vendorId}");
            Cache::forget("vendor_tags_{$vendorId}");
            Cache::forget("avg_delivery_{$vendorId}");
            Cache::forget("competitive_prices_{$vendorId}");
        }
        
        // Clear market average
        Cache::forget('market_avg_price');
    }

    /**
     * Load all featured vendors with caching
     */
    public function loadFeaturedVendors()
    {
        // Cache all vendors for 30 minutes
        $this->featuredVendors = Cache::remember(
            'all_featured_vendors_1',
            self::CACHE_MEDIUM,
            function () {
                return Organization::where('status', 'approved')
                    ->withCount('products')
                    ->get()
                    ->map(function ($org) {
                        $orgName = $org->name;
                        $displayName = is_array($orgName) 
                            ? ($orgName[app()->getLocale()] ?? $orgName['ar'] ?? $orgName['en']) 
                            : (is_string($orgName) && $this->isJson($orgName) 
                                ? json_decode($orgName, true)[app()->getLocale()] ?? json_decode($orgName, true)['ar'] 
                                : $orgName);

                        $orgDescription = $org->description;
                        $displayDescription = is_array($orgDescription) 
                            ? ($orgDescription[app()->getLocale()] ?? $orgDescription['ar'] ?? $orgDescription['en']) 
                            : (is_string($orgDescription) && $this->isJson($orgDescription) 
                                ? json_decode($orgDescription, true)[app()->getLocale()] ?? json_decode($orgDescription, true)['ar'] 
                                : $orgDescription);

                        return [
                            'id' => $org->id,
                            'organization_number' => $org->organization_number,
                            'name' => $displayName,
                            'description' => $displayDescription,
                             'rating' => $this->calculateVendorRating($org->id),
                            'review_count' => $this->getVendorReviewCount($org->id),
                            'tags' => $this->getVendorTags($org),
                            'initials' => $this->getInitials($displayName),
                            'color' => $this->getVendorColor($org->id),
                            'products_count' => $org->products_count ?? 0,
                        ];
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Calculate vendor rating with caching
     */
    private function calculateVendorRating($organizationId)
    {
        return Cache::remember(
            "vendor_rating_{$organizationId}",
            self::CACHE_MEDIUM,
            function () use ($organizationId) {
                $avgRating = Order::where('supplier_id', $organizationId)
                    ->where('status', 'completed')
                    ->whereNotNull('rating')
                    ->avg('rating');
                
                return $avgRating ? round($avgRating, 1) : 4.5;
            }
        );
    }

    /**
     * Get vendor review count with caching
     */
    private function getVendorReviewCount($organizationId)
    {
        return Cache::remember(
            "vendor_reviews_{$organizationId}",
            self::CACHE_MEDIUM,
            function () use ($organizationId) {
                return Order::where('supplier_id', $organizationId)
                    ->where('status', 'completed')
                    ->whereNotNull('rating')
                    ->count();
            }
        );
    }

    /**
     * Get vendor tags with caching
     */
    private function getVendorTags($organization)
    {
        return Cache::remember(
            "vendor_tags_{$organization->id}",
            self::CACHE_LONG,
            function () use ($organization) {
                $tags = [];
                
                $avgDeliveryTime = $this->getAverageDeliveryTime($organization->id);
                if ($avgDeliveryTime && $avgDeliveryTime <= 2) {
                    $tags[] = translate_inc('fast_delivery');
                }
                
                if ($organization->status === 'approved') {
                    $tags[] = translate_inc('trusted');
                }
                
                if (isset($organization->products_count) && $organization->products_count > 50) {
                    $tags[] = translate_inc('variety');
                }
                
                if ($this->hasCompetitivePrices($organization->id)) {
                    $tags[] = translate_inc('competitive_prices');
                }
                
                $rating = $this->calculateVendorRating($organization->id);
                if ($rating >= 4.8) {
                    $tags[] = translate_inc('top_rated');
                }
                
                return array_slice($tags, 0, 2);
            }
        );
    }

    /**
     * Calculate average delivery time with caching
     */
    private function getAverageDeliveryTime($organizationId)
    {
        return Cache::remember(
            "avg_delivery_{$organizationId}",
            self::CACHE_VERY_LONG,
            function () use ($organizationId) {
                $orders = Order::where('supplier_id', $organizationId)
                    ->where('status', 'completed')
                    ->whereNotNull('delivered_at')
                    ->select('created_at', 'delivered_at')
                    ->get();
                
                if ($orders->isEmpty()) {
                    return null;
                }
                
                $totalDays = 0;
                foreach ($orders as $order) {
                    $totalDays += $order->created_at->diffInDays($order->delivered_at);
                }
                
                return $totalDays / $orders->count();
            }
        );
    }

    /**
     * Check if vendor has competitive prices with caching
     */
    private function hasCompetitivePrices($organizationId)
    {
        return Cache::remember(
            "competitive_prices_{$organizationId}",
            self::CACHE_VERY_LONG,
            function () use ($organizationId) {
                $vendorAvgPrice = Product::where('organization_id', $organizationId)
                    ->where('status', 'active')
                    ->avg('price');
                
                // Cache market average separately as it's used by all vendors
                $marketAvgPrice = Cache::remember(
                    'market_avg_price',
                    self::CACHE_VERY_LONG,
                    function () {
                        return Product::where('status', 'active')->avg('price');
                    }
                );
                
                return $vendorAvgPrice && $marketAvgPrice && ($vendorAvgPrice <= $marketAvgPrice * 0.9);
            }
        );
    }

    /**
     * Get initials from vendor name
     */
    private function getInitials($name)
    {
        if (empty($name)) {
            return 'شت';
        }
        
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1);
        }
        
        return mb_substr($name, 0, 2);
    }

    /**
     * Get color for vendor avatar
     */
    private function getVendorColor($organizationId)
    {
        $colors = ['blue', 'green', 'orange', 'pink', 'purple', 'red', 'indigo', 'emerald'];
        return $colors[$organizationId % count($colors)];
    }

    /**
     * Check if string is valid JSON
     */
    private function isJson($string)
    {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * Clear cache for a specific vendor
     */
    public function clearVendorCache($vendorId)
    {
        Cache::forget("vendor_rating_{$vendorId}");
        Cache::forget("vendor_reviews_{$vendorId}");
        Cache::forget("vendor_tags_{$vendorId}");
        Cache::forget("avg_delivery_{$vendorId}");
        Cache::forget("competitive_prices_{$vendorId}");
        Cache::forget('all_featured_vendors');
        
        $this->loadFeaturedVendors();
    }

    /**
     * Get cached statistics summary for all vendors
     */
    public function getVendorsStatistics()
    {
        return Cache::remember(
            'vendors_statistics',
            self::CACHE_MEDIUM,
            function () {
                $vendors = Organization::where('status', 'approved')->get();
                
                $totalVendors = $vendors->count();
                $totalProducts = $vendors->sum('products_count');
                $avgRating = $vendors->map(function ($vendor) {
                    return $this->calculateVendorRating($vendor->id);
                })->avg();
                
                $topRatedCount = $vendors->filter(function ($vendor) {
                    return $this->calculateVendorRating($vendor->id) >= 4.8;
                })->count();

                return [
                    'total_vendors' => $totalVendors,
                    'total_products' => $totalProducts,
                    'average_rating' => round($avgRating, 1),
                    'top_rated_count' => $topRatedCount,
                    'verified_count' => $totalVendors, // All approved vendors are verified
                ];
            }
        );
    }

    /**
     * Search vendors with caching
     */
    public function searchVendors($searchTerm)
    {
        if (empty($searchTerm)) {
            return $this->featuredVendors;
        }

        $cacheKey = 'vendor_search_' . md5($searchTerm);
        
        return Cache::remember(
            $cacheKey,
            self::CACHE_SHORT,
            function () use ($searchTerm) {
                return collect($this->featuredVendors)
                    ->filter(function ($vendor) use ($searchTerm) {
                        return stripos($vendor['name'], $searchTerm) !== false
                            || stripos($vendor['description'], $searchTerm) !== false;
                    })
                    ->values()
                    ->toArray();
            }
        );
    }

    /**
     * Filter vendors by rating with caching
     */
    public function filterByRating($minRating)
    {
        $cacheKey = "vendors_filtered_rating_{$minRating}";
        
        return Cache::remember(
            $cacheKey,
            self::CACHE_SHORT,
            function () use ($minRating) {
                return collect($this->featuredVendors)
                    ->filter(function ($vendor) use ($minRating) {
                        return $vendor['rating'] >= $minRating;
                    })
                    ->values()
                    ->toArray();
            }
        );
    }

    /**
     * Sort vendors by various criteria with caching
     */
    public function sortVendors($sortBy = 'rating')
    {
        $cacheKey = "vendors_sorted_{$sortBy}";
        
        return Cache::remember(
            $cacheKey,
            self::CACHE_SHORT,
            function () use ($sortBy) {
                $vendors = collect($this->featuredVendors);
                
                return match($sortBy) {
                    'rating' => $vendors->sortByDesc('rating')->values()->toArray(),
                    'reviews' => $vendors->sortByDesc('review_count')->values()->toArray(),
                    'products' => $vendors->sortByDesc('products_count')->values()->toArray(),
                    'name' => $vendors->sortBy('name')->values()->toArray(),
                    default => $vendors->toArray(),
                };
            }
        );
    }

    public function render()
    {
        // dd($this->featuredVendors);
        return view('livewire.customer.suppliers', [
            'featuredVendors' => $this->featuredVendors,
        ])->layout('components.layouts.customer');
    }
}