<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationUser extends Pivot
{
    // use SoftDeletes;

    protected $table = 'organization_users';

    protected $guarded = [];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }

    public function supplierRole()
    {
        return $this->belongsTo(SupplierRole::class, 'supplier_role_id');
    }
     public function role()
    {
        return $this->belongsTo(SupplierRole::class, 'supplier_role_id');
    }
}
