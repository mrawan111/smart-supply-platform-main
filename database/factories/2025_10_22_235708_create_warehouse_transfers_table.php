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
        Schema::create('warehouse_transfers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_childern_id')
            ->constrained('product_childerns')
            ->onDelete('cascade')
            ->comment('المنتج المتوفر');
            $table->foreignId('product_id')->constrained()->onDelete('cascade')->comment('المنتج المنقول');
            $table->foreignId('from_warehouse_id')->constrained('warehouses')->onDelete('cascade')->comment('من المخزن');
            $table->foreignId('to_warehouse_id')->constrained('warehouses')->onDelete('cascade')->comment('إلى المخزن');
            $table->integer('quantity')->comment('الكمية المنقولة');
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending')->comment('حالة النقل');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_transfers');
    }
};
