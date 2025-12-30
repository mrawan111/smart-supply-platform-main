<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Invoice;
use App\Models\Organization;
use App\Models\OrganizationBranche as OrganizationBranch;
use App\Exports\InvoicesExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminInvoices extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_status = '';
    public $filter_organization = '';
    public $filter_branch = '';
    public $filter_date_from = '';
    public $filter_date_to = '';
    public $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'filter_status' => ['except' => ''],
        'filter_organization' => ['except' => ''],
        'filter_branch' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterOrganization()
    {
        $this->resetPage();
        $this->filter_branch = ''; // Reset branch when organization changes
    }

    public function updatingFilterBranch()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filter_status', 'filter_organization', 'filter_branch', 'filter_date_from', 'filter_date_to']);
        $this->resetPage();
    }

    public function export()
    {
        return Excel::download(
            new InvoicesExport(
                $this->search,
                $this->filter_status,
                $this->filter_organization,
                $this->filter_branch,
                $this->filter_date_from,
                $this->filter_date_to
            ),
            'invoices_' . now()->format('Y-m-d_H-i-s') . '.xlsx'
        );
    }

    public function render()
    {
        $invoices = Invoice::query()
            ->with(['order', 'organization', 'branch'])
            ->when($this->search, function($query) {
                $query->where('invoice_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('organization', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filter_status, fn($query) => $query->where('status', $this->filter_status))
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_branch, fn($query) => $query->where('branch_id', $this->filter_branch))
            ->when($this->filter_date_from, fn($query) => $query->whereDate('created_at', '>=', $this->filter_date_from))
            ->when($this->filter_date_to, fn($query) => $query->whereDate('created_at', '<=', $this->filter_date_to))
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $organizations = Organization::select('id', 'name')->get();
        
        $branches = $this->filter_organization 
            ? OrganizationBranch::where('organization_id', $this->filter_organization)->select('id', 'name')->get()
            : collect();

        return view('livewire.admin.admin-invoices', [
            'invoices' => $invoices,
            'organizations' => $organizations,
            'branches' => $branches,
        ])->layout('components.layouts.admin');
    }
}