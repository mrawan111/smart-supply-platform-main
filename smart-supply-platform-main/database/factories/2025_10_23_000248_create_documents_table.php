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
        Schema::create('documents', function (Blueprint $table) {
                 $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade')->comment('المؤسسة المالكة للمستند');
            $table->string('type')->comment('نوع المستند مثل سجل تجاري / بطاقة ضريبية');
            $table->string('file_path')->comment('مسار الملف المخزن');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending')->comment('حالة المراجعة');
            $table->json('meta')->nullable()->comment('معلومات إضافية // json');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
