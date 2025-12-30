<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class PaymentIntegration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payment_integrations';

    protected $fillable = [
        // 🔹 معلومات عامة عن بوابة الدفع
        'name',               // اسم بوابة الدفع (مثل: Paymob, Stripe)
        'slug',               // الاسم المختصر أو الكود (مثل: paymob)
        'provider',           // اسم مزود الخدمة (اختياري)
        'description',        // وصف مختصر عن بوابة الدفع

        // 🔹 بيانات الاتصال و المفاتيح (API Credentials)
        'public_key',         // المفتاح العام
        'secret_key',         // المفتاح السري
        'merchant_id',        // رقم التاجر
        'integration_id',     // رقم التكامل Integration ID
        'api_username',       // اسم المستخدم للـ API
        'api_password',       // كلمة مرور الـ API
        'access_token',       // رمز الدخول Access Token
        'refresh_token',      // رمز التجديد Refresh Token

        // 🔹 روابط نقاط النهاية (Endpoints)
        'base_url',           // الرابط الأساسي لخدمة الدفع
        'callback_url',       // رابط العودة بعد الدفع
        'webhook_url',        // رابط استقبال إشعارات الدفع
        'success_url',        // رابط التحويل عند نجاح الدفع
        'fail_url',           // رابط التحويل عند فشل الدفع

        // 🔹 حالة التشغيل و البيئة
        'is_active',          // هل بوابة الدفع مفعلة؟
        'test_mode',          // هل تعمل في وضع الاختبار؟
        'environment',        // نوع البيئة (sandbox أو production)

        // 🔹 معلومات التحويل البنكي (Bank Transfer Info)
        'bank_name',          // اسم البنك
        'account_name',       // اسم صاحب الحساب البنكي
        'account_number',     // رقم الحساب البنكي
        'iban',               // رقم الآيبان الدولي
        'swift_code',         // كود السويفت البنكي
        'branch_name',        // اسم فرع البنك
        'bank_address',       // عنوان البنك
        'instructions_user',  // تعليمات للمستخدم بعد التحويل البنكي

        // 🔹 إعدادات إضافية مرنة
        'config',             // إعدادات إضافية مثل timeout, headers...
        'currencies',         // العملات المدعومة
        'countries',          // الدول المدعومة

        // 🔹 الرسوم والحدود المالية
        'transaction_fee',    // قيمة رسوم المعاملة
        'fee_type',           // نوع الرسوم (ثابتة - نسبة - لا يوجد)
        'min_amount',         // الحد الأدنى للمبلغ
        'max_amount',         // الحد الأقصى للمبلغ

        // 🔹 معلومات إضافية (InstaPay أو حسابات أخرى)
        'phone_number',       // رقم الهاتف المستخدم في التحويل (مثلاً: InstaPay)
        'username',           // اسم المستخدم في الحساب (مثل InstaPay username)
        'notes',              // ملاحظات إضافية حول بوابة الدفع

        // 🔹 الشكل والمظهر
        'logo',               // شعار بوابة الدفع
        'icon',               // أيقونة صغيرة
        'instructions',       // تعليمات الدفع للمستخدم

        // 🔹 المستخدمون المسؤولون
        'created_by',         // المستخدم الذي أنشأ السجل
        'updated_by',         // المستخدم الذي حدّث السجل
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'test_mode' => 'boolean',
        'config' => 'array',
        'currencies' => 'array',
        'countries' => 'array',
        'transaction_fee' => 'decimal:2',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | العلاقات (Relationships)
    |--------------------------------------------------------------------------
    */

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /*
    |--------------------------------------------------------------------------
    | النطاقات (Scopes)
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSandbox($query)
    {
        return $query->where('environment', 'sandbox');
    }

    public function scopeProduction($query)
    {
        return $query->where('environment', 'production');
    }

    /*
    |--------------------------------------------------------------------------
    | الدوال المساعدة (Helpers)
    |--------------------------------------------------------------------------
    */

    public function getConfigValue($key, $default = null)
    {
        return $this->config[$key] ?? $default;
    }

    public function calculateFee(float $amount): float
    {
        if ($this->fee_type === 'percent') {
            return round(($this->transaction_fee / 100) * $amount, 2);
        } elseif ($this->fee_type === 'fixed') {
            return $this->transaction_fee;
        }

        return 0.0;
    }

    public function getDisplayNameAttribute()
    {
        return ucfirst($this->name) . ($this->test_mode ? ' (تجريبي)' : '');
    }
}
