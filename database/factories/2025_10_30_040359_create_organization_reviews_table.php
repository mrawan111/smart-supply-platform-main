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
        Schema::create('organization_reviews', function (Blueprint $table) {
             $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade'); // 1
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // 1 to 10
            // $table->foreignId('order_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('product_id')->constrained()->onDelete('cascade')->comment('المنتج المتوفر'); // 1 to 7

            $table->integer('rating')->default(5);
            $table->string('title');
            $table->text('comment');
            $table->text('response')->nullable();
            $table->timestamp('response_date')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_public')->default(true);
            $table->json('images')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // most of it approved
            $table->json('helpful_votes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['organization_id', 'rating']);
            $table->index(['user_id', 'organization_id']);
            $table->index(['status', 'is_public']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_reviews');
    }
};
