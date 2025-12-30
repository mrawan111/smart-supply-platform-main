<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Organization as OrganizationList;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Organization extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'all';
    public $typeFilter = 'all';
    public $perPage = 10;
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    
    // Modal states
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $selectedOrganization = null;
    
    // Form fields
    public $organizationId;
    public $name_ar = '';
    public $name_en = '';
    public $description_ar = '';
    public $description_en = '';
    public $type = 'company';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $tax_number = '';
    public $owner_id = '';
    public $status = 'pending';
    
    protected $queryString = ['search', 'statusFilter', 'typeFilter'];
    
    protected function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'type' => 'required|in:supplier,company,agency',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'tax_number' => 'nullable|string|max:100',
            'owner_id' => 'nullable|exists:users,id',
            'status' => 'required|in:pending,approved,rejected',
        ];
    }

    public function updatingSearch()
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

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal($id)
    {
        $organization = OrganizationList::findOrFail($id);
        
        $this->organizationId = $organization->id;
        $this->name_ar = $organization->name['ar'] ?? '';
        $this->name_en = $organization->name['en'] ?? '';
        $this->description_ar = $organization->description['ar'] ?? '';
        $this->description_en = $organization->description['en'] ?? '';
        $this->type = $organization->type;
        $this->email = $organization->email;
        $this->phone = $organization->phone;
        $this->address = $organization->address;
        $this->tax_number = $organization->tax_number;
        $this->owner_id = $organization->owner_id;
        $this->status = $organization->status;
        
        $this->showEditModal = true;
    }

    public function openDeleteModal($id)
    {
        $this->selectedOrganization = OrganizationList::findOrFail($id);
        $this->showDeleteModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->selectedOrganization = null;
        $this->resetForm();
        $this->resetValidation();
    }

    public function resetForm()
    {
        $this->organizationId = null;
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->type = 'company';
        $this->email = '';
        $this->phone = '';
        $this->address = '';
        $this->tax_number = '';
        $this->owner_id = '';
        $this->status = 'pending';
    }

    public function create()
    {
        $this->validate();
        
        OrganizationList::create([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en
            ],
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'tax_number' => $this->tax_number,
            'owner_id' => $this->owner_id ?: Auth::id(),
            'status' => $this->status,
        ]);
        
        session()->flash('success', 'Organization created successfully!');
        $this->closeModals();
        $this->resetPage();
    }

    public function update()
    {
        $this->validate();
        
        $organization = OrganizationList::findOrFail($this->organizationId);
        
        $organization->update([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en
            ],
            'type' => $this->type,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'tax_number' => $this->tax_number,
            'owner_id' => $this->owner_id,
            'status' => $this->status,
        ]);
        
        session()->flash('success', 'Organization updated successfully!');
        $this->closeModals();
    }

    public function delete()
    {
        if ($this->selectedOrganization) {
            $this->selectedOrganization->delete();
            session()->flash('success', 'Organization deleted successfully!');
            $this->closeModals();
            $this->resetPage();
        }
    }

    public function changeStatus($id, $status)
    {
        $organization = OrganizationList::findOrFail($id);
        $organization->update(['status' => $status]);
        session()->flash('success', 'Organization status updated successfully!');
    }

    public function render()
    {
        $organizations = OrganizationList::query()
            ->with(['owner'])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name->en', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== 'all', function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->typeFilter !== 'all', function($query) {
                $query->where('type', $this->typeFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
        
        $users = User::all();
        
        return view('livewire.admin.organization', [
            'organizations' => $organizations,
            'users' => $users,
        ])->layout('components.layouts.admin');
    }
}