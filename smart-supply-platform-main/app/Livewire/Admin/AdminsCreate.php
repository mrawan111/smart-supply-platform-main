<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Organization;
use App\Models\OrganizationBranche;
use App\Models\OrganizationUser;
use App\Models\SupplierRole;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminsCreate extends Component
{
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

    // Organization Fields - Support Multiple Organizations with Single Role Each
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

    public function mount()
    {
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
    }

    public function addOrganization()
    {
        $this->selectedOrganizations[] = [
            'organization_id' => '',
            'branch_id' => '',
            'supplier_role_id' => '', // Single role, not array
            'status' => 'active'
        ];
    }

    public function removeOrganization($index)
    {
        unset($this->selectedOrganizations[$index]);
        $this->selectedOrganizations = array_values($this->selectedOrganizations);
    }

    // CRITICAL: This method handles reactivity when organization changes
    public function updatedSelectedOrganizations($value, $key)
    {
        // Parse the key: "0.organization_id" -> index=0, field=organization_id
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
            'number' => 'nullable|numeric|unique:users,number',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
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
            
            // Organization - Single role per organization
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
        'email.required' => 'البريد الإلكتروني مطلوب',
        'email.email' => 'البريد الإلكتروني غير صحيح',
        'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
        'number.unique' => 'الرقم مستخدم بالفعل',
        'password.required' => 'كلمة المرور مطلوبة',
        'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
        'password.confirmed' => 'كلمة المرور غير متطابقة',
        'status.required' => 'الحالة مطلوبة',
        'selectedOrganizations.*.organization_id.required' => 'يجب اختيار المنظمة',
        'selectedOrganizations.*.supplier_role_id.required' => 'يجب اختيار الدور',
    ];

    public function createAdmin()
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $userData = [
                'name' => $this->name,
                'number' => $this->number,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => 'admin',
                'status' => $this->status,
                'phone' => $this->phone,
                'avatar_url' => $this->avatar_url,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'date_of_birth' => $this->date_of_birth,
                'gender' => $this->gender,
                'nationality' => $this->nationality,
                'national_id' => $this->national_id,
                'secondary_email' => $this->secondary_email,
                'secondary_phone' => $this->secondary_phone,
                'whatsapp' => $this->whatsapp,
                'address' => $this->address,
                'city' => $this->city,
                'state' => $this->state,
                'country' => $this->country,
                'postal_code' => $this->postal_code,
                'language' => $this->language,
                'timezone' => $this->timezone,
                'theme' => $this->theme,
                'referral_code' => strtoupper(Str::random(8)),
            ];

            $user = User::create($userData);

            // Assign to multiple organizations with single role each
            foreach ($this->selectedOrganizations as $selectedOrg) {
                if (empty($selectedOrg['organization_id']) || empty($selectedOrg['supplier_role_id'])) {
                    continue;
                }

                OrganizationUser::create([
                    'organization_id' => $selectedOrg['organization_id'],
                    'user_id' => $user->id,
                    'branch_id' => $selectedOrg['branch_id'] ?: null,
                    'supplier_role_id' => $selectedOrg['supplier_role_id'],
                    'status' => $selectedOrg['status'] ?? 'active',
                ]);
            }

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => __('Admin created successfully')
            ]);

            return redirect('/admin/admins');

        } catch (\Exception $e) {
            DB::rollBack();
            
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Failed to create admin: ') . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.admins-create')
            ->layout('components.layouts.admin');
    }
}