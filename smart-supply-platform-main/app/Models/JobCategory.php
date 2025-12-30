<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    // Correct property name: should be "appends" not "append"
    protected $appends = ['offers_count'];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];

    // Relationship: JobCategory has many JobOffers
    public function jobOffers()
    {
        return $this->hasMany(JobOffer::class);
    }

    // Optional alias for clarity (you can keep only one)
    public function offers()
    {
        return $this->hasMany(JobOffer::class);
    }

    // Accessor to count active offers
    public function getOffersCountAttribute()
    {
        return $this->jobOffers()
            ->where('is_active', 1) // assuming you use is_active
            ->count();
    }
}
