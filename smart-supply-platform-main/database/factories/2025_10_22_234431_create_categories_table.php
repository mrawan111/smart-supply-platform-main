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
        Schema::create('categories', function (Blueprint $table) {
           $table->id();
            $table->json('name')->comment('اسم الفئة // {"ar":"","en":""}');
            $table->json('description')->nullable()->comment('وصف الفئة // {"ar":"","en":""}');
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete()->comment('الفئة الأب');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة الفئة');
                      $table->string('image')->nullable()->comment(' image  ');
  $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
