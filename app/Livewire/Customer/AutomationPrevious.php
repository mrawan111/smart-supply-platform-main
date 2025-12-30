<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Models\ProductAlert;
use Illuminate\Support\Facades\Auth;

class AutomationPrevious extends Component
{
    use WithPagination;
    
    // Filters
    public $searchTerm = '';
    public $statusFilter = 'all'; // all, pending, processed, cancelled
    public $typeFilter = 'all'; // all, buy, sell
    public $sortBy = 'latest'; // latest, oldest, price_high, price_low
    public $perPage = 15;
    
    // Selected alert for details modal
    public $selectedAlert = null;
    public $showDetailsModal = false;
    
    protected $queryString = [
        'searchTerm' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'typeFilter' => ['except' => 'all'],
        'sortBy' => ['except' => 'latest']
    ];
    
    public function mount()
    {
        //
    }
    
    public function updatingSearchTerm()
    {
        $this->resetPage();
    }
    
    public function updatingStatusFilter()
    {
        $this->resetPage();
    }
    
    public function updatingTypeFilter()
    {
        $this->resetPage();
    }
    
    public function updatingSortBy()
    {
        $this->resetPage();
    }
    
    /**
     * Get all product alerts with filters
     */
    #[Computed]
    public function alerts()
    {
        $query = ProductAlert::with(['product', 'organization', 'branch', 'user'])
            ->where('user_id', Auth::id());
        
        // Search filter
        if (!empty($this->searchTerm)) {
            $query->whereHas('product', function($q) {
                $searchTerm = $this->searchTerm;
                $q->where('parent_product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('parent_product_name->ar', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->en', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_name->ar', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        // Status filter
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }
        
        // Type filter
        if ($this->typeFilter !== 'all') {
            $query->where('type', $this->typeFilter);
        }
        
        // Sorting
        switch ($this->sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        return $query->paginate($this->perPage);
    }
    
    /**
     * Get statistics summary
     */
    #[Computed]
    public function statistics()
    {
        $userId = Auth::id();
        
        return [
            'total' => ProductAlert::where('user_id', $userId)->count(),
            'pending' => ProductAlert::where('user_id', $userId)->where('status', 'pending')->count(),
            'processed' => ProductAlert::where('user_id', $userId)->where('status', 'processed')->count(),
            'cancelled' => ProductAlert::where('user_id', $userId)->where('status', 'cancelled')->count(),
            'total_orders' => ProductAlert::where('user_id', $userId)->sum('order_it'),
        ];
    }
    
    /**
     * Show alert details in modal
     */
    public function viewDetails($alertId)
    {
        $this->selectedAlert = ProductAlert::with(['product', 'organization', 'branch'])
            ->where('user_id', Auth::id())
            ->findOrFail($alertId);
        
        $this->showDetailsModal = true;
    }
    
    /**
     * Close details modal
     */
    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->selectedAlert = null;
    }
    
    /**
     * Cancel an alert
     */
    public function cancelAlert($alertId)
    {
        try {
            $alert = ProductAlert::where('user_id', Auth::id())
                ->where('id', $alertId)
                ->where('status', 'pending')
                ->firstOrFail();
            
            $alert->update(['status' => 'cancelled']);
            
            session()->flash('success', translate_inc('alert_cancelled_successfully'));
            
            // Refresh the alerts list
            unset($this->alerts);
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_cancelling_alert'));
        }
    }
    
    /**
     * Reactivate a cancelled alert
     */
    public function reactivateAlert($alertId)
    {
        try {
            $alert = ProductAlert::where('user_id', Auth::id())
                ->where('id', $alertId)
                ->where('status', 'cancelled')
                ->firstOrFail();
            
            $alert->update(['status' => 'pending']);
            
            session()->flash('success', translate_inc('alert_reactivated_successfully'));
            
            // Refresh the alerts list
            unset($this->alerts);
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_reactivating_alert'));
        }
    }
    
    /**
     * Delete an alert
     */
    public function deleteAlert($alertId)
    {
        try {
            $alert = ProductAlert::where('user_id', Auth::id())
                ->where('id', $alertId)
                ->firstOrFail();
            
            $alert->delete();
            
            session()->flash('success', translate_inc('alert_deleted_successfully'));
            
            // Refresh the alerts list
            unset($this->alerts);
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_alert'));
        }
    }
    
    public function render()
    {
        return view('livewire.customer.automation-previous')
            ->layout('components.layouts.customer');
    }
}