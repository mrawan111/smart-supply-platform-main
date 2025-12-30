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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

          $table->foreignId('order_id') // الشخص الذي رد من المؤسسة
                ->nullable()
                ->constrained('adv_orders')
                ->onDelete('cascade');

            $table->string('invoice_number')->unique()->comment('رقم الفاتورة');
            $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid')->comment('حالة الفاتورة');
            $table->decimal('amount', 14, 2)->comment('المبلغ الكلي للفاتورة');
            $table->decimal('paid_amount', 14, 2)->default(0)->comment('المبلغ المدفوع');
            $table->date('due_date')->nullable()->comment('تاريخ الاستحقاق');
            $table->json('details')->nullable()->comment('تفاصيل الفاتورة // json');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');

                        // 🔗 ربط الفاتورة بالفرع
             $table->foreignId('branch_id')
                ->nullable()
                ->constrained('organization_branches')
                ->nullOnDelete()
                ->comment('الفرع الذي أصدر الفاتورة');

            $table->index('invoice_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
