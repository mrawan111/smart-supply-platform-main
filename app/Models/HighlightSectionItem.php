<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HighlightSectionItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];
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
    ];

    public function section()
    {
        return $this->belongsTo(HighlightSection::class, 'section_id');
    }
 
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
