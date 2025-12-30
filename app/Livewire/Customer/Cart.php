<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\{CartWishlist, ProductView, AdvOrder};
use Illuminate\Support\Facades\{Auth, DB, Log};
use Illuminate\Support\Str;

class Cart extends Component
{
    // خصائص السلة - Cart Properties
    public $cartItems = [];
    public $subtotal = 0;
    public $discount = 0;
    public $tax = 0;
    public $taxRate = 0; // 15% VAT
    public $shipping = 0;
    public $total = 0;
    public $couponCode = '';
    public $appliedCoupon = null;

    // خصائص المستخدم - User Properties
    public $user;
    public $cartCount = 0;

    // إضافة Listeners للتواصل مع TopBar
    protected $listeners = [
        'cartUpdated' => 'loadCart',
        'refreshCart' => 'loadCart'
    ];

    /**
     * تهيئة المكون - Component Initialization
     */
    public function mount()
    {
        $this->user = Auth::user();
        
        if (!$this->user) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        $this->loadCart();
    }

    /**
     * تحميل السلة - Load Cart
     */
    public function loadCart()
    {
        if (!$this->user) {
            return;
        }

        // الحصول على عناصر السلة مع تفاصيل المنتجات
        $this->cartItems = CartWishlist::where('user_id', $this->user->id)
            ->where('type', 'cart')
            ->with(['product', 'stock'])
            ->get()
            ->map(function ($item) {
                // الحصول على تفاصيل المنتج من ProductView
                $productView = ProductView::where('unique_row_id', $item->stock_id)
                    ->orWhere('product_id', $item->product_id)
                    ->first();

                if ($productView) {
                    $item->product_details = $productView;
                    $item->current_price = $productView->product_price ?? $item->price;
                    $item->product_name = $productView->product_name;
                    $item->product_image = $productView->product_image;
                    $item->category_name = $productView->category_name;
                    $item->brand_name = $productView->brand_name;
                    $item->stock_status = $productView->stock_status;
                    $item->stock_quantity = $productView->stock_quantity;
                    $item->discount_percentage = $productView->discount ?? 0;
                    
                    // حساب السعر قبل الخصم
                    if ($item->discount_percentage > 0) {
                        $item->price_before_discount = $item->current_price / (1 - ($item->discount_percentage / 100));
                        $item->discount_amount = $item->price_before_discount - $item->current_price;
                    } else {
                        $item->price_before_discount = $item->current_price;
                        $item->discount_amount = 0;
                    }
                } else {
                    // استخدام البيانات المخزنة في meta إذا لم يتم العثور على المنتج
                    $item->product_name = $item->meta['product_name'] ?? translate_inc('unknown_product');
                    $item->product_image = $item->meta['product_image'] ?? null;
                    $item->category_name = $item->meta['category_name'] ?? '';
                    $item->brand_name = $item->meta['brand_name'] ?? '';
                    $item->current_price = $item->price;
                    $item->stock_status = 'UNKNOWN';
                    $item->stock_quantity = 0;
                    $item->discount_percentage = 0;
                    $item->price_before_discount = $item->price;
                    $item->discount_amount = 0;
                    $item->product_details = null;
                }

                // حساب المجموع الفرعي للعنصر
                $item->item_subtotal = $item->current_price * $item->quantity;

                return $item;
            });

        $this->cartCount = $this->cartItems->count();
        $this->calculateTotals();
    }

    /**
     * تحديث الكمية - Update Quantity
     */
    public function updateQuantity($cartItemId, $newQuantity)
    {
        try {
            if ($newQuantity < 1) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('invalid_quantity')
                ]);
                return;
            }

            $cartItem = CartWishlist::where('id', $cartItemId)
                ->where('user_id', $this->user->id)
                ->where('type', 'cart')
                ->first();

            if (!$cartItem) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('cart_item_not_found')
                ]);
                return;
            }

            // التحقق من المخزون المتاح
            $productView = ProductView::where('unique_row_id', $cartItem->stock_id)
                ->orWhere('product_id', $cartItem->product_id)
                ->first();

            if ($productView && $productView->stock_quantity < $newQuantity) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => translate_inc('insufficient_stock')
                ]);
                return;
            }

            // تحديث الكمية
            $cartItem->update([
                'quantity' => $newQuantity,
                'subtotal' => $cartItem->price * $newQuantity
            ]);

            $this->loadCart();

            // إرسال حدث لتحديث TopBar
            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('quantity_updated')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_updating_quantity')
            ]);
            Log::error('Update quantity error: ' . $e->getMessage());
        }
    }

    /**
     * زيادة الكمية - Increase Quantity
     */
    public function increaseQuantity($cartItemId)
    {
        $cartItem = $this->cartItems->firstWhere('id', $cartItemId);
        if ($cartItem) {
            $this->updateQuantity($cartItemId, $cartItem->quantity + 1);
        }
    }

    /**
     * تقليل الكمية - Decrease Quantity
     */
    public function decreaseQuantity($cartItemId)
    {
        $cartItem = $this->cartItems->firstWhere('id', $cartItemId);
        if ($cartItem && $cartItem->quantity > 1) {
            $this->updateQuantity($cartItemId, $cartItem->quantity - 1);
        }
    }

    /**
     * حذف عنصر من السلة - Remove Item from Cart
     */
    public function removeItem($cartItemId)
    {
        try {
            $cartItem = CartWishlist::where('id', $cartItemId)
                ->where('user_id', $this->user->id)
                ->where('type', 'cart')
                ->first();

            if ($cartItem) {
                $cartItem->delete();
                
                $this->loadCart();

                // إرسال حدث لتحديث TopBar
                $this->dispatch('cartUpdated')->to('customer.partials.top-bar');

                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => translate_inc('item_removed_from_cart')
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_removing_item')
            ]);
            Log::error('Remove item error: ' . $e->getMessage());
        }
    }

    /**
     * إضافة إلى قائمة الأمنيات - Add to Wishlist
     */
    public function moveToWishlist($cartItemId)
    {
        try {
            $cartItem = CartWishlist::where('id', $cartItemId)
                ->where('user_id', $this->user->id)
                ->where('type', 'cart')
                ->first();

            if ($cartItem) {
                // إضافة إلى قائمة الأمنيات
                add_to_wishlist(
                    $this->user->id,
                    $cartItem->stock_id,
                    $cartItem->product_id
                );

                // حذف من السلة
                $cartItem->delete();

                $this->loadCart();

                // إرسال أحداث لتحديث TopBar
                $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
                $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');

                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => translate_inc('moved_to_wishlist')
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_moving_to_wishlist')
            ]);
            Log::error('Move to wishlist error: ' . $e->getMessage());
        }
    }

    /**
     * تطبيق كوبون الخصم - Apply Coupon
     */
    public function applyCoupon()
    {
        if (empty($this->couponCode)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('please_enter_coupon_code')
            ]);
            return;
        }

        // هنا يمكنك إضافة منطق التحقق من الكوبون من قاعدة البيانات
        // مثال بسيط:
        $validCoupons = [
            'SAVE10' => ['type' => 'percentage', 'value' => 10],
            'SAVE50' => ['type' => 'fixed', 'value' => 50],
            'FREESHIP' => ['type' => 'shipping', 'value' => 0],
        ];

        $coupon = strtoupper($this->couponCode);

        if (isset($validCoupons[$coupon])) {
            $this->appliedCoupon = $validCoupons[$coupon];
            $this->appliedCoupon['code'] = $coupon;
            $this->calculateTotals();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('coupon_applied_successfully')
            ]);
        } else {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('invalid_coupon_code')
            ]);
        }
    }

    /**
     * إزالة كوبون الخصم - Remove Coupon
     */
    public function removeCoupon()
    {
        $this->appliedCoupon = null;
        $this->couponCode = '';
        $this->calculateTotals();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => translate_inc('coupon_removed')
        ]);
    }

    /**
     * حساب المجاميع - Calculate Totals
     */
    public function calculateTotals()
    {
        // حساب المجموع الفرعي
        $this->subtotal = $this->cartItems->sum('item_subtotal');

        // حساب الخصم من الكوبون
        $this->discount = 0;
        if ($this->appliedCoupon) {
            if ($this->appliedCoupon['type'] === 'percentage') {
                $this->discount = ($this->subtotal * $this->appliedCoupon['value']) / 100;
            } elseif ($this->appliedCoupon['type'] === 'fixed') {
                $this->discount = $this->appliedCoupon['value'];
            }
        }

        // حساب الشحن
        $this->shipping = $this->calculateShipping();
        
        // تطبيق خصم الشحن المجاني إذا كان الكوبون من نوع shipping
        if ($this->appliedCoupon && $this->appliedCoupon['type'] === 'shipping') {
            $this->shipping = 0;
        }

        // حساب المجموع بعد الخصم
        $subtotalAfterDiscount = $this->subtotal - $this->discount;

        // حساب الضريبة
        $this->tax = 0;
        // $this->tax = ($subtotalAfterDiscount * $this->taxRate) / 100;

        // حساب الإجمالي النهائي
        $this->total = $subtotalAfterDiscount + $this->tax + $this->shipping;
    }

    /**
     * حساب الشحن - Calculate Shipping
     */
    protected function calculateShipping()
    {
        // شحن مجاني للطلبات أكثر من 500 ريال
        if ($this->subtotal >= 500) {
            return 0;
        }

        // رسوم شحن ثابتة
        return 0;
        // return 30;
    }

    /**
     * إفراغ السلة - Clear Cart
     */
    public function clearCart()
    {
        try {
            CartWishlist::where('user_id', $this->user->id)
                ->where('type', 'cart')
                ->delete();

            $this->loadCart();

            // إرسال حدث لتحديث TopBar
            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('cart_cleared')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_clearing_cart')
            ]);
            Log::error('Clear cart error: ' . $e->getMessage());
        }
    }

    /**
     * الانتقال إلى صفحة الدفع - Proceed to Checkout
     */
    public function proceedToCheckout()
    {
        // dd($this->cartItems);
        if ($this->cartItems->isEmpty()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('cart_is_empty')
            ]);
            return;
        }
 
        // التحقق من توفر المخزون لجميع المنتجات
        foreach ($this->cartItems as $item) {
            // dd(get_product_view($item->stock_id)?->discount??0);
            
   
            if (!check_stocks_qty($item->stock_id, $item->quantity)) {
                    $this->dispatch('notify', [
                                'type' => 'error',
                                'message' => translate_inc('some_items_out_of_stock')
                            ]);
                            return;
            }
        }

        DB::beginTransaction();
        try {
            foreach ($this->cartItems as $item) {
                $orderNumber = 'ORD-' . Str::uuid();

                AdvOrder::create([
                    'organization_id' => get_stock_warehouse($item->stock_id)->organization_id??null,
                    'branch_id' => get_stock_warehouse($item->stock_id)->branch_id??null,
                    'user_id' => $this->user->id,
                    'product_id' => $item->product_id,
                    'order_number' => $orderNumber,
                    'price' => $item->price,
                    // 'price' => $item->price_before_discount,
                    
                    'discount' => get_product_view($item->stock_id)?->discount??0,
                    'offer_price' => $item->price,
                    'offer_discount' =>get_product_view($item->stock_id)?->discount??0,
                    'quantity' => $item->quantity,
                    'ip' => request()->ip(),
                    'status' => 'pending'
                ]);
            }

            // إفراغ السلة بعد إنشاء الطلبات بنجاح
            CartWishlist::where('user_id', $this->user->id)
                ->where('type', 'cart')
                ->delete();

            DB::commit();

            // إرسال حدث لتحديث TopBar
            $this->dispatch('cartUpdated')->to('customer.partials.top-bar');

            session()->flash('success', translate_inc('order_submitted_successfully'));
            
            // الانتقال إلى صفحة الطلبات السابقة
            return redirect()->route('customer.purchase-request.previous');

        } catch (\Exception $e) {
            DB::rollBack();
            
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_submitting_order') . ': ' . $e->getMessage()
            ]);
            
            Log::error('Checkout error: ' . $e->getMessage());
        }
    }

    /**
     * عرض صفحة المنتج - View Product
     */
    public function viewProduct($stockId, $productId)
    {
        return redirect('/customer/products/' . $productId);
    }

    /**
     * عرض المكون - Render Component
     */
    public function render()
    {
        return view('livewire.customer.cart', [
            'cartItems' => $this->cartItems,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'taxRate' => $this->taxRate,
            'shipping' => $this->shipping,
            'total' => $this->total,
            'cartCount' => $this->cartCount,
            'appliedCoupon' => $this->appliedCoupon,
        ])->layout('components.layouts.customer');
    }
}