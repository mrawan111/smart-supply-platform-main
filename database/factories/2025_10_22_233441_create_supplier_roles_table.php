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
        Schema::create('supplier_roles', function (Blueprint $table) {
              $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للدور');
            $table->string('name')->comment('اسم الدور مثل مدير المشتريات');
            $table->json('name_info')->nullable()->comment('اسم المستخدم // {"ar":"","en":""}');
            $table->string('key')->nullable()->comment('مفتاح فريد اختياري');
            $table->text('description')->nullable()->comment('وصف الدور');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_roles');
    }
};
