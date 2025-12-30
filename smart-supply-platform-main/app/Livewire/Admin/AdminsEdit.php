<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Organization;
use App\Models\OrganizationBranche;
use App\Models\OrganizationUser;
use App\Models\SupplierRole;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminsEdit extends Component
{
    public $userId;
    
    // Basic Info
    public $name;
    public $number;
    public $email;
    public $password;
    public $password_confirmation;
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

    // Organization Fields - Support Multiple Organizations
    public $organizations = [];
    public $selectedOrganizations = [];

    // Address Fields
    public $address;
    public $city;
    public $state;
    public $country;
    public $postal_code;

    // Settings
    public $language = 'ar';
    public $timezone = 'Africa/Cairo';
    public $theme = 'light';

    public function mount($id)
    {
        $this->userId = $id;
        
        // Load all organizations with their branches and roles
        $this->organizations = Organization::with(['branches', 'roles'])
            ->where('main', 1)
            ->get()
            ->map(function ($org) {
                return [
                    'id' => $org->id,
                    'name' => localize($org->name),
                    'branches' => $org->branches,
                    'roles' => $org->roles,
                ];
            })->toArray();
        
        $user = User::where('role', 'admin')->findOrFail($id);
        
        // Basic Info
        $this->name = is_array($user->name) ? ($user->name['ar'] ?? '') : $user->name;
        $this->number = $user->number;
        $this->email = $user->email;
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
        
        // Load existing organization assignments
        $this->selectedOrganizations = $user->organization_users()
            ->with(['organization', 'branch', 'supplierRole'])
            ->get()
            ->map(function($orgUser) {
                return [
                    'id' => $orgUser->id, // Keep track of existing records
                    'organization_id' => $orgUser->organization_id,
                    'branch_id' => $orgUser->branch_id,
                    'supplier_role_id' => $orgUser->supplier_role_id,
                    'status' => $orgUser->status ?? 'active',
                ];
            })->toArray();
        
        // Address
        $this->address = $user->address;
        $this->city = $user->city;
        $this->state = $user->state;
        $this->country = $user->country;
        $this->postal_code = $user->postal_code;
        
        // Settings
        $this->language = $user->language;
        $this->timezone = $user->timezone;
        $this->theme = $user->theme;
    }

    public function addOrganization()
    {
        $this->selectedOrganizations[] = [
            'id' => null, // New record
            'organization_id' => '',
            'branch_id' => '',
            'supplier_role_id' => '',
            'status' => 'active'
        ];
    }

    public function removeOrganization($index)
    {
        // If it has an ID, mark it for deletion or delete immediately
        if (isset($this->selectedOrganizations[$index]['id'])) {
            $orgUserId = $this->selectedOrganizations[$index]['id'];
            OrganizationUser::find($orgUserId)?->delete();
        }
        
        unset($this->selectedOrganizations[$index]);
        $this->selectedOrganizations = array_values($this->selectedOrganizations);
    }

    // CRITICAL: This method handles reactivity when organization changes
    public function updatedSelectedOrganizations($value, $key)
    {
        $parts = explode('.', $key);
        $index = $parts[0];
        $field = $parts[1] ?? null;

        // When organization changes, reset branch and role
        if ($field === 'organization_id') {
            $this->selectedOrganizations[$index]['branch_id'] = '';
            $this->selectedOrganizations[$index]['supplier_role_id'] = '';
        }
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'number' => 'required|numeric|unique:users,number,' . $this->userId,
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended',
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
            
            // Organization - Multiple organizations
            'selectedOrganizations.*.organization_id' => 'required|exists:organizations,id',
            'selectedOrganizations.*.branch_id' => 'nullable|exists:organization_branches,id',
            'selectedOrganizations.*.supplier_role_id' => 'required|exists:supplier_roles,id',
            'selectedOrganizations.*.status' => 'nullable|in:active,inactive,pending',
            
            // Address
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            
            // Settings
            'language' => 'required|in:ar,en',
            'timezone' => 'required|string',
            'theme' => 'required|in:light,dark,auto',
        ];
    }

    protected $messages = [
        'name.required' => 'الاسم مطلوب',
        'number.required' => 'الرقم مطلوب',
        'email.required' => 'البريد الإلكتروني مطلوب',
        'email.email' => 'البريد الإلكتروني غير صحيح',
        'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
        'number.unique' => 'الرقم مستخدم بالفعل',
        'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
        'password.confirmed' => 'كلمة المرور غير متطابقة',
        'status.required' => 'الحالة مطلوبة',
        'selectedOrganizations.*.organization_id.required' => 'يجب اختيار المنظمة',
        'selectedOrganizations.*.supplier_role_id.required' => 'يجب اختيار الدور',
    ];

    public function updateAdmin()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $user = User::where('role', 'admin')->findOrFail($this->userId);
            
            $userData = [
                'name' => $this->name,
                'number' => $this->number,
                'email' => $this->email,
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

            // Handle organization assignments
            foreach ($this->selectedOrganizations as $selectedOrg) {
                if (empty($selectedOrg['organization_id']) || empty($selectedOrg['supplier_role_id'])) {
                    continue;
                }

                if (isset($selectedOrg['id']) && $selectedOrg['id']) {
                    // Update existing record
                    OrganizationUser::where('id', $selectedOrg['id'])
                        ->update([
                            'organization_id' => $selectedOrg['organization_id'],
                            'branch_id' => $selectedOrg['branch_id'] ?: null,
                            'supplier_role_id' => $selectedOrg['supplier_role_id'],
                            'status' => $selectedOrg['status'] ?? 'active',
                        ]);
                } else {
                    // Create new record
                    OrganizationUser::create([
                        'organization_id' => $selectedOrg['organization_id'],
                        'user_id' => $user->id,
                        'branch_id' => $selectedOrg['branch_id'] ?: null,
                        'supplier_role_id' => $selectedOrg['supplier_role_id'],
                        'status' => $selectedOrg['status'] ?? 'active',
                    ]);
                }
            }

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Admin updated successfully')
            ]);

            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Failed to update admin: ') . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        $user = User::where('role', 'admin')->findOrFail($this->userId);
        
        return view('livewire.admin.admins-edit', [
            'user' => $user,
        ])->layout('components.layouts.admin');
    }
}