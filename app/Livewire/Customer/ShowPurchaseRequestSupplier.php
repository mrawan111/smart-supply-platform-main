<?php

namespace App\Livewire\Customer;

use App\Models\AdvOrder;
use App\Models\Organization;
use App\Models\OrganizationBranche;
use App\Models\ProductInfo as PrInfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class ShowPurchaseRequestSupplier extends Component
{
    // Organization & Branch
    public Organization $organization;
    public $organization_branches = [];
    
    // Search & Filters
    public string $searchTerm = '';
    public ?int $selectedBranchId = null;
    public string $selectedCategory = '';
    public string $selectedBrand = '';
    public string $priceRange = '';
    public string $sortBy = 'best_discount';
    public bool $inStockOnly = true;
    public bool $onSaleOnly = false;
    public bool $newArrivalsOnly = false;
    
    // Location-based Search
    public bool $useLocation = false;
    public ?float $userLatitude = null;
    public ?float $userLongitude = null;
    public int $maxDistance = 50;
    
    // Institutional Works Filter
    public bool $filterByInstitutionalWorks = false;
    public string $selectedInstitutionalWork = '';
    public $userInstitutionalWorks = [];
    
    // Day of Week Filter
    public ?int $selectedDayOfWeek = null;
    
    // Order Cart
    public array $selectedProducts = [];
    public array $offerPrices = [];
    public array $offerDiscounts = [];
    public array $offerQuantities = [];
    
    // Stats
    public int $totalBranches = 0;
    public int $totalProducts = 0;
    public int $inStockProducts = 0;
    
    // Products Collection
    public $products = [];
    public int $productsCount = 0;

    // Constants
    private const EARTH_RADIUS_KM = 6371;
    private const MAX_PRODUCTS_LIMIT = 100;
    private const NEW_ARRIVALS_DAYS = 30;
    private const DAY_NAMES = [
        1 => 'Saturday',
        2 => 'Sunday',
        3 => 'Monday',
        4 => 'Tuesday',
        5 => 'Wednesday',
        6 => 'Thursday',
        7 => 'Friday'
    ];

    /**
     * Mount Component
     */
    public function mount($id): void
    {
        $this->loadOrganization($id);
        $this->loadOrganizationBranches();
        $this->totalBranches = $this->organization_branches->count();
        $this->loadUserInstitutionalWorks();
        $this->getUserLocation();
        $this->loadProducts();
        $this->calculateStats();
    }
    
    /**
     * Load Organization
     */
    private function loadOrganization(int $id): void
    {
        $this->organization = Organization::where(['id' => $id, 'status' => 'approved'])
            ->firstOrFail();
    }

    /**
     * Load Organization Branches
     */
    private function loadOrganizationBranches(): void
    {
        $this->organization_branches = Cache::remember(
            "org_branches_{$this->organization->id}",
            now()->addHours(1),
            fn() => OrganizationBranche::where([
                'organization_id' => $this->organization->id,
                'status' => 'active'
            ])->get()
        );
    }
    
    /**
     * Load User's Institutional Works
     */
    public function loadUserInstitutionalWorks(): void
    {
        $user = Auth::user();
        
        if (!$user) {
            $this->userInstitutionalWorks = collect([]);
            return;
        }

        try {
            $this->userInstitutionalWorks = $user->institutionalWorks()
                ->whereNull('employee_institutional_works.deleted_at')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Error loading institutional works', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            $this->userInstitutionalWorks = collect([]);
        }
    }

    /**
     * Get User's Current Location
     */
    public function getUserLocation(): void
    {
        $user = Auth::user();
        
        if ($user && $user->latitude && $user->longitude) {
            $this->userLatitude = $user->latitude;
            $this->userLongitude = $user->longitude;
        }
    }

    /**
     * Set User Location from Browser
     */
    #[On('locationReceived')]
    public function setUserLocation(float $latitude, float $longitude): void
    {
        $this->userLatitude = $latitude;
        $this->userLongitude = $longitude;
        $this->useLocation = true;
        $this->loadProducts();
    }
    
    /**
     * Calculate Distance between two coordinates (Haversine formula)
     */
    private function calculateDistance(?float $lat1, ?float $lon1, ?float $lat2, ?float $lon2): ?float
    {
        if (!$lat1 || !$lon1 || !$lat2 || !$lon2) {
            return null;
        }

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) + 
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * 
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = self::EARTH_RADIUS_KM * $c;
        
        return round($distance, 2);
    }

    /**
     * Apply Institutional Works Filter to Query
     */
    private function applyInstitutionalWorksFilter($query): void
    {
        if (!$this->filterByInstitutionalWorks || $this->userInstitutionalWorks->isEmpty()) {
            return;
        }

        $institutionalWorkIds = $this->userInstitutionalWorks->pluck('institutional_work_id')->toArray();

        $query->where(function($q) use ($institutionalWorkIds) {
            foreach ($institutionalWorkIds as $workId) {
                $q->orWhereRaw("FIND_IN_SET(?, institutional_work_ids)", [$workId]);
            }
            $q->orWhereNull('institutional_work_ids')
              ->orWhere('institutional_work_ids', '');
        });
    }

    /**
     * Apply Specific Institutional Work Filter to Query
     */
    private function applySpecificInstitutionalWorkFilter($query): void
    {
        if (!$this->selectedInstitutionalWork) {
            return;
        }

        $query->where(function($q) {
            $q->whereRaw("FIND_IN_SET(?, institutional_work_ids)", [$this->selectedInstitutionalWork])
              ->orWhereNull('institutional_work_ids')
              ->orWhere('institutional_work_ids', '');
        });
    }

    /**
     * Apply Day of Week Filter to Query
     */
    private function applyDayOfWeekFilter($query): void
    {
        if (!$this->selectedDayOfWeek) {
            return;
        }
 
        $dayName = $this->getDayName($this->selectedDayOfWeek);
        
        $query->where(function($q) use ($dayName) {
            $q->whereRaw("FIND_IN_SET(?, REPLACE(REPLACE(branch_coverage_days, ' | ', ','), ' ', ''))", [$dayName])
              ->orWhereNull('branch_coverage_days')
              ->orWhere('branch_coverage_days', '');
        });
    }

    /**
     * Get Day Name from Number
     */
    private function getDayName(int $dayNumber): string
    {
        return self::DAY_NAMES[$dayNumber] ?? '';
    }

    /**
     * Apply Price Range Filter
     */
    private function applyPriceRangeFilter($query): void
    {
        $ranges = [
            '0-100' => [0, 100],
            '100-500' => [100, 500],
            '500-1000' => [500, 1000],
            '1000-5000' => [1000, 5000],
        ];

        if (isset($ranges[$this->priceRange])) {
            $query->whereBetween('product_price', $ranges[$this->priceRange]);
        } elseif ($this->priceRange === '5000+') {
            $query->where('product_price', '>=', 5000);
        }
    }
    
    /**
     * Load Products based on filters
     */
    public function loadProducts(): void
    {
        try {
            $branchIds = $this->organization_branches->pluck('id')->toArray();
            
            if (empty($branchIds)) {
                $this->resetProducts();
                return;
            }
            
            $query = $this->buildProductQuery($branchIds);
            $results = $query->take(self::MAX_PRODUCTS_LIMIT)->get();
            
            $this->processProducts($results);
            
        } catch (\Exception $e) {
            \Log::error('Load products error', [
                'organization_id' => $this->organization->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->resetProducts();
            session()->flash('error', __('An error occurred while loading products.'));
        }
    }

    /**
     * Build Product Query
     */
    private function buildProductQuery(array $branchIds)
    {
        $query = PrInfo::whereIn('branch_id', $branchIds)
            ->where('product_status', 'active');
        
        // Apply all filters
        $this->applyStockFilter($query);
        $this->applyBranchFilter($query);
        $this->applySearchFilter($query);
        $this->applyCategoryFilter($query);
        $this->applyBrandFilter($query);
        
        if ($this->priceRange) {
            $this->applyPriceRangeFilter($query);
        }
        
        if ($this->onSaleOnly) {
            $this->applySaleFilter($query);
        }
        
        if ($this->newArrivalsOnly) {
            $this->applyNewArrivalsFilter($query);
        }
        
        $this->applyInstitutionalWorksFilter($query);
        $this->applySpecificInstitutionalWorkFilter($query);
        $this->applyDayOfWeekFilter($query);
        
        return $query->select($this->getSelectFields());
    }

    /**
     * Apply Stock Filter
     */
    private function applyStockFilter($query): void
    {
        if ($this->inStockOnly) {
            $query->where('stock_status', '!=', 'OUT_OF_STOCK')
                  ->where('stock_quantity', '>', 0);
        }
    }

    /**
     * Apply Branch Filter
     */
    private function applyBranchFilter($query): void
    {
        if ($this->selectedBranchId) {
            $query->where('branch_id', $this->selectedBranchId);
        }
    }

    /**
     * Apply Search Filter
     */
    private function applySearchFilter($query): void
    {
        if ($this->searchTerm) {
            $searchTerm = trim($this->searchTerm);
            $query->where(function($q) use ($searchTerm) {
                $q->where('parent_product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_sku', 'LIKE', "%{$searchTerm}%");
            });
        }
    }

    /**
     * Apply Category Filter
     */
    private function applyCategoryFilter($query): void
    {
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }
    }

    /**
     * Apply Brand Filter
     */
    private function applyBrandFilter($query): void
    {
        if ($this->selectedBrand) {
            $query->where('brand_id', $this->selectedBrand);
        }
    }

    /**
     * Apply Sale Filter
     */
    private function applySaleFilter($query): void
    {
        $query->where('has_discount', 1)
              ->where('discount', '>', 0);
    }

    /**
     * Apply New Arrivals Filter
     */
    private function applyNewArrivalsFilter($query): void
    {
        $query->where('product_children_created_at', '>=', now()->subDays(self::NEW_ARRIVALS_DAYS));
    }

    /**
     * Get Select Fields
     */
    private function getSelectFields(): array
    {
        return [
            'product_id',
            'unique_row_id',
            'product_name',
            'parent_product_name',
            'parent_product_description',
            'product_price',
            'discount',
            'discount_percentage',
            'discount_amount',
            'has_discount',
            'product_price_before_discount',
            'stock_quantity',
            'stock_status',
            'product_image',
            'sku',
            'parent_sku',
            'category_name',
            'brand_name',
            'organization_name',
            'organization_number',
            'organization_id',
            'branch_id',
            'branch_name',
            'branche_number',
            'branch_latitude',
            'branch_longitude',
            'branch_address',
            'warehouse_name',
            'negotiation',
            'branch_coverage_addresses',
            'branch_coverage_distances',
            'branch_coverage_times',
            'branch_coverage_locations',
            'branch_coverage_days',
            'branch_coverage_collection',
            'institutional_work_ids',
            'institutional_work_titles',
            'product_children_created_at'
        ];
    }

    /**
     * Process Products
     */
    private function processProducts($results): void
    {
        if ($this->useLocation && $this->userLatitude && $this->userLongitude) {
            $results = $this->addDistanceToProducts($results);
            
            if ($this->maxDistance) {
                $results = $this->filterByDistance($results);
            }
        }
        
        $results = $this->applySorting($results);
        
        $this->products = $results;
        $this->productsCount = $results->count();
    }

    /**
     * Add Distance to Products
     */
    private function addDistanceToProducts($products)
    {
        return $products->map(function($item) {
            if ($item->branch_latitude && $item->branch_longitude) {
                $item->distance = $this->calculateDistance(
                    $this->userLatitude,
                    $this->userLongitude,
                    $item->branch_latitude,
                    $item->branch_longitude
                );
            } else {
                $item->distance = null;
            }
            return $item;
        });
    }

    /**
     * Filter Products by Distance
     */
    private function filterByDistance($products)
    {
        return $products->filter(function($item) {
            return $item->distance !== null && $item->distance <= $this->maxDistance;
        })->values();
    }

    /**
     * Reset Products
     */
    private function resetProducts(): void
    {
        $this->products = collect([]);
        $this->productsCount = 0;
    }

    /**
     * Apply Sorting to Products
     */
    private function applySorting($products)
    {
        return match($this->sortBy) {
            'best_discount' => $products->sortByDesc('discount_percentage')->values(),
            'price_low' => $products->sortBy('product_price')->values(),
            'price_high' => $products->sortByDesc('product_price')->values(),
            'distance' => $this->useLocation 
                ? $products->sortBy(fn($product) => $product->distance ?? PHP_INT_MAX)->values()
                : $products,
            'name' => $products->sortBy(fn($product) => localize($product->parent_product_name))->values(),
            default => $products->sortByDesc('discount_percentage')->values(),
        };
    }
    
    /**
     * Calculate Statistics
     */
    public function calculateStats(): void
    {
        $branchIds = $this->organization_branches->pluck('id')->toArray();
        
        if (empty($branchIds)) {
            $this->totalProducts = 0;
            $this->inStockProducts = 0;
            return;
        }
        
        $baseQuery = PrInfo::whereIn('branch_id', $branchIds)
            ->where('product_status', 'active');
        
        $this->totalProducts = $baseQuery->count();
        $this->inStockProducts = (clone $baseQuery)
            ->where('stock_quantity', '>', 0)
            ->count();
    }
    
    /**
     * Updated Methods - Watchers for filter changes
     */
    public function updatedSearchTerm(): void
    {
        $this->loadProducts();
    }
    
    public function updatedSelectedBranchId(): void
    {
        $this->loadProducts();
    }
    
    public function updatedUseLocation(bool $value): void
    {
        if ($value && !$this->userLatitude) {
            $this->dispatch('requestLocation');
        } else {
            $this->loadProducts();
        }
    }
    
    public function updatedMaxDistance(): void
    {
        if ($this->useLocation) {
            $this->loadProducts();
        }
    }
    
    public function updatedSelectedCategory(): void
    {
        $this->loadProducts();
    }
    
    public function updatedSelectedBrand(): void
    {
        $this->loadProducts();
    }
    
    public function updatedPriceRange(): void
    {
        $this->loadProducts();
    }
    
    public function updatedSortBy(): void
    {
        $this->loadProducts();
    }
    
    public function updatedInStockOnly(): void
    {
        $this->loadProducts();
    }
    
    public function updatedOnSaleOnly(): void
    {
        $this->loadProducts();
    }
    
    public function updatedNewArrivalsOnly(): void
    {
        $this->loadProducts();
    }
    
    public function updatedFilterByInstitutionalWorks(): void
    {
        $this->loadProducts();
    }
    
    public function updatedSelectedInstitutionalWork(): void
    {
        $this->loadProducts();
    }
    
    public function updatedSelectedDayOfWeek(): void
    {
        $this->loadProducts();
    }
    
    /**
     * Add Product to Cart
     */
    public function addProductToCart(string $uniqueKey): void
    {
        try {
            [$productId, $branchId] = explode('_', $uniqueKey);
            
            if (isset($this->selectedProducts[$uniqueKey])) {
                session()->flash('error', translate_inc('product_already_in_cart'));
                return;
            }
            
            $product = $this->findProduct($productId, $branchId);
            
            if (!$product) {
                session()->flash('error', translate_inc('product_not_found'));
                return;
            }
            
            $quantity = $this->offerQuantities[$uniqueKey] ?? 1;
            
            if (!$this->validateQuantity($quantity, $product->stock_quantity)) {
                session()->flash('error', translate_inc('quantity_exceeds_stock'));
                return;
            }
            
            $this->addToCart($uniqueKey, $product, $quantity);
            $this->clearOfferInputs($uniqueKey);
            
            session()->flash('message', translate_inc('product_added_successfully'));
            
        } catch (\Exception $e) {
            \Log::error('Add to cart error', [
                'unique_key' => $uniqueKey,
                'error' => $e->getMessage()
            ]);
            session()->flash('error', __('An error occurred. Please try again.'));
        }
    }

    /**
     * Find Product
     */
    private function findProduct(int $productId, int $branchId)
    {
        return $this->products->first(function($p) use ($productId, $branchId) {
            return $p->product_id == $productId && $p->branch_id == $branchId;
        });
    }

    /**
     * Validate Quantity
     */
    private function validateQuantity(int $quantity, int $stockQuantity): bool
    {
        return $quantity <= $stockQuantity && $quantity > 0;
    }

    /**
     * Add to Cart
     */
    private function addToCart(string $uniqueKey, $product, int $quantity): void
    {
        $finalPrice = $product->has_discount && $product->discount > 0 
            ? $product->product_price - $product->discount 
            : $product->product_price;
        
        $this->selectedProducts[$uniqueKey] = [
            'product_id' => $product->product_id,
            'organization_id' => $product->organization_id ?? null,
            'branch_id' => $product->branch_id ?? null,
            'name' => localize($product->parent_product_name),
            'sku' => $product->sku,
            'original_price' => $finalPrice,
            'original_discount' => $product->discount ?? 0,
            'offer_price' => isset($this->offerPrices[$uniqueKey]) 
                ? round((float)$this->offerPrices[$uniqueKey], 2) 
                : null,
            'offer_discount' => isset($this->offerDiscounts[$uniqueKey]) 
                ? max(0, min(100, (int)$this->offerDiscounts[$uniqueKey])) 
                : 0,
            'quantity' => max(1, $quantity),
            'negotiation' => $product->negotiation ?? 0,
            'stock_available' => $product->stock_quantity
        ];
    }

    /**
     * Clear Offer Inputs
     */
    private function clearOfferInputs(string $uniqueKey): void
    {
        unset($this->offerPrices[$uniqueKey]);
        unset($this->offerDiscounts[$uniqueKey]);
        unset($this->offerQuantities[$uniqueKey]);
    }

    /**
     * Remove Product from Cart
     */
    public function removeProduct(string $uniqueKey): void
    {
        unset($this->selectedProducts[$uniqueKey]);
        session()->flash('message', translate_inc('product_removed_successfully'));
    }
    
    /**
     * Submit Order
     */
    public function submitOrder()
    {
        if (empty($this->selectedProducts)) {
            session()->flash('error', translate_inc('please_add_at_least_one_product'));
            return;
        }
        
        DB::beginTransaction();
        try {
            foreach ($this->selectedProducts as $product) {
                $this->createOrder($product);
            }
            
            DB::commit();
            
            $this->clearCart();
            session()->flash('success', translate_inc('order_submitted_successfully'));
            
            return redirect()->route('customer.purchase-request.previous');
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Submit order error', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);
            session()->flash('error', translate_inc('error_submitting_order'));
        }
    }

    /**
     * Create Order
     */
    private function createOrder(array $product): void
    {
        $orderNumber = 'ORD-' . strtoupper(Str::random(8)) . '-' . time();
        $finalPrice = $product['offer_price'] ?? $product['original_price'];
        
        AdvOrder::create([
            'organization_id' => $product['organization_id'] ?? null,
            'branch_id' => $product['branch_id'] ?? null,
            'user_id' => Auth::id(),
            'product_id' => $product['product_id'],
            'order_number' => $orderNumber,
            'price' => $finalPrice,
            'discount' => $product['offer_discount'] ?? $product['original_discount'],
            'original_discount' => $product['original_discount'],
            'original_price' => $product['original_price'],
            'offer_price' => $product['offer_price'],
            'offer_discount' => $product['offer_discount'],
            'quantity' => $product['quantity'],
            'ip' => request()->ip(),
            'status' => 'pending'
        ]);
    }

    /**
     * Clear Cart
     */
    private function clearCart(): void
    {
        $this->reset([
            'selectedProducts', 
            'offerPrices', 
            'offerDiscounts', 
            'offerQuantities'
        ]);
    }
    
    /**
     * Reset Filters
     */
    public function resetFilters(): void
    {
        $this->reset([
            'selectedBranchId',
            'selectedCategory',
            'selectedBrand',
            'priceRange',
            'inStockOnly',
            'onSaleOnly',
            'newArrivalsOnly',
            'filterByInstitutionalWorks',
            'selectedInstitutionalWork',
            'selectedDayOfWeek',
            'useLocation'
        ]);
        
        $this->sortBy = 'best_discount';
        $this->inStockOnly = true;
        $this->maxDistance = 50;
        
        $this->loadProducts();
    }
    
    /**
     * Get Cart Total (Computed Property)
     */
    #[Computed]
    public function cartTotal(): float
    {
        return collect($this->selectedProducts)->sum(function($product) {
            $price = $product['offer_price'] ?? $product['original_price'];
            return $price * $product['quantity'];
        });
    }
    
    /**
     * Get Total Savings
     */
    public function getTotalSavings(): float
    {
        return collect($this->selectedProducts)->sum(function ($product) {
            $originalTotal = $product['original_price'] * $product['quantity'];
            $offerTotal = ($product['offer_price'] ?? $product['original_price']) * $product['quantity'];
            return $originalTotal - $offerTotal;
        });
    }

    /**
     * Render Component
     */
    public function render()
    {
        return view('livewire.customer.show-purchase-request-supplier', [
            'products' => $this->products,
            'userInstitutionalWorks' => $this->userInstitutionalWorks,
            'cartTotal' => $this->cartTotal,
            'totalSavings' => $this->getTotalSavings(),
        ])->layout('components.layouts.customer');
    }
}