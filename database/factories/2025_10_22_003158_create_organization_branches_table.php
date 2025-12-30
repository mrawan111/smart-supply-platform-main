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
        Schema::create('organization_branches', function (Blueprint $table) {
                $table->foreignId('city_id')
        ->nullable()
        ->constrained('cities')
        ->nullOnDelete()
        ->comment('');
           $table->id();
         // main
            $table->integer('main')->default(0)->comment('    main  ');


    $table->foreignId('organization_id')
        ->constrained()
        ->onDelete('cascade')
        ->comment('المؤسسة التابعة لها');

    $table->json('name')->comment('اسم الفرع // {"ar":"","en":""}');
    $table->json('description')->nullable()->comment('وصف الفرع // {"ar":"","en":""}');
             $table->string('branche_number')->nullable()->comment('    branche_number');

    // بيانات الموقع
    $table->string('address')->nullable()->comment('العنوان التفصيلي');
    $table->string('city', 100)->nullable()->comment('المدينة');
    $table->string('state', 100)->nullable()->comment('المحافظة / الولاية');
    $table->string('country', 100)->nullable()->comment('الدولة');
    $table->string('postal_code', 20)->nullable()->comment('الرمز البريدي');
    $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض');
    $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول');

    // بيانات التواصل
    $table->string('phone')->nullable()->comment('رقم الهاتف');
    $table->string('email')->nullable()->comment('البريد الإلكتروني للفرع');
    $table->json('contact_info')->nullable()->comment('معلومات تواصل إضافية // json');

    // الإدارة
    $table->foreignId('manager_id')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete()
        ->comment('مدير الفرع');

       


    $table->enum('status', ['active', 'inactive'])->default('active')->comment('حالة الفرع');
    $table->timestamps();
    $table->softDeletes();

    $table->index(['organization_id', 'city', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_branches');
    }
};
