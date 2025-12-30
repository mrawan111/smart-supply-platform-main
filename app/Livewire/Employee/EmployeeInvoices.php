<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Invoice;
use App\Models\AdvOrder;
use App\Models\User;
use App\Models\Product;
use App\Models\Payment;
use App\Models\PaymentIntegration;
use Illuminate\Support\Facades\DB;

class EmployeeInvoices extends Component
{
    use WithPagination;

    // Filter properties
    public $search = '';
    public $statusFilter = 'all';
    public $dateFrom = '';
    public $dateTo = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    // Modal properties
    public $selectedInvoice = null;
    public $showInvoiceModal = false;
    public $showPaymentModal = false;
    public $showCreateModal = false;
    
    // Payment properties
    public $paymentAmount = 0;
    public $paymentMethodId = '';
    public $paymentMethod = '';
    public $paymentDate = '';
    public $referenceNumber = '';
    public $paymentNotes = '';
    public $paymentIntegrations = [];

    // Create invoice properties
    public $customerId = '';
    public $orderId = '';
    public $amount = 0;
    public $dueDate = '';
    public $details = '';
    public $customers = [];
    public $orders = [];
    public $availableOrders = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
    ];

    protected $rules = [
        'orderId' => 'required|exists:adv_orders,id',
        'amount' => 'required|numeric|min:0.01',
        'dueDate' => 'nullable|date|after_or_equal:today',
        'details' => 'nullable|string|max:1000',
    ];

    public function mount()
    {
        $this->dateFrom = now()->subMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->paymentDate = now()->format('Y-m-d');
        $this->loadCustomers();
        $this->loadPaymentIntegrations();
    }

    public function loadCustomers()
    {
        $organizationId = get_user_organization()->organization_id;
        $this->customers = User::select('id', 'name', 'email')->get();
    }

    public function loadPaymentIntegrations()
    {
        $organizationId = get_user_organization()->organization_id;
        $this->paymentIntegrations = PaymentIntegration::where('is_active', true)
            ->select('id', 'name', 'slug')
            ->get();
            // where('organization_id', $organizationId)
            // ->
    }

    public function updatedCustomerId($value)
    {
        if ($value) {
            $organizationId = get_user_organization()->organization_id;
            $this->availableOrders = AdvOrder::with('product')
                ->where('user_id', $value)
                ->where('organization_id', $organizationId)
                ->whereDoesntHave('invoice')
                ->select('id', 'order_number', 'product_id', 'quantity', 'price', 'discount')
                ->get();
            
            $this->orderId = '';
            $this->amount = 0;
        }
    }

    public function updatedOrderId($value)
    {
        if ($value) {
            $order = AdvOrder::find($value);
            if ($order) {
                $this->amount = ($order->quantity * $order->price) - $order->discount;
            }
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function sortByColumn($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function openCreateModal()
    {
        $this->reset(['customerId', 'orderId', 'amount', 'dueDate', 'details', 'availableOrders']);
        $this->loadCustomers();
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->reset(['customerId', 'orderId', 'amount', 'dueDate', 'details', 'availableOrders']);
        $this->resetValidation();
    }

    public function createInvoice()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;
                
                // Generate invoice number
                $lastInvoice = Invoice::where('organization_id', $organizationId)
                    ->latest('id')
                    ->first();
                
                $invoiceNumber = $lastInvoice 
                    ? 'INV-' . str_pad((int)substr($lastInvoice->invoice_number, 4) + 1, 6, '0', STR_PAD_LEFT)
                    : 'INV-000001';

                Invoice::create([
                    'invoice_number' => $invoiceNumber,
                    'order_id' => $this->orderId,
                    'organization_id' => $organizationId,
                    'amount' => $this->amount,
                    'paid_amount' => 0,
                    'status' => 'unpaid',
                    'due_date' => $this->dueDate ?: null,
                    'details' => $this->details ?: null,
                ]);
            });

            session()->flash('success', translate_inc('invoice_created_successfully'));
            $this->closeCreateModal();
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_creating_invoice'));
        }
    }

    public function viewInvoice($invoiceId)
    {
        $this->selectedInvoice = Invoice::with(['order.product', 'order.user', 'branch', 'payments'])
            ->findOrFail($invoiceId);
        $this->showInvoiceModal = true;
    }

    public function closeInvoiceModal()
    {
        $this->showInvoiceModal = false;
        $this->selectedInvoice = null;
    }

    public function openPaymentModal($invoiceId)
    {
        $this->selectedInvoice = Invoice::findOrFail($invoiceId);
        $this->paymentAmount = $this->selectedInvoice->amount - $this->selectedInvoice->paid_amount;
        $this->paymentDate = now()->format('Y-m-d');
        $this->reset(['paymentMethodId', 'paymentMethod', 'referenceNumber', 'paymentNotes']);
        $this->showPaymentModal = true;
        $this->showInvoiceModal = false;
    }

    public function closePaymentModal()
    {
        $this->showPaymentModal = false;
        $this->selectedInvoice = null;
        $this->reset(['paymentAmount', 'paymentMethodId', 'paymentMethod', 'referenceNumber', 'paymentNotes']);
    }

    public function recordPayment()
    {
        $this->validate([
            'paymentAmount' => 'required|numeric|min:0.01|max:' . ($this->selectedInvoice->amount - $this->selectedInvoice->paid_amount),
            'paymentDate' => 'required|date',
            'paymentMethod' => 'nullable|string|max:255',
            'referenceNumber' => 'nullable|string|max:255',
            'paymentNotes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () {
                $organizationId = get_user_organization()->organization_id;
                $branchId = auth()->user()->branch_id ?? null;
                
                // Generate payment number
                $lastPayment = Payment::where('organization_id', $organizationId)
                    ->latest('id')
                    ->first();
                
                $paymentNumber = $lastPayment 
                    ? 'PAY-' . str_pad((int)substr($lastPayment->payment_number, 4) + 1, 6, '0', STR_PAD_LEFT)
                    : 'PAY-000001';

                // Create payment record
                Payment::create([
                    'payment_number' => $paymentNumber,
                    'invoice_id' => $this->selectedInvoice->id,
                    'organization_id' => $organizationId,
                    // 'branch_id' => $branchId,
                    // 'payment_integration_id' => $this->paymentMethodId ?: null,
                    'payment_method' => $this->paymentMethod ?: null,
                    'amount' => $this->paymentAmount,
                    'payment_date' => $this->paymentDate,
                    'reference_number' => $this->referenceNumber ?: null,
                    'notes' => $this->paymentNotes ?: null,
                    'created_by' => auth()->id(),
                ]);

                // Update invoice
                $newPaidAmount = $this->selectedInvoice->paid_amount + $this->paymentAmount;
                
                $this->selectedInvoice->update([
                    'paid_amount' => $newPaidAmount,
                    'status' => $newPaidAmount >= $this->selectedInvoice->amount ? 'paid' : 'partial',
                ]);
            });

            session()->flash('success', translate_inc('payment_recorded_successfully'));
            $this->closePaymentModal();
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_recording_payment') . ': ' . $e->getMessage());
        }
    }

    public function deleteInvoice($invoiceId)
    {
        try {
            $invoice = Invoice::findOrFail($invoiceId);
            
            if ($invoice->paid_amount > 0) {
                session()->flash('error', translate_inc('cannot_delete_invoice_with_payments'));
                return;
            }

            $invoice->delete();
            session()->flash('success', translate_inc('invoice_deleted_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_invoice'));
        }
    }

    public function exportInvoices()
    {
        // Add export logic here (CSV, PDF, Excel)
        session()->flash('success', translate_inc('invoices_exported_successfully'));
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $all_orders = AdvOrder::with('product')
            ->where('organization_id', $organizationId)
            ->whereDoesntHave('invoice')
            ->select('id', 'order_number', 'product_id', 'quantity', 'price', 'discount')
            ->get();
            
        $invoices = Invoice::with(['order.product', 'order.user', 'branch'])
            ->where('organization_id', $organizationId)
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('invoice_number', 'like', '%' . $this->search . '%')
                        ->orWhereHas('order.user', function ($userQuery) {
                            $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->when($this->dateFrom, function ($query) {
                return $query->whereDate('created_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                return $query->whereDate('created_at', '<=', $this->dateTo);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        // Statistics
        $stats = [
            'total' => Invoice::where('organization_id', $organizationId)->count(),
            'unpaid' => Invoice::where('organization_id', $organizationId)->where('status', 'unpaid')->count(),
            'partial' => Invoice::where('organization_id', $organizationId)->where('status', 'partial')->count(),
            'paid' => Invoice::where('organization_id', $organizationId)->where('status', 'paid')->count(),
            'total_amount' => Invoice::where('organization_id', $organizationId)->sum('amount'),
            'paid_amount' => Invoice::where('organization_id', $organizationId)->sum('paid_amount'),
            'overdue' => Invoice::where('organization_id', $organizationId)
                ->where('status', '!=', 'paid')
                ->where('due_date', '<', now())
                ->count(),
        ];

        return view('livewire.employee.employee-invoices', [
            'invoices' => $invoices,
            'stats' => $stats,
            'all_orders' => $all_orders,
        ])->layout('components.layouts.employee');
    }
}