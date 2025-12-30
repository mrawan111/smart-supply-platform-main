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
        Schema::create('tree_options', function (Blueprint $table) {
                $table->id();

                $table->foreignId('tree_id')->constrained('trees')->onDelete('cascade');

                $table->string('option_ar');
                $table->string('option_en');

                // السؤال التالي
                $table->unsignedBigInteger('next_tree_id')->nullable();
                $table->foreign('next_tree_id')->references('id')->on('trees')->nullOnDelete();

                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tree_options');
    }
};
