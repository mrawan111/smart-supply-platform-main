<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobOffer extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'requirements' => 'array',
        'location' => 'array',
        'deadline' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }
// jobCategory
  public function jobCategory()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }
        /**
     * Add this relationship to your existing JobOffer model
     */
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get pending applications count
     */
    public function pendingApplicationsCount()
    {
        return $this->applications()->where('status', 'pending')->count();
    }

    /**
     * Get total applications count
     */
    public function totalApplicationsCount()
    {
        return $this->applications()->count();
    }

    /**
     * Check if user has applied
     */
    public function hasUserApplied($userId)
    {
        return $this->applications()->where('user_id', $userId)->exists();
    }
}
