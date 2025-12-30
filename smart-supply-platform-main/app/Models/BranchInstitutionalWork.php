<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BranchInstitutionalWork extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_branch_id',
        'institutional_work_id',
    ];

    /**
     * Get the branch associated with this institutional work.
     */
    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'organization_branch_id');
    }

    /**
     * Get the institutional work associated with the branch.
     */
    public function institutionalWork()
    {
        return $this->belongsTo(InstitutionalWork::class);
    }
}
