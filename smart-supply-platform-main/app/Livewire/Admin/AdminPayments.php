<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Models\Organization;
use App\Models\PaymentIntegration;
use App\Exports\PaymentsExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminPayments extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_payment_method = '';
    public $filter_organization = '';
    public $filter_date_from = '';
    public $filter_date_to = '';
    public $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'filter_payment_method' => ['except' => ''],
        'filter_organization' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterPaymentMethod()
    {
        $this->resetPage();
    }

    public function updatingFilterOrganization()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filter_payment_method', 'filter_organization', 'filter_date_from', 'filter_date_to']);
        $this->resetPage();
    }

    public function export()
    {
        return Excel::download(
            new PaymentsExport(
                $this->search,
                $this->filter_payment_method,
                $this->filter_organization,
                $this->filter_date_from,
                $this->filter_date_to
            ),
            'payments_' . now()->format('Y-m-d_H-i-s') . '.xlsx'
        );
    }

    public function render()
    {
        $payments = Payment::query()
            ->with(['invoice', 'organization', 'paymentIntegration', 'creator'])
            ->when($this->search, function($query) {
                $query->where('payment_number', 'like', '%' . $this->search . '%')
                    ->orWhere('reference_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('invoice', function($q) {
                        $q->where('invoice_number', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('organization', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filter_payment_method, fn($query) => $query->where('payment_method', $this->filter_payment_method))
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_date_from, fn($query) => $query->whereDate('payment_date', '>=', $this->filter_date_from))
            ->when($this->filter_date_to, fn($query) => $query->whereDate('payment_date', '<=', $this->filter_date_to))
            ->orderBy('payment_date', 'desc')
            ->paginate($this->perPage);

        $organizations = Organization::select('id', 'name')->get();
        
        $paymentMethods = Payment::select('payment_method')
            ->distinct()
            ->whereNotNull('payment_method')
            ->pluck('payment_method');

        return view('livewire.admin.admin-payments', [
            'payments' => $payments,
            'organizations' => $organizations,
            'paymentMethods' => $paymentMethods,
        ])->layout('components.layouts.admin');
    }
}