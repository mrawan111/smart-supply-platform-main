<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HighlightSection extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];
    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'description',
        'type',
        'order',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'title' => 'array',
        'subtitle' => 'array',
        'description' => 'array',
        'meta_title' => 'array',
        'meta_description' => 'array',
        'meta_keywords' => 'array',
        'status' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get the default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'status' => true,
        'order' => 0,
    ];

    public function items()
    {
        return $this->hasMany(HighlightSectionItem::class, 'section_id');
    }
// Filtered items by position and active status
public function sec_items($position = null)
{
    $query = $this->items()->where('is_active', 1);

    if ($position !== null) {
        $query->where('position', $position);
    }

    return $query;
}


    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}

