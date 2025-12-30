<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportIssue extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * الحقول القابلة للملء
     */
    protected $fillable = [
        'issue_type',
        'order_id',
        'issue_description',
        'reported_by',
        'status',
        'priority',
        'response_type',
        'response_id',
        'answer',
        'organization_id',
        'organization_response_id',
        'organization_response_notes',
        'organization_response_read',
        'main_response_id',
        'main_response_notes',
        'main_response_read',
        'attachments',
    ];
/**
 * أحداث الموديل (Boot)
 */
protected static function boot()
{
    parent::boot();

    /**
     * قبل الحفظ
     * - ضبط الحالة الافتراضية
     * - ضبط الأولوية
     * - تحويل قيم القراءة إلى Boolean
     * - التأكد من أن المرفقات عبارة عن مصفوفة
     */
    static::saving(function ($issue) {

        // الحالة الافتراضية
        if (empty($issue->status)) {
            $issue->status = 'pending';
        }

        // الأولوية الافتراضية
        if (empty($issue->priority)) {
            $issue->priority = 'medium';
        }

        // جميع قيم "تم القراءة" يجب أن تكون Boolean
        $issue->organization_response_read = (bool) $issue->organization_response_read;
        $issue->main_response_read = (bool) $issue->main_response_read;

        // التأكد من أن المرفقات عبارة عن Array
        if (!is_array($issue->attachments)) {
            $issue->attachments = $issue->attachments ? json_decode($issue->attachments, true) : [];
        }
    });


    /**
     * عند إنشاء بلاغ جديد
     */
    static::created(function ($issue) {

        $reporterName = optional($issue->reporter)->name ?? 'غير معروف';

        logActivity(
            'issue_reported',
            "تم تسجيل بلاغ جديد (#{$issue->id}) بواسطة {$reporterName}.",
            [
                'issue_id'      => $issue->id,
                'order_id'      => $issue->order_id,
                'reported_by'   => $issue->reported_by,
                'issue_type'    => $issue->issue_type,
                'priority'      => $issue->priority,
                'description'   => $issue->issue_description,
                'status'        => $issue->status,
            ]
        );
    });


    /**
     * عند تحديث البلاغ
     */
    static::updated(function ($issue) {

        $changes = $issue->getChanges();

        logActivity(
            'issue_updated',
            "تم تحديث البلاغ #{$issue->id}.",
            [
                'issue_id' => $issue->id,
                'changed_fields' => $changes
            ]
        );

        // تسجيل تغيير الحالة
        if ($issue->wasChanged('status')) {
            logActivity(
                'issue_status_changed',
                "تم تغيير حالة البلاغ #{$issue->id} إلى '{$issue->status}'.",
                [
                    'issue_id' => $issue->id,
                    'status'   => $issue->status
                ]
            );
        }

        // تسجيل استجابة المؤسسة
        if ($issue->wasChanged('organization_response_id') || $issue->wasChanged('organization_response_notes')) {

            $orgUser = optional($issue->organizationResponder)->name ?? 'غير معروف';

            logActivity(
                'organization_responded',
                "قام مسؤول المؤسسة ({$orgUser}) بالرد على البلاغ #{$issue->id}.",
                [
                    'issue_id'      => $issue->id,
                    'response_id'   => $issue->organization_response_id,
                    'notes'         => $issue->organization_response_notes,
                ]
            );
        }

        // تسجيل استجابة الإدارة الرئيسية
        if ($issue->wasChanged('main_response_id') || $issue->wasChanged('main_response_notes')) {

            $adminUser = optional($issue->mainResponder)->name ?? 'غير معروف';

            logActivity(
                'main_admin_responded',
                "قام مسؤول الإدارة الرئيسية ({$adminUser}) بالرد على البلاغ #{$issue->id}.",
                [
                    'issue_id'      => $issue->id,
                    'response_id'   => $issue->main_response_id,
                    'notes'         => $issue->main_response_notes,
                ]
            );
        }
    });


    /**
     * عند حذف البلاغ (Soft Delete)
     */
    static::deleted(function ($issue) {

        logActivity(
            'issue_deleted',
            "تم حذف البلاغ #{$issue->id}.",
            [
                'issue_id' => $issue->id,
            ]
        );
    });


    /**
     * عند استعادة البلاغ
     */
    static::restored(function ($issue) {

        logActivity(
            'issue_restored',
            "تم استعادة البلاغ #{$issue->id}.",
            [
                'issue_id' => $issue->id
            ]
        );
    });
}

    /**
     * Casts
     */
    protected $casts = [
        'attachments' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(AdvOrder::class, 'order_id');
    }


    /**
     * العلاقة مع المستخدم الذي قدم البلاغ
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    /**
     * العلاقة مع الشخص المسؤول عن الرد من المؤسسة
     */
    public function organizationResponder()
    {
        return $this->belongsTo(User::class, 'organization_response_id');
    }

    /**
     * العلاقة مع الشخص المسؤول عن الرد من الإدارة الرئيسية
     */
    public function mainResponder()
    {
        return $this->belongsTo(User::class, 'main_response_id');
    }

    /**
     * العلاقة مع المؤسسة (Organization)
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    /**
     * Scope للبحث عن البلاغات حسب الحالة
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope للبحث حسب الأولوية
     */
    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }
}
