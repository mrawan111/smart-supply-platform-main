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
        Schema::create('products', function (Blueprint $table) {
                  $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للمنتج');
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete()->comment('تصنيف المنتج');
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete()->comment('تصنيف المنتج');
            $table->foreignId('branch_id')
            ->nullable()
            ->constrained('organization_branches')
            ->nullOnDelete()
            ->comment('الفرع المرتبط بالفاتورة');

            $table->json('name')->comment('اسم المنتج // {"ar":"","en":""}');
            $table->json('description')->nullable()->comment('وصف المنتج // {"ar":"","en":""}');
            $table->decimal('price', 12, 2)->default(0)->comment('سعر المنتج');
             $table->decimal('discount', 12, 2)->default(0)->comment('قيمة الخصم على المنتج');
            $table->string('sku')->nullable()->comment('كود المنتج (SKU)');
            $table->string('unit')->nullable()->comment('وحدة القياس');
            $table->string('image')->nullable()->comment(' image  ');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة المنتج');
            $table->json('attributes')->nullable()->comment('خصائص المنتج مثل اللون والحجم // json');
       
            $table->integer('is_feature')->default(0)->comment('حالة النقل');
                // manufacturing_companies // pharmacology // scientific_name

                $table->string('manufacturing_companies')
                    ->nullable()
                    ->comment('الشركات المنتجة');

                $table->string('pharmacology')
                    ->nullable()
                    ->comment('الفارماكولوجي');

                $table->string('scientific_name')
                    ->nullable()
                    ->comment('الاسم العلمي');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'category_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
