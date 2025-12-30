<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AdvOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Orders extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';
    
    // Status counts
    public $allCount = 0;
    public $pendingCount = 0;
    public $approvedCount = 0;
    public $processingCount = 0;
    public $completedCount = 0;
    public $cancelledCount = 0;
    public $shippingCount = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all']
    ];

    public function mount()
    {
        $this->loadStatusCounts();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function loadStatusCounts()
    {
        $userId = Auth::id();
        
        $this->allCount = AdvOrder::where('user_id', $userId)
            ->select('order_number')
            ->distinct()
            ->count();
            
        $this->pendingCount = AdvOrder::where('user_id', $userId)
            ->where('status', 'pending')
            ->select('order_number')
            ->distinct()
            ->count();
            
        $this->approvedCount = AdvOrder::where('user_id', $userId)
            ->where('status', 'approved')
            ->select('order_number')
            ->distinct()
            ->count();
            
        $this->processingCount = AdvOrder::where('user_id', $userId)
            ->where('status', 'processing')
            ->select('order_number')
            ->distinct()
            ->count();
            
        $this->completedCount = AdvOrder::where('user_id', $userId)
            ->where('status', 'completed')
            ->select('order_number')
            ->distinct()
            ->count();
            
        $this->cancelledCount = AdvOrder::where('user_id', $userId)
            ->where('status', 'cancelled')
            ->select('order_number')
            ->distinct()
            ->count();
            
        $this->shippingCount = AdvOrder::where('user_id', $userId)
            ->where('status', 'shipping')
            ->select('order_number')
            ->distinct()
            ->count();
    }

    public function getOrdersProperty()
    {
        // First, get distinct order numbers with filters
        $orderNumbersQuery = AdvOrder::where('user_id', Auth::id())
            ->select('order_number', DB::raw('MAX(created_at) as latest_date'));

        // Apply search filter
        if ($this->search) {
            $orderNumbersQuery->where(function($q) {
                $q->where('order_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('product', function($productQuery) {
                      $productQuery->where('product_name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('organization', function($orgQuery) {
                      $orgQuery->where('name', 'like', '%' . $this->search . '%');
                  })
                  ->orWhereHas('branch', function($branchQuery) {
                      $branchQuery->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Apply status filter
        if ($this->statusFilter !== 'all') {
            $orderNumbersQuery->where('status', $this->statusFilter);
        }

        // Get paginated order numbers
        $orderNumbers = $orderNumbersQuery
            ->groupBy('order_number')
            ->orderBy('latest_date', 'desc')
            ->paginate(10);

        // Get all orders for these order numbers
        $ordersCollection = AdvOrder::where('user_id', Auth::id())
            ->whereIn('order_number', $orderNumbers->pluck('order_number'))
            ->with(['organization', 'branch', 'product'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('order_number');

        // Attach pagination to the collection
        $ordersCollection->pagination = $orderNumbers;

        return $ordersCollection;
    }

    public function cancelOrder($orderNumber)
    {
        try {
            $updated = AdvOrder::where('order_number', $orderNumber)
                ->where('user_id', Auth::id())
                ->whereNotIn('status', ['processing', 'completed', 'shipping'])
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

    public function reorder($orderNumber)
    {
        try {
            $orders = AdvOrder::where('order_number', $orderNumber)
                ->where('user_id', Auth::id())
                ->get();

            if ($orders->isEmpty()) {
                session()->flash('error', translate_inc('order_not_found'));
                return;
            }

            // Generate new order number
            $newOrderNumber = 'ORD-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            foreach ($orders as $order) {
                AdvOrder::create([
                    'user_id' => Auth::id(),
                    'order_number' => $newOrderNumber,
                    'product_id' => $order->product_id,
                    'organization_id' => $order->organization_id,
                    'branch_id' => $order->branch_id,
                    'quantity' => $order->quantity,
                    'price' => $order->price,
                    'offer_price' => $order->offer_price,
                    'discount' => $order->discount,
                    'offer_discount' => $order->offer_discount,
                    'status' => 'pending',
                ]);
            }

            session()->flash('message', translate_inc('order_reordered_successfully'));
            $this->loadStatusCounts();
            
            return redirect()->route('customer.purchase-request.previous');
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_reordering'));
        }
    }

    public function clearSearch()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.customer.orders', [
            'orders' => $this->orders
        ])->layout('components.layouts.customer');
    }
}