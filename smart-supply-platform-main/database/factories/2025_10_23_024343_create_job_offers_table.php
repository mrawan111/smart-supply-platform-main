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
        Schema::create('job_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_category_id')->constrained()->onDelete('cascade')->comment('القسم الوظيفي');
            $table->json('title')->comment('عنوان الوظيفة {"ar": "مصمم جرافيك", "en": "Graphic Designer"}');
            $table->json('description')->nullable()->comment('وصف الوظيفة الكامل {"ar": "", "en": ""}');
            $table->json('requirements')->nullable()->comment('متطلبات الوظيفة {"ar": [], "en": []}');
            $table->json('location')->nullable()->comment('موقع الوظيفة {"ar": "القاهرة", "en": "Cairo"}');
            $table->enum('type', ['full_time', 'part_time', 'remote', 'contract'])->default('full_time')->comment('نوع العمل');
            $table->decimal('salary_min', 10, 2)->nullable()->comment('الحد الأدنى للراتب');
            $table->decimal('salary_max', 10, 2)->nullable()->comment('الحد الأقصى للراتب');
            $table->date('deadline')->nullable()->comment('آخر موعد للتقديم');
            $table->boolean('is_active')->default(true)->comment('هل الوظيفة نشطة؟');


                $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')
            ->nullable()
            ->constrained('organization_branches')
            ->nullOnDelete()
            ->comment('الفرع المرتبط بالفاتورة');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_offers');
    }
};
