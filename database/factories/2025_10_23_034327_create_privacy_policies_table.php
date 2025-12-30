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
        Schema::create('privacy_policies', function (Blueprint $table) {
            $table->id();

            $table->enum('type', [
            'privacy-policy',     // سياسة الخصوصية    
            'terms-and-conditions',    // الشروط والأحكام
            'refund-policy',      // سياسة الاسترجاع / الاسترداد
            'shipping-policy',    // سياسة الشحن
            'cancellation-policy',     // سياسة الإلغاء
            'cookies-policy',     // سياسة ملفات الارتباط (كوكيز)
            'payment-policy',     // سياسة الدفع
            'faq',                 // الأسئلة الشائعة
            'about-us',          // من نحن
            'contact-info',           // معلومات التواصل
            'other',                  // أخرى (نصوص مخصصة)
            ])->default("other");


            $table->json('title')->nullable();    // {"ar":"","en":""}
            $table->json('content')->nullable();  // {"ar":"","en":""}

            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();


            $table->timestamps();
            $table->softDeletes(); // هذا اختياري لكنه مهم جدًا
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privacy_policies');
    }
};
