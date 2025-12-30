<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\PaymentIntegration;
use Illuminate\Support\Facades\DB;

class EmployeePayments extends Component
{
    use WithPagination;

    // Filter properties
    public $search = '';
    public $paymentMethodFilter = 'all';
    public $dateFrom = '';
    public $dateTo = '';
    public $sortBy = 'payment_date';
    public $sortDirection = 'desc';
    public $invoiceFilter = '';

    // Modal properties
    public $selectedPayment = null;
    public $showPaymentModal = false;
    public $showEditModal = false;

    // Edit payment properties
    public $editPaymentId = null;
    public $editPaymentAmount = 0;
    public $editPaymentMethodId = '';
    public $editPaymentMethod = '';
    public $editPaymentDate = '';
    public $editReferenceNumber = '';
    public $editPaymentNotes = '';
    public $paymentIntegrations = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'paymentMethodFilter' => ['except' => 'all'],
    ];

    public function mount()
    {
        $this->dateFrom = now()->subMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->loadPaymentIntegrations();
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

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPaymentMethodFilter()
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

    public function viewPayment($paymentId)
    {
        $this->selectedPayment = Payment::with([
            'invoice.order.product',
            'invoice.order.user',
            // 'paymentIntegration',
            'creator'
            // 'branch'
        ])->findOrFail($paymentId);
        
        $this->showPaymentModal = true;
    }

    public function closePaymentModal()
    {
        $this->showPaymentModal = false;
        $this->selectedPayment = null;
    }

    public function openEditModal($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        
        $this->editPaymentId = $payment->id;
        $this->editPaymentAmount = $payment->amount;
        $this->editPaymentMethodId = $payment->payment_integration_id ?? '';
        $this->editPaymentMethod = $payment->payment_method ?? '';
        $this->editPaymentDate = $payment->payment_date ? $payment->payment_date->format('Y-m-d') : '';
        $this->editReferenceNumber = $payment->reference_number ?? '';
        $this->editPaymentNotes = $payment->notes ?? '';
        
        $this->showEditModal = true;
        $this->showPaymentModal = false;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset([
            'editPaymentId',
            'editPaymentAmount',
            'editPaymentMethodId',
            'editPaymentMethod',
            'editPaymentDate',
            'editReferenceNumber',
            'editPaymentNotes'
        ]);
        $this->resetValidation();
    }

    public function updatePayment()
    {
        $this->validate([
            'editPaymentAmount' => 'required|numeric|min:0.01',
            'editPaymentDate' => 'required|date',
            'editPaymentMethod' => 'nullable|string|max:255',
            'editReferenceNumber' => 'nullable|string|max:255',
            'editPaymentNotes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () {
                $payment = Payment::findOrFail($this->editPaymentId);
                $invoice = $payment->invoice;
                
                // Calculate the difference to adjust invoice paid_amount
                $amountDifference = $this->editPaymentAmount - $payment->amount;
                
                // Update payment
                $payment->update([
                    'amount' => $this->editPaymentAmount,
                    'payment_integration_id' => $this->editPaymentMethodId ?: null,
                    'payment_method' => $this->editPaymentMethod ?: null,
                    'payment_date' => $this->editPaymentDate,
                    'reference_number' => $this->editReferenceNumber ?: null,
                    'notes' => $this->editPaymentNotes ?: null,
                ]);

                // Update invoice paid_amount
                $newPaidAmount = $invoice->paid_amount + $amountDifference;
                $invoice->update([
                    'paid_amount' => $newPaidAmount,
                    'status' => $newPaidAmount >= $invoice->amount ? 'paid' : ($newPaidAmount > 0 ? 'partial' : 'unpaid'),
                ]);
            });

            session()->flash('success', translate_inc('payment_updated_successfully'));
            $this->closeEditModal();
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_updating_payment') . ': ' . $e->getMessage());
        }
    }

    public function deletePayment($paymentId)
    {
        try {
            DB::transaction(function () use ($paymentId) {
                $payment = Payment::findOrFail($paymentId);
                $invoice = $payment->invoice;
                
                // Subtract payment amount from invoice
                $newPaidAmount = $invoice->paid_amount - $payment->amount;
                $invoice->update([
                    'paid_amount' => max(0, $newPaidAmount),
                    'status' => $newPaidAmount >= $invoice->amount ? 'paid' : ($newPaidAmount > 0 ? 'partial' : 'unpaid'),
                ]);

                // Delete payment
                $payment->delete();
            });

            session()->flash('success', translate_inc('payment_deleted_successfully'));
            
            if ($this->showPaymentModal) {
                $this->closePaymentModal();
            }
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_payment'));
        }
    }

    public function exportPayments()
    {
        // Add export logic here (CSV, PDF, Excel)
        session()->flash('success', translate_inc('payments_exported_successfully'));
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id;
        
        $payments = Payment::with([
            'invoice.order.product',
            'invoice.order.user',
            // 'paymentIntegration',
            'creator'
        ])
            ->whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })
            ->when($this->search, function ($query) {
                return $query->where(function ($q) {
                    $q->where('payment_number', 'like', '%' . $this->search . '%')
                        ->orWhere('reference_number', 'like', '%' . $this->search . '%')
                        ->orWhereHas('invoice', function ($invoiceQuery) {
                            $invoiceQuery->where('invoice_number', 'like', '%' . $this->search . '%')
                                ->orWhereHas('order.user', function ($userQuery) {
                                    $userQuery->where('name', 'like', '%' . $this->search . '%')
                                        ->orWhere('email', 'like', '%' . $this->search . '%');
                                });
                        });
                });
            })
            ->when($this->paymentMethodFilter !== 'all', function ($query) {
                return $query->where('payment_method', $this->paymentMethodFilter);
            })
            ->when($this->invoiceFilter, function ($query) {
                return $query->whereHas('invoice', function ($q) {
                    $q->where('invoice_number', 'like', '%' . $this->invoiceFilter . '%');
                });
            })
            ->when($this->dateFrom, function ($query) {
                return $query->whereDate('payment_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                return $query->whereDate('payment_date', '<=', $this->dateTo);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        // Statistics
        $stats = [
            'total_payments' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->count(),
            
            'total_amount' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->sum('amount'),
            
            'today_payments' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->whereDate('payment_date', today())->count(),
            
            'today_amount' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->whereDate('payment_date', today())->sum('amount'),
            
            'this_month_amount' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->whereMonth('payment_date', now()->month)
              ->whereYear('payment_date', now()->year)
              ->sum('amount'),
              
            'cash_payments' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->where('payment_method', 'cash')->sum('amount'),
            
            'bank_transfer_payments' => Payment::whereHas('invoice', function ($query) use ($organizationId) {
                $query->where('organization_id', $organizationId);
            })->where('payment_method', 'bank_transfer')->sum('amount'),
        ];

        return view('livewire.employee.employee-payments', [
            'payments' => $payments,
            'stats' => $stats,
        ])->layout('components.layouts.employee');
    }
}