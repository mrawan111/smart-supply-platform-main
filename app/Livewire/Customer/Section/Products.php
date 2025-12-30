<?php

namespace App\Livewire\Customer\Section;

use Livewire\Component;
use App\Models\{Product,ProductView};
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;
use App\Models\{ Category, Brand};

class Products extends Component
{
        public $medicalProducts = [];

       public function mount()
    {
        $this->user = Auth::user();
   
        $this->loadMedicalProducts();
 
 
    }

    /**
     * إضافة إلى السلة - Add to Cart
     */
    public function addToCart($stockId,$productId, $quantity = 1)
    {
        // dd($productId);
        // التحقق من تسجيل الدخول
        if (!Auth::check()) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        try {
            // الحصول على المنتج
            $product = ProductView::where('unique_row_id', $stockId)->first();
            
            if (!$product) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_not_found')
                ]);
                return;
            }

            // التحقق من المخزون
            if ($product->stock_status === 'OUT_OF_STOCK') {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_out_of_stock')
                ]);
                return;
            }

            // إضافة إلى السلة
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

            // إرسال حدث لتحديث TopBar
            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
            
            // إشعار النجاح
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('product_added_to_cart')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_adding_to_cart')
            ]);
            
            // Log the error
           dd('Add to cart error: ' . $e->getMessage());
        }
    }

    /**
     * إضافة إلى قائمة الأمنيات - Add to Wishlist
     */
    public function addToWishlist($stockId,$productId)
    {
        // التحقق من تسجيل الدخول
        if (!Auth::check()) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        try {
            // الحصول على المنتج
            $product = ProductView::where('unique_row_id', $stockId)->first();
            
            if (!$product) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('product_not_found')
                ]);
                return;
            }

            // إضافة إلى قائمة الأمنيات
            add_to_wishlist(
                clientId: Auth::id(),
                stockId: $stockId,
                productId: $productId
            );

            // إرسال حدث لتحديث TopBar
            $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
            
            // إشعار النجاح
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('product_added_to_wishlist')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_adding_to_wishlist')
            ]);
            
            // Log the error
            \Log::error('Add to wishlist error: ' . $e->getMessage());
        }
    }

    /**
     * حذف من قائمة الأمنيات - Remove from Wishlist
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
                
                // إرسال حدث لتحديث TopBar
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
       public function loadMedicalProducts()
    {
        // dd(get_products_near_location()->take(4));
     $this->medicalProducts =   get_products_near_location()->take(4);
    }

    public function render()
    {
        return view('livewire.customer.section.products',[
                   'medicalProducts' => $this->medicalProducts,
        ]);
    }
}
