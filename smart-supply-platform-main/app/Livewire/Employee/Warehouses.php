<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Warehouses as Warehouse;
use App\Models\OrganizationBranche;

class Warehouses extends Component
{
    use WithPagination;

    public $warehouse_id;
    public $name;
    public $code;
    public $organization_id;
    public $branch_id;
    public $address;
    public $phone;
    public $latitude;
    public $longitude;
    
    public $showModal = false;
    public $isEdit = false;
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected function rules()
    {
        $codeRule = $this->isEdit 
            ? 'nullable|string|unique:warehouses,code,' . $this->warehouse_id
            : 'nullable|string|unique:warehouses,code';

        return [
            'name' => 'required|string|max:255',
            'code' => $codeRule,
            'branch_id' => 'nullable|exists:organization_branches,id',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
        ];
    }

    public function mount()
    {
        // Get user's organization
        $userOrg = get_user_organization(auth()->user()->id);
        $this->organization_id = $userOrg->organization_id ?? null;
    }

    public function openModal()
    {
        $this->resetFields();
        $this->showModal = true;
        $this->isEdit = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetFields();
        $this->resetValidation();
    }

    public function resetFields()
    {
        $this->warehouse_id = null;
        $this->name = '';
        $this->code = '';
        $this->branch_id = null;
        $this->address = '';
        $this->phone = '';
    }

    public function generateCode()
    {
        // Generate unique warehouse code
        $prefix = 'WH';
        $randomNumber = mt_rand(1000, 9999);
        $code = $prefix . '-' . $randomNumber;
        
        // Check if code exists, regenerate if needed
        while (Warehouse::where('code', $code)->exists()) {
            $randomNumber = mt_rand(1000, 9999);
            $code = $prefix . '-' . $randomNumber;
        }
        
        $this->code = $code;
    }

    public function store()
    {
        $this->validate();

        if (!$this->organization_id) {
            session()->flash('error', translate_inc('organization_not_found'));
            return;
        }

        Warehouse::create([
            'name' => $this->name,
            'code' => $this->code,
            'organization_id' => $this->organization_id,
            'branch_id' => $this->branch_id,
            'address' => $this->address,
            'phone' => $this->phone,
        ]);

        session()->flash('message', translate_inc('warehouse_added_successfully'));
        $this->closeModal();
    }

    public function edit($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        
        $this->warehouse_id = $warehouse->id;
        $this->name = $warehouse->name;
        $this->code = $warehouse->code;
        $this->branch_id = $warehouse->branch_id;
        $this->address = $warehouse->address;
        $this->phone = $warehouse->phone;
        
        $this->showModal = true;
        $this->isEdit = true;
    }

    public function update()
    {
        $this->validate();

        $warehouse = Warehouse::findOrFail($this->warehouse_id);
        
        $warehouse->update([
            'name' => $this->name,
            'code' => $this->code,
            'branch_id' => $this->branch_id,
            'address' => $this->address,
            'phone' => $this->phone,
        ]);

        session()->flash('message', translate_inc('warehouse_updated_successfully'));
        $this->closeModal();
    }

    public function delete($id)
    {
        Warehouse::findOrFail($id)->delete();
        session()->flash('message', translate_inc('warehouse_deleted_successfully'));
    }

    public function render()
    {
        $warehouses = collect();
        $branches = collect();

        if ($this->organization_id) {
            $warehouses = Warehouse::where('organization_id', $this->organization_id)
                ->with('branch')
                ->when($this->search, function($query) {
                    $query->where(function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('code', 'like', '%' . $this->search . '%')
                          ->orWhere('address', 'like', '%' . $this->search . '%');
                    });
                })
                ->latest()
                ->paginate(10);

            $branches = OrganizationBranche::where('organization_id', $this->organization_id)
                ->where('status', 'active')
                ->get();
        }
        
        return view('livewire.employee.warehouses', [
            'warehouses' => $warehouses,
            'branches' => $branches,
        ])->layout('components.layouts.employee');
    }
}