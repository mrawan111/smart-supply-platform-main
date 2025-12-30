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
        Schema::create('currencies', function (Blueprint $table) {
             $table->id()->comment('المعرف الرئيسي للعملة');
            $table->boolean('status')->default(true)->comment('حالة تفعيل العملة');
            $table->string('code', 3)->unique()->comment('كود العملة الدولي ISO 4217 (مثل USD, EUR, EGP)');
            $table->json('name')->comment('اسم العملة بعدة لغات {"ar":"الدولار الأمريكي","en":"US Dollar"}');
            $table->string('symbol', 10)->nullable()->comment('رمز العملة ($, €, £, ج.م)');
            $table->decimal('exchange_rate', 15, 6)->default(1.000000)->comment('معدل الصرف مقابل الدولار الأمريكي');
            $table->string('country_code', 2)->nullable()->comment('كود البلد ISO (US, EG, SA)');
            $table->json('countries')->nullable()->comment('البلدان التي تستخدم هذه العملة');
            $table->boolean('is_crypto')->default(false)->comment('هل هي عملة رقمية مشفرة');
            $table->boolean('is_major')->default(false)->comment('هل هي عملة رئيسية في التداول');
            $table->unsignedTinyInteger('decimal_places')->default(2)->comment('عدد الخانات العشرية');
            $table->string('format_pattern')->nullable()->comment('نمط تنسيق العملة');
            $table->timestamp('rate_updated_at')->nullable()->comment('آخر تحديث لسعر الصرف');
            $table->string('rate_source')->nullable()->comment('مصدر سعر الصرف');
            $table->softDeletes()->comment('تاريخ الحذف المرن');
            $table->timestamps();

            // فهارس لتحسين الأداء
            $table->index('status', 'idx_currencies_status');
            $table->index('is_major', 'idx_currencies_major');
            $table->index('is_crypto', 'idx_currencies_crypto');
            $table->index('country_code', 'idx_currencies_country');
            $table->index('rate_updated_at', 'idx_currencies_rate_updated');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
