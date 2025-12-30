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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // translatable / public
            $table->json('name')->nullable()->comment('اسم المستخدم // {"ar":"","en":""}');
            $table->string('email', 100)->unique()->comment('البريد الإلكتروني');
            $table->string('password')->comment('كلمة المرور');

            $table->string('number')->nullable()->comment('    number');

            // core
            $table->enum('role', ['admin', 'owner','manager', 'employee', 'vendor', 'customer'])->default('customer')->comment('الدور الافتراضي على مستوى النظام');
            $table->string('avatar_url')->nullable()->comment('رابط صورة المستخدم');
            $table->string('phone', 20)->nullable()->comment('رقم الهاتف');
            $table->enum('status', ['active', 'inactive', 'suspended', 'pending'])->default('active')->comment('حالة المستخدم');

            // profile
            $table->string('first_name')->nullable()->comment('الاسم الأول');
            $table->string('last_name')->nullable()->comment('اسم العائلة');
            $table->date('date_of_birth')->nullable()->comment('تاريخ الميلاد');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->comment('الجنس');
            $table->string('nationality', 50)->nullable()->comment('الجنسية');
            $table->string('national_id', 50)->nullable()->comment('الهوية الوطنية أو السجل المدني');
            $table->string('passport_number', 50)->nullable()->comment('رقم جواز السفر');

            // contact
            $table->string('secondary_email', 100)->nullable()->comment('البريد الإلكتروني الثانوي');
            $table->string('secondary_phone', 20)->nullable()->comment('الهاتف الثانوي');
            $table->string('whatsapp', 20)->nullable()->comment('واتساب');
            $table->string('telegram', 50)->nullable()->comment('تلغرام');
            $table->string('website')->nullable()->comment('الموقع الشخصي');

            // address
            $table->text('address')->nullable()->comment('العنوان الكامل');
            $table->string('city', 100)->nullable()->comment('المدينة');
            $table->string('state', 100)->nullable()->comment('الولاية/المحافظة');
            $table->string('country', 100)->nullable()->comment('البلد');
            $table->string('postal_code', 20)->nullable()->comment('الرمز البريدي');
            $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض');
            $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول');

            // business info (for vendors)
            $table->json('company_name')->nullable()->comment('اسم الشركة // {"ar":"","en":""}');
            $table->string('business_license')->nullable()->comment('رخصة العمل / السجل التجاري');
            $table->string('tax_number')->nullable()->comment('الرقم الضريبي');
            $table->json('business_description')->nullable()->comment('وصف العمل // {"ar":"","en":""}');
            $table->string('industry', 100)->nullable()->comment('نوع الصناعة');

            // finance
            $table->decimal('wallet', 12, 2)->default(0)->comment('رصيد المحفظة');
            $table->decimal('credit_limit', 12, 2)->default(0)->comment('الحد الائتماني');
            $table->string('currency', 3)->default('EGP')->comment('العملة الافتراضية');
            $table->string('payment_method')->nullable()->comment('طريقة الدفع المفضلة');
            $table->string('bank_account')->nullable()->comment('رقم الحساب البنكي');
            $table->string('iban')->nullable()->comment('رقم الآيبان');

            // verification / security
            $table->timestamp('email_verified_at')->nullable()->comment('تاريخ تحقق البريد');
            $table->string('email_code', 20)->nullable()->comment('كود تحقق البريد');
            $table->timestamp('phone_verified_at')->nullable()->comment('تاريخ تحقق الهاتف');
            $table->string('phone_code', 20)->nullable()->comment('كود تحقق الهاتف');
            $table->timestamp('identity_verified_at')->nullable()->comment('تاريخ تحقق الهوية');
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending')->comment('حالة KYC');
            $table->text('kyc_notes')->nullable()->comment('ملاحظات KYC');

            // login / activity
            $table->timestamp('last_login')->nullable()->comment('آخر تسجيل دخول');
            $table->string('last_login_ip', 45)->nullable()->comment('آخر IP');
            $table->string('user_agent')->nullable()->comment('معلومات المتصفح');
            $table->integer('login_attempts')->default(0)->comment('محاولات الدخول');
            $table->timestamp('locked_until')->nullable()->comment('مقفل حتى');

            // two-factor
            $table->boolean('two_factor_enabled')->default(false)->comment('تفعيل المصادقة الثنائية');
            $table->text('two_factor_secret')->nullable()->comment('سر المصادقة الثنائية');
            $table->text('two_factor_recovery_codes')->nullable()->comment('أكواد الاسترداد');
            $table->timestamp('two_factor_confirmed_at')->nullable()->comment('تاريخ تأكيد المصادقة الثنائية');

            // preferences / settings
            $table->string('language', 5)->default('ar')->comment('اللغة المفضلة');
            $table->string('timezone', 50)->default('Africa/Cairo')->comment('المنطقة الزمنية');
            $table->enum('theme', ['light', 'dark', 'auto'])->default('light')->comment('سمة الواجهة');
            $table->json('preferences')->nullable()->comment('تفضيلات المستخدم // json');
            $table->json('settings')->nullable()->comment('إعدادات المستخدم // json');

            // notifications & marketing
            $table->boolean('email_notifications')->default(true)->comment('إشعارات البريد');
            $table->boolean('sms_notifications')->default(false)->comment('إشعارات SMS');
            $table->boolean('push_notifications')->default(true)->comment('إشعارات الدفع');
            $table->json('notification_preferences')->nullable()->comment('تفضيلات الإشعارات // json');
            $table->boolean('offers_notifications')->default(true)->comment('إشعارات العروض');
            $table->boolean('blog_notifications')->default(false)->comment('إشعارات المدونة');
            $table->boolean('newsletter')->default(true)->comment('الاشتراك بالنشرة الإخبارية');
            $table->boolean('marketing_consent')->default(false)->comment('موافقة التسويق');
            $table->boolean('data_processing_consent')->default(true)->comment('موافقة معالجة البيانات');

            // legal / privacy
            $table->timestamp('terms_accepted_at')->nullable()->comment('تاريخ قبول الشروط');
            $table->string('terms_version', 10)->nullable()->comment('إصدار الشروط');
            $table->timestamp('privacy_accepted_at')->nullable()->comment('تاريخ قبول سياسة الخصوصية');

            // social login ids
            $table->string('facebook_id')->nullable()->comment('معرف فيسبوك');
            $table->string('google_id')->nullable()->comment('معرف جوجل');
            $table->string('twitter_id')->nullable()->comment('معرف تويتر');
            $table->string('linkedin_id')->nullable()->comment('معرف لينكدإن');
            $table->string('github_id')->nullable()->comment('معرف جيت هاب');

            // subscription / plan
            $table->string('plan_type')->default('free')->comment('نوع الخطة');
            $table->timestamp('plan_expires_at')->nullable()->comment('انتهاء الخطة');
            $table->decimal('monthly_limit', 12, 2)->nullable()->comment('الحد الشهري');
            $table->decimal('used_this_month', 12, 2)->default(0)->comment('المستخدم هذا الشهر');

            // api
            $table->string('api_token', 80)->nullable()->unique()->comment('رمز API');
            $table->integer('api_rate_limit')->default(1000)->comment('حد معدل API');
            $table->timestamp('api_last_used')->nullable()->comment('آخر استخدام API');

            // referrals
            $table->string('referral_code', 20)->nullable()->unique()->comment('كود الإحالة');
            $table->unsignedBigInteger('referred_by')->nullable()->comment('محال بواسطة (user_id)');
            $table->integer('referral_count')->default(0)->comment('عدد الإحالات');
            $table->decimal('referral_earnings', 12, 2)->default(0)->comment('أرباح الإحالات');

            // activity / loyalty
            $table->integer('total_orders')->default(0)->comment('إجمالي الطلبات');
            $table->decimal('total_spent', 14, 2)->default(0)->comment('إجمالي المصروف');
            $table->integer('total_points')->default(0)->comment('إجمالي النقاط');
            $table->timestamp('first_purchase_at')->nullable()->comment('تاريخ أول شراء');
            $table->timestamp('last_purchase_at')->nullable()->comment('تاريخ آخر شراء');

            // seo / meta
            $table->string('slug')->nullable()->unique()->comment('الرابط الصديق');
            $table->text('bio')->nullable()->comment('نبذة شخصية');
            $table->text('meta_description')->nullable()->comment('وصف ميتا');
            $table->string('meta_keywords')->nullable()->comment('الكلمات المفتاحية');

            // audit
            $table->timestamp('last_password_change')->nullable()->comment('آخر تغيير كلمة المرور');
            $table->integer('password_change_count')->default(0)->comment('عدد تغييرات كلمة المرور');
            $table->timestamp('account_deleted_at')->nullable()->comment('تاريخ حذف الحساب');
            $table->string('deletion_reason')->nullable()->comment('سبب الحذف');
            $table->json('audit_log')->nullable()->comment('سجل المراجعة // json');

            // flexible
            $table->json('custom_fields')->nullable()->comment('حقول مخصصة // json');
            $table->json('metadata')->nullable()->comment('بيانات وصفية // json');
            $table->text('notes')->nullable()->comment('ملاحظات');
            $table->string('source', 50)->nullable()->comment('مصدر التسجيل');

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            // indexes & fks
            $table->foreign('referred_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['status', 'role']);
            $table->index('email_verified_at');
            $table->index('last_login');
            $table->index(['country', 'city']);
            $table->index(['plan_type', 'plan_expires_at']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
