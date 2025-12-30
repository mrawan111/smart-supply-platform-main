<?php
namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\OrganizationUser;
use App\Models\SupplierRole;
use App\Models\OrganizationBranche;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Users extends Component
{
    use WithPagination;

    // Properties
    public $showModal = false;
    public $isEdit = false;
    public $userId;
    public $search = '';
    
    // User fields
    public $name;
    public $email;
    public $number;
    public $phone;
    public $password;
    public $password_confirmation;
    public $role = 'seller';
    public $status = 'active';
    public $supplier_role_id;
    public $branch_id;

    // Organization data
    public $organization;
    public $roles;
    public $branches;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
           'number' => 'nullable|numeric|unique:users,number,' . $this->userId,
             'phone' => 'nullable|string|max:20',
            'role' => 'required',
            // seller,manager,employee
            'status' => 'required|in:active,inactive,pending',
            'supplier_role_id' => 'nullable|exists:supplier_roles,id',
            'branch_id' => 'nullable|exists:organization_branches,id',
        ];

        if (!$this->isEdit) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        return $rules;
    }

    public function mount()
    {
        $this->loadOrganizationData();
    }

    protected function loadOrganizationData()
    {
        $orgUser = get_user_organization();
        
        if ($orgUser) {
            $this->organization = $orgUser->organization;
            $this->roles = SupplierRole::where('organization_id', $this->organization->id)->get();
            $this->branches = OrganizationBranche::where('organization_id', $this->organization->id)
                ->where('status', 'active')
                ->get();
        }
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'userId',
            'name',
            'email',
            'number',
            'phone',
            'password',
            'password_confirmation',
            'role',
            'status',
            'supplier_role_id',
            'branch_id',
            'isEdit'
        ]);
        $this->resetErrorBag();
    }

    public function store()
    {
        $this->validate();

        try {
            // Create user
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'number' => $this->number,
                
                'password' => Hash::make($this->password),
                'role' => $this->role,
                'status' => $this->status,
            ]);

            // Assign to organization if exists
            if ($this->organization) {
                assign_user_to_organization(
                    $this->organization->id,
                    $user->id,
                    $this->supplier_role_id,
                    $this->branch_id,
                    $this->status
                );
            }

            session()->flash('message', translate_inc('user_created_successfully'));
            $this->closeModal();
            $this->resetPage();
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->userId = $id;

        $user = User::findOrFail($id);
        
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->number = $user->number;
        
        $this->role = $user->role;
        $this->status = $user->status;

        // Load organization user data
        if ($this->organization) {
            $orgUser = OrganizationUser::where('organization_id', $this->organization->id)
                ->where('user_id', $id)
                ->first();

            if ($orgUser) {
                $this->supplier_role_id = $orgUser->supplier_role_id;
                $this->branch_id = $orgUser->branch_id;
            }
        }

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();

        try {
            $user = User::findOrFail($this->userId);

            $updateData = [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'number' => $this->number,
                
                'role' => $this->role,
                'status' => $this->status,
            ];

            // Update password only if provided
            if ($this->password) {
                $updateData['password'] = Hash::make($this->password);
            }

            $user->update($updateData);

            // Update organization assignment
            if ($this->organization) {
                assign_user_to_organization(
                    $this->organization->id,
                    $user->id,
                    $this->supplier_role_id,
                    $this->branch_id,
                    $this->status
                );
            }

            session()->flash('message', translate_inc('user_updated_successfully'));
            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);

            // Don't allow deletion of own account
            if ($user->id === Auth::id()) {
                session()->flash('error', translate_inc('cannot_delete_own_account'));
                return;
            }

            // Remove from organization
            if ($this->organization) {
                remove_user_from_organization($this->organization->id, $user->id);
            }

            // Soft delete user
            $user->delete();

            session()->flash('message', translate_inc('user_deleted_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->status = $user->status === 'active' ? 'inactive' : 'active';
            $user->save();

            session()->flash('message', translate_inc('status_updated_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_occurred'));
        }
    }

    public function render()
    {
        $users = collect();

        if ($this->organization) {
            $users = User::whereHas('organizationUsers', function ($query) {
                $query->where('organization_id', $this->organization->id);
            })
            ->with(['organizationUsers' => function ($query) {
                $query->where('organization_id', $this->organization->id)
                    ->with(['role', 'branch']);
            }])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%')
                        ->orWhere('number',   'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            // number
        }

        return view('livewire.employee.users', [
            'users' => $users
        ])->layout('components.layouts.employee');
    }
}