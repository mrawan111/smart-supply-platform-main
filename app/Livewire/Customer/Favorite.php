<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\{CartWishlist, ProductView, Category};
use Illuminate\Support\Facades\Auth;

class Favorite extends Component
{
    // خصائص قائمة الأمنيات - Wishlist Properties
    public $wishlistItems = [];
    public $selectedCategory = 'all';
    public $wishlistCount = 0;
    
    // خصائص المستخدم - User Properties
    public $user;
    
    // قوائم الفئات - Categories List
    public $categories = [];
    public $categoriesWithCount = [];

    // إضافة Listeners للتواصل مع TopBar والمكونات الأخرى
    protected $listeners = [
        'wishlistUpdated' => 'loadWishlist',
        'refreshWishlist' => 'loadWishlist'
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

        $this->loadWishlist();
        $this->loadCategories();
    }

    /**
     * تحميل قائمة الأمنيات - Load Wishlist
     */
    public function loadWishlist()
    {
        if (!$this->user) {
            return;
        }

        // الحصول على عناصر قائمة الأمنيات مع تفاصيل المنتجات
        $wishlist = CartWishlist::where('user_id', $this->user->id)
            ->where('type', 'wishlist')
            ->with(['product', 'stock'])
            ->get();

        $this->wishlistItems = $wishlist->map(function ($item) {
            // الحصول على تفاصيل المنتج من ProductView
            $productView = ProductView::where('unique_row_id', $item->stock_id)
                ->orWhere('product_id', $item->product_id)
                ->first();

            if ($productView) {
                $item->product_details = $productView;
                $item->product_name = $productView->product_name;
                $item->product_description = $productView->product_description;
                $item->product_image = $productView->product_image;
                $item->product_price = $productView->product_price;
                $item->category_id = $productView->category_id;
                $item->category_name = $productView->category_name;
                $item->brand_name = $productView->brand_name;
                $item->stock_status = $productView->stock_status;
                $item->stock_quantity = $productView->stock_quantity;
                $item->rating = $productView->rating ?? 0;
                $item->reviews_count = $productView->reviews_count ?? 0;
                $item->discount_percentage = $productView->discount ?? 0;
                
                // حساب السعر قبل الخصم
                if ($item->discount_percentage > 0) {
                    $item->price_before_discount = $item->product_price / (1 - ($item->discount_percentage / 100));
                    $item->discount_amount = $item->price_before_discount - $item->product_price;
                    $item->has_discount = true;
                } else {
                    $item->price_before_discount = $item->product_price;
                    $item->discount_amount = 0;
                    $item->has_discount = false;
                }
            } else {
                // المنتج غير متوفر
                $item->product_name = translate_inc('product_not_available');
                $item->product_image = null;
                $item->product_price = 0;
                $item->category_id = null;
                $item->category_name = translate_inc('unknown');
                $item->stock_status = 'UNKNOWN';
                $item->stock_quantity = 0;
                $item->has_discount = false;
            }

            return $item;
        })->filter(function ($item) {
            // فلترة حسب الفئة المختارة
            if ($this->selectedCategory === 'all') {
                return true;
            }
            return $item->category_id == $this->selectedCategory;
        });

        $this->wishlistCount = $this->wishlistItems->count();
        $this->calculateCategoriesCount();
    }

    /**
     * تحميل الفئات - Load Categories
     */
    public function loadCategories()
    {
        $this->categories = Category::select('id', 'name')
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();
    }

    /**
     * حساب عدد المنتجات لكل فئة - Calculate Categories Count
     */
    public function calculateCategoriesCount()
    {
        $allItems = CartWishlist::where('user_id', $this->user->id)
            ->where('type', 'wishlist')
            ->get()
            ->map(function ($item) {
                $productView = ProductView::where('unique_row_id', $item->stock_id)
                    ->orWhere('product_id', $item->product_id)
                    ->first();
                
                return $productView ? [
                    'category_id' => $productView->category_id,
                    'category_name' => $productView->category_name
                ] : null;
            })
            ->filter();

        $this->categoriesWithCount = $allItems->groupBy('category_id')
            ->map(function ($items, $categoryId) {
                return [
                    'id' => $categoryId,
                    'name' => $items->first()['category_name'],
                    'count' => $items->count()
                ];
            })
            ->values();
    }

    /**
     * تغيير الفئة المختارة - Change Selected Category
     */
    public function filterByCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->loadWishlist();
    }

    /**
     * حذف من قائمة الأمنيات - Remove from Wishlist
     */
    public function removeFromWishlist($wishlistItemId)
    {
        try {
            $wishlistItem = CartWishlist::where('id', $wishlistItemId)
                ->where('user_id', $this->user->id)
                ->where('type', 'wishlist')
                ->first();

            if ($wishlistItem) {
                $wishlistItem->delete();
                
                $this->loadWishlist();

                // إرسال حدث لتحديث TopBar
                $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');

                $this->dispatch('notify', [
                    'type' => 'success',
                    'message' => translate_inc('removed_from_wishlist')
                ]);
            }

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_removing_from_wishlist')
            ]);
            \Log::error('Remove from wishlist error: ' . $e->getMessage());
        }
    }

    /**
     * إضافة إلى السلة من قائمة الأمنيات - Add to Cart from Wishlist
     */
  public function addToCartFromWishlist($wishlistItemId, $removeAfterAdd = false)
{
    // dd('sdasd');
    try {
        // التحقق من وجود العنصر في قائمة الأمنيات
        $wishlistItem = CartWishlist::where('id', $wishlistItemId)
            ->where('user_id', $this->user->id)
            ->where('type', 'wishlist')
            ->first();

        if (!$wishlistItem) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('item_not_found')
            ]);
            return;
        }

        // dd('s');
        // الحصول على تفاصيل المنتج
        $productView = ProductView::where('unique_row_id', $wishlistItem->stock_id)
            ->orWhere('product_id', $wishlistItem->product_id)
            ->first();
        // dd('ss');

        if (!$productView) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('product_not_found')
            ]);
            return;
        }
        // dd('sss');

        // التحقق من حالة المخزون
        if ($productView->stock_status === 'OUT_OF_STOCK') {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('product_out_of_stock')
            ]);
            return;
        }
        // dd('ssss');

        // إضافة المنتج إلى السلة
        add_to_cart(
            clientId: $this->user->id,
            productId: $wishlistItem->product_id,
            quantity: 1, // يمكنك تعديل الكمية حسب الحاجة
            price: $productView->product_price,
            stockId: $wishlistItem->stock_id,
            meta: [
                'product_name'   => $productView->product_name,
                'product_image'  => $productView->product_image,
                'category_name'  => $productView->category_name,
                'brand_name'     => $productView->brand_name,
            ]
        );
 
        // حذف من قائمة الأمنيات إذا طُلب ذلك
        if ($removeAfterAdd) {
            $wishlistItem->delete();
            $this->loadWishlist();
        }

        // تحديث الواجهة
        $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
        if ($removeAfterAdd) {
            $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
        }

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => translate_inc('added_to_cart')
        ]);
    } catch (\Exception $e) {
        \Log::error('Add to cart from wishlist error: ' . $e->getMessage());
        $this->dispatch('notify', [
            'type' => 'error',
            'message' => translate_inc('error_adding_to_cart')
        ]);
    }
}

    /**
     * إضافة جميع العناصر إلى السلة - Add All to Cart
     */
public function addAllToCart($removeAfterAdd = false)
{
    try {
        $addedCount = 0;
        $failedCount = 0;

        foreach ($this->wishlistItems as $item) {
            try {
                // التحقق من صحة بيانات العنصر
                if (!$item->product_id) {
                    $failedCount++;
                    continue;
                }

                // الحصول على تفاصيل المنتج
                $productView = ProductView::where(function ($query) use ($item) {
                        $query->where('unique_row_id', $item->stock_id)
                              ->orWhere('product_id', $item->product_id);
                    })
                    ->first();

                if (!$productView) {
                    $failedCount++;
                    continue;
                }

                // التحقق من توفر المنتج
                if ($productView->stock_status === 'OUT_OF_STOCK') {
                    $failedCount++;
                    continue;
                }

                // إضافة المنتج إلى السلة
                add_to_cart(
                    clientId: $this->user->id,
                    productId: $item->product_id,
                    quantity: 1, // يمكن تغييره إذا أردت دعم كميات مختلفة
                    price: $productView->product_price,
                    stockId: $item->stock_id,
                    meta: [
                        'product_name'   => $productView->product_name,
                        'product_image'  => $productView->product_image,
                        'category_name'  => $productView->category_name,
                        'brand_name'     => $productView->brand_name,
                    ]
                );

                // حذف العنصر من قائمة الأمنيات إن طُلب
                if ($removeAfterAdd) {
                    $item->delete();
                }

                $addedCount++;
            } catch (\Exception $e) {
                $failedCount++;
                \Log::error('Error adding wishlist item to cart: ' . $e->getMessage());
            }
        }

        // تحديث TopBar
        $this->dispatch('cartUpdated')->to('customer.partials.top-bar');
        if ($removeAfterAdd) {
            $this->loadWishlist();
            $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
        }

        // إرسال إشعارات حسب النتيجة
        if ($addedCount > 0) {
            $message = translate_inc('items_added_to_cart') . ' (' . $addedCount . ')';
            if ($failedCount > 0) {
                $message .= ' - ' . translate_inc('some_items_failed') . ' (' . $failedCount . ')';
            }

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => $message
            ]);
        } else {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('no_items_added')
            ]);
        }

    } catch (\Exception $e) {
        \Log::error('Add all to cart error: ' . $e->getMessage());
        $this->dispatch('notify', [
            'type' => 'error',
            'message' => translate_inc('error_adding_items')
        ]);
    }
}

    /**
     * إفراغ قائمة الأمنيات - Clear Wishlist
     */
    public function clearWishlist()
    {
        try {
            CartWishlist::where('user_id', $this->user->id)
                ->where('type', 'wishlist')
                ->delete();

            $this->loadWishlist();

            // إرسال حدث لتحديث TopBar
            $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => translate_inc('wishlist_cleared')
            ]);

        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_clearing_wishlist')
            ]);
            \Log::error('Clear wishlist error: ' . $e->getMessage());
        }
    }

    /**
     * الانتقال إلى تفاصيل المنتج - Go to Product Details
     */
    public function viewProduct($stockId, $productId)
    {
        return redirect('/customer/products/'.$productId);
    }

    /**
     * عرض المكون - Render Component
     */
    public function render()
    {
        return view('livewire.customer.favorite', [
            'wishlistItems' => $this->wishlistItems,
            'wishlistCount' => $this->wishlistCount,
            'categories' => $this->categories,
            'categoriesWithCount' => $this->categoriesWithCount,
            'selectedCategory' => $this->selectedCategory,
        ])->layout('components.layouts.customer');
    }
}