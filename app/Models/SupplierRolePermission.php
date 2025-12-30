<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierRolePermission extends Pivot
{
    use SoftDeletes;

    protected $table = 'supplier_role_permissions';

    protected $guarded = [];
}
