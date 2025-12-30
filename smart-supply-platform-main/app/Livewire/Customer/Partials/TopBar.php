<?php

namespace App\Livewire\Customer\Partials;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\CartWishlist;

class TopBar extends Component
{
    public $cart_count = 0;
    public $wishlist_count = 0;

    // إضافة Listeners لتحديث العداد
    protected $listeners = [
        'cartUpdated' => 'updateCartCount',
        'wishlistUpdated' => 'updateWishlistCount'
    ];

    /**
     * تهيئة المكون - Component Initialization
     */
    public function mount()
    {
        $this->updateCartCount();
        $this->updateWishlistCount();
    }

    /**
     * تحديث عدد السلة - Update Cart Count
     */
    public function updateCartCount()
    {
        if (Auth::check()) {
            $this->cart_count = CartWishlist::where('user_id', Auth::id())
                ->where('type', 'cart')
                ->count();
        } else {
            $this->cart_count = 0;
        }
    }

    /**
     * تحديث عدد قائمة الأمنيات - Update Wishlist Count
     */
    public function updateWishlistCount()
    {
        if (Auth::check()) {
            $this->wishlist_count = CartWishlist::where('user_id', Auth::id())
                ->where('type', 'wishlist')
                ->count();
        } else {
            $this->wishlist_count = 0;
        }
    }

    /**
     * تسجيل الخروج - Logout
     */
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        
        return redirect('/');
    }

    /**
     * عرض المكون - Render Component
     */
    public function render()
    {
        return view('livewire.customer.partials.top-bar');
    }
}