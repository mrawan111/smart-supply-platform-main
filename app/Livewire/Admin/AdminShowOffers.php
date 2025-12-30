<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Offer;
use Livewire\Attributes\Layout;

class AdminShowOffers extends Component
{
    public $offerId;
    public $offer;
    public $showDeleteModal = false;
    public $showStatusChangeModal = false;
    public $newStatus;

    public function mount($id)
    {
        $this->offerId = $id;
        $this->loadOffer();
    }

    public function loadOffer()
    {
        $this->offer = Offer::with([
            'organization',
            'branch',
            'productChildren.product',
            'productChildren',
            // 'productChildren.size'
        ])->findOrFail($this->offerId);
    }

    public function changeStatus($status)
    {
        $this->newStatus = $status;
        $this->showStatusChangeModal = true;
    }

    public function confirmStatusChange()
    {
        try {
            $this->offer->update(['status' => $this->newStatus]);
            $this->loadOffer();
            $this->showStatusChangeModal = false;
            session()->flash('message', translate_inc('status_updated_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_updating_status'));
        }
    }

    public function confirmDelete()
    {
        $this->showDeleteModal = true;
    }

    public function deleteOffer()
    {
        try {
            $this->offer->delete();
            session()->flash('message', translate_inc('offer_deleted_successfully'));
            return redirect()->route('offers.index');
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_offer'));
            $this->showDeleteModal = false;
        }
    }

    public function calculateProductPrice($child)
    {
        // If custom price is set, use it
        if ($child->pivot->custom_price) {
            return $child->pivot->custom_price * ($child->pivot->custom_qty ?? 1);
        }

        // Start with base price
        $basePrice = $child->price * ($child->pivot->custom_qty ?? 1);

        // Apply custom discount if exists
        if ($child->pivot->custom_discount_percentage) {
            $discount = $basePrice * ($child->pivot->custom_discount_percentage / 100);
            return $basePrice - $discount;
        }

        if ($child->pivot->custom_discount_amount) {
            return max(0, $basePrice - $child->pivot->custom_discount_amount);
        }

        // Apply offer-level discount
        if ($this->offer->discount_percentage) {
            $discount = $basePrice * ($this->offer->discount_percentage / 100);
            return $basePrice - $discount;
        }

        if ($this->offer->discount_amount) {
            return max(0, $basePrice - $this->offer->discount_amount);
        }

        return $basePrice;
    }

    public function calculateTotalDiscount()
    {
        $totalOriginal = 0;
        $totalDiscounted = 0;

        foreach ($this->offer->productChildren as $child) {
            $qty = $child->pivot->custom_qty ?? 1;
            $totalOriginal += $child->price * $qty;
            $totalDiscounted += $this->calculateProductPrice($child);
        }

        return $totalOriginal - $totalDiscounted;
    }

    public function calculateTotalPrice()
    {
        if ($this->offer->total_price) {
            return $this->offer->total_price;
        }

        $total = 0;
        foreach ($this->offer->productChildren as $child) {
            $total += $this->calculateProductPrice($child);
        }

        return $total;
    }

 
    public function render()
    {
        return view('livewire.admin.admin-show-offers', [
            'totalDiscount' => $this->calculateTotalDiscount(),
            'totalPrice' => $this->calculateTotalPrice(),
        ])->layout('components.layouts.admin');
    }
}