<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\{ProductView, Category, Brand};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;

class Products extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCategories = [];
    public $selectedBrands = [];
    public $minPrice = null;
    public $maxPrice = null;
    public $stockStatus = null;
    public $sortBy = 'product_name';
    public $sortDirection = 'asc';
    public $showFeaturedOnly = false;
    public $showDiscountedOnly = false;
    
    public $latitude = null;
    public $longitude = null;
    public $radius = 50;
    public $useLocation = false;
    
    public $perPage = 12;
    public $viewMode = 'grid';
    
    public $user;
    public $userBranchId = null;
    public $userOrganizationId = null;

    public $categories = [];
    public $brands = [];
    public $stockStatuses = [
        'IN_STOCK' => 'متوفر',
        'LOW_STOCK' => 'مخزون منخفض',
        'OUT_OF_STOCK' => 'غير متوفر'
    ];
    
    public $sortOptions = [
        'product_name' => 'الاسم',
        'product_price' => 'السعر',
        'stock_quantity' => 'الكمية',
        'product_created_at' => 'الأحدث'
    ];

    // Cache durations
    const CACHE_SEARCH = 60;        // 1 minute - Search results
    const CACHE_PRODUCTS = 120;     // 2 minutes - Product lists
    const CACHE_FILTERS = 300;      // 5 minutes - Filter options
    const CACHE_STATS = 600;        // 10 minutes - Statistics
    const CACHE_STATIC = 1800;      // 30 minutes - Rarely changing

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategories' => ['except' => []],
        'selectedBrands' => ['except' => []],
        'minPrice' => ['except' => null],
        'maxPrice' => ['except' => null],
        'stockStatus' => ['except' => null],
        'sortBy' => ['except' => 'product_name'],
        'sortDirection' => ['except' => 'asc'],
        'showFeaturedOnly' => ['except' => false],
        'showDiscountedOnly' => ['except' => false],
        'perPage' => ['except' => 12],
    ];

    protected $listeners = ['cartUpdated' => '$refresh', 'wishlistUpdated' => '$refresh'];

    public function mount()
    {
        $this->user = Auth::user();
        
        if ($this->user) {
            $userOrg = get_user_organization($this->user->id);
            if ($userOrg) {
                $this->userBranchId = $userOrg->branch_id;
                $this->userOrganizationId = $userOrg->organization_id;
            }
        }
        
        $this->loadCategories();
        $this->loadBrands();
        $this->requestUserLocation();
    }

    /**
     * Generate cache key based on current filters
     */
    private function getCacheKey($suffix = '')
    {
        $filterHash = md5(serialize([
            'branch' => $this->userBranchId,
            'search' => $this->search,
            'cats' => $this->selectedCategories,
            'brands' => $this->selectedBrands,
            'price' => [$this->minPrice, $this->maxPrice],
            'stock' => $this->stockStatus,
            'sort' => [$this->sortBy, $this->sortDirection],
            'featured' => $this->showFeaturedOnly,
            'discount' => $this->showDiscountedOnly,
            'location' => $this->useLocation ? [$this->latitude, $this->longitude, $this->radius] : null,
            'page' => request()->get('page', 1),
            'perPage' => $this->perPage,
        ]));
        
        return $suffix ? "products_{$filterHash}_{$suffix}" : "products_{$filterHash}";
    }

    /**
     * Clear all product caches
     */
    public function clearAllCaches()
    {
        Cache::tags(['products', 'filters', 'stats'])->flush();
        
        // Clear specific caches
        Cache::forget("categories_list_{$this->userBranchId}");
        Cache::forget("brands_list_{$this->userBranchId}");
        Cache::forget("active_categories_{$this->userBranchId}");
        Cache::forget("active_brands_{$this->userBranchId}");
        Cache::forget("filter_stats_{$this->userBranchId}");
    }

    /**
     * Refresh products - public method
     */
    public function refreshProducts()
    {
        $this->clearAllCaches();
        $this->resetPage();
        $this->dispatch('products-refreshed');
    }

    /**
     * Add to Cart with optimized product lookup
     */
    public function addToCart($stockId, $productId, $quantity = 1)
    {
        if (!Auth::check()) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        try {
            // Cache product lookup for 1 minute
            $product = Cache::remember(
                "product_stock_{$stockId}",
                60,
                fn() => ProductView::where('unique_row_id', $stockId)->first()
            );
            
            if (!$product) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_not_found')
                ]);
                return;
            }

            if ($product->stock_status === 'OUT_OF_STOCK') {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_out_of_stock')
                ]);
                return;
            }

            add_to_cart(
                clientId: Auth::id(),
                productId: $productId,
                quantity: $quantity,
                price: $product->product_price,
                stockId: $stockId ?? null,
                meta: [
                    'product_name' => $product->product_name,
                    'product_image' => $product->product_image,
                    'category_name' => $product->category_name,
                    'brand_name' => $product->brand_name,
                ]
            );

            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('product_added_to_cart')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_adding_to_cart')
            ]);
            \Log::error('Add to cart error: ' . $e->getMessage());
        }
    }

    /**
     * Add to Wishlist with optimized lookup
     */
    public function addToWishlist($stockId, $productId)
    {
        if (!Auth::check()) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        try {
            $product = Cache::remember(
                "product_stock_{$stockId}",
                60,
                fn() => ProductView::where('unique_row_id', $stockId)->first()
            );
            
            if (!$product) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_not_found')
                ]);
                return;
            }

            add_to_wishlist(
                clientId: Auth::id(),
                stockId: $stockId,
                productId: $productId
            );

            $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
            
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('product_added_to_wishlist')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_adding_to_wishlist')
            ]);
            \Log::error('Add to wishlist error: ' . $e->getMessage());
        }
    }

    /**
     * Remove from Wishlist
     */
    public function removeFromWishlist($productId)
    {
        if (!Auth::check()) {
            return;
        }

        try {
            $product = ProductView::where('unique_row_id', $productId)->first();
            
            if ($product) {
                remove_from_wishlist(Auth::id(), $product->product_id);
                $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
                
                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => translate_inc('product_removed_from_wishlist')
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_removing_from_wishlist')
            ]);
        }
    }

    /**
     * Load Categories with caching
     */
    public function loadCategories()
    {
        $this->categories = Cache::remember(
            "categories_list_{$this->userBranchId}",
            self::CACHE_FILTERS,
            fn() => Category::select('id', 'name')
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->get()
        );
    }

    /**
     * Load Brands with caching
     */
    public function loadBrands()
    {
        $this->brands = Cache::remember(
            "brands_list_{$this->userBranchId}",
            self::CACHE_FILTERS,
            fn() => Brand::select('id', 'name')
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->get()
        );
    }

    public function requestUserLocation()
    {
        $this->dispatch('requestUserLocation');
    }

    public function updateUserLocation($latitude, $longitude)
    {
        // dd($latitude . '  -  '. $longitude);
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->useLocation = true;
        $this->resetPage();
    }

    public function toggleLocation()
    {
        $this->useLocation = !$this->useLocation;
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategories()
    {
        $this->resetPage();
    }

    public function updatedSelectedBrands()
    {
        $this->resetPage();
    }

    public function updatedMinPrice()
    {
        $this->resetPage();
    }

    public function updatedMaxPrice()
    {
        $this->resetPage();
    }

    public function updatedStockStatus()
    {
        $this->resetPage();
    }

    public function updatedShowFeaturedOnly()
    {
        $this->resetPage();
    }

    public function updatedShowDiscountedOnly()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function setViewMode($mode)
    {
        $this->viewMode = $mode;
    }

    public function resetFilters()
    {
        $this->reset([
            'search',
            'selectedCategories',
            'selectedBrands',
            'minPrice',
            'maxPrice',
            'stockStatus',
            'showFeaturedOnly',
            'showDiscountedOnly',
            'sortBy',
            'sortDirection'
        ]);
        $this->resetPage();
    }

    public function resetPriceFilter()
    {
        $this->minPrice = null;
        $this->maxPrice = null;
        $this->resetPage();
    }

    protected function buildFilters()
    {
        $filters = [];

        if ($this->userBranchId) {
            $filters['branch_id'] = $this->userBranchId;
        }

        if (!empty($this->selectedCategories)) {
            $filters['category_ids'] = $this->selectedCategories;
        }

        if (!empty($this->selectedBrands)) {
            $filters['brand_ids'] = $this->selectedBrands;
        }

        if ($this->stockStatus) {
            $filters['stock_status'] = $this->stockStatus;
        }

        if ($this->showFeaturedOnly) {
            $filters['is_feature'] = true;
        }

        if ($this->showDiscountedOnly) {
            $filters['has_discount'] = true;
        }

        return $filters;
    }

    protected function buildSearchParams()
    {
        $params = $this->buildFilters();

        if (!empty($this->search)) {
            $params['search'] = $this->search;
        }

        if ($this->minPrice !== null) {
            $params['min_price'] = $this->minPrice;
        }
        if ($this->maxPrice !== null) {
            $params['max_price'] = $this->maxPrice;
        }

        $params['sort_by'] = $this->sortBy;
        $params['sort_direction'] = $this->sortDirection;
        $params['paginate'] = true;
        $params['per_page'] = $this->perPage;

        return $params;
    }

    protected function applyFiltersToCollection($collection)
    {
        if (!empty($this->search)) {
            $search = strtolower($this->search);
            $collection = $collection->filter(function ($product) use ($search) {
                return str_contains(strtolower($product->product_name), $search) ||
                       str_contains(strtolower($product->product_description ?? ''), $search) ||
                       str_contains(strtolower($product->sku ?? ''), $search);
            });
        }

        if (!empty($this->selectedCategories)) {
            $collection = $collection->whereIn('category_id', $this->selectedCategories);
        }

        if (!empty($this->selectedBrands)) {
            $collection = $collection->whereIn('brand_id', $this->selectedBrands);
        }

        if ($this->stockStatus) {
            $collection = $collection->where('stock_status', $this->stockStatus);
        }

        if ($this->minPrice !== null) {
            $collection = $collection->filter(function ($product) {
                return $product->product_price >= $this->minPrice;
            });
        }
        if ($this->maxPrice !== null) {
            $collection = $collection->filter(function ($product) {
                return $product->product_price <= $this->maxPrice;
            });
        }

        if ($this->showFeaturedOnly) {
            $collection = $collection->where('is_feature', true);
        }

        if ($this->showDiscountedOnly) {
            $collection = $collection->filter(function ($product) {
                return isset($product->discount) && $product->discount > 0;
            });
        }

        $collection = $collection->sortBy($this->sortBy, SORT_REGULAR, $this->sortDirection === 'desc');

        return $collection;
    }

    protected function paginateCollection($collection, $perPage, $page = null)
    {
        $page = $page ?: request()->get('page', 1);
        $items = $collection instanceof \Illuminate\Support\Collection ? $collection : collect($collection);
        
        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * Get Products with smart caching
     */
    public function getProductsProperty()
    {
        $cacheKey = $this->getCacheKey('results');
        $cacheDuration = !empty($this->search) ? self::CACHE_SEARCH : self::CACHE_PRODUCTS;

        return Cache::remember($cacheKey, $cacheDuration, function () {
            if ($this->useLocation && $this->latitude && $this->longitude) {
                $nearbyProducts = get_products_near_location(
                    $this->latitude,
                    $this->longitude,
                    $this->radius,
                    $this->buildFilters()
                );

                $filteredProducts = $this->applyFiltersToCollection($nearbyProducts);

                $filteredProducts = $filteredProducts->map(function ($product) {
                    return $this->addDiscountCalculations($product);
                });

                return $this->paginateCollection($filteredProducts, $this->perPage);
            }

            $products = search_products($this->buildSearchParams());
            
            if ($products instanceof \Illuminate\Pagination\LengthAwarePaginator) {
                $products->getCollection()->transform(function ($product) {
                    return $this->addDiscountCalculations($product);
                });
            } else {
                $products = $products->map(function ($product) {
                    return $this->addDiscountCalculations($product);
                });
            }
            
            return $products;
        });
    }

    protected function addDiscountCalculations($product)
    {
        if (isset($product->discount) && $product->discount > 0) {
            $product->has_discount = true;
            $product->product_price_before_discount = $product->product_price / (1 - ($product->discount / 100));
            $product->discount_percentage = $product->discount;
            $product->discount_amount = $product->product_price_before_discount - $product->product_price;
        } else {
            $product->has_discount = false;
            $product->product_price_before_discount = null;
            $product->discount_percentage = 0;
            $product->discount_amount = 0;
        }

        return $product;
    }

    /**
     * Get Filter Statistics with caching
     */
    public function getFilterStatsProperty()
    {
        return Cache::remember(
            "filter_stats_{$this->userBranchId}",
            self::CACHE_STATS,
            function () {
                $baseQuery = ProductView::query();
                if ($this->userBranchId) {
                    $baseQuery->where('branch_id', $this->userBranchId);
                }
                
                return [
                    'total' => (clone $baseQuery)->count(),
                    'in_stock' => (clone $baseQuery)->where('stock_status', 'IN_STOCK')->count(),
                    'low_stock' => (clone $baseQuery)->where('stock_status', 'LOW_STOCK')->count(),
                    'featured' => (clone $baseQuery)->where('is_feature', true)->count(),
                    'discounted' => (clone $baseQuery)->where('discount', '>', 0)->count(),
                ];
            }
        );
    }

    /**
     * Get Active Categories with caching
     */
    public function getActiveCategoriesProperty()
    {
        return Cache::remember(
            "active_categories_{$this->userBranchId}",
            self::CACHE_FILTERS,
            function () {
                if (function_exists('get_category_stats')) {
                    return get_category_stats($this->userBranchId);
                }
                
                return Category::select('categories.id', 'categories.name')
                    ->join('products', 'products.category_id', '=', 'categories.id')
                    ->when($this->userBranchId, function($query) {
                        $query->where('products.branch_id', $this->userBranchId);
                    })
                    ->whereNull('categories.deleted_at')
                    ->whereNull('products.deleted_at')
                    ->groupBy('categories.id', 'categories.name')
                    ->selectRaw('COUNT(DISTINCT products.id) as products_count')
                    ->get();
            }
        );
    }

    /**
     * Get Active Brands with caching
     */
    public function getActiveBrandsProperty()
    {
        return Cache::remember(
            "active_brands_{$this->userBranchId}",
            self::CACHE_FILTERS,
            function () {
                if (function_exists('get_brand_stats')) {
                    return get_brand_stats($this->userBranchId);
                }
                
                return Brand::select('brands.id', 'brands.name')
                    ->join('products', 'products.brand_id', '=', 'brands.id')
                    ->when($this->userBranchId, function($query) {
                        $query->where('products.branch_id', $this->userBranchId);
                    })
                    ->whereNull('brands.deleted_at')
                    ->whereNull('products.deleted_at')
                    ->groupBy('brands.id', 'brands.name')
                    ->selectRaw('COUNT(DISTINCT products.id) as products_count')
                    ->get();
            }
        );
    }

    public function render()
    {
        return view('livewire.customer.products', [
            'products' => $this->products,
            'filterStats' => $this->filterStats,
            'activeCategories' => $this->activeCategories,
            'activeBrands' => $this->activeBrands,
        ])->layout('components.layouts.customer');
    }
}