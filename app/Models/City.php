<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Country;
use App\Models\User\User;
class City extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'country_id',
        'latitude',
        'longitude',
        'population',
        'area',
        'time_zone',
        'is_capital',
        'status',
        'name',
        'region',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'population' => 'integer',
        'area' => 'float',
        'is_capital' => 'boolean',
        'status' => 'boolean',
        'name' => 'json',
        'region' => 'json',
    ];

    protected $attributes = [
        'is_capital' => false,
        'status' => true,
    ];

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the country this city belongs to
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get users from this city
     */
    public function users()
    {
        return $this->hasMany(User::class, 'city', 'name->en');
    }

    // ==================== SCOPES ====================

    /**
     * Scope active cities only
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope capital cities only
     */
    public function scopeCapitals($query)
    {
        return $query->where('is_capital', true);
    }

    /**
     * Scope by country
     */
    public function scopeByCountry($query, $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    /**
     * Scope cities with high population
     */
    public function scopeHighPopulation($query, $threshold = 100000)
    {
        return $query->where('population', '>', $threshold);
    }

    /**
     * Scope by timezone
     */
    public function scopeByTimezone($query, $timezone)
    {
        return $query->where('time_zone', $timezone);
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Get city name in current locale
     */
    public function getLocalizedNameAttribute()
    {
        $locale = app()->getLocale();
        $names = $this->name ?? [];
        return $names[$locale] ?? $names['en'] ?? 'Unknown City';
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
     * Get population in readable format
     */
    public function getFormattedPopulationAttribute()
    {
        if (!$this->population) return 'N/A';
        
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
        return number_format($this->area, 2) . ' km²';
    }

    /**
     * Get full location string
     */
    public function getFullLocationAttribute()
    {
        $parts = [$this->localized_name];
        
        if ($this->localized_region) {
            $parts[] = $this->localized_region;
        }
        
        if ($this->country) {
            $parts[] = $this->country->localized_name;
        }
        
        return implode(', ', $parts);
    }

    /**
     * Get current local time
     */
    public function getCurrentTimeAttribute()
    {
        try {
            return now()->setTimezone($this->time_zone);
        } catch (\Exception $e) {
            return now();
        }
    }

    // ==================== METHODS ====================

    /**
     * Calculate distance to another city
     */
    public function distanceTo(City $city)
    {
        $earthRadius = 6371; // km
        $latDiff = deg2rad($city->latitude - $this->latitude);
        $lonDiff = deg2rad($city->longitude - $this->longitude);
        
        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($this->latitude)) * cos(deg2rad($city->latitude)) *
             sin($lonDiff / 2) * sin($lonDiff / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return round($earthRadius * $c, 2);
    }

    /**
     * Get nearby cities within radius
     */
    public function getNearbycities($radiusKm = 100)
    {
        return static::active()
            ->where('id', '!=', $this->id)
            ->where('country_id', $this->country_id)
            ->get()
            ->filter(function ($city) use ($radiusKm) {
                return $this->distanceTo($city) <= $radiusKm;
            });
    }

    /**
     * Get weather info (placeholder for API integration)
     */
    public function getWeatherInfo()
    {
        // This would integrate with weather API like OpenWeatherMap
        return [
            'temperature' => null,
            'description' => null,
            'humidity' => null,
            'pressure' => null,
        ];
    }

    /**
     * Get all active cities for dropdown
     */
    public static function getActiveCities()
    {
        return static::active()->with('country')->get()->mapWithKeys(function ($city) {
            return [$city->id => $city->full_location];
        });
    }

    /**
     * Get cities by country
     */
    public static function getByCountry($countryId)
    {
        return static::active()->byCountry($countryId)->get()->pluck('localized_name', 'id');
    }

    /**
     * Get capital cities
     */
    public static function getCapitals()
    {
        return static::active()->capitals()->with('country')->get();
    }
}