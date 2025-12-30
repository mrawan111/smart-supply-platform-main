<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'type',
        'file_path',
        'status',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the organization that owns the document
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        if (!isset($this->meta['file_size'])) {
            return translate_inc('not_available');
        }

        $bytes = $this->meta['file_size'];
        $units = [
            translate_inc('bytes'),
            translate_inc('kilobytes'),
            translate_inc('megabytes'),
            translate_inc('gigabytes')
        ];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Check if document is expired
     */
    public function getIsExpiredAttribute()
    {
        if (!isset($this->meta['expiry_date']) || empty($this->meta['expiry_date'])) {
            return false;
        }

        return now()->greaterThan($this->meta['expiry_date']);
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiryAttribute()
    {
        if (!isset($this->meta['expiry_date']) || empty($this->meta['expiry_date'])) {
            return null;
        }

        return now()->diffInDays($this->meta['expiry_date'], false);
    }

    /**
     * Get file icon based on extension
     */
    public function getFileIconAttribute()
    {
        $extension = $this->meta['file_extension'] ?? '';

        $icons = [
            'pdf' => '📄',
            'doc' => '📝',
            'docx' => '📝',
            'xls' => '📊',
            'xlsx' => '📊',
            'jpg' => '🖼️',
            'jpeg' => '🖼️',
            'png' => '🖼️',
        ];

        return $icons[$extension] ?? '📎';
    }

    /**
     * Get translated document type name
     */
    public function getTypeNameAttribute()
    {
        $types = [
            'commercial_register' => translate_inc('commercial_register'),
            'tax_card' => translate_inc('tax_card'),
            'vat_certificate' => translate_inc('vat_certificate'),
            'business_license' => translate_inc('business_license'),
            'insurance_policy' => translate_inc('insurance_policy'),
            'contract' => translate_inc('contract'),
            'invoice' => translate_inc('invoice'),
            'receipt' => translate_inc('receipt'),
            'certificate' => translate_inc('certificate'),
            'permit' => translate_inc('permit'),
            'identification' => translate_inc('identification'),
            'bank_statement' => translate_inc('bank_statement'),
            'financial_report' => translate_inc('financial_report'),
            'other' => translate_inc('other'),
        ];

        return $types[$this->type] ?? $this->type;
    }

    /**
     * Get translated status name
     */
    public function getStatusNameAttribute()
    {
        $statuses = [
            'pending' => translate_inc('pending'),
            'verified' => translate_inc('verified'),
            'rejected' => translate_inc('rejected'),
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get status badge color class
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500',
            'verified' => 'bg-green-500/20 text-green-300 border-green-500',
            'rejected' => 'bg-red-500/20 text-red-300 border-red-500',
        ];

        return $colors[$this->status] ?? 'bg-gray-500/20 text-gray-300 border-gray-500';
    }

    /**
     * Get expiry status with translation
     */
    public function getExpiryStatusAttribute()
    {
        if (!isset($this->meta['expiry_date']) || empty($this->meta['expiry_date'])) {
            return null;
        }

        if ($this->is_expired) {
            return [
                'text' => translate_inc('expired'),
                'class' => 'bg-red-500/20 text-red-300 border-red-500',
            ];
        }

        $daysUntilExpiry = $this->days_until_expiry;
        if ($daysUntilExpiry !== null && $daysUntilExpiry <= 30) {
            return [
                'text' => $daysUntilExpiry . ' ' . translate_inc('days_remaining'),
                'class' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500',
            ];
        }

        return null;
    }

    /**
     * Scope for pending documents
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for verified documents
     */
    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    /**
     * Scope for rejected documents
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope for expired documents
     */
    public function scopeExpired($query)
    {
        return $query->whereRaw("JSON_EXTRACT(meta, '$.expiry_date') < ?", [now()->toDateString()]);
    }

    /**
     * Scope for expiring soon (within 30 days)
     */
    public function scopeExpiringSoon($query)
    {
        return $query->whereRaw("JSON_EXTRACT(meta, '$.expiry_date') BETWEEN ? AND ?", [
            now()->toDateString(),
            now()->addDays(30)->toDateString()
        ]);
    }

    /**
     * Scope for search
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('type', 'like', '%' . $search . '%')
              ->orWhereRaw("JSON_EXTRACT(meta, '$.document_number') LIKE ?", ['%' . $search . '%'])
              ->orWhereRaw("JSON_EXTRACT(meta, '$.notes') LIKE ?", ['%' . $search . '%'])
              ->orWhereRaw("JSON_EXTRACT(meta, '$.issuing_authority') LIKE ?", ['%' . $search . '%']);
        });
    }

    /**
     * Scope for filter by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for filter by status
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}