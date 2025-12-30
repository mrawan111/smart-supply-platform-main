<?php

namespace App\Livewire\Admin\Organizations;

use App\Models\Organization;
use App\Models\OrganizationBranche as OrganizationBranch;
use App\Models\User;
use App\Models\City;
use Livewire\Component;
use Livewire\WithPagination;

class BranchesList extends Component
{
    use WithPagination;

    public $organization;
    public $organization_id;

    // Modal States
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showViewModal = false;
    public $showDeleteModal = false;

    // Form Fields
    public $branch_id;
    public $name_ar;
    public $name_en;
    public $description_ar;
    public $description_en;
    public $address;
    public $city;
    public $state;
    public $country;
    public $postal_code;
    public $latitude;
    public $longitude;
    public $phone;
    public $email;
    public $contact_info;
    public $manager_id;
    public $city_id;
    public $status = 'active';

    // Filters
    public $search = '';
    public $statusFilter = 'all';
    public $cityFilter = 'all';

    // Sorting
    public $sortField = 'id';
    public $sortDirection = 'desc';

    // Selected Branch
    public $selectedBranch;

    protected $queryString = ['search', 'statusFilter', 'cityFilter'];

    public function mount($id)
    {
        $this->organization_id = $id;
        $this->organization = Organization::findOrFail($id);
    }

    protected function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'contact_info' => 'nullable|json',
            'manager_id' => 'nullable|exists:users,id',
            'city_id' => 'nullable|exists:cities,id',
            'status' => 'required|in:active,inactive',
        ];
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
        $this->resetForm();
        $branch = OrganizationBranch::findOrFail($id);
        // dd($branch['name']);
        $names = json_decode($branch['name'], true);

        $this->name_ar = $names['ar'] ?? '';
        $this->name_en = $names['en'] ?? '';      
      
      
        $this->branch_id = $branch->id;
        // $this->name_ar = $branch['name']['ar'] ?? '';
        // $this->name_en = $branch->name['en'] ?? '';
        $this->description_ar = $branch->description['ar'] ?? '';
        $this->description_en = $branch->description['en'] ?? '';
        $this->address = $branch->address;
        $this->city = $branch->city;
        $this->state = $branch->state;
        $this->country = $branch->country;
        $this->postal_code = $branch->postal_code;
        $this->latitude = $branch->latitude;
        $this->longitude = $branch->longitude;
        $this->phone = $branch->phone;
        $this->email = $branch->email;
        $this->contact_info = $branch->contact_info;
        $this->manager_id = $branch->manager_id;
        $this->city_id = $branch->city_id;
        $this->status = $branch->status;

        $this->showEditModal = true;
    }

    public function openViewModal($id)
    {
        $this->selectedBranch = OrganizationBranch::with(['manager', 'city', 'organization'])->findOrFail($id);
        $this->showViewModal = true;
    }

    public function openDeleteModal($id)
    {
        $this->selectedBranch = OrganizationBranch::findOrFail($id);
        $this->showDeleteModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showViewModal = false;
        $this->showDeleteModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->branch_id = null;
        $this->name_ar = '';
        $this->name_en = '';
        $this->description_ar = '';
        $this->description_en = '';
        $this->address = '';
        $this->city = '';
        $this->state = '';
        $this->country = '';
        $this->postal_code = '';
        $this->latitude = null;
        $this->longitude = null;
        $this->phone = '';
        $this->email = '';
        $this->contact_info = null;
        $this->manager_id = null;
        $this->city_id = null;
        $this->status = 'active';
        $this->selectedBranch = null;
        $this->resetErrorBag();
    }

    public function create()
    {
        $this->validate();

        OrganizationBranch::create([
            'organization_id' => $this->organization_id,
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'phone' => $this->phone,
            'email' => $this->email,
            'contact_info' => $this->contact_info,
            'manager_id' => $this->manager_id,
            'city_id' => $this->city_id,
            'status' => $this->status,
        ]);

        session()->flash('success', translate_inc('branch_created_successfully'));
        $this->closeModals();
    }

    public function update()
    {
        $this->validate();

        $branch = OrganizationBranch::findOrFail($this->branch_id);
        
        $branch->update([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'phone' => $this->phone,
            'email' => $this->email,
            'contact_info' => $this->contact_info,
            'manager_id' => $this->manager_id,
            'city_id' => $this->city_id,
            'status' => $this->status,
        ]);

        session()->flash('success', translate_inc('branch_updated_successfully'));
        $this->closeModals();
    }

    public function delete()
    {
        OrganizationBranch::findOrFail($this->selectedBranch->id)->delete();
        
        session()->flash('success', translate_inc('branch_deleted_successfully'));
        $this->closeModals();
    }

    public function changeStatus($id, $status)
    {
        $branch = OrganizationBranch::findOrFail($id);
        $branch->update(['status' => $status]);
        
        session()->flash('success', translate_inc('status_updated_successfully'));
    }

    public function render()
    {
        $branches = OrganizationBranch::where('organization_id', $this->organization_id)
            ->with(['manager', 'city'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name->en', 'like', '%' . $this->search . '%')
                      ->orWhere('city', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->cityFilter !== 'all', function ($query) {
                $query->where('city', $this->cityFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        $managers = User::whereIn('role', ['manager', 'owner', 'admin'])
            ->where('status', 'active')
            ->get();

        $cities = City::where('status', 'active')->get();

        $availableCities = OrganizationBranch::where('organization_id', $this->organization_id)
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city');

        return view('livewire.admin.organizations.branches-list', [
            'branches' => $branches,
            'managers' => $managers,
            'cities' => $cities,
            'availableCities' => $availableCities,
        ])->layout('components.layouts.admin');
    }
}