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
        Schema::create('brands', function (Blueprint $table) {
           $table->id();
            $table->json('name')->comment('اسم الفئة // {"ar":"","en":""}');
            $table->json('description')->nullable()->comment('وصف الفئة // {"ar":"","en":""}');
            $table->string('image')->nullable()->comment(' image  ');

            $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة الفئة');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
