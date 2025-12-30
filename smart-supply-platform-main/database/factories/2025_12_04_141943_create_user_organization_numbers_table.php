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
        Schema::create('user_organization_numbers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // رقم التكويد
            $table->string('number')->nullable();

            // حالة الطلب
            $table->enum('status', ['approval', 'pending', 'rejected'])->default('pending');

            // سبب الرفض
            $table->text('reason_for_rejected')->nullable();

            // منع تكرار المستخدم داخل نفس المنظمة
            $table->unique(['organization_id', 'user_id']);

            // تواريخ كل حالة
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('pending_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // فهارس لتحسين الاستعلام
            $table->index('organization_id');
            $table->index('user_id');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_organization_numbers');
    }
};
