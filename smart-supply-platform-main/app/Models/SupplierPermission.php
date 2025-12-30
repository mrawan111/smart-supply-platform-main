<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierPermission extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public function roles()
    {
        return $this->belongsToMany(SupplierRole::class, 'supplier_role_permissions', 'permission_id', 'role_id')->withTimestamps();
    }
}
