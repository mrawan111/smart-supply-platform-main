<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserOrganizationNumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'user_id',
        'number',
        'status',
        'reason_for_rejected',
        'approved_at',
        'rejected_at',
        'pending_at',
    ];
protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'pending_at'  => 'datetime',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            // عند تغيير الحالة
            if ($model->isDirty('status')) {
                $status = $model->status;

                // إعادة تعيين كل التواريخ
                $model->approved_at = null;
                $model->rejected_at = null;
                $model->pending_at  = null;

                // تحديث التاريخ المقابل
                switch ($status) {
                    case 'approval':
                        $model->approved_at = now();
                        break;
                    case 'rejected':
                        $model->rejected_at = now();
                        break;
                    case 'pending':
                        $model->pending_at = now();
                        break;
                }
            }
        });
    }
    /*
    |--------------------------------------------------------------------------
    | Auto Generate Number
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            // لو الرقم مش موجود → نولده تلقائي
            if (empty($model->number)) {

                $last = self::where('organization_id', $model->organization_id)
                    ->orderBy('number', 'desc')
                    ->first();

                // احصل على آخر رقم وزوّده
                $next = $last ? ((int)$last->number + 1) : 1;

                // 001 – 002 – 010 – 110
                $model->number = str_pad($next, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

     /*
    |--------------------------------------------------------------------------
    | Scopes (اختياري)
    |--------------------------------------------------------------------------
    */

    // فقط المقبولين
    public function scopeApproved($query)
    {
        return $query->where('status', 'approvel');
    }

    // فقط المعلقين
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // فقط المرفوضين
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
