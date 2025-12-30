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
        Schema::create('order_items', function (Blueprint $table) {
              $table->id();

            $table->foreignId('order_id')->constrained()->onDelete('cascade')->comment('الطلب');
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade')->comment('المنتج');
            $table->foreignId('stock_id')->nullable()->constrained()->onDelete('cascade')->comment('العنصر في المخزون');


            $table->integer('quantity')->default(1)->comment('الكمية المطلوبة');
            $table->decimal('price', 12, 2)->comment('سعر الوحدة وقت الطلب');
            $table->decimal('subtotal', 14, 2)->comment('الإجمالي الفرعي');
            $table->json('meta')->nullable()->comment('بيانات إضافية للعنصر // json');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
