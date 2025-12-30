<?php

namespace App\Livewire\Admin\Organizations;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Organization;
use App\Models\User;
use App\Models\OrganizationUser;
use App\Models\OrganizationBranche as OrganizationBranch;
use App\Models\SupplierRole;
use Illuminate\Support\Facades\Hash;

class UsersList extends Component
{
    use WithPagination;

    public $organizationId;
    public $organization;
    
    // Search & Filters
    public $search = '';
    public $statusFilter = 'all';
    public $roleFilter = 'all';
    public $memberStatusFilter = 'all';
    public $sortField = 'id';
    public $sortDirection = 'desc';
    
    // Modal States
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $showViewModal = false;
    public $selectedUser = null;
    
    // Form Fields - Basic Info
    public $userId;
    public $name = '';
    public $name_ar = '';
    public $name_en = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'employee';
    public $phone = '';
    public $status = 'active';
    
    // Organization Membership
    public $branch_id = null;
    public $supplier_role_id = null;
    public $member_status = 'active';
    
    // Personal Info
    public $first_name = '';
    public $last_name = '';
    public $date_of_birth = null;
    public $gender = null;
    public $nationality = '';
    public $national_id = '';
    public $passport_number = '';
    
    // Contact Info
    public $secondary_email = '';
    public $secondary_phone = '';
    public $whatsapp = '';
    public $telegram = '';
    
    // Address
    public $address = '';
    public $city = '';
    public $state = '';
    public $country = 'Egypt';
    public $postal_code = '';
    
    // Business Info
    public $company_name_ar = '';
    public $company_name_en = '';
    public $business_license = '';
    public $tax_number = '';
    
    // Available Data
    public $branches = [];
    public $supplierRoles = [];
    
    protected $paginationTheme = 'tailwind';

    public function mount($id)
    {
        $this->organizationId = $id;
        $this->organization = Organization::findOrFail($id);
        $this->loadRelatedData();
    }

    public function loadRelatedData()
    {
        $this->branches = OrganizationBranch::where('organization_id', $this->organizationId)->get();
        $this->supplierRoles = SupplierRole::where('name','!=','admin')->get();
    }

    public function updatingSearch()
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

    public function openEditModal($userId)
    {
        $this->resetForm();
        $user = User::findOrFail($userId);
        $orgUser = OrganizationUser::where('organization_id', $this->organizationId)
            ->where('user_id', $userId)
            ->first();
        
        $this->userId = $user->id;
        $this->name_ar = $user->name['ar'] ?? '';
        $this->name_en = $user->name['en'] ?? '';
        $this->name= $user->name ?? '';
        // name
        $this->email = $user->email;
        $this->role = $user->role;
        $this->phone = $user->phone ?? '';
        $this->status = $user->status;
        
        // Organization membership
        if ($orgUser) {
            $this->branch_id = $orgUser->branch_id;
            $this->supplier_role_id = $orgUser->supplier_role_id;
            $this->member_status = $orgUser->status;
        }
        
        // Personal Info
        $this->first_name = $user->first_name ?? '';
        $this->last_name = $user->last_name ?? '';
        $this->date_of_birth = $user->date_of_birth;
        $this->gender = $user->gender;
        $this->nationality = $user->nationality ?? '';
        $this->national_id = $user->national_id ?? '';
        $this->passport_number = $user->passport_number ?? '';
        
        // Contact
        $this->secondary_email = $user->secondary_email ?? '';
        $this->secondary_phone = $user->secondary_phone ?? '';
        $this->whatsapp = $user->whatsapp ?? '';
        $this->telegram = $user->telegram ?? '';
        
        // Address
        $this->address = $user->address ?? '';
        $this->city = $user->city ?? '';
        $this->state = $user->state ?? '';
        $this->country = $user->country ?? 'Egypt';
        $this->postal_code = $user->postal_code ?? '';
        
        // Business
        $this->company_name_ar = $user->company_name['ar'] ?? '';
        $this->company_name_en = $user->company_name['en'] ?? '';
        $this->business_license = $user->business_license ?? '';
        $this->tax_number = $user->tax_number ?? '';
        
        $this->showEditModal = true;
    }

    public function openViewModal($userId)
    {
        $this->selectedUser = User::with(['organizationUsers' => function($q) {
            $q->where('organization_id', $this->organizationId)
              ->with(['branch', 'supplierRole']);
        }])->findOrFail($userId);
        $this->showViewModal = true;
    }

    public function openDeleteModal($userId)
    {
        $this->selectedUser = User::findOrFail($userId);
        $this->showDeleteModal = true;
    }

    public function create()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            // 'name_ar' => 'required|string|max:255',
            // 'name_en' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,owner,manager,employee,vendor,customer',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended,pending',
            'member_status' => 'required|in:active,inactive,pending',
        ]);

        $user = User::create([
            'name' =>  $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'phone' => $this->phone,
            'status' => $this->status,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'national_id' => $this->national_id,
            'passport_number' => $this->passport_number,
            'secondary_email' => $this->secondary_email,
            'secondary_phone' => $this->secondary_phone,
            'whatsapp' => $this->whatsapp,
            'telegram' => $this->telegram,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'company_name' => [
                'ar' => $this->company_name_ar,
                'en' => $this->company_name_en,
            ],
            'business_license' => $this->business_license,
            'tax_number' => $this->tax_number,
        ]);

        // Attach user to organization
        OrganizationUser::create([
            'organization_id' => $this->organizationId,
            'user_id' => $user->id,
            'branch_id' => $this->branch_id,
            'supplier_role_id' => $this->supplier_role_id,
            'status' => $this->member_status,
        ]);

        session()->flash('success', translate_inc('user_created_successfully'));
        $this->closeModals();
    }

    public function update()
    {
        $this->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:admin,owner,manager,employee,vendor,customer',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended,pending',
            'member_status' => 'required|in:active,inactive,pending',
        ]);

        $user = User::findOrFail($this->userId);
        
        $userData = [
            'name' => $this->name,
            //  [
            //     'ar' => $this->name_ar,
            //     'en' => $this->name_en,
            // ],
            'email' => $this->email,
            'role' => $this->role,
            'phone' => $this->phone,
            'status' => $this->status,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'national_id' => $this->national_id,
            'passport_number' => $this->passport_number,
            'secondary_email' => $this->secondary_email,
            'secondary_phone' => $this->secondary_phone,
            'whatsapp' => $this->whatsapp,
            'telegram' => $this->telegram,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            'company_name' => [
                'ar' => $this->company_name_ar,
                'en' => $this->company_name_en,
            ],
            'business_license' => $this->business_license,
            'tax_number' => $this->tax_number,
        ];

        if ($this->password) {
            $userData['password'] = Hash::make($this->password);
        }

        $user->update($userData);

        // Update organization membership
        OrganizationUser::updateOrCreate(
            [
                'organization_id' => $this->organizationId,
                'user_id' => $this->userId,
            ],
            [
                'branch_id' => $this->branch_id,
                'supplier_role_id' => $this->supplier_role_id,
                'status' => $this->member_status,
            ]
        );

        session()->flash('success', translate_inc('user_updated_successfully'));
        $this->closeModals();
    }

    public function delete()
    {
        if ($this->selectedUser) {
            // Remove from organization
            OrganizationUser::where('organization_id', $this->organizationId)
                ->where('user_id', $this->selectedUser->id)
                ->delete();
            
            session()->flash('success', translate_inc('user_removed_from_organization'));
        }
        
        $this->closeModals();
    }

    public function changeMemberStatus($userId, $status)
    {
        OrganizationUser::where('organization_id', $this->organizationId)
            ->where('user_id', $userId)
            ->update(['status' => $status]);
        
        session()->flash('success', translate_inc('status_updated_successfully'));
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->showViewModal = false;
        $this->selectedUser = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->name_ar = '';
        $this->name_en = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = 'employee';
        $this->phone = '';
        $this->status = 'active';
        $this->branch_id = null;
        $this->supplier_role_id = null;
        $this->member_status = 'active';
        $this->first_name = '';
        $this->last_name = '';
        $this->date_of_birth = null;
        $this->gender = null;
        $this->nationality = '';
        $this->national_id = '';
        $this->passport_number = '';
        $this->secondary_email = '';
        $this->secondary_phone = '';
        $this->whatsapp = '';
        $this->telegram = '';
        $this->address = '';
        $this->city = '';
        $this->state = '';
        $this->country = 'Egypt';
        $this->postal_code = '';
        $this->company_name_ar = '';
        $this->company_name_en = '';
        $this->business_license = '';
        $this->tax_number = '';
        $this->resetErrorBag();
    }

    public function render()
    {
        $users = User::whereHas('organizationUsers', function($query) {
            $query->where('organization_id', $this->organizationId);
        })
        ->with(['organizationUsers' => function($q) {
            $q->where('organization_id', $this->organizationId)
              ->with(['branch', 'supplierRole']);
        }])
        ->when($this->search, function($query) {
            $query->where(function($q) {
                $q->where('email', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%')
                  ->orWhere('first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('last_name', 'like', '%' . $this->search . '%')
                  ->orWhereRaw("JSON_EXTRACT(name, '$.ar') LIKE ?", ['%' . $this->search . '%'])
                  ->orWhereRaw("JSON_EXTRACT(name, '$.en') LIKE ?", ['%' . $this->search . '%']);
            });
        })
        ->when($this->statusFilter !== 'all', function($query) {
            $query->where('status', $this->statusFilter);
        })
        ->when($this->roleFilter !== 'all', function($query) {
            $query->where('role', $this->roleFilter);
        })
        ->when($this->memberStatusFilter !== 'all', function($query) {
            $query->whereHas('organizationUsers', function($q) {
                $q->where('organization_id', $this->organizationId)
                  ->where('status', $this->memberStatusFilter);
            });
        })
        ->orderBy($this->sortField, $this->sortDirection)
        ->paginate(15);

        return view('livewire.admin.organizations.users-list', [
            'users' => $users,
        ])->layout('components.layouts.admin');
    }
}