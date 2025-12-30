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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')
                ->nullable()
                ->constrained('countries')
                ->onDelete('cascade')
                ->comment('معرف البلد');
            $table->float('latitude')->comment('خط عرض المدينة');
            $table->float('longitude')->comment('خط طول المدينة');
            $table->integer('population')->comment('عدد سكان المدينة');
            $table->float('area')->comment('مساحة المدينة بالكيلومتر المربع');
            $table->string('time_zone')->comment('المنطقة الزمنية (مثال: Africa/Cairo)');
            $table->boolean('is_capital')->default(false)->comment('هل هي العاصمة');
            $table->boolean('status')->default(true)->comment('حالة التفعيل');
            $table->json('name')->comment('اسم المدينة {"ar":"القاهرة","en":"Cairo"}');
            $table->json('region')->nullable()->comment('المنطقة في البلد {"ar":"محافظة القاهرة","en":"Cairo Governorate"}');
            $table->softDeletes();
            $table->timestamps();
            
            // فهارس للبحث السريع
            $table->index(['country_id', 'status']);
            $table->index('is_capital');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
