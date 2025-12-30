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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض');
            $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول');


            $table->id();
            $table->string('name');
            $table->string('code')->unique()->nullable();

            // 🔗 الربط بالمؤسسة
            $table->foreignId('organization_id')
                ->constrained()
                ->onDelete('cascade')
                ->comment('المؤسسة المالكة للمخزن');

            // 🔗 الربط بالفرع
            $table->foreignId('branch_id')
                ->nullable()
                ->constrained('organization_branches')
                ->nullOnDelete()
                ->comment('الفرع الذي يتبع له المخزن');

            $table->text('address')->nullable();
            $table->string('phone')->nullable();




            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
