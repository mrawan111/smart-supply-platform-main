<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationSocialMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'platform',
        'url',
        'username',
        'display_name',
        'followers_count',
        'is_verified',
        'is_public',
        'sort_order',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_verified' => 'boolean',
        'is_public' => 'boolean',
    ];

    // 🔗 Relationships
     public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }
}
