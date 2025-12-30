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
        Schema::create('branch_weekly_locations', function (Blueprint $table) {
            $table->id();

    $table->foreignId('branch_id')
        ->constrained('organization_branches')
        ->cascadeOnDelete();

    $table->foreignId('city_id')
        ->nullable()
        ->constrained('cities')
        ->nullOnDelete(); // 🔥 key change

    // 0 = Sun → 6 = Sat
    $table->tinyInteger('day_of_week');

    $table->decimal('latitude', 10, 8);
    $table->decimal('longitude', 11, 8);

    $table->string('address')->nullable();
    $table->boolean('is_active')->default(true);

    $table->timestamps();
    $table->softDeletes(); // ✅ soft delete

    // ❗ unique but allow soft-deleted duplicates
    $table->unique(['branch_id', 'city_id', 'day_of_week', 'deleted_at']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_weekly_locations');
    }
};
