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
      Schema::create('highlight_sections', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique();
        $table->json('title');// {"ar":"","en":""}
        $table->json('subtitle')->nullable();// {"ar":"","en":""}
        $table->json('description')->nullable();// {"ar":"","en":""}
        $table->enum('type', ['hero','testimonials', 'stats', 'features','about-us','other','cta'])->default('other');
        $table->integer('order')->default(0);
        $table->boolean('status')->default(true);


        $table->json('meta_title')->nullable(); 
        $table->json('meta_description')->nullable(); 
        $table->json('meta_keywords')->nullable(); 
        

        $table->softDeletes();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('highlight_sections');
    }
};
