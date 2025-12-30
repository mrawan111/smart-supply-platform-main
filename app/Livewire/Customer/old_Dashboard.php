<?php
namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\{Order, Product, Organization, Offer, JobOffer, JobCategory, ProductInfo as PrInfo, Category, Brand, AdvOrder};
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;

class Dashboard extends Component
{
    public $user;
    
    // Search Properties
    public $searchQuery = '';
    public $suggestions = [];
    public $searchResults = [];
    public $searchPerformed = false;
    
    // Filter Properties
    public $showAdvancedFilters = false;
    public $selectedCategory = '';
    public $selectedBrand = '';
    public $priceRange = '';
    public $sortBy = 'best_discount';
    public $inStockOnly = false;
    public $onSaleOnly = false;
    public $newArrivalsOnly = false;
    
    // Order Properties
    public $selectedProducts = [];
    public $offerPrices = [];
    public $offerDiscounts = [];
    public $offerQuantities = [];
    
    // Comparison Properties
    public $groupedProducts = [];
    public $showComparison = false;
    
    // Data Collections
    public $categories = [];
    public $brands = [];
    public $resultsCount = 0;
    public $do_u_mean = '';

    public function mount()
    {
        $this->user = Auth::user();
        $this->loadFilterOptions();
    }

    /**
     * Load Categories and Brands for Filters
     */
    public function loadFilterOptions()
    {
        $this->categories = Category::where('status', 'active')->get();
        $this->brands = Brand::where('status', 'active')->get();
    }

    /**
     * Live Search Suggestions with Product Comparison
     */
    public function updatedSearchQuery($value)
    {
        if (strlen($value) >= 2) {
            $this->suggestions = PrInfo::where(function($query) use ($value) {
                $query->where('parent_product_name->en', 'LIKE', "%{$value}%")
                      ->orWhere('parent_product_name->ar', 'LIKE', "%{$value}%")
                      ->orWhere('product_name->en', 'LIKE', "%{$value}%")
                      ->orWhere('product_name->ar', 'LIKE', "%{$value}%")
                      ->orWhere('sku', 'LIKE', "%{$value}%")
                      ->orWhere('parent_sku', 'LIKE', "%{$value}%");
            })
            ->select([
                'product_id',
                'unique_row_id',
                'product_name',
                'parent_product_name',
                'product_price',
                'discount',
                'discount_percentage',
                'discount_amount',
                'has_discount',
                'stock_quantity',
                'stock_status',
                'product_image',
                'sku',
                'category_name',
                'negotiation',
                'organization_name',
                'organization_number',
                'organization_id',
                'branch_id',
                'branch_name',
                'brand_name'
            ])
            ->orderByRaw('CASE WHEN has_discount = 1 THEN discount_percentage ELSE 0 END DESC')
            ->take(8)
            ->get();
        } else {
            $this->suggestions = [];
        }
    }

