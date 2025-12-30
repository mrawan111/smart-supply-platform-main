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
        Schema::create('institutional_works', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable();// {"ar":"","en":""}
            $table->json('description')->nullable();// {"ar":"","en":""}
            $table->longText('icon')->nullable();

            // Pricing type: free, paid, or subscription
                $table->enum('pricing_type', ['free', 'paid', 'subscription'])
                    ->default('free')
                    ->comment('نوع التسعير: مجاني / مدفوع / اشتراك');

            $table->foreignId('parent_id')->nullable()->constrained('institutional_works')->nullOnDelete()->comment('الفئة الأب');
            $table->boolean('is_active')->default(true);  

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutional_works');
    }
};
