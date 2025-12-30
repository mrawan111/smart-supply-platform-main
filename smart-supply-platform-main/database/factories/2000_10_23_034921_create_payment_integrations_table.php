<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('payment_integrations', function (Blueprint $table) {
    $table->id(); // رقم تعريفي فريد للتكامل

    // معلومات عامة عن بوابة الدفع
    $table->string('name'); // اسم بوابة الدفع (مثلاً: Paymob, Stripe)
    $table->string('slug')->unique(); // الاسم المختصر أو الكود (مثل: paymob)
    $table->string('provider')->nullable(); // اسم مزود الخدمة (اختياري)
    $table->text('description')->nullable(); // وصف مختصر عن التكامل

    // بيانات الربط (API Credentials)
    $table->string('public_key')->nullable(); // المفتاح العام
    $table->string('secret_key')->nullable(); // المفتاح السري
    $table->string('merchant_id')->nullable(); // رقم التاجر
    $table->string('integration_id')->nullable(); // رقم التكامل Integration ID
    $table->string('api_username')->nullable(); // اسم مستخدم الـ API
    $table->string('api_password')->nullable(); // كلمة مرور الـ API
    $table->string('access_token')->nullable(); // رمز الدخول Access Token
    $table->string('refresh_token')->nullable(); // رمز التجديد Refresh Token

    // روابط الاتصال بالخدمة
    $table->string('base_url')->nullable(); // الرابط الأساسي لنقطة الاتصال
    $table->string('callback_url')->nullable(); // رابط العودة بعد الدفع
    $table->string('webhook_url')->nullable(); // رابط استقبال الإشعارات من بوابة الدفع
    $table->string('success_url')->nullable(); // رابط التحويل عند نجاح الدفع
    $table->string('fail_url')->nullable(); // رابط التحويل عند فشل الدفع

    // حالة التشغيل
    $table->boolean('is_active')->default(true); // هل التكامل مفعّل؟
    $table->boolean('test_mode')->default(false); // هل في الوضع التجريبي؟
    $table->enum('environment', ['sandbox', 'production'])->default('sandbox'); // نوع البيئة

    // 🔹 معلومات التحويل البنكي (Bank Transfer Info)
    $table->string('bank_name')->nullable(); // اسم البنك
    $table->string('account_name')->nullable(); // اسم صاحب الحساب
    $table->string('account_number')->nullable(); // رقم الحساب البنكي
    $table->string('iban')->nullable(); // رقم الـ IBAN الدولي
    $table->string('swift_code')->nullable(); // كود السويفت
    $table->string('branch_name')->nullable(); // اسم الفرع
    $table->string('bank_address')->nullable(); // عنوان البنك
    $table->text('instructions_user')->nullable(); // تعليمات مخصصة للمستخدم بعد التحويل

    // إعدادات إضافية مرنة
    $table->json('config')->nullable(); // إعدادات إضافية مثل timeout, headers...
    $table->json('currencies')->nullable(); // العملات المدعومة
    $table->json('countries')->nullable(); // الدول المدعومة

    // الرسوم والحدود المالية
    $table->decimal('transaction_fee', 8, 2)->default(0); // قيمة الرسوم
    $table->enum('fee_type', ['fixed', 'percent', 'none'])->default('none'); // نوع الرسوم
    $table->decimal('min_amount', 10, 2)->nullable(); // الحد الأدنى للمبلغ
    $table->decimal('max_amount', 10, 2)->nullable(); // الحد الأقصى للمبلغ

    $table->string('phone_number')->nullable(); //    
    $table->string('username')->nullable(); //    
    $table->text('notes')->nullable(); //  notes

    // الشكل والمظهر
    $table->string('logo')->nullable(); // شعار بوابة الدفع
    $table->string('icon')->nullable(); // أيقونة صغيرة
    $table->text('instructions')->nullable(); // تعليمات الدفع للمستخدم

    
    // المستخدم الذي أنشأ أو عدّل التكامل
    $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // أنشأه المستخدم
    $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete(); // عدّله المستخدم

    // الحذف اللين والتواريخ
    $table->softDeletes(); // حذف لين (لا يحذف السجل نهائياً)
    $table->timestamps(); // created_at و updated_at

    // فهارس إضافية
    $table->index(['is_active', 'test_mode']); // لتحسين سرعة البحث
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_integrations');
    }
};