    /**
     * Perform Advanced Search with Product Grouping and Comparison
     */
    public function performSearch()
    {
        $this->searchPerformed = true;
        
        $query = PrInfo::query();

        // Text Search
        if ($this->searchQuery) {
            $query->where(function($q) {
                $searchTerm = $this->searchQuery;
                $q->where('parent_product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_sku', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Apply Filters
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        if ($this->selectedBrand) {
            $query->where('brand_id', $this->selectedBrand);
        }

        if ($this->priceRange) {
            $this->applyPriceRange($query);
        }

        if ($this->inStockOnly) {
            $query->where('stock_status', '!=', 'OUT_OF_STOCK')
                  ->where('stock_quantity', '>', 0);
        }

        if ($this->onSaleOnly) {
            $query->where('has_discount', 1)
                  ->where('discount', '>', 0);
        }

        if ($this->newArrivalsOnly) {
            $query->where('product_children_created_at', '>=', now()->subDays(30));
        }

        // Select Fields
        $query->select([
            'product_id',
            'unique_row_id',
            'product_name',
            'parent_product_name',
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
            'warehouse_name',
            'negotiation'
        ]);

        // Get Results
        $results = $query->take(100)->get();
        
        // Group Products by Name and Compare
        $this->groupedProducts = $this->groupAndCompareProducts($results);
        
        // Apply Sorting
        $this->searchResults = $this->applySortingToGroupedProducts();
        
        $this->resultsCount = count($this->searchResults);
        $this->suggestions = [];

        $this->dispatch('searchPerformed', [
            'query' => $this->searchQuery,
            'resultsCount' => $this->resultsCount
        ]);
    }

    /**
     * Group Products by Name and Compare Discounts
     */
    private function groupAndCompareProducts($products)
    {
        $grouped = [];

        foreach ($products as $product) {
            $productName = localize($product->product_name);
            
            if (!isset($grouped[$productName])) {
                $grouped[$productName] = [
                    'name' => $productName,
                    'variants' => [],
                    'best_discount' => null,
                    'best_price' => null,
                    'total_variants' => 0
                ];
            }

            // Calculate final price
            $finalPrice = $product->has_discount && $product->discount > 0 
                ? $product->product_price - $product->discount 
                : $product->product_price;

            $variant = [
                'product' => $product,
                'final_price' => $finalPrice,
                'discount_percentage' => $product->discount_percentage ?? 0,
                'savings' => $product->discount ?? 0,
                'is_best_discount' => false,
                'is_best_price' => false
            ];

            $grouped[$productName]['variants'][] = $variant;
            $grouped[$productName]['total_variants']++;
        }

        // Mark best deals in each group
        foreach ($grouped as &$group) {
            if (count($group['variants']) > 1) {
                // Find best discount
                $maxDiscount = max(array_column($group['variants'], 'discount_percentage'));
                $minPrice = min(array_column($group['variants'], 'final_price'));

                foreach ($group['variants'] as &$variant) {
                    if ($variant['discount_percentage'] == $maxDiscount && $maxDiscount > 0) {
                        $variant['is_best_discount'] = true;
                    }
                    if ($variant['final_price'] == $minPrice) {
                        $variant['is_best_price'] = true;
                    }
                }
            }
        }

        return $grouped;
    }

    /**
     * Apply Sorting to Grouped Products
     */
    private function applySortingToGroupedProducts()
    {
        $results = [];

        foreach ($this->groupedProducts as $group) {
            $variants = collect($group['variants']);

            switch ($this->sortBy) {
                case 'best_discount':
                    $variants = $variants->sortByDesc('discount_percentage');
                    break;
                case 'price_low':
                    $variants = $variants->sortBy('final_price');
                    break;
                case 'price_high':
                    $variants = $variants->sortByDesc('final_price');
                    break;
                default:
                    $variants = $variants->sortByDesc('discount_percentage');
            }

            foreach ($variants as $variant) {
                $results[] = $variant;
            }
        }

        return collect($results);
    }

    /**
     * Add Product to Order
     */
    public function addToOrder($productId, $quantity = 1)
    {
        $product = PrInfo::where('product_id', $productId)->first();

        if (!$product) {
            session()->flash('error', translate_inc('product_not_found'));
            return;
        }

        if ($product->stock_quantity < $quantity) {
            session()->flash('error', translate_inc('insufficient_stock'));
            return;
        }

        $finalPrice = $product->has_discount && $product->discount > 0 
            ? $product->product_price - $product->discount 
            : $product->product_price;

        $this->selectedProducts[$productId] = [
            'product_id' => $product->product_id,
            'name' => localize($product->product_name),
            'sku' => $product->sku,
            'organization_id' => $product->organization_id,
            'branch_id' => $product->branch_id,
            'original_price' => $product->product_price,
            'original_discount' => $product->discount ?? 0,
            'offer_price' => $finalPrice,
            'offer_discount' => 0,
            'quantity' => $quantity,
            'negotiation' => $product->negotiation ?? 0,
            'stock_available' => $product->stock_quantity
        ];

        $this->offerQuantities[$productId] = $quantity;

        session()->flash('success', translate_inc('product_added_to_order'));
    }

    /**
     * Update Offer Price/Discount
     */
    public function updateOffer($productId, $type, $value)
    {
        if (!isset($this->selectedProducts[$productId])) {
            return;
        }

        if ($type === 'price') {
            $this->selectedProducts[$productId]['offer_price'] = floatval($value);
            $this->offerPrices[$productId] = $value;
        } elseif ($type === 'discount') {
            $this->selectedProducts[$productId]['offer_discount'] = floatval($value);
            $this->offerDiscounts[$productId] = $value;
        } elseif ($type === 'quantity') {
            $maxQty = $this->selectedProducts[$productId]['stock_available'];
            $qty = min(max(1, intval($value)), $maxQty);
            $this->selectedProducts[$productId]['quantity'] = $qty;
            $this->offerQuantities[$productId] = $qty;
        }
    }

    /**
     * Remove Product from Order
     */
    public function removeFromOrder($productId)
    {
        unset($this->selectedProducts[$productId]);
        unset($this->offerPrices[$productId]);
        unset($this->offerDiscounts[$productId]);
        unset($this->offerQuantities[$productId]);

        session()->flash('success', translate_inc('product_removed_from_order'));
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
                $orderNumber = 'ORD-' . strtoupper(Str::random(8)) . '-' . time();

                AdvOrder::create([
                    'organization_id' => $product['organization_id'] ?? null,
                    'branch_id' => $product['branch_id'] ?? null,
                    'user_id' => Auth::id(),
                    'product_id' => $product['product_id'],
                    'order_number' => $orderNumber,
                    'price' => $product['original_price'],
                    'discount' => $product['original_discount'],
                    'offer_price' => $product['offer_price'],
                    'offer_discount' => $product['offer_discount'],
                    'quantity' => $product['quantity'],
                    'ip' => request()->ip(),
                    'status' => 'pending'
                ]);
            }

            DB::commit();

            session()->flash('success', translate_inc('order_submitted_successfully'));
            
            $this->reset(['selectedProducts', 'offerPrices', 'offerDiscounts', 'offerQuantities']);

            return redirect()->route('customer.purchase-request.previous');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('error_submitting_order') . ': ' . $e->getMessage());
        }
    }

    /**
     * Apply Price Range
     */
    private function applyPriceRange($query)
    {
        switch ($this->priceRange) {
            case '0-100':
                $query->whereBetween('product_price', [0, 100]);
                break;
            case '100-500':
                $query->whereBetween('product_price', [100, 500]);
                break;
            case '500-1000':
                $query->whereBetween('product_price', [500, 1000]);
                break;
            case '1000-5000':
                $query->whereBetween('product_price', [1000, 5000]);
                break;
            case '5000+':
                $query->where('product_price', '>=', 5000);
                break;
        }
    }

    /**
     * Toggle Advanced Filters
     */
    public function toggleAdvancedFilters()
    {
        $this->showAdvancedFilters = !$this->showAdvancedFilters;
    }

    /**
     * Toggle Comparison View
     */
    public function toggleComparison()
    {
        $this->showComparison = !$this->showComparison;
    }

    /**
     * Clear Search
     */
    public function clearSearch()
    {
        $this->searchQuery = '';
        $this->suggestions = [];
        $this->searchResults = [];
        $this->searchPerformed = false;
        $this->groupedProducts = [];
    }

    /**
     * Reset Filters
     */
    public function resetFilters()
    {
        $this->selectedCategory = '';
        $this->selectedBrand = '';
        $this->priceRange = '';
        $this->sortBy = 'best_discount';
        $this->inStockOnly = false;
        $this->onSaleOnly = false;
        $this->newArrivalsOnly = false;
        
        if ($this->searchPerformed) {
            $this->performSearch();
        }
    }

    /**
     * Calculate Total Order Value
     */
    public function getTotalOrderValue()
    {
        return collect($this->selectedProducts)->sum(function ($product) {
            return $product['offer_price'] * $product['quantity'];
        });
    }

    /**
     * Calculate Total Savings
     */
    public function getTotalSavings()
    {
        return collect($this->selectedProducts)->sum(function ($product) {
            $originalTotal = $product['original_price'] * $product['quantity'];
            $offerTotal = $product['offer_price'] * $product['quantity'];
            return $originalTotal - $offerTotal;
        });
    }

    public function render()
    {
        return view('livewire.customer.dashboard', [
            'user' => $this->user,
            'categories' => $this->categories,
            'brands' => $this->brands,
            'suggestions' => $this->suggestions,
            'searchResults' => $this->searchResults,
            'groupedProducts' => $this->groupedProducts,
            'totalOrderValue' => $this->getTotalOrderValue(),
            'totalSavings' => $this->getTotalSavings(),
        ])->layout('components.layouts.customer');
    }
}