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
        Schema::create('job_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name')->comment('اسم القسم {"ar": "تسويق", "en": "Marketing"}');
            $table->json('description')->nullable()->comment('وصف القسم {"ar": "", "en": ""}');
            $table->string('slug')->nullable()->unique()->comment('رابط فريد للقسم');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_categories');
    }
};
