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
 Schema::create('orders', function (Blueprint $table) {

    $table->id();

    $table->foreignId('client_id')
        ->constrained('users')
        ->cascadeOnDelete()
        ->comment('العميل الذي قام بالطلب');

    $table->foreignId('supplier_id')
        ->constrained('organizations')
        ->cascadeOnDelete()
        ->comment('المورد المنفذ');

    $table->foreignId('organization_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete()
        ->comment('الشركة التابعة للعميل (اختياري)');

    $table->enum('status', [
        'pending',
        'processing',
        'partial',
        'completed',
        'cancelled'
    ])->default('pending')->comment('حالة الطلب');

    $table->json('delivery_address')->nullable()->comment('عنوان التسليم // json');

    $table->decimal('total', 14, 2)->default(0)->comment('إجمالي المبلغ');
    $table->string('currency', 10)->default('EGP')->comment('عملة الدفع');

    $table->json('taxes')->nullable()->comment('تفاصيل الضرائب // json');
    $table->json('discounts')->nullable()->comment('تفاصيل الخصومات // json');

    $table->text('notes')->nullable()->comment('ملاحظات على الطلب');

    // ⭐ التقييم
    $table->decimal('rating', 2, 1)->nullable()->comment('تقييم العميل للطلب');
    $table->text('review')->nullable()->comment('مراجعة العميل');
    $table->timestamp('rated_at')->nullable()->comment('تاريخ التقييم');
    $table->timestamp('delivered_at')->nullable()->comment('تاريخ التسليم الفعلي');

    $table->string('order_number')->unique();

    $table->foreignId('branch_id')
        ->nullable()
        ->constrained('organization_branches')
        ->nullOnDelete()
        ->comment('الفرع الذي تم منه تنفيذ الطلب');

    $table->timestamps();
    $table->softDeletes();

    $table->index(['client_id', 'supplier_id', 'status']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
