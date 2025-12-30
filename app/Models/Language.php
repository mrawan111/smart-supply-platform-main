<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Languages extends Model
{
    use HasFactory, SoftDeletes;
 protected $fillable = [
        'locale',
        'code', 
        'name',
        'logo',
        'icon',
        'desc',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get active languages only
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Get inactive languages only
     */
    public function scopeInactive($query)
    {
        return $query->where('status', false);
    }

    /**
     * Get language by locale
     */
    public function scopeByLocale($query, $locale)
    {
        return $query->where('locale', $locale);
    }

    /**
     * Get language by code
     */
    public function scopeByCode($query, $code)
    {
        return $query->where('code', $code);
    }

    /**
     * Get the logo URL attribute
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /**
     * Check if language is active
     */
    public function isActive()
    {
        return $this->status;
    }

    /**
     * Check if language is inactive
     */
    public function isInactive()
    {
        return !$this->status;
    }

    /**
     * Get the status text attribute
     */
    public function getStatusTextAttribute()
    {
        return $this->status ? 'نشط' : 'غير نشط';
    }

}