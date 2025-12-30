<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeInstitutionalWork extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'institutional_work_id',
        'user_id',
    ];

    /**
     * Get the institutional work associated with the employee.
     */
    public function institutionalWork()
    {
        return $this->belongsTo(InstitutionalWork::class);
    }

    /**
     * Get the user (employee) associated with the institutional work.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
