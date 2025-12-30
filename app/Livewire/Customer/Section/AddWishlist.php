<?php

namespace App\Livewire\Customer\Section;

use Livewire\Component;
use App\Models\ProductView;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AddWishlist extends Component
{
    public $stockId;
    public $productId;
    public $isInWishlist = false;
    public $buttonClass = 'absolute top-3 left-3 p-2 bg-white rounded-full shadow-md hover:bg-red-50 transition-all';
    public $iconClass = 'w-5 h-5';
    public $iconColorDefault = 'text-gray-400 hover:text-red-500';
    public $iconColorActive = 'text-red-500';
    public $showAsButton = false;
    public $buttonText = null;
    public $disabled = false;

    protected $listeners = ['wishlistUpdated' => 'checkWishlistStatus'];

    public function mount($stockId, $productId, $buttonClass = null, $iconClass = null, $showAsButton = false, $buttonText = null, $disabled = false)
    {
        $this->stockId = $stockId;
        $this->productId = $productId;
        $this->showAsButton = $showAsButton;
        $this->buttonText = $buttonText ?? translate_inc('add_to_wishlist');
        $this->disabled = $disabled;
        
        if ($buttonClass) {
            $this->buttonClass = $buttonClass;
        }
        
        if ($iconClass) {
            $this->iconClass = $iconClass;
        }
        
        $this->checkWishlistStatus();
    }

    public function checkWishlistStatus()
    {
        if (!Auth::check()) {
            $this->isInWishlist = false;
            return;
        }

        // Check if product is in user's wishlist
        $this->isInWishlist = check_in_wishlist(Auth::id(), $this->productId);
    }

    public function toggleWishlist()
    {
        if (!Auth::check()) {
            session()->flash('error', translate_inc('please_login_first'));
            return redirect()->route('login');
        }

        if ($this->disabled) {
            return;
        }

        try {
            if ($this->isInWishlist) {
                // Remove from wishlist
                $this->removeFromWishlist();
            } else {
                // Add to wishlist
                $this->addToWishlist();
            }
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => translate_inc('error_processing_request')
            ]);
            \Log::error('Wishlist toggle error: ' . $e->getMessage());
        }
    }

    protected function addToWishlist()
    {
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

        add_to_wishlist(
            clientId: Auth::id(),
            stockId: $this->stockId,
            productId: $this->productId
        );

        $this->isInWishlist = true;

        // Notify all components listening to wishlistUpdated
        $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
        
        // Refresh parent component if it exists
        $this->dispatch('wishlistUpdated');
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => translate_inc('product_added_to_wishlist')
        ]);
    }

    protected function removeFromWishlist()
    {
        remove_from_wishlist(Auth::id(), $this->productId);

        $this->isInWishlist = false;

        // Notify all components
        $this->dispatch('wishlistUpdated')->to('customer.partials.top-bar');
        $this->dispatch('wishlistUpdated');
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => translate_inc('product_removed_from_wishlist')
        ]);
    }

    public function render()
    {
        return view('livewire.customer.section.add-wishlist');
    }
}