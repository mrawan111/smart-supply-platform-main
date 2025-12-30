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
        Schema::create('weekly_coverages', function (Blueprint $table) {
                    $table->id();

            $table->foreignId('organization_id')
                        ->constrained()
                        ->onDelete('cascade')
                        ->comment('المؤسسة المالكة للمنتج');


            $table->foreignId('city_id')
                ->nullable()
                ->constrained('cities')
                ->nullOnDelete();
            // 0 = Sunday → 6 = Saturday
            $table->tinyInteger('day_of_week')
                ->comment('1=Sat,2=Sun,3=Mon,4=Tue,5=Wed,6=Thu,7=Fri');

            // مدة التغطية خلال اليوم
            $table->time('coverage_from')->nullable();
            $table->time('coverage_to')->nullable();

            // الموقع
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('address')->nullable();

            $table->boolean('is_active')->default(true);


                  $table->foreignId('branch_id')
            ->constrained('organization_branches')
            ->cascadeOnDelete();
 

            $table->integer('distance')->nullable(); // 4 km


            
            $table->timestamps();
            $table->softDeletes();

            $table->index(['city_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_coverages');
    }
};
