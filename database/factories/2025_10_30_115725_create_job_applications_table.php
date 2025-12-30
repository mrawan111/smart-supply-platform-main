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
        Schema::create('job_applications', function (Blueprint $table) {
             $table->id();
            $table->foreignId('job_offer_id')->constrained('job_offers')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Applicant Information
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('ip')->nullable();
            
            $table->string('national_id')->nullable()->comment('رقم الهوية الوطنية');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            
            // Location
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            
            // Professional Info
            $table->integer('years_of_experience')->nullable();
            $table->string('current_job_title')->nullable();
            $table->string('current_company')->nullable();
            $table->decimal('expected_salary', 10, 2)->nullable();
            $table->string('education_level')->nullable()->comment('Bachelor, Master, PhD, etc.');
            $table->string('major')->nullable()->comment('التخصص');
            
            // Application Details
            $table->text('cover_letter')->nullable()->comment('خطاب التقديم');
            $table->string('cv_path')->nullable()->comment('مسار ملف السيرة الذاتية');
            $table->json('attachments')->nullable()->comment('مرفقات إضافية');
            
            // Availability
            $table->date('available_from')->nullable()->comment('متاح للعمل من تاريخ');
            $table->enum('notice_period', ['immediate', '1_week', '2_weeks', '1_month', '2_months', '3_months'])->nullable();
            
            // Status
            $table->enum('status', [
                'pending',      // قيد المراجعة
                'reviewing',    // تحت المراجعة
                'shortlisted',  // في القائمة المختصرة
                'interview',    // مرحلة المقابلة
                'accepted',     // مقبول
                'rejected',     // مرفوض
                'withdrawn'     // منسحب
            ])->default('pending');
            
            // Admin Notes
            $table->text('admin_notes')->nullable()->comment('ملاحظات الإدارة');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            
            // Additional Info
            $table->json('skills')->nullable()->comment('المهارات');
            $table->json('languages')->nullable()->comment('اللغات والمستوى');
            $table->boolean('has_driving_license')->default(false);
            $table->boolean('has_own_car')->default(false);
            $table->boolean('willing_to_relocate')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['job_offer_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index('status');
            $table->unique(['job_offer_id', 'user_id']); // منع التقديم المكرر
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
