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
        Schema::create('offer_products', function (Blueprint $table) {
              $table->id();
    $table->foreignId('offer_id')->constrained()->onDelete('cascade');
    $table->foreignId('product_id')->constrained()->onDelete('cascade');
    $table->foreignId('product_childern_id')
                ->constrained('product_childerns')
                ->onDelete('cascade')
                ->comment('المنتج المتوفر');
    $table->decimal('custom_discount_percentage', 5, 2)->nullable()->comment('نسبة خصم مخصصة لهذا المنتج في العرض');
    $table->decimal('custom_discount_amount', 12, 2)->nullable()->comment('قيمة خصم ثابتة مخصصة للمنتج');
    $table->decimal('custom_price', 12, 2)->nullable()->comment('قيمة خصم ثابتة مخصصة للمنتج');
    // 
      $table->integer('custom_qty')->default(1);

    $table->timestamps();
    $table->softDeletes();
    $table->unique(['offer_id', 'product_id']); // prevent duplicates
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_products');
    }
};
