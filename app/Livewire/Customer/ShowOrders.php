<?php

namespace App\Livewire\Customer;

use App\Models\AdvOrder;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ShowOrders extends Component
{
    public $orderId;
    public $order;
    
    // Modal states
    public $showEditAddressModal = false;
    public $showReportIssueModal = false;
    public $showCancelConfirmModal = false;
    
    // Edit address fields
    public $deliveryName;
    public $deliveryPhone;
    public $deliveryAddress;
    public $deliveryCity;
    public $deliveryNotes;
    
    // Report issue fields
    public $issueType;
    public $issueDescription;
    public $issueTypes = [
        'damaged_product' => 'منتج تالف',
        'wrong_product' => 'منتج خاطئ',
        'missing_items' => 'منتجات ناقصة',
        'delivery_delay' => 'تأخير في التوصيل',
        'other' => 'أخرى'
    ];
    
    public function mount($id)
    {
        $this->orderId = $id;
        $this->loadOrder();
        $this->initializeAddressFields();
    }
    
    public function loadOrder()
    {
        $this->order = AdvOrder::with(['organization', 'branch', 'user', 'product'])
            ->where('id', $this->orderId)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }
    
    public function initializeAddressFields()
    {
        // Load from order or user profile
        $this->deliveryName = $this->order->user->name ?? '';
        $this->deliveryPhone = $this->order->user->phone ?? '';
        $this->deliveryAddress = $this->order->user->address ?? '';
        $this->deliveryCity = $this->order->user->city ?? '';
        $this->deliveryNotes = $this->order->delivery_notes ?? '';
    }
    
    public function trackShipment()
    {
        // Generate tracking URL based on your shipping provider
        $trackingUrl = route('customer.tracking', ['order' => $this->order->order_number]);
        
        $this->dispatch('open-url', url: $trackingUrl);
        
        $this->dispatch('show-notification', [
            'message' => translate_inc('tracking_shipment'),
            'type' => 'info'
        ]);
    }
    
    public function contactDriver()
    {
        // This would typically open a chat or call interface
        $this->dispatch('show-notification', [
            'message' => translate_inc('contacting_driver'),
            'type' => 'success'
        ]);
    }
    
    public function downloadInvoice()
    {
        try {
            // Calculate totals
            $subtotal = ($this->order->price * $this->order->quantity) - $this->order->discount;
            $tax = 0;
            // $tax = $subtotal * 0.15;
            $total = $subtotal + $tax;
            
            // Prepare invoice data
            $invoiceData = [
                'order' => $this->order,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'organization' => $this->order->organization,
                'user' => $this->order->user,
                'product' => $this->order->product,
                'date' => now()->format('Y-m-d'),
            ];
            
            // Generate PDF
            $pdf = Pdf::loadView('pdfs.invoice', $invoiceData);
            
            // Return download response
            return response()->streamDownload(function() use ($pdf) {
                echo $pdf->output();
            }, "invoice-{$this->order->order_number}.pdf");
            
        } catch (\Exception $e) {
            $this->dispatch('show-notification', [
                'message' => translate_inc('invoice_generation_failed'),
                'type' => 'error'
            ]);
        }
    }
    
    public function openCancelModal()
    {
        if (!$this->canCancelOrder()) {
            $this->dispatch('show-notification', [
                'message' => translate_inc('cannot_cancel_order'),
                'type' => 'error'
            ]);
            return;
        }
        
        $this->showCancelConfirmModal = true;
    }
    
    public function cancelOrder()
    {
        if (!$this->canCancelOrder()) {
            $this->dispatch('show-notification', [
                'message' => translate_inc('cannot_cancel_order'),
                'type' => 'error'
            ]);
            return;
        }
        
        try {
            $this->order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => Auth::id(),
                'cancellation_reason' => 'Customer requested cancellation'
            ]);
            
            // Log the cancellation
            logActivity(
                'order_cancelled',
                "Order #{$this->order->order_number} was cancelled by customer.",
                ['order_id' => $this->order->id]
            );
            
            $this->loadOrder();
            $this->showCancelConfirmModal = false;
            
            $this->dispatch('show-notification', [
                'message' => translate_inc('order_cancelled_successfully'),
                'type' => 'success'
            ]);
            
        } catch (\Exception $e) {
            $this->dispatch('show-notification', [
                'message' => translate_inc('cancellation_failed'),
                'type' => 'error'
            ]);
        }
    }
    
    public function openEditAddressModal()
    {
        if (!$this->canEditAddress()) {
            $this->dispatch('show-notification', [
                'message' => translate_inc('cannot_edit_address'),
                'type' => 'error'
            ]);
            return;
        }
        
        $this->showEditAddressModal = true;
    }
    
    public function updateAddress()
    {
        $this->validate([
            'deliveryName' => 'required|string|max:255',
            'deliveryPhone' => 'required|string|max:20',
            'deliveryAddress' => 'required|string|max:500',
            'deliveryCity' => 'required|string|max:100',
            'deliveryNotes' => 'nullable|string|max:500',
        ], [
            'deliveryName.required' => translate_inc('name_required'),
            'deliveryPhone.required' => translate_inc('phone_required'),
            'deliveryAddress.required' => translate_inc('address_required'),
            'deliveryCity.required' => translate_inc('city_required'),
        ]);
        
        try {
            // Update order delivery information
            $this->order->update([
                'delivery_name' => $this->deliveryName,
                'delivery_phone' => $this->deliveryPhone,
                'delivery_address' => $this->deliveryAddress,
                'delivery_city' => $this->deliveryCity,
                'delivery_notes' => $this->deliveryNotes,
            ]);
            
            // Optionally update user profile
            $this->order->user->update([
                'phone' => $this->deliveryPhone,
                'address' => $this->deliveryAddress,
                'city' => $this->deliveryCity,
            ]);
            
            $this->loadOrder();
            $this->showEditAddressModal = false;
            
            $this->dispatch('show-notification', [
                'message' => translate_inc('address_updated_successfully'),
                'type' => 'success'
            ]);
            
        } catch (\Exception $e) {
            $this->dispatch('show-notification', [
                'message' => translate_inc('address_update_failed'),
                'type' => 'error'
            ]);
        }
    }
    
    public function openReportIssueModal()
    {
        $this->showReportIssueModal = true;
        $this->issueType = '';
        $this->issueDescription = '';
    }
    
    public function reportIssue()
    {

        // dd($this->order->id);
        $this->validate([
            'issueType' => 'required|string',
            'issueDescription' => 'required|string|min:10|max:1000',
        ], [
            'issueType.required' => translate_inc('issue_type_required'),
            'issueDescription.required' => translate_inc('issue_description_required'),
            'issueDescription.min' => translate_inc('issue_description_min'),
        ]);
        
        try {
            // Create issue/ticket in database
            \DB::table('report_issues')->insert([
                'order_id' => $this->order->id,
                'reported_by' => Auth::id(),
                'issue_type' => $this->issueType,
                'issue_description' => $this->issueDescription,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Send notification to admin
            // Notification::send($admins, new OrderIssueReported($this->order, $this->issueType));
            
            $this->showReportIssueModal = false;
            
            $this->dispatch('show-notification', [
                'message' => translate_inc('issue_reported_successfully'),
                'type' => 'success'
            ]);
            
        } catch (\Exception $e) {
            dd($e->getMessage());
            $this->dispatch('show-notification', [
                'message' => translate_inc('issue_report_failed'),
                'type' => 'error'
            ]);
        }
    }
    
    public function canCancelOrder()
    {
        return in_array($this->order->status, ['pending', 'processing']);
    }
    
    public function canEditAddress()
    {
        return in_array($this->order->status, ['pending', 'processing']);
    }
    
    public function getStatusColorProperty()
    {
        return match($this->order->status) {
            'completed' => 'green',
            'processing' => 'amber',
            'pending' => 'blue',
            'cancelled' => 'red',
            'failed' => 'red',
            default => 'gray'
        };
    }
    
    public function getProgressPercentageProperty()
    {
        return match($this->order->status) {
            'pending' => 25,
            'processing' => 50,
            'out_for_delivery' => 75,
            'completed' => 100,
            'cancelled' => 0,
            'failed' => 0,
            default => 0
        };
    }

    public function render()
    {
        return view('livewire.customer.show-orders')
            ->layout('components.layouts.customer');
    }
}