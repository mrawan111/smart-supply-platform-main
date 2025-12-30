<?php

namespace App\Livewire\Customer\Supplier;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\ProductView;
use App\Models\Category;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;

class Products extends Component
{
    use WithPagination;

    public $organization;
    public $categories = [];
    public $selectedCategory = '';
    public $sortBy = 'newest';
    public $search = '';
    public $minPrice = null;
    public $maxPrice = null;
    public $favorites = [];

    protected $queryString = [
        'selectedCategory' => ['except' => ''],
        'sortBy' => ['except' => 'newest'],
        'search' => ['except' => ''],
        'minPrice' => ['except' => null],
        'maxPrice' => ['except' => null],
    ];

    public function mount(Organization $organization = null)
    {
        if ($organization) {
            $this->organization = $organization;
        }
        // dd($organization);
        
        $this->categories = Category::where('status', 'active')->get();
        $this->loadFavorites();
    }

    public function loadFavorites()
    {
        if (Auth::check()) {
            $this->favorites = Auth::user()->favorites()->pluck('product_id')->toArray();
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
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

    public function toggleFavorite($productId)
    {
        if (!Auth::check()) {
            $this->dispatch('show-login-modal');
            return;
        }

        $user = Auth::user();
        
        if (in_array($productId, $this->favorites)) {
            $user->favorites()->detach($productId);
            $this->favorites = array_diff($this->favorites, [$productId]);
        } else {
            $user->favorites()->attach($productId);
            $this->favorites[] = $productId;
        }

        $this->dispatch('favorite-updated');
    }

    public function addToCart($productId, $quantity = 1)
    {
        if (!Auth::check()) {
            $this->dispatch('show-login-modal');
            return;
        }

        $product = ProductView::where('product_id', $productId)
            ->active()
            ->inStock()
            ->first();
        
        if (!$product) {
            $this->dispatch('cart-error', message: translate_inc('product_unavailable'));
            return;
        }

        // Check stock availability
        if ($product->stock_quantity < $quantity) {
            $this->dispatch('cart-error', message: translate_inc('insufficient_stock'));
            return;
        }

        // Add to cart logic
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'name' => $product->localized_name,
                'price' => $product->final_price,
                'quantity' => $quantity,
                'image' => $product->product_image,
                'sku' => $product->sku,
            ];
        }
        
        session()->put('cart', $cart);
        
        $this->dispatch('cart-updated', count: count($cart));
        $this->dispatch('product-added', message: translate_inc('added_to_cart_success'));
    }

    public function getProductsProperty()
    {
        $query = ProductView::query()
            ->active()
            ->inStock();

        // Filter by organization
        if ($this->organization) {
            $query->byOrganization($this->organization->id);
        }

        // Filter by category
        if ($this->selectedCategory) {
            $query->byCategory($this->selectedCategory);
        }

        // Search
        if ($this->search) {
            $query->search($this->search);
        }

        // Price range filter
        if ($this->minPrice !== null && $this->maxPrice !== null) {
            $query->priceRange($this->minPrice, $this->maxPrice);
        } elseif ($this->minPrice !== null) {
            $query->where('product_price', '>=', $this->minPrice);
        } elseif ($this->maxPrice !== null) {
            $query->where('product_price', '<=', $this->maxPrice);
        }

        // Sorting
        // switch ($this->sortBy) {
        //     case 'lowest_price':
        //         $query->sortByPrice('asc');
        //         break;
        //     case 'highest_price':
        //         $query->sortByPrice('desc');
        //         break;
        //     case 'featured':
        //         $query->featured()->newest();
        //         break;
        //     case 'discount':
        //          default:
        //         $query->withDiscount()->orderBy('discount_percentage', 'desc');
        //         // break;
        //     // case 'newest':
        //     // default:
        //     //     $query->newest();
        //         break;
        // }

        return $query->paginate(12);
    }

    public function getStatsProperty()
    {
        $query = ProductView::query()
            ->active()
            ->inStock();

        if ($this->organization) {
            $query->byOrganization($this->organization->id);
        }

        return [
            'total_products' => $query->count(),
            'featured_products' => $query->featured()->count(),
            'discounted_products' => $query->withDiscount()->count(),
            'categories_count' => $query->distinct('category_id')->count('category_id'),
        ];
    }

    public function getProductPrice($product)
    {
        return [
            'original' => $product->product_price,
            'discounted' => $product->final_price,
            'discount_percentage' => round($product->discount_percentage),
            'has_discount' => $product->has_discount,
        ];
    }

    public function getStockStatus($product)
    {
        if ($product->is_out_of_stock) {
            return [
                'status' => 'out_of_stock',
                'label' => translate_inc('out_of_stock'),
                'class' => 'bg-red-500 text-white'
            ];
        } elseif ($product->is_low_stock) {
            return [
                'status' => 'low_stock',
                'label' => translate_inc('limited_quantity'),
                'class' => 'bg-yellow-500 text-white'
            ];
        } else {
            return [
                'status' => 'in_stock',
                'label' => translate_inc('available'),
                'class' => 'bg-green-500 text-white'
            ];
        }
    }

    public function render()
    {
        // dd(ProductView::get());
        // dd( $this->products);
        return view('livewire.customer.supplier.products', [
            'products' => $this->products,
            'stats' => $this->stats,
        ]);
    }
}