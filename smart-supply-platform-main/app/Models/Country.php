<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Language;
use App\Models\Currency;
use App\Models\City;
use App\Models\User;

class Country extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'capital_id',
        'currency',
        'region',
        'subregion',
        'flag_url',
        'population',
        'area',
        'gdp',
        'latitude',
        'longitude',
        'status',
        'name',
        'des',
    ];

    protected $casts = [
        'region' => 'json',
        'subregion' => 'json',
        'population' => 'integer',
        'area' => 'float',
        'gdp' => 'decimal:2',
        'latitude' => 'float',
        'longitude' => 'float',
        'status' => 'boolean',
        'name' => 'json',
        'des' => 'json',
    ];

    protected $attributes = [
        'status' => true,
    ];

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the capital city
     */
    public function capital()
    {
        return $this->belongsTo(City::class, 'capital_id');
    }

    /**
     * Get all cities in this country
     */
    public function cities()
    {
        return $this->hasMany(City::class);
    }

    /**
     * Get the primary currency
     */
    public function primaryCurrency()
    {
        return $this->belongsTo(Currency::class, 'currency', 'code');
    }

    /**
     * Get all currencies used in this country
     */
    public function currencies()
    {
        return $this->belongsToMany(Currency::class, 'country_currencies', 'country_code', 'currency_code', 'code', 'code');
    }

    /**
     * Get users from this country
     */
    public function users()
    {
        return $this->hasMany(User::class, 'country', 'code');
    }

    // ==================== SCOPES ====================

    /**
     * Scope active countries only
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope by region
     */
    public function scopeByRegion($query, $region)
    {
        return $query->whereJsonContains('region->en', $region)
                    ->orWhereJsonContains('region->ar', $region);
    }

    /**
     * Scope by currency
     */
    public function scopeByCurrency($query, $currency)
    {
        return $query->where('currency', $currency);
    }

    /**
     * Scope countries with high population
     */
    public function scopeHighPopulation($query, $threshold = 1000000)
    {
        return $query->where('population', '>', $threshold);
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Get country name in current locale
     */
    public function getLocalizedNameAttribute()
    {
        $locale = app()->getLocale();
        $names = $this->name ?? [];
        return $names[$locale] ?? $names['en'] ?? $this->code;
    }

    /**
     * Get country description in current locale
     */
    public function getLocalizedDescriptionAttribute()
    {
        $locale = app()->getLocale();
        $descriptions = $this->des ?? [];
        return $descriptions[$locale] ?? $descriptions['en'] ?? '';
    }

    /**
     * Get region name in current locale
     */
    public function getLocalizedRegionAttribute()
    {
        $locale = app()->getLocale();
        $regions = $this->region ?? [];
        return $regions[$locale] ?? $regions['en'] ?? '';
    }

    /**
     * Get subregion name in current locale
     */
    public function getLocalizedSubregionAttribute()
    {
        $locale = app()->getLocale();
        $subregions = $this->subregion ?? [];
        return $subregions[$locale] ?? $subregions['en'] ?? '';
    }

    /**
     * Get flag URL or default
     */
    public function getFlagAttribute()
    {
        return $this->flag_url ?: asset('images/flags/' . strtolower($this->code) . '.png');
    }

    /**
     * Get population in readable format
     */
    public function getFormattedPopulationAttribute()
    {
        if (!$this->population) return 'N/A';
        
        if ($this->population >= 1000000000) {
            return round($this->population / 1000000000, 1) . 'B';
        }
        if ($this->population >= 1000000) {
            return round($this->population / 1000000, 1) . 'M';
        }
        if ($this->population >= 1000) {
            return round($this->population / 1000, 1) . 'K';
        }
        return number_format($this->population);
    }

    /**
     * Get area in readable format
     */
    public function getFormattedAreaAttribute()
    {
        if (!$this->area) return 'N/A';
        return number_format($this->area) . ' km²';
    }

    /**
     * Get GDP in readable format
     */
    public function getFormattedGdpAttribute()
    {
        if (!$this->gdp) return 'N/A';
        
        if ($this->gdp >= 1000000000000) {
            return '$' . round($this->gdp / 1000000000000, 1) . 'T';
        }
        if ($this->gdp >= 1000000000) {
            return '$' . round($this->gdp / 1000000000, 1) . 'B';
        }
        if ($this->gdp >= 1000000) {
            return '$' . round($this->gdp / 1000000, 1) . 'M';
        }
        return '$' . number_format($this->gdp);
    }

    // ==================== METHODS ====================

    /**
     * Get country flag emoji
     */
    public function getFlagEmoji()
    {
        if (strlen($this->code) !== 2) return '🏳️';
        
        $codepoints = [];
        for ($i = 0; $i < strlen($this->code); $i++) {
            $codepoints[] = 127397 + ord($this->code[$i]);
        }
        
        return mb_convert_encoding('&#' . implode(';&#', $codepoints) . ';', 'UTF-8', 'HTML-ENTITIES');
    }

    /**
     * Calculate distance to another country
     */
    public function distanceTo(Country $country)
    {
        if (!$this->latitude || !$this->longitude || !$country->latitude || !$country->longitude) {
            return null;
        }

        $earthRadius = 6371; // km
        $latDiff = deg2rad($country->latitude - $this->latitude);
        $lonDiff = deg2rad($country->longitude - $this->longitude);
        
        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($this->latitude)) * cos(deg2rad($country->latitude)) *
             sin($lonDiff / 2) * sin($lonDiff / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return round($earthRadius * $c, 2);
    }

    /**
     * Get all active countries for dropdown
     */
    public static function getActiveCountries()
    {
        return static::active()->get()->pluck('localized_name', 'code');
    }

    /**
     * Get countries by region
     */
    public static function getByRegion($region)
    {
        return static::active()->byRegion($region)->get();
    }
}