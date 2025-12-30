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
        Schema::create('employee_institutional_works', function (Blueprint $table) {
            $table->id();
             // Foreign key to institutional_works table
            $table->foreignId('institutional_work_id')
                ->constrained('institutional_works')
                ->cascadeOnDelete();
                
            // Foreign key to institutional_works table
            $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_institutional_works');
    }
};
