<?php

namespace App\Livewire\Customer;

use App\Models\ProductView;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ShowProducts extends Component
{
    public $product;
    public $quantity = 1;
    public $relatedProducts;
    public $discountPercentage;
    public $savings;
    public $finalPrice;
    public $activeTab = 'description';
    public $selectedImage = 0;
    
    public function mount($id)
    {
        // Load the product from ProductView
        $this->product = ProductView::where('unique_row_id', $id)->firstOrFail();
        
        // Calculate discount percentage and final price
        $this->calculatePricing();
        
        // Load related products (same category, exclude current product)
        $this->relatedProducts = ProductView::where('product_status', 'active')
            ->where('category_id', $this->product->category_id)
            ->where('unique_row_id', '!=', $this->product->unique_row_id)
            ->inRandomOrder()
            ->take(4)
            ->get();
    }
    
    private function calculatePricing()
    {
        $originalPrice = $this->product->product_price;
        $discount = $this->product->discount;
        
        // Calculate final price after discount
        $this->finalPrice = $originalPrice - $discount;
        
        // Calculate discount percentage
        if ($originalPrice > 0 && $discount > 0) {
            $this->discountPercentage = round(($discount / $originalPrice) * 100);
            $this->savings = $discount;
        } else {
            $this->discountPercentage = 0;
            $this->savings = 0;
        }
    }
    
    public function incrementQuantity()
    {
        $this->quantity++;
        $this->dispatch('quantity-updated', $this->quantity);
    }
    
    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
            $this->dispatch('quantity-updated', $this->quantity);
        }
    }
    
    public function updateQuantity($value)
    {
        $value = (int) $value;
        if ($value >= 1) {
            $this->quantity = $value;
            $this->dispatch('quantity-updated', $this->quantity);
        } else {
            $this->quantity = 1;
        }
    }
    
    public function addToCart()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            session()->flash('error', translate_inc('login_required'));
            return redirect()->route('login');
        }
        
        // Check if product is available
        if ($this->product->product_status !== 'active') {
            session()->flash('error', translate_inc('product_not_available'));
            return;
        }
        
        // Add to cart logic here
        $this->dispatch('product-added-to-cart', [
            'product_id' => $this->product->product_id,
            'unique_row_id' => $this->product->unique_row_id,
            'quantity' => $this->quantity,
            'price' => $this->finalPrice
        ]);
        
        session()->flash('success', translate_inc('product_added_to_cart'));
    }
    
    public function addToWishlist()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            session()->flash('error', translate_inc('login_required'));
            return redirect()->route('login');
        }
        
        // Add to wishlist logic here
        $this->dispatch('product-added-to-wishlist', [
            'product_id' => $this->product->product_id,
            'unique_row_id' => $this->product->unique_row_id
        ]);
        
        session()->flash('success', translate_inc('product_added_to_wishlist'));
    }
    
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }
    
    public function selectImage($index)
    {
        $this->selectedImage = $index;
    }
    
    public function getProductName()
    {
        return localize($this->product->product_name);
    }
    
    public function getProductDescription()
    {
        if (!$this->product->product_description) {
            return translate_inc('no_description_available');
        }
        return localize($this->product->product_description);
    }
    
    public function getCategoryName()
    {
        if (!$this->product->category_name) {
            return translate_inc('category');
        }
        return localize($this->product->category_name);
    }
    
    public function getBrandName()
    {
        if (!$this->product->brand_name) {
            return translate_inc('brand');
        }
        return localize($this->product->brand_name);
    }
    
    public function getBranchName()
    {
        if (!$this->product->branch_name) {
            return translate_inc('main_branch');
        }
        return localize($this->product->branch_name);
    }
    
    public function getOrganizationName()
    {
        if (!$this->product->organization_name) {
            return translate_inc('not_specified');
        }
        return localize($this->product->organization_name);
    }

    public function render()
    {
        return view('livewire.customer.show-products')
            ->layout('components.layouts.customer');
    }
}