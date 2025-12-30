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
        Schema::create('product_childerns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade')->comment('المنتج المنقول');
            $table->json('name')->nullable()->comment('اسم المنتج // {"ar":"","en":""}'); // sometimes can be null because source of name is in ptoducts
            $table->decimal('price', 12, 2)->default(0)->comment('سعر المنتج');
             $table->decimal('discount', 12, 2)->default(0)->comment('قيمة الخصم على المنتج');
            $table->string('sku')->nullable()->comment('كود المنتج (SKU)');
            $table->string('unit')->nullable()->comment('وحدة القياس');
            $table->string('image')->nullable()->comment(' image  ');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة المنتج');

            // is_feature
           $table->integer('is_feature')->default(0)->comment('حالة النقل');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_childerns');
    }
};
