<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class WeeklyCoverage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'city_id',
        'day_of_week',
        'coverage_from',
        'coverage_to',
        'latitude',
        'longitude',
        'address',
        'is_active',
        'branch_id',
        'distance',
    ];

    protected $casts = [
        'day_of_week'   => 'integer',
        'coverage_from' => 'datetime:H:i',
        'coverage_to'   => 'datetime:H:i',
        'latitude'      => 'decimal:8',
        'longitude'     => 'decimal:8',
        'is_active'     => 'boolean',
        'distance'      => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // المؤسسة المالكة
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    // المدينة
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    // العلاقة المباشرة مع الفرع
    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class, 'branch_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    public function getDayNameAttribute(): string
    {
        return match ($this->day_of_week) {
            1 => 'Saturday',
            2 => 'Sunday',
            3 => 'Monday',
            4 => 'Tuesday',
            5 => 'Wednesday',
            6 => 'Thursday',
            7 => 'Friday',
            default => 'Unknown',
        };
    }

    public function getCoverageTimeAttribute(): string
    {
        if ($this->coverage_from && $this->coverage_to) {
            return $this->coverage_from->format('H:i') . ' - ' . $this->coverage_to->format('H:i');
        }
        return 'No time set';
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('day_of_week', $day);
    }

    public function scopeByCity($query, $cityId)
    {
        return $query->where('city_id', $cityId);
    }

    public function scopeByOrganization($query, $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    public function scopeByBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }

    /*
    |--------------------------------------------------------------------------
    | Methods
    |--------------------------------------------------------------------------
    */

    public function isCoverageTimeValid(): bool
    {
        if (!$this->coverage_from || !$this->coverage_to) {
            return false;
        }

        return $this->coverage_from->lessThan($this->coverage_to);
    }

    public function isActiveOnDay($day): bool
    {
        return $this->is_active && $this->day_of_week == $day;
    }

    /**
     * Calculate and update distance to branch
     */
    public function calculateAndSetDistance(): void
    {
        if ($this->branch && $this->branch->latitude && $this->branch->longitude) {
            $this->distance = $this->calculateDistance(
                $this->latitude,
                $this->longitude,
                $this->branch->latitude,
                $this->branch->longitude
            );
            $this->saveQuietly();
        }
    }

    /**
     * Calculate distance between two coordinates
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2): int
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        return (int) round($distance);
    }


    protected function coverageFrom(): Attribute
{
    return Attribute::make(
        get: fn ($value) => $value ? substr($value, 0, 5) : null,
    );
}

protected function coverageTo(): Attribute
{
    return Attribute::make(
        get: fn ($value) => $value ? substr($value, 0, 5) : null,
    );
}
}