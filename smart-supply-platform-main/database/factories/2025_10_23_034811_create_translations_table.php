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
         Schema::create('translations', function (Blueprint $table) {
            $table->id(); // العمود الأساسي للمفتاح الرئيسي (الذي يتم توليده تلقائيًا)
            $table->string('key');  // مفتاح الترجمة (مثل: 'welcome')
            $table->string('locale');  // رمز اللغة (مثل: 'en' للإنجليزية)
            $table->text('value');  // القيمة المترجمة (النص المترجم)
            $table->softDeletes(); // يسمح بالحذف غير الفعلي للسجلات (يمكن استرجاعها لاحقًا)
            $table->timestamps(); // يحتوي على أعمدة created_at و updated_at لتخزين أوقات الإنشاء والتحديث
       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
