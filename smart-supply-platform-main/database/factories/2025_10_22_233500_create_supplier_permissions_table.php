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
        Schema::create('supplier_permissions', function (Blueprint $table) {
             $table->id();
            $table->string('name')->unique()->comment('اسم الصلاحية - فريد على مستوى النظام');
            $table->string('group')->nullable()->comment('مجموعة الصلاحية مثل users, products, orders');
            $table->text('description')->nullable()->comment('وصف الصلاحية');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_permissions');
    }
};
