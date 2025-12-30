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
        Schema::create('organization_highlight_section_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('section_id')->constrained('organization_highlight_sections')->onDelete('cascade');
                $table->json('title');// {"ar":"","en":""}
                $table->json('subtitle')->nullable();// {"ar":"","en":""}
                $table->json('description')->nullable();// {"ar":"","en":""}
                $table->longText('icon')->nullable();
                $table->string('image')->nullable();
                $table->string('value', 50)->nullable();
                $table->string('unit', 100)->nullable();
                $table->string('link')->nullable();           // 🔗 optional link
                $table->boolean('is_active')->default(true);  // 👁 visibility control
                $table->json('meta')->nullable();  // {"ar":"","en":""}           // 🧠 flexible data
                $table->integer('order')->default(0);


                $table->enum('position', [
                'left',
                'center',
                'right',
                'top',
                'bottom',
                'other',

                ])->default('other');


            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_highlight_section_items');
    }
};
