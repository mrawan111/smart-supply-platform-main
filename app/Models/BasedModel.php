<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class BasedModel extends Model
{
    // use SoftDeletes;

    protected static function boot()
    {
        parent::boot();

        // 📌 Log created
        static::created(function ($model) {
            self::logActivity($model, 'created');
        });

        // 📌 Log updated
        static::updated(function ($model) {
            self::logActivity($model, 'updated');
        });

        // 📌 Log deleted
        static::deleted(function ($model) {
            self::logActivity($model, 'deleted');
        });

        // 📌 Log restored
        static::restored(function ($model) {
            self::logActivity($model, 'restored');
        });
    }

    /**
     * 🔥 Universal activity logger for all models
     */
    protected static function logActivity($model, $action)
    {
        // Model name like "CartWishlist"
        $type = class_basename($model);

        $data = [
            'model' => $type,
            'id'    => $model->id,
            'changes' => $model->getChanges(),
            'ip'   => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
        ];

        if (!function_exists('logActivity')) {
            return;
        }

        logActivity($type, $action, $data);
    }
}
