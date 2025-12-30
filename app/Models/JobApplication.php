<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'attachments' => 'array',
        'skills' => 'array',
        'languages' => 'array',
        'expected_salary' => 'decimal:2',
        'has_driving_license' => 'boolean',
        'has_own_car' => 'boolean',
        'willing_to_relocate' => 'boolean',
        'reviewed_at' => 'datetime',
        'available_from' => 'date',
        'date_of_birth' => 'date',
    ];

    // Relationships
    public function jobOffer()
    {
        return $this->belongsTo(JobOffer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes (optional)
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->whereNotNull('reviewed_at');
    }
}
