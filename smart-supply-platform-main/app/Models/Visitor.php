<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'ip_address',
        'user_agent',
        'browser',
        'device',
        'os',
        'country',
        'city',
        'language',
        'page',
        'referrer',
        'is_bot',
    ];

    protected $casts = [
        'is_bot' => 'boolean',
    ];

      public static function todayCount()
    {
        return static::whereDate('created_at', today())->count();
    }
}
