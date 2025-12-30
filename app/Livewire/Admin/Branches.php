<?php

namespace App\Livewire\Admin;

use App\Models\OrganizationBranche as Branch;
use App\Models\Organization;
use App\Models\User;
use App\Models\City;
use Livewire\Component;
use Livewire\WithPagination;

class Branches extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $statusFilter = '';
    public $organizationFilter = '';
    public $cityFilter = '';
    public $perPage = 10;

    // Sorting
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Modals
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;

    // Form Fields
    public $branchId;
    public $name_ar;
    public $name_en;
    public $branche_number;
    public $description_ar;
    public $description_en;
    public $organization_id;
    public $city_id;
    public $manager_id;
    public $phone;
    public $email;
    public $address;
    public $city;
    public $state;
    public $country;
    public $postal_code;
    public $latitude;
    public $longitude;
    public $contact_info;
    public $status = 'active';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'organizationFilter' => ['except' => ''],
        'cityFilter' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected function rules()
    {
        return [
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'branche_number' => [
                'required',
                'string',
                'max:255',
                'unique:organization_branches,branche_number' . ($this->branchId ? ',' . $this->branchId : '')
            ],
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'organization_id' => 'required|exists:organizations,id',
            'city_id' => 'nullable|exists:cities,id',
            'manager_id' => 'nullable|exists:users,id',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_info' => 'nullable|json',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected $messages = [
        'name_ar.required' => 'الاسم بالعربية مطلوب',
        'name_en.required' => 'الاسم بالإنجليزية مطلوب',
        'branche_number.required' => 'رقم الفرع مطلوب',
        'branche_number.unique' => 'رقم الفرع مستخدم بالفعل',
        'organization_id.required' => 'المؤسسة مطلوبة',
        'organization_id.exists' => 'المؤسسة غير موجودة',
        'email.email' => 'البريد الإلكتروني غير صحيح',
        'status.required' => 'الحالة مطلوبة',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingOrganizationFilter()
    {
        $this->resetPage();
    }

    public function updatingCityFilter()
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
        $this->resetForm();
        $branch = Branch::findOrFail($id);
        $names = json_decode($branch->name, true);
        $descriptions = is_array($branch->description)
            ? $branch->description
            : json_decode($branch->description, true);
        
        $this->branchId = $branch->id;
        $this->name_ar = $names['ar'] ?? '';
        $this->name_en = $names['en'] ?? '';
        $this->description_ar = $descriptions['ar'] ?? '';
        $this->description_en = $descriptions['en'] ?? '';
        $this->organization_id = $branch->organization_id;
        $this->city_id = $branch->city_id;
        $this->manager_id = $branch->manager_id;
        $this->phone = $branch->phone;
        $this->branche_number = $branch->branche_number;
        $this->email = $branch->email;
        $this->address = $branch->address;
        $this->city = $branch->city;
        $this->state = $branch->state;
        $this->country = $branch->country;
        $this->postal_code = $branch->postal_code;
        $this->latitude = $branch->latitude;
        $this->longitude = $branch->longitude;
        $this->contact_info = $branch->contact_info ? json_encode($branch->contact_info) : '';
        $this->status = $branch->status;
        
        $this->showEditModal = true;
    }

    public function openDeleteModal($id)
    {
        $this->branchId = $id;
        $this->showDeleteModal = true;
    }

    public function createBranch()
    {
        $this->validate();

        Branch::create([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'organization_id' => $this->organization_id,
            'city_id' => $this->city_id,
            'manager_id' => $this->manager_id,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'city' => $this->city,
            'branche_number' => $this->branche_number,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'contact_info' => $this->contact_info ? json_decode($this->contact_info, true) : null,
            'status' => $this->status,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Branch created successfully')
        ]);

        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function updateBranch()
    {
        $this->validate();

        $branch = Branch::findOrFail($this->branchId);
        $branch->update([
            'name' => [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ],
            'description' => [
                'ar' => $this->description_ar,
                'en' => $this->description_en,
            ],
            'organization_id' => $this->organization_id,
            'city_id' => $this->city_id,
            'manager_id' => $this->manager_id,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'city' => $this->city,
            'branche_number' => $this->branche_number,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'contact_info' => $this->contact_info ? json_decode($this->contact_info, true) : null,
            'status' => $this->status,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Branch updated successfully')
        ]);

        $this->showEditModal = false;
        $this->resetForm();
    }

    public function deleteBranch()
    {
        Branch::findOrFail($this->branchId)->delete();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Branch deleted successfully')
        ]);

        $this->showDeleteModal = false;
        $this->branchId = null;
    }

    public function resetForm()
    {
        $this->reset([
            'branchId',
            'name_ar',
            'name_en',
            'description_ar',
            'description_en',
            'organization_id',
            'city_id',
            'manager_id',
            'phone',
            'email',
            'address',
            'city',
            'branche_number',
            'state',
            'country',
            'postal_code',
            'latitude',
            'longitude',
            'contact_info',
        ]);
        $this->status = 'active';
        $this->resetValidation();
    }

    public function render()
    {
        $branches = Branch::with(['organization', 'manager', 'cityRelation'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name->en', 'like', '%' . $this->search . '%')
                      ->orWhere('city', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%')
                      ->orWhere('branche_number', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->organizationFilter, function ($query) {
                $query->where('organization_id', $this->organizationFilter);
            })
            ->when($this->cityFilter, function ($query) {
                $query->where('city_id', $this->cityFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        $organizations = Organization::where('status', 'approved')
            ->orderBy('name->ar')
            ->get();

        $cities = City::orderBy('name->ar')->get();

        $managers = User::whereIn('role', ['manager', 'admin'])
            ->where('status', 'active')
            ->orderBy('name->ar')
            ->get();

        // Statistics
        $totalBranches = Branch::count();
        $activeBranches = Branch::where('status', 'active')->count();
        $inactiveBranches = Branch::where('status', 'inactive')->count();

        return view('livewire.admin.branches', [
            'branches' => $branches,
            'organizations' => $organizations,
            'cities' => $cities,
            'managers' => $managers,
            'totalBranches' => $totalBranches,
            'activeBranches' => $activeBranches,
            'inactiveBranches' => $inactiveBranches,
        ])->layout('components.layouts.admin');
    }
    }