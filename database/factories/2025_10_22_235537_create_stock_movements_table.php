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
        Schema::create('stock_movements', function (Blueprint $table) {
             $table->id();
    $table->foreignId('stock_id')->constrained()->onDelete('cascade')->comment('العنصر في المخزون');
    $table->enum('type', ['in', 'out', 'transfer', 'adjustment'])->comment('نوع الحركة');
    $table->integer('quantity')->comment('الكمية المحركة');
    $table->json('details')->nullable()->comment('تفاصيل إضافية // json');
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->comment('المستخدم الذي نفذ العملية');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
