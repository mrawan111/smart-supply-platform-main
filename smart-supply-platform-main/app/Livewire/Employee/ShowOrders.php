<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use App\Models\AdvOrder;

class ShowOrders extends Component
{
    public $orderId;
    public $order;
    
    public function mount($id)
    {
        $this->orderId = $id;
        $this->loadOrder();
    }

    public function loadOrder()
    {
        $this->order = AdvOrder::with([
            'organization',
            'branch',
            'user',
            'product'
        ])->where('organization_id',get_user_organization()->organization_id)->findOrFail($this->orderId);
    }

    public function updateOrderStatus($status)
    {
        if ($this->order) {
            $this->order->status = $status;
            $this->order->save();
            
            session()->flash('message', translate_inc('order_status_updated'));
            $this->loadOrder();
        }
    }

    public function deleteOrder()
    {
        if ($this->order) {
            $this->order->delete();
            session()->flash('message', translate_inc('order_deleted'));
            return redirect()->route('employee.orders');
        }
    }

    public function render()
    {
        $statuses = [
            'pending'          => ['bg' => 'yellow', 'color' => 'yellow'],
            'processing'       => ['bg' => 'blue', 'color' => 'blue'],
            'confirmed'        => ['bg' => 'indigo', 'color' => 'indigo'],
            'on_hold'          => ['bg' => 'gray', 'color' => 'gray'],
            'shipped'          => ['bg' => 'teal', 'color' => 'teal'],
            'in_transit'       => ['bg' => 'cyan', 'color' => 'cyan'],
            'out_for_delivery' => ['bg' => 'sky', 'color' => 'sky'],
            'delivered'        => ['bg' => 'emerald', 'color' => 'emerald'],
            'completed'        => ['bg' => 'green', 'color' => 'green'],
            'cancelled'        => ['bg' => 'red', 'color' => 'red'],
            'failed'           => ['bg' => 'rose', 'color' => 'rose'],
            'returned'         => ['bg' => 'orange', 'color' => 'orange'],
            'refunded'         => ['bg' => 'purple', 'color' => 'purple'],
        ];

        return view('livewire.employee.show-orders', [
            'statuses' => $statuses
        ])->layout('components.layouts.employee');
    }
}