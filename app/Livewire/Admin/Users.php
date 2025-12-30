<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Organization;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Users extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $roleFilter = '';
    public $statusFilter = '';
    public $organizationFilter = '';
    public $perPage = 10;

    // Sorting
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Modals
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $showViewModal = false;
    public $showBulkStatusModal = false;

    // Bulk Actions
    public $selectedUsers = [];
    public $selectAll = false;
    public $bulkStatus = '';

    // Form Fields - Basic Info
    public $userId;
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role = 'customer';
    public $status = 'active';
    public $phone;
    public $avatar_url;

    // Profile Fields
    public $first_name;
    public $last_name;
    public $date_of_birth;
    public $gender;
    public $nationality;
    public $national_id;

    // Contact Fields
    public $secondary_email;
    public $secondary_phone;
    public $whatsapp;

    // Address Fields
    public $address;
    public $city;
    public $state;
    public $country;
    public $postal_code;

    // Business Fields (for vendors/owners)
    public $company_name;
    public $business_license;
    public $tax_number;
    public $industry;

    // Settings
    public $language = 'ar';
    public $timezone = 'Africa/Cairo';
    public $theme = 'light';

    // Organization Assignment
    public $organization_id;
    public $branch_id;

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'organizationFilter' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($this->userId ?? 'NULL'),
            'role' => 'required|in:admin,owner,manager,employee,vendor,customer',
            'status' => 'required|in:active,inactive,suspended,pending',
            'phone' => 'nullable|string|max:20',
            'avatar_url' => 'nullable|url',
            
            // Profile
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'nationality' => 'nullable|string|max:50',
            'national_id' => 'nullable|string|max:50',
            
            // Contact
            'secondary_email' => 'nullable|email',
            'secondary_phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            
            // Address
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
            // Business
            'company_name' => 'nullable|string|max:255',
            'business_license' => 'nullable|string|max:255',
            'tax_number' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:100',
            
            // Settings
            'language' => 'required|in:ar,en',
            'timezone' => 'required|string',
            'theme' => 'required|in:light,dark,auto',
            
            // Organization
            'organization_id' => 'nullable|exists:organizations,id',
            'branch_id' => 'nullable|exists:organization_branches,id',
        ];

        // Password rules for creation
        if (!$this->userId) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        return $rules;
    }

    protected $messages = [
        'name.required' => 'الاسم مطلوب',
        'email.required' => 'البريد الإلكتروني مطلوب',
        'email.email' => 'البريد الإلكتروني غير صحيح',
        'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
        'password.required' => 'كلمة المرور مطلوبة',
        'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
        'password.confirmed' => 'كلمة المرور غير متطابقة',
        'role.required' => 'الدور مطلوب',
        'status.required' => 'الحالة مطلوبة',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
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

    // Select All Toggle
    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedUsers = $this->getAllUserIds();
        } else {
            $this->selectedUsers = [];
        }
    }

    // Get all user IDs on current page
    private function getAllUserIds()
    {
        return User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%')
                      ->orWhere('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->organizationFilter, function ($query) {
                $query->whereHas('organizations', function ($q) {
                    $q->where('organizations.id', $this->organizationFilter);
                });
            })
            ->pluck('id')
            ->toArray();
    }

    // Open Bulk Status Modal
    public function openBulkStatusModal()
    {
        if (empty($this->selectedUsers)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Please select at least one user')
            ]);
            return;
        }
        
        $this->bulkStatus = '';
        $this->showBulkStatusModal = true;
    }

    // Apply Bulk Status Change
    public function applyBulkStatusChange()
    {
        if (empty($this->selectedUsers)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Please select at least one user')
            ]);
            return;
        }

        if (empty($this->bulkStatus)) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Please select a status')
            ]);
            return;
        }

        $count = User::whereIn('id', $this->selectedUsers)->update(['status' => $this->bulkStatus]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Status updated for :count users', ['count' => $count])
        ]);

        $this->showBulkStatusModal = false;
        $this->selectedUsers = [];
        $this->selectAll = false;
        $this->bulkStatus = '';
    }

    // Quick Status Change (single user)
    public function quickStatusChange($userId, $newStatus)
    {
        $user = User::findOrFail($userId);
        $user->update(['status' => $newStatus]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Status updated successfully')
        ]);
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
        $user = User::findOrFail($id);
        
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->status = $user->status;
        $this->phone = $user->phone;
        $this->avatar_url = $user->avatar_url;
        
        // Profile
        $this->first_name = $user->first_name;
        $this->last_name = $user->last_name;
        $this->date_of_birth = $user->date_of_birth;
        $this->gender = $user->gender;
        $this->nationality = $user->nationality;
        $this->national_id = $user->national_id;
        
        // Contact
        $this->secondary_email = $user->secondary_email;
        $this->secondary_phone = $user->secondary_phone;
        $this->whatsapp = $user->whatsapp;
        
        // Address
        $this->address = $user->address;
        $this->city = $user->city;
        $this->state = $user->state;
        $this->country = $user->country;
        $this->postal_code = $user->postal_code;
        
        // Business
        $this->company_name = $user->company_name;
        $this->business_license = $user->business_license;
        $this->tax_number = $user->tax_number;
        $this->industry = $user->industry;
        
        // Settings
        $this->language = $user->language;
        $this->timezone = $user->timezone;
        $this->theme = $user->theme;
        
        $this->showEditModal = true;
    }

    public function openViewModal($id)
    {
        $this->userId = $id;
        $this->showViewModal = true;
    }

    public function openDeleteModal($id)
    {
        $this->userId = $id;
        $this->showDeleteModal = true;
    }

    public function createUser()
    {
        $this->validate();

        $userData = [
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'status' => $this->status,
            'phone' => $this->phone,
            'avatar_url' => $this->avatar_url,
            
            // Profile
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'national_id' => $this->national_id,
            
            // Contact
            'secondary_email' => $this->secondary_email,
            'secondary_phone' => $this->secondary_phone,
            'whatsapp' => $this->whatsapp,
            
            // Address
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            
            // Business
            'company_name' => $this->company_name,
            'business_license' => $this->business_license,
            'tax_number' => $this->tax_number,
            'industry' => $this->industry,
            
            // Settings
            'language' => $this->language,
            'timezone' => $this->timezone,
            'theme' => $this->theme,
            
            // Generate referral code
            'referral_code' => strtoupper(Str::random(8)),
        ];

        $user = User::create($userData);

        // Attach to organization if provided
        if ($this->organization_id) {
            $user->organizations()->attach($this->organization_id, [
                'branch_id' => $this->branch_id,
                'status' => 'active',
            ]);
        }

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('User created successfully')
        ]);

        $this->showCreateModal = false;
        $this->resetForm();
    }

    public function updateUser()
    {
        $this->validate();

        $user = User::findOrFail($this->userId);
        
        $userData = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
            'phone' => $this->phone,
            'avatar_url' => $this->avatar_url,
            
            // Profile
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'nationality' => $this->nationality,
            'national_id' => $this->national_id,
            
            // Contact
            'secondary_email' => $this->secondary_email,
            'secondary_phone' => $this->secondary_phone,
            'whatsapp' => $this->whatsapp,
            
            // Address
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'postal_code' => $this->postal_code,
            
            // Business
            'company_name' => $this->company_name,
            'business_license' => $this->business_license,
            'tax_number' => $this->tax_number,
            'industry' => $this->industry,
            
            // Settings
            'language' => $this->language,
            'timezone' => $this->timezone,
            'theme' => $this->theme,
        ];

        // Update password if provided
        if ($this->password) {
            $userData['password'] = Hash::make($this->password);
        }

        $user->update($userData);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('User updated successfully')
        ]);

        $this->showEditModal = false;
        $this->resetForm();
    }

    public function deleteUser()
    {
        User::findOrFail($this->userId)->delete();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('User deleted successfully')
        ]);

        $this->showDeleteModal = false;
        $this->userId = null;
    }

    public function resetForm()
    {
        $this->reset([
            'userId',
            'name',
            'email',
            'password',
            'password_confirmation',
            'phone',
            'avatar_url',
            'first_name',
            'last_name',
            'date_of_birth',
            'gender',
            'nationality',
            'national_id',
            'secondary_email',
            'secondary_phone',
            'whatsapp',
            'address',
            'city',
            'state',
            'country',
            'postal_code',
            'company_name',
            'business_license',
            'tax_number',
            'industry',
            'organization_id',
            'branch_id',
        ]);
        
        $this->role = 'customer';
        $this->status = 'active';
        $this->language = 'ar';
        $this->timezone = 'Africa/Cairo';
        $this->theme = 'light';
        
        $this->resetValidation();
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%')
                      ->orWhere('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->organizationFilter, function ($query) {
                $query->whereHas('organizations', function ($q) {
                    $q->where('organizations.id', $this->organizationFilter);
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        $organizations = Organization::where('status', 'approved')
            ->orderBy('name')
            ->get();

        // Statistics
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $suspendedUsers = User::where('status', 'suspended')->count();
        $pendingUsers = User::where('status', 'pending')->count();

        // Role counts
        $adminCount = User::where('role', 'admin')->count();
        $ownerCount = User::where('role', 'owner')->count();
        $managerCount = User::where('role', 'manager')->count();
        $employeeCount = User::where('role', 'employee')->count();
        $vendorCount = User::where('role', 'vendor')->count();
        $customerCount = User::where('role', 'customer')->count();

        $viewUser = $this->showViewModal ? User::find($this->userId) : null;

        return view('livewire.admin.users', [
            'users' => $users,
            'organizations' => $organizations,
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'suspendedUsers' => $suspendedUsers,
            'pendingUsers' => $pendingUsers,
            'adminCount' => $adminCount,
            'ownerCount' => $ownerCount,
            'managerCount' => $managerCount,
            'employeeCount' => $employeeCount,
            'vendorCount' => $vendorCount,
            'customerCount' => $customerCount,
            'viewUser' => $viewUser,
        ])->layout('components.layouts.admin');
    }
}