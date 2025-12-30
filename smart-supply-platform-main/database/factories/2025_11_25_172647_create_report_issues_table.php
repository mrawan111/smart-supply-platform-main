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
        Schema::create('report_issues', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | ISSUE INFORMATION
            |--------------------------------------------------------------------------
            */
            $table->string('issue_type');                 // نوع المشكلة
            $table->text('issue_description');            // وصف المشكلة
            $table->foreignId('reported_by')              // المستخدم الذي قدم البلاغ
                ->constrained('users')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | ISSUE STATUS & PRIORITY
            |--------------------------------------------------------------------------
            */
            $table->enum('status', ['pending', 'in_progress', 'resolved'])
                ->default('pending');
            $table->enum('priority', ['low', 'medium', 'high'])
                ->default('medium');

            /*
            |--------------------------------------------------------------------------
            | GENERAL RESPONSE (SYSTEM / STAFF / ADMIN)
            |--------------------------------------------------------------------------
            */
            $table->string('response_type')->nullable();  // نوع الرد
            $table->unsignedBigInteger('response_id')->nullable(); // ID من جدول خارجي
            $table->text('answer')->nullable();           // نص الرد الأساسي



    

          $table->foreignId('order_id') // الشخص الذي رد من المؤسسة
                ->nullable()
                ->constrained('adv_orders')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | ORGANIZATION RESPONSE SECTION
            |--------------------------------------------------------------------------
            */
            $table->foreignId('organization_id')          // المؤسسة المسؤولة
                ->nullable()
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('organization_response_id') // الشخص الذي رد من المؤسسة
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            $table->text('organization_response_notes')   // ملاحظات أو رد المؤسسة
                ->nullable();

            $table->integer('organization_response_read') // هل تم قراءة الرد
                ->default(9);

            /*
            |--------------------------------------------------------------------------
            | MAIN ADMIN RESPONSE SECTION
            |--------------------------------------------------------------------------
            */
            $table->foreignId('main_response_id')         // الشخص الذي رد من الإدارة العليا
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            $table->text('main_response_notes')           // ملاحظات الإدارة العليا
                ->nullable();

            $table->integer('main_response_read')         // هل تم قراءة الرد
                ->default(9);

            /*
            |--------------------------------------------------------------------------
            | ATTACHMENTS
            |--------------------------------------------------------------------------
            */
            $table->json('attachments')->nullable();      // صور / ملفات مرفقة

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_issues');
    }
};
