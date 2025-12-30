<?php

namespace App\Livewire\Customer\Section;

use Livewire\Component;
use App\Models\ProductView;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AddCart extends Component
{
    public $stockId;
    public $productId;
    public $quantity = 1;
    public $buttonText;
    public $buttonClass = 'px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-xl transition-all flex items-center justify-center gap-2 whitespace-nowrap';
    public $showIcon = true;
    public $iconClass = 'w-5 h-5';
    public $disabled = false;

    protected $listeners = ['cartUpdated' => '$refresh'];

    public function mount($stockId, $productId, $quantity = 1, $buttonText = null, $buttonClass = null, $showIcon = true, $iconClass = null, $disabled = false)
    {
        $this->stockId = $stockId;
        $this->productId = $productId;
        $this->quantity = $quantity;
        $this->buttonText = $buttonText ?? translate_inc('add_to_cart');
        $this->showIcon = $showIcon;
        $this->disabled = $disabled;
        
        if ($buttonClass) {
            $this->buttonClass = $buttonClass;
        }
        
        if ($iconClass) {
            $this->iconClass = $iconClass;
        }
    }

    public function addToCart()
    {
        if (!Auth::check()) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        if ($this->disabled) {
            return;
        }

        try {
            // Cache product lookup for 1 minute
            $product = Cache::remember(
                "product_stock_{$this->stockId}",
                60,
                fn() => ProductView::where('unique_row_id', $this->stockId)->first()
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
                productId: $this->productId,
                quantity: $this->quantity,
                price: $product->product_price,
                stockId: $this->stockId ?? null,
                meta: [
                    'product_name' => $product->product_name,
                    'product_image' => $product->product_image,
                    'category_name' => $product->category_name,
                    'brand_name' => $product->brand_name,
                ]
            );

            // Notify all components listening to cartUpdated
            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
            
            // Refresh parent component if it exists
            $this->dispatch('cartUpdated');
            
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

    public function render()
    {
        return view('livewire.customer.section.add-cart');
    }
}