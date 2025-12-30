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
        Schema::create('offers', function (Blueprint $table) {
               $table->id();
    $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للعرض');
    $table->foreignId('branch_id')->nullable()->constrained('organization_branches')->nullOnDelete()->comment('الفرع الذي يتبع له العرض');


    $table->json('title')->comment('عنوان العرض {"ar": "", "en": ""}');
    $table->json('description')->nullable()->comment('وصف العرض {"ar": "", "en": ""}');
    $table->decimal('discount_percentage', 5, 2)->nullable()->comment('نسبة الخصم');
    $table->decimal('discount_amount', 12, 2)->nullable()->comment('قيمة الخصم الثابت');
    $table->decimal('min_order_amount', 12, 2)->nullable()->comment('الحد الأدنى للطلب للاستفادة من العرض');
    $table->decimal('total_price', 12, 2)->nullable()->comment('الحد الأدنى للطلب للاستفادة من العرض');
// total_price
    $table->date('start_date')->nullable()->comment('تاريخ بدء العرض');
    $table->date('end_date')->nullable()->comment('تاريخ انتهاء العرض');
    $table->enum('status', ['active', 'inactive', 'expired', 'draft'])->default('draft')->comment('حالة العرض');
    $table->string('image')->nullable()->comment('صورة العرض');
    $table->json('meta')->nullable()->comment('معلومات إضافية // json');
    $table->timestamps();
    $table->softDeletes();

    $table->index(['organization_id', 'status', 'start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
