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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_integration_id')
                  ->nullable()
                  ->constrained('payment_integrations')
                  ->nullOnDelete(); //payment_method id here 


            $table->string('payment_method')
            ->nullable()
                  ->comment('طريقة الدفع (نقدي/تحويل/إلكتروني)');



            $table->foreignId('invoice_id')
                  ->constrained()
                  ->onDelete('cascade')
                  ->comment('الفاتورة المرتبطة');

            $table->foreignId('organization_id')
                  ->nullable()
                  ->constrained()
                  ->onDelete('set null')
                  ->comment('المؤسسة المرتبطة');

            // $table->foreignId('branch_id')
            //       ->nullable()
            //       ->constrained()
            //       ->onDelete('set null')
            //       ->comment('الفرع المرتبط');

            $table->string('payment_number')
                  ->nullable()
                  ->comment('رقم الدفع');

            $table->decimal('amount', 14, 2)
                  ->comment('المبلغ المدفوع');

            $table->dateTime('payment_date')
                  ->nullable()
                  ->comment('تاريخ الدفع');

            $table->string('reference_number')
                  ->nullable()
                  ->comment('معرف العملية / المرجع البنكي');

            $table->text('notes')
                  ->nullable()
                  ->comment('ملاحظات الدفع');

            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null')
                  ->comment('المستخدم الذي أنشأ الدفع');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
