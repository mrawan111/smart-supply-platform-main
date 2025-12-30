<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Warehouses;
use App\Models\Organization;
use App\Models\OrganizationBranche;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WarehousesExport;

class EmployeeWarehouses extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $filter_organization = '';
    public $filter_branch = '';

    // Modal states
    public $showWarehouseModal = false;
    public $isEdit = false;

    // Warehouse form fields
    public $warehouse_id;
    public $name;
    public $code;
    public $organization_id;
    public $branch_id;
    public $address;
    public $phone;
    public $latitude;
    public $longitude;

    // Bulk operations
    public $selectedWarehouses = [];
    public $selectAll = false;

    protected $listeners = ['refreshWarehouses' => '$refresh'];

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'organization_id' => 'required|exists:organizations,id',
            'branch_id' => 'nullable|exists:organization_branches,id',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ];

        if ($this->isEdit) {
            $rules['code'] = 'nullable|string|max:255|unique:warehouses,code,' . $this->warehouse_id;
        } else {
            $rules['code'] = 'nullable|string|max:255|unique:warehouses,code';
        }

        return $rules;
    }

    public function mount()
    {
        // Admin can see all warehouses
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedWarehouses = Warehouses::with(['organization', 'branch'])
                ->when($this->search, function($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%')
                        ->orWhere('address', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%')
                        ->orWhereHas('organization', function($q) {
                            $q->where('name', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('branch', function($q) {
                            $q->where('name', 'like', '%' . $this->search . '%');
                        });
                })
                ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
                ->when($this->filter_branch, fn($query) => $query->where('branch_id', $this->filter_branch))
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedWarehouses = [];
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterOrganization()
    {
        $this->filter_branch = '';
        $this->resetPage();
    }

    public function updatedFilterBranch()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->filter_organization = '';
        $this->filter_branch = '';
        $this->selectedWarehouses = [];
        $this->selectAll = false;
        $this->resetPage();
    }

    public function openWarehouseModal()
    {
        $this->reset([
            'warehouse_id', 'name', 'code', 'organization_id', 
            'branch_id', 'address', 'phone', 'latitude', 
            'longitude', 'isEdit'
        ]);
        $this->showWarehouseModal = true;
    }

    public function closeWarehouseModal()
    {
        $this->showWarehouseModal = false;
        $this->reset([
            'warehouse_id', 'name', 'code', 'organization_id', 
            'branch_id', 'address', 'phone', 'latitude', 
            'longitude', 'isEdit'
        ]);
        $this->resetValidation();
    }

    public function storeWarehouse()
    {
        $this->validate();

        try {
            // Generate unique code if not provided
            if (empty($this->code)) {
                $this->code = 'WH-' . strtoupper(uniqid());
            }

            Warehouses::create([
                'name' => $this->name,
                'code' => $this->code,
                'organization_id' => $this->organization_id,
                'branch_id' => $this->branch_id,
                'address' => $this->address,
                'phone' => $this->phone,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ]);

            session()->flash('message', translate_inc('warehouse_created_successfully'));
            $this->closeWarehouseModal();
            $this->dispatch('refreshWarehouses');
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_creating_warehouse') . ': ' . $e->getMessage());
        }
    }

    public function editWarehouse($warehouseId)
    {
        $warehouse = Warehouses::findOrFail($warehouseId);
        
        $this->warehouse_id = $warehouse->id;
        $this->name = is_string($warehouse->name) ? (json_decode($warehouse->name, true) ?? $warehouse->name) : $warehouse->name;
        $this->code = $warehouse->code;
        $this->organization_id = $warehouse->organization_id;
        $this->branch_id = $warehouse->branch_id;
        $this->address = $warehouse->address;
        $this->phone = $warehouse->phone;
        $this->latitude = $warehouse->latitude;
        $this->longitude = $warehouse->longitude;
        $this->isEdit = true;
        $this->showWarehouseModal = true;
    }

    public function updateWarehouse()
    {
        $this->validate();

        try {
            $warehouse = Warehouses::findOrFail($this->warehouse_id);
            
            $warehouse->update([
                'name' => $this->name,
                'code' => $this->code,
                'organization_id' => $this->organization_id,
                'branch_id' => $this->branch_id,
                'address' => $this->address,
                'phone' => $this->phone,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ]);

            session()->flash('message', translate_inc('warehouse_updated_successfully'));
            $this->closeWarehouseModal();
            $this->dispatch('refreshWarehouses');
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_updating_warehouse') . ': ' . $e->getMessage());
        }
    }

    public function deleteWarehouse($warehouseId)
    {
        try {
            $warehouse = Warehouses::findOrFail($warehouseId);
            
            // Check if warehouse has stocks
            if ($warehouse->stocks()->count() > 0) {
                session()->flash('error', translate_inc('cannot_delete_warehouse_with_stocks'));
                return;
            }

            $warehouse->delete();
            session()->flash('message', translate_inc('warehouse_deleted_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_warehouse') . ': ' . $e->getMessage());
        }
    }

    public function bulkDelete()
    {
        if (empty($this->selectedWarehouses)) {
            session()->flash('error', translate_inc('no_items_selected'));
            return;
        }

        try {
            // Check if any warehouse has stocks
            $warehousesWithStocks = Warehouses::whereIn('id', $this->selectedWarehouses)
                ->has('stocks')
                ->count();

            if ($warehousesWithStocks > 0) {
                session()->flash('error', translate_inc('some_warehouses_have_stocks'));
                return;
            }

            Warehouses::whereIn('id', $this->selectedWarehouses)->delete();
            session()->flash('message', translate_inc('warehouses_deleted_successfully'));
            $this->selectedWarehouses = [];
            $this->selectAll = false;
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_warehouses') . ': ' . $e->getMessage());
        }
    }

    public function exportWarehouses()
    {
        try {
            return Excel::download(
                new WarehousesExport(
                    $this->search,
                    $this->filter_organization,
                    $this->filter_branch
                ), 
                'warehouses_export_' . date('Y-m-d_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            session()->flash('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Get statistics for all warehouses
        $statistics = [
            'total_warehouses' => Warehouses::count(),
            'total_organizations' => Warehouses::distinct('organization_id')->count('organization_id'),
            'total_branches' => Warehouses::whereNotNull('branch_id')->distinct('branch_id')->count('branch_id'),
            'warehouses_with_stocks' => Warehouses::has('stocks')->count(),
        ];

        // Get all warehouses with filters
        $warehouses = Warehouses::with(['organization', 'branch', 'stocks'])
            ->withCount('stocks')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('code', 'like', '%' . $this->search . '%')
                    ->orWhere('address', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%')
                    ->orWhereHas('organization', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('branch', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_branch, fn($query) => $query->where('branch_id', $this->filter_branch))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get all organizations for filter
        $organizations = Organization::orderBy('name')->get();

        // Get branches for selected organization
        $branches = $this->filter_organization 
            ? OrganizationBranche::where('organization_id', $this->filter_organization)->orderBy('name')->get()
            : OrganizationBranche::orderBy('name')->get();

        // Get all branches for modal
        $allBranches = $this->organization_id
            ? OrganizationBranche::where('organization_id', $this->organization_id)->orderBy('name')->get()
            : collect();

        return view('livewire.admin.employee-warehouses', [
            'warehouses' => $warehouses,
            'organizations' => $organizations,
            'branches' => $branches,
            'allBranches' => $allBranches,
            'statistics' => $statistics,
        ])->layout('components.layouts.admin');
    }
}