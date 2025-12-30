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
        Schema::create('organizations', function (Blueprint $table) {
          $table->id();
            $table->json('name')->comment('اسم المؤسسة أو الشركة // {"ar":"","en":""}');
            $table->json('description')->nullable()->comment('وصف المؤسسة // {"ar":"","en":""}');
             $table->string('organization_number')->nullable()->comment('    organization_number');

            $table->enum('type', ['supplier', 'company', 'agency'])->default('company')->comment('نوع الجهة');
            $table->string('email')->nullable()->comment('البريد الإلكتروني الرسمي');
            $table->string('phone')->nullable()->comment('رقم الهاتف');
            $table->string('address')->nullable()->comment('العنوان العام');
            $table->string('tax_number')->nullable()->comment('الرقم الضريبي');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->comment('حالة التفعيل');
            $table->unsignedBigInteger('owner_id')->nullable()->comment('مالك المؤسسة (user_id)');
            $table->json('settings')->nullable()->comment('إعدادات المؤسسة // json');
// main
            $table->integer('main')->default(0)->comment('    main  ');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('set null');
            $table->index('status');

        });
    }

    //  where('status' ,'approved')
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
