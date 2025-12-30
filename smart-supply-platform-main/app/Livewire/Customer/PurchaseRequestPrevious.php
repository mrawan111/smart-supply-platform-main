<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AdvOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseRequestPrevious extends Component
{
    use WithPagination;

    public $statusFilter = 'all';
    public $editOfferPrices = [];
    public $editDiscounts = [];
    public $editQuantities = [];

    // Status counts
    public $allCount = 0;
    public $pendingCount = 0;
    public $approvedCount = 0;
    public $processingCount = 0;
    public $completedCount = 0;
    public $cancelledCount = 0;

    public function mount()
    {
        $this->loadStatusCounts();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function loadStatusCounts()
    {
        $userId = Auth::id();
        
        $this->allCount = AdvOrder::where('user_id', $userId)->count();
        $this->pendingCount = AdvOrder::where('user_id', $userId)->where('status', 'pending')->count();
        $this->approvedCount = AdvOrder::where('user_id', $userId)->where('status', 'approved')->count();
        $this->processingCount = AdvOrder::where('user_id', $userId)->where('status', 'processing')->count();
        $this->completedCount = AdvOrder::where('user_id', $userId)->where('status', 'completed')->count();
        $this->cancelledCount = AdvOrder::where('user_id', $userId)->where('status', 'cancelled')->count();
    }

    public function updateOrderItem($orderId)
    {
        $order = AdvOrder::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->whereNotIn('status', ['processing', 'completed'])
            ->first();
            // dd($order );

        if (!$order) {
            session()->flash('error', translate_inc('cannot_edit_this_order'));
            return;
        }

        try {
            $updateData = [];

            if (isset($this->editOfferPrices[$orderId]) && $this->editOfferPrices[$orderId] != '') {
                $updateData['price'] = max(0, (float)$this->editOfferPrices[$orderId]);
            }

            if (isset($this->editDiscounts[$orderId]) && $this->editDiscounts[$orderId] != '') {
                $updateData['discount'] = max(0, min(100, (float)$this->editDiscounts[$orderId]));
            }

            if (isset($this->editQuantities[$orderId]) && $this->editQuantities[$orderId] != '') {
                $updateData['quantity'] = max(1, (int)$this->editQuantities[$orderId]);
            }

            if (!empty($updateData)) {
                $order->update($updateData);
                
                // Clear the edited fields
                unset($this->editOfferPrices[$orderId]);
                unset($this->editDiscounts[$orderId]);
                unset($this->editQuantities[$orderId]);

                session()->flash('message', translate_inc('order_item_updated_successfully'));
            }
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_updating_order_item'));
        }
    }

    public function removeOrderItem($orderId)
    {
        $order = AdvOrder::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->whereNotIn('status', ['processing', 'completed'])
            ->first();

        if (!$order) {
            session()->flash('error', translate_inc('cannot_remove_this_item'));
            return;
        }

        try {
            $orderNumber = $order->order_number;
            $order->delete();

            // Check if this was the last item in the order
            $remainingItems = AdvOrder::where('order_number', $orderNumber)
                ->where('user_id', Auth::id())
                ->count();

            if ($remainingItems === 0) {
                session()->flash('message', translate_inc('order_removed_completely'));
            } else {
                session()->flash('message', translate_inc('order_item_removed_successfully'));
            }

            $this->loadStatusCounts();
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_removing_order_item'));
        }
    }

    public function cancelOrder($orderNumber)
    {
        try {
            $updated = AdvOrder::where('order_number', $orderNumber)
                ->where('user_id', Auth::id())
                ->whereNotIn('status', ['processing', 'completed'])
                ->update(['status' => 'cancelled']);

            if ($updated) {
                session()->flash('message', translate_inc('order_cancelled_successfully'));
                $this->loadStatusCounts();
            } else {
                session()->flash('error', translate_inc('cannot_cancel_this_order'));
            }
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_cancelling_order'));
        }
    }

    public function getOrdersProperty()
    {
        $query = AdvOrder::where('user_id', Auth::id())
            ->with(['organization', 'branch', 'product']);

        // Apply status filter
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->groupBy('order_number');
    }

    public function render()
    {
        // dd( $this->orders);
        return view('livewire.customer.purchase-request-previous', [
            'orders' => $this->orders
        ])->layout('components.layouts.customer');
    }
}