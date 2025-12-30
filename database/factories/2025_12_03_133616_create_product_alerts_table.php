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
        Schema::create('product_alerts', function (Blueprint $table) {
          
             $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // صاحب المنتج
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade')->comment('المنتج المتوفر');
             $table->decimal('price', 12, 2)->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('discount', 5, 2)->nullable();
            $table->enum('type',['sell','buy'])->default('sell');
            $table->enum('by_what',['excel','csv','outside_link','other'])->default('other');
            $table->json('meta')->nullable(); // أي بيانات إضافية
            $table->enum('status',['pending','processed','rejected'])->default('pending');


            $table->integer('order_it')->default(0);  //

             $table->foreignId('organization_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المؤسسة المالكة للمنتج');

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('organization_branches')
                ->nullOnDelete()
                ->comment('الفرع المرتبط بالفاتورة');

            $table->timestamps();
            $table->softDeletes(); // Soft delete
        

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_alerts');
    }
};
