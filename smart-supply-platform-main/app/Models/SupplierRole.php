<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierRole extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'name',
        'name_info',
        'key',
        'description',
    ];

    protected $casts = [
        'name_info' => 'json',
    ];
    /**
     * Get the organization that owns the role.
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    // public function organization()
    // {
    //     return $this->belongsTo(Organization::class);
    // }

    public function permissions()
    {
        return $this->belongsToMany(
            SupplierPermission::class,
            'supplier_role_permissions',
            'role_id',
            'permission_id'
        )->withTimestamps();
    }

    public function users()
    {
        return $this->hasMany(OrganizationUser::class, 'supplier_role_id');
    }
     /**
     * Get all role-permission relationships.
     */
    public function rolePermissions()
    {
        return $this->hasMany(SupplierRolePermission::class, 'role_id');
    }

 /**
     * Check if role has a specific permission.
     */
    public function hasPermission($permissionName)
    {
        return $this->permissions()->where('name', $permissionName)->exists();
    }

    /**
     * Check if role has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions)
    {
        return $this->permissions()->whereIn('name', $permissions)->exists();
    }

    /**
     * Check if role has all of the given permissions.
     */
    public function hasAllPermissions(array $permissions)
    {
        $rolePermissions = $this->permissions()->pluck('name')->toArray();
        return count(array_intersect($permissions, $rolePermissions)) === count($permissions);
    }

    /**
     * Assign permission(s) to role.
     */
    public function assignPermission($permission)
    {
        if (is_array($permission)) {
            foreach ($permission as $perm) {
                $this->assignSinglePermission($perm);
            }
        } else {
            $this->assignSinglePermission($permission);
        }
    }

    /**
     * Assign a single permission.
     */
    protected function assignSinglePermission($permission)
    {
        if (is_numeric($permission)) {
            $permissionModel = SupplierPermission::find($permission);
        } else {
            $permissionModel = SupplierPermission::where('name', $permission)->first();
        }

        if ($permissionModel && !$this->hasPermission($permissionModel->name)) {
            SupplierRolePermission::create([
                'role_id' => $this->id,
                'permission_id' => $permissionModel->id,
            ]);
        }
    }

    /**
     * Remove permission(s) from role.
     */
    public function removePermission($permission)
    {
        if (is_array($permission)) {
            foreach ($permission as $perm) {
                $this->removeSinglePermission($perm);
            }
        } else {
            $this->removeSinglePermission($permission);
        }
    }

    /**
     * Remove a single permission.
     */
    protected function removeSinglePermission($permission)
    {
        if (is_numeric($permission)) {
            $permissionModel = SupplierPermission::find($permission);
        } else {
            $permissionModel = SupplierPermission::where('name', $permission)->first();
        }

        if ($permissionModel) {
            SupplierRolePermission::where('role_id', $this->id)
                ->where('permission_id', $permissionModel->id)
                ->delete();
        }
    }

    /**
     * Sync permissions with the role.
     */
    public function syncPermissions(array $permissionIds)
    {
        // Remove all existing permissions
        SupplierRolePermission::where('role_id', $this->id)->delete();

        // Add new permissions
        foreach ($permissionIds as $permissionId) {
            SupplierRolePermission::create([
                'role_id' => $this->id,
                'permission_id' => $permissionId,
            ]);
        }
    }
}