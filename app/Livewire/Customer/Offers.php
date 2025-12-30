<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Offer;
use Carbon\Carbon;

class Offers extends Component
{
    public $offers;
    public $locale;

    public function mount()
    {
        $this->locale = app()->getLocale() ?? 'ar';
        $this->loadOffers();
    }

    public function loadOffers()
    {
        // Get valid offers (active and within date range)
        $this->offers = Offer::latest()
            ->get()
            ->map(function ($offer) {
                return [
                    'id' => $offer->id,
                    'title' => $offer->title[$this->locale] ?? $offer->title['ar'] ?? 'عرض خاص',
                    'description' => $offer->description[$this->locale] ?? $offer->description['ar'] ?? '',
                    'total_price' => $offer->total_price,
                    'discount_percentage' => $offer->discount_percentage,
                    
                    'discount_amount' => $offer->discount_amount,
                    'min_order_amount' => $offer->min_order_amount,
                    'end_date' => $offer->end_date,
                    'days_remaining' => $offer->end_date ? Carbon::now()->diffInDays($offer->end_date, false) : null,
                    'image' => $offer->image,
                    'has_percentage_discount' => $offer->discount_percentage > 0,
                    'has_amount_discount' => $offer->discount_amount > 0,
                    'has_free_shipping' => $offer->min_order_amount > 0,
                ];
            });

            // dd($this->offers);
    }

    public function applyOffer($offerId)
    {
        // Logic to apply offer
        $this->dispatch('offer-applied', offerId: $offerId);
        session()->flash('message', 'تم تطبيق العرض بنجاح!');
    }

    public function getDiscountLabel($offer)
    {
        if ($offer['has_percentage_discount']) {
            return "خصم {$offer['discount_percentage']}%";
        } elseif ($offer['has_amount_discount']) {
            return "خصم {$offer['discount_amount']} ريال";
        } elseif ($offer['has_free_shipping']) {
            return "شحن مجاني";
        }
        return "عرض خاص";
    }

    public function getTimeLabel($offer)
    {
        if (!$offer['days_remaining']) {
            return "عرض محدود";
        }
        
        $days = $offer['days_remaining'];
        
        if ($days < 0) {
            return "انتهى العرض";
        } elseif ($days == 0) {
            return "ينتهي اليوم";
        } elseif ($days == 1) {
            return "ينتهي غداً";
        } elseif ($days <= 3) {
            return "ينتهي خلال {$days} أيام";
        } elseif ($days <= 7) {
            return "ينتهي خلال أسبوع";
        } else {
            return "عرض محدود";
        }
    }

    public function getCardColorClass($index)
    {
        $colors = [
            'from-red-50 to-pink-50 border-red-200',
            'from-green-50 to-emerald-50 border-green-200',
            'from-blue-50 to-indigo-50 border-blue-200',
            'from-purple-50 to-violet-50 border-purple-200',
            'from-orange-50 to-amber-50 border-orange-200',
            'from-cyan-50 to-sky-50 border-cyan-200',
        ];
        
        return $colors[$index % count($colors)];
    }

    public function getBadgeColorClass($index)
    {
        $colors = [
            'bg-red-500',
            'bg-green-500',
            'bg-blue-500',
            'bg-purple-500',
            'bg-orange-500',
            'bg-cyan-500',
        ];
        
        return $colors[$index % count($colors)];
    }

    public function getButtonGradientClass($index)
    {
        $gradients = [
            'from-red-500 to-pink-600',
            'from-green-500 to-emerald-600',
            'from-blue-500 to-indigo-600',
            'from-purple-500 to-violet-600',
            'from-orange-500 to-amber-600',
            'from-cyan-500 to-sky-600',
        ];
        
        return $gradients[$index % count($gradients)];
    }

    public function render()
    {
        return view('livewire.customer.offers')
            ->layout('components.layouts.customer');
    }
}