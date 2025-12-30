<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class WorkTime extends Model
{
        use HasFactory, SoftDeletes;

     protected $guarded = [];
/**
     * Get formatted working hours
     */
    public function getFormattedHoursAttribute(): string
    {
        if ($this->is_closed) {
            return app()->getLocale() === 'ar' ? 'مغلق' : 'Closed';
        }

        return $this->open_time->format('h:i A') . ' - ' . $this->close_time->format('h:i A');
    }

    /**
     * Get formatted hours in Arabic
     */
    public function getFormattedHoursArAttribute(): string
    {
        if ($this->is_closed) {
            return 'مغلق';
        }

        $openTime = $this->open_time->format('h:i');
        $closeTime = $this->close_time->format('h:i');
        $openPeriod = $this->open_time->format('A') === 'AM' ? 'ص' : 'م';
        $closePeriod = $this->close_time->format('A') === 'AM' ? 'ص' : 'م';

        return "{$openTime} {$openPeriod} - {$closeTime} {$closePeriod}";
    }

    /**
     * Scope for active work times
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered work times
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
