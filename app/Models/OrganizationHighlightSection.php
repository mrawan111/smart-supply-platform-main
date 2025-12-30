<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationHighlightSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'title',
        'title_en',
        'description',
        'description_en',
        'icon',
        'color',
        'type',
        'sort_order',
        'is_active',
        'show_in_header',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_header' => 'boolean',
        'metadata' => 'array',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function items()
    {
        return $this->hasMany(OrganizationHighlightSectionItem::class, 'section_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInHeader($query)
    {
        return $query->where('show_in_header', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }
}