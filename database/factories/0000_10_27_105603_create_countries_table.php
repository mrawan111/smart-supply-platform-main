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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('رمز البلد (مثال: EG، US، SA)');
            $table->unsignedBigInteger('capital_id')->nullable()->comment('معرف العاصمة (مفتاح خارجي للمدن)');
            $table->string('currency')->nullable()->comment('العملة المستخدمة');
            $table->json('region')->nullable()->comment('المنطقة {"ar":"الشرق الأوسط","en":"Middle East"}');
            $table->json('subregion')->nullable()->comment('المنطقة الفرعية {"ar":"غرب آسيا","en":"Western Asia"}');
            $table->string('flag_url')->nullable()->comment('رابط صورة العلم');
            $table->integer('population')->nullable()->comment('عدد السكان');
            $table->float('area')->nullable()->comment('إجمالي المساحة بالكيلومتر المربع');
            $table->decimal('gdp', 15, 2)->nullable()->comment('الناتج المحلي الإجمالي');
            $table->float('latitude')->nullable()->comment('خط العرض');
            $table->float('longitude')->nullable()->comment('خط الطول');
            $table->boolean('status')->default(true)->comment('حالة التفعيل');
            $table->json('name')->comment('اسم البلد {"ar":"مصر","en":"Egypt"}');
            $table->json('des')->nullable()->comment('وصف البلد متعدد اللغات');
            $table->softDeletes();
            $table->timestamps(); 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
