<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Offer;
use Carbon\Carbon;

class ShowOffers extends Component
{
    public $offer;
    public $offerId;
    public $locale;
    public $relatedOffers;
    public $offerProducts;
    public $daysRemaining;
    public $hoursRemaining;
    public $isExpired = false;

    public function mount($id)
    {
        $this->offerId = $id;
        $this->locale = app()->getLocale() ?? 'ar';
        $this->loadOffer();
    }

    public function loadOffer()
    {
        $this->offer = Offer::with(['products', 'productChildren', 'branch'])
            ->findOrFail($this->offerId);

        // Check if offer is expired
        if (!$this->offer->isValid()) {
            $this->isExpired = true;
        }

        // Calculate time remaining
        if ($this->offer->end_date) {
            $now = Carbon::now();
            $endDate = Carbon::parse($this->offer->end_date);
            
            if ($endDate->isFuture()) {
                $this->daysRemaining = $now->diffInDays($endDate);
                $this->hoursRemaining = $now->diffInHours($endDate) % 24;
            } else {
                $this->isExpired = true;
            }
        }

        // Load offer products
        $this->offerProducts = $this->offer->productChildren()
            ->with('product')
            ->get()
            ->map(function ($productChild) {
                $originalPrice = $productChild->price ?? 0;
                $discountedPrice = $originalPrice;

                // Calculate discounted price
                if ($productChild->pivot->custom_price) {
                    $discountedPrice = $productChild->pivot->custom_price;
                } elseif ($productChild->pivot->custom_discount_percentage) {
                    $discountedPrice = $originalPrice * (1 - $productChild->pivot->custom_discount_percentage / 100);
                } elseif ($productChild->pivot->custom_discount_amount) {
                    $discountedPrice = $originalPrice - $productChild->pivot->custom_discount_amount;
                } elseif ($this->offer->discount_percentage) {
                    $discountedPrice = $originalPrice * (1 - $this->offer->discount_percentage / 100);
                }

                return [
                    'id' => $productChild->id,
                    'name' => $productChild->product->name[$this->locale] ?? $productChild->product->name['ar'] ?? 'منتج',
                    'description' => $productChild->product->description[$this->locale] ?? '',
                    'original_price' => $originalPrice,
                    'discounted_price' => max(0, $discountedPrice),
                    'savings' => $originalPrice - $discountedPrice,
                    'savings_percentage' => $originalPrice > 0 ? (($originalPrice - $discountedPrice) / $originalPrice * 100) : 0,
                    'image' => $productChild->image ?? $productChild->product->image ?? null,
                    'stock' => $productChild->quantity ?? 0,
                ];
            });

        // Load related offers
        $this->relatedOffers = Offer::valid()
            ->where('id', '!=', $this->offerId)
            ->where('organization_id', $this->offer->organization_id)
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($offer) {
                return [
                    'id' => $offer->id,
                    'title' => $offer->title[$this->locale] ?? $offer->title['ar'] ?? 'عرض خاص',
                    'description' => $offer->description[$this->locale] ?? $offer->description['ar'] ?? '',
                    'discount_percentage' => $offer->discount_percentage,
                    'image' => $offer->image,
                ];
            });
    }

    public function addToCart($productId)
    {
        // Add product to cart logic
        $this->dispatch('product-added-to-cart', productId: $productId);
        session()->flash('cart-message', 'تمت إضافة المنتج إلى السلة بنجاح!');
    }

    public function applyOffer()
    {
        if ($this->isExpired) {
            session()->flash('error', 'عذراً، هذا العرض منتهي الصلاحية');
            return;
        }

        $this->dispatch('offer-applied', offerId: $this->offerId);
        session()->flash('success', 'تم تطبيق العرض بنجاح!');
    }

    public function shareOffer()
    {
        $url = route('offers.show', $this->offerId);
        $this->dispatch('share-offer', url: $url);
    }

    public function getTitle()
    {
        return $this->offer->title[$this->locale] ?? $this->offer->title['ar'] ?? 'عرض خاص';
    }

    public function getDescription()
    {
        return $this->offer->description[$this->locale] ?? $this->offer->description['ar'] ?? '';
    }

    public function render()
    {
        return view('livewire.customer.show-offers')
            ->layout('components.layouts.customer');
    }
}