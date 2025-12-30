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
      Schema::create('adv_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->nullable()->comment(' order_number  ');

            $table->foreignId('organization_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المؤسسة المالكة للمنتج');

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('organization_branches')
                ->nullOnDelete()
                ->comment('الفرع المرتبط بالفاتورة');

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete()
                ->comment('المنتج');

           $table->json('name') ->nullable();
           $table->string('ip') ->nullable();

            $table->decimal('price', 12, 2)->default(0)->comment('سعر المنتج');
            $table->decimal('discount', 12, 2)->default(0)->comment('قيمة الخصم على المنتج');
            $table->integer('quantity')->default(0)->comment('الكمية المتوفرة');
            $table->integer('rating')->default(3)->comment('الكمية المتوفرة');

            // real_price
// real_discount
 $table->decimal('original_discount', 12, 2)->default(0)->comment('   ');
            $table->decimal('original_price', 12, 2)->default(0)->comment('قيمة      ');
           


// rating
            // More statuses
            $table->enum('status', [ 
            'pending',          // في الانتظار
            'processing',       // قيد المراجعة / التجهيز
            'confirmed',        // تم التأكيد
            'on_hold',          // معلّق

            // Shipping statuses
            'shipped',          // تم الشحن
            'in_transit',       // في الطريق
            'out_for_delivery', // خرج للتسليم
            'delivered',        // تم التسليم

            // Completion / cancellation / failure
            'completed',        // مكتمل
            'cancelled',        // ملغي
            'failed',           // فشل
            'returned',         // تم الإرجاع
            'refunded'         // تم رد المبلغ
            ])
            ->default('pending')
            ->comment('حالة المنتج');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adv_orders');
    }
};
