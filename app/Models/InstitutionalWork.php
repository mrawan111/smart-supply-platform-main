<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstitutionalWork extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'icon',
         'pricing_type',
                 'is_active',

        'parent_id',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function employees()
    {
        return $this->hasMany(EmployeeInstitutionalWork::class);
    }

    public function branches()
    {
        return $this->hasMany(BranchInstitutionalWork::class);
    }
}
