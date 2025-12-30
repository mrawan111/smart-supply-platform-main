<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationHighlightSectionItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'section_id',
        'title',
        'subtitle',
        'description',
        'icon',
        'image',
        'value',
        'unit',
        'link',
        'is_active',
        'meta',
        'order',
        'position',
    ];

    protected $casts = [
        'title' => 'array',
        'subtitle' => 'array',
        'description' => 'array',
        'meta' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    // Relationships
    public function section()
    {
        return $this->belongsTo(OrganizationHighlightSection::class, 'section_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('created_at', 'desc');
    }

    // Accessors
    public function getTitleAttribute($value)
    {
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : ['ar' => '', 'en' => ''];
    }

    public function getSubtitleAttribute($value)
    {
        if (is_null($value)) {
            return ['ar' => '', 'en' => ''];
        }
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : ['ar' => '', 'en' => ''];
    }

    public function getDescriptionAttribute($value)
    {
        if (is_null($value)) {
            return ['ar' => '', 'en' => ''];
        }
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : ['ar' => '', 'en' => ''];
    }
}