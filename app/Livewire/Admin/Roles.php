<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SupplierRole;
use App\Models\SupplierPermission;
use App\Models\SupplierRolePermission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Roles extends Component
{
    use WithPagination;

    // Properties
    public $showModal = false;
    public $showPermissionsModal = false;
    public $isEdit = false;
    public $roleId;
    public $search = '';
    
    // Role fields
    public $name;
    public $name_ar;
    public $name_en;
    public $key;
    public $description;
    public $organization_id;
    
    // Permissions
    public $selectedPermissions = [];
    public $permissionGroups = [];
    public $currentRoleForPermissions;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'name_ar' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'key' => 'nullable|string|max:255|unique:supplier_roles,key,' . $this->roleId . ',id,organization_id,' . $this->organization_id,
            'description' => 'nullable|string|max:1000',
        ];

        return $rules;
    }

    public function mount()
    {
        // $orgUser = get_user_organization();
        // if ($orgUser) {
        //     $this->organization_id = $orgUser->organization_id;
        // }
        
        $this->loadPermissionGroups();
    }

    protected function loadPermissionGroups()
    {
        $permissions = SupplierPermission::orderBy('group')->orderBy('name')->get();
        
        $this->permissionGroups = $permissions->groupBy('group')->map(function ($group) {
            return $group->map(function ($permission) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'description' => $permission->description,
                ];
            });
        })->toArray();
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
            'roleId',
            'name',
            'name_ar',
            'name_en',
            'key',
            'description',
            'isEdit'
        ]);
        $this->resetErrorBag();
    }

    // public function store()
    // {
    //     $this->validate();

    //     try {
    //         DB::beginTransaction();

    //         $nameInfo = [
    //             'ar' => $this->name_ar,
    //             'en' => $this->name_en,
    //         ];

    //         SupplierRole::create([
    //             'organization_id' => $this->organization_id,
    //             'name' => $this->name,
    //             'name_info' => json_encode($nameInfo, JSON_UNESCAPED_UNICODE),
    //             'key' => $this->key ?: Str::slug($this->name_en),
    //             'description' => $this->description,
    //         ]);

    //         DB::commit();

    //         session()->flash('message', translate_inc('role_created_successfully'));
    //         $this->closeModal();
    //         $this->resetPage();
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
    //     }
    // }

    // public function edit($id)
    // {
    //     $this->isEdit = true;
    //     $this->roleId = $id;

    //     $role = SupplierRole::findOrFail($id);
        
    //     $this->name = $role->name;
    //     $this->key = $role->key;
    //     $this->description = $role->description;

    //     $nameInfo = is_string($role->name_info) 
    //         ? json_decode($role->name_info, true) 
    //         : $role->name_info;

    //     $this->name_ar = $nameInfo['ar'] ?? '';
    //     $this->name_en = $nameInfo['en'] ?? '';

    //     $this->showModal = true;
    // }

    public function update()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $role = SupplierRole::findOrFail($this->roleId);

            $nameInfo = [
                'ar' => $this->name_ar,
                'en' => $this->name_en,
            ];

            $role->update([
                'name' => $this->name,
                'name_info' => json_encode($nameInfo, JSON_UNESCAPED_UNICODE),
                'key' => $this->key ?: Str::slug($this->name_en),
                'description' => $this->description,
            ]);

            DB::commit();

            session()->flash('message', translate_inc('role_updated_successfully'));
            $this->closeModal();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $role = SupplierRole::findOrFail($id);

            // Check if role has users
            $hasUsers = \App\Models\OrganizationUser::where('supplier_role_id', $id)->exists();
            
            if ($hasUsers) {
                session()->flash('error', translate_inc('cannot_delete_role_with_users'));
                return;
            }

            // Prevent deletion of superadmin role
            if ($role->key === 'superadmin') {
                session()->flash('error', translate_inc('cannot_delete_superadmin_role'));
                return;
            }

            $role->delete();

            session()->flash('message', translate_inc('role_deleted_successfully'));
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function openPermissionsModal($roleId)
    {
        $this->currentRoleForPermissions = SupplierRole::findOrFail($roleId);
        
        // Load current permissions for this role
        $this->selectedPermissions = SupplierRolePermission::where('role_id', $roleId)
            ->pluck('permission_id')
            ->toArray();

        $this->showPermissionsModal = true;
    }

    public function closePermissionsModal()
    {
        $this->showPermissionsModal = false;
        $this->selectedPermissions = [];
        $this->currentRoleForPermissions = null;
    }

    public function updatePermissions()
    {
        try {
            DB::beginTransaction();

            // Delete all existing permissions for this role
            SupplierRolePermission::where('role_id', $this->currentRoleForPermissions->id)->delete();

            // Add selected permissions
            foreach ($this->selectedPermissions as $permissionId) {
                SupplierRolePermission::create([
                    'role_id' => $this->currentRoleForPermissions->id,
                    'permission_id' => $permissionId,
                ]);
            }

            DB::commit();

            session()->flash('message', translate_inc('permissions_updated_successfully'));
            $this->closePermissionsModal();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', translate_inc('error_occurred') . ': ' . $e->getMessage());
        }
    }

    public function togglePermission($permissionId)
    {
        if (in_array($permissionId, $this->selectedPermissions)) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, [$permissionId]);
        } else {
            $this->selectedPermissions[] = $permissionId;
        }
    }

    public function selectAllInGroup($group)
    {
        $groupPermissionIds = collect($this->permissionGroups[$group])->pluck('id')->toArray();
        $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $groupPermissionIds));
    }

    public function deselectAllInGroup($group)
    {
        $groupPermissionIds = collect($this->permissionGroups[$group])->pluck('id')->toArray();
        $this->selectedPermissions = array_diff($this->selectedPermissions, $groupPermissionIds);
    }

    public function render()
    {
        $roles = collect();

        // if ($this->organization_id) {
        // where('organization_id', $this->organization_id)
                // ->
            $roles = SupplierRole::withCount('permissions')
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('key', 'like', '%' . $this->search . '%')
                            ->orWhere('description', 'like', '%' . $this->search . '%');
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        // }

        return view('livewire.admin.roles', [
            'roles' => $roles
        ])  ->layout('components.layouts.admin');
    }
}