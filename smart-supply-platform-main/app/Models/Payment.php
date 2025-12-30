<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_id',
        'organization_id',
        'branch_id',
        'payment_number',
        'amount',
        'payment_method',
        'payment_date',
        'reference_number',
        'notes',
        'payment_integration_id',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount'       => 'decimal:2',
    ];

    /**
     * العلاقة مع الفاتورة
     */
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
    public function payment_integration()
        {
            return $this->belongsTo(PaymentIntegration::class);
        }
// paymentIntegration
  public function paymentIntegration()
        {
            return $this->belongsTo(PaymentIntegration::class);
        }
    /**
     * العلاقة مع المؤسسة
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**
     * العلاقة مع الفرع
     */
    public function branch()
    {
        return $this->belongsTo(OrganizationBranche::class,'branch_id');
    }

    /**
     * المستخدم الذي أنشأ الدفع
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
