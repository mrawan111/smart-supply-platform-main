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
        Schema::create('organization_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->longText('icon')->nullable();

            $table->json('title');
            $table->json('content');             
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);  
            $table->enum('doc_type', [
                'privacy',           // سياسة الخصوصية
                'terms',             // الشروط والأحكام
                'cookie',            // سياسة الكوكيز
                'support',           // الدعم
                'delivery',          // سياسة التوصيل
                'return_exchange',   // سياسة الاسترجاع والاستبدال
                'warranty',          // سياسة الضمان
                'payment_methods'    // طرق الدفع
            ])->default('privacy');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_policies');
    }
};
