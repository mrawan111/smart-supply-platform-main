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
        Schema::create('cart_wishlists', function (Blueprint $table) {
              $table->id();

    $table->foreignId('user_id')
        ->constrained('users')
        ->onDelete('cascade')
        ->comment('العميل صاحب العنصر');

    $table->foreignId('product_id')
        ->constrained()
        ->onDelete('cascade')
        ->comment('المنتج');

    $table->foreignId('stock_id')
        ->nullable()
        ->constrained()
        ->onDelete('cascade')
        ->comment('العنصر في المخزون (اختياري)');

    $table->enum('type', ['cart', 'wishlist'])
        ->default('cart')
        ->comment('نوع العنصر: سلة أو قائمة الأمنيات');

    $table->integer('quantity')
        ->nullable()
        ->comment('الكمية إذا كان العنصر في السلة');

    $table->decimal('price', 12, 2)
        ->nullable()
        ->comment('سعر الوحدة وقت الإضافة إلى السلة');

    $table->decimal('subtotal', 14, 2)
        ->nullable()
        ->comment('الإجمالي الفرعي إذا كان في السلة');

    $table->json('meta')
        ->nullable()
        ->comment('بيانات إضافية مثل اللون / المقاس');

    $table->timestamps();
    $table->softDeletes();

    $table->index(['user_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_wishlists');
    }
};
