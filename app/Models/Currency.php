<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;
use App\Models\Country;

class Currency extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status',
        'code',
        'name',
        'symbol',
        'exchange_rate',
        'country_code',
        'countries',
        'is_crypto',
        'is_major',
        'decimal_places',
        'format_pattern',
        'rate_updated_at',
        'rate_source',
    ];

    protected $casts = [
        'status' => 'boolean',
        'name' => 'json',
        'countries' => 'json',
        'is_crypto' => 'boolean',
        'is_major' => 'boolean',
        'decimal_places' => 'integer',
        'exchange_rate' => 'decimal:6',
        'rate_updated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => true,
        'exchange_rate' => 1.000000,
        'decimal_places' => 2,
        'is_crypto' => false,
        'is_major' => false,
    ];

    // ==================== RELATIONSHIPS ====================

    /**
     * Get the country that primarily uses this currency
     */
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code', 'code');
    }

    /**
     * Get all countries that use this currency
     */
    public function countriesUsing()
    {
        return $this->belongsToMany(Country::class, 'country_currencies', 'currency_code', 'country_code', 'code', 'code');
    }

    // ==================== SCOPES ====================

    /**
     * Scope active currencies only
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope major currencies only
     */
    public function scopeMajor($query)
    {
        return $query->where('is_major', true);
    }

    /**
     * Scope crypto currencies only
     */
    public function scopeCrypto($query)
    {
        return $query->where('is_crypto', true);
    }

    /**
     * Scope traditional currencies only
     */
    public function scopeTraditional($query)
    {
        return $query->where('is_crypto', false);
    }

    /**
     * Scope by country
     */
    public function scopeByCountry($query, $countryCode)
    {
        return $query->where('country_code', $countryCode)
                    ->orWhereJsonContains('countries', $countryCode);
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Get currency name in current locale
     */
    public function getLocalizedNameAttribute()
    {
        $locale = app()->getLocale();
        $names = $this->name ?? [];
        return $names[$locale] ?? $names['en'] ?? $this->code;
    }

    /**
     * Check if exchange rate is outdated
     */
    public function getRateIsOutdatedAttribute()
    {
        if (!$this->rate_updated_at) {
            return true;
        }
        
        return $this->rate_updated_at->diffInHours(now()) > 24;
    }

    /**
     * Get formatted symbol with code
     */
    public function getDisplaySymbolAttribute()
    {
        return $this->symbol ? "{$this->symbol} ({$this->code})" : $this->code;
    }

    /**
     * Get currency type
     */
    public function getTypeAttribute()
    {
        if ($this->is_crypto) {
            return 'cryptocurrency';
        }
        return $this->is_major ? 'major' : 'minor';
    }

    // ==================== METHODS ====================

    /**
     * Convert amount from USD to this currency
     */
    public function convertFromUsd($amount)
    {
        return round($amount * $this->exchange_rate, $this->decimal_places);
    }

    /**
     * Convert amount from this currency to USD
     */
    public function convertToUsd($amount)
    {
        return round($amount / $this->exchange_rate, 2);
    }

    /**
     * Convert amount between currencies
     */
    public function convertTo(Currency $toCurrency, $amount)
    {
        $usdAmount = $this->convertToUsd($amount);
        return $toCurrency->convertFromUsd($usdAmount);
    }

    /**
     * Format amount with currency symbol
     */
    public function format($amount, $showSymbol = true)
    {
        $formatted = number_format($amount, $this->decimal_places);
        
        if ($showSymbol && $this->symbol) {
            return $this->symbol . $formatted;
        }
        
        return $formatted . ' ' . $this->code;
    }

    /**
     * Update exchange rate
     */
    public function updateRate($newRate, $source = null)
    {
        $this->update([
            'exchange_rate' => $newRate,
            'rate_updated_at' => now(),
            'rate_source' => $source,
        ]);
    }

    /**
     * Get all major currencies for dropdown
     */
    public static function getMajorCurrencies()
    {
        return static::active()->major()->get()->pluck('localized_name', 'code');
    }

    /**
     * Get default currency
     */
    public static function getDefault()
    {
        return static::where('code', config('app.currency', 'USD'))->first();
    }
}
