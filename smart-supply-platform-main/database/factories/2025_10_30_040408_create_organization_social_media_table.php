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
        Schema::create('organization_social_media', function (Blueprint $table) {
           $table->id();
            $table->foreignId('organization_id')->constrained()->onDelete('cascade');
            $table->enum('platform', [
                'facebook',
                'twitter', 
                'instagram',
                'linkedin',
                'youtube',
                'whatsapp',
                'tiktok',
                'snapchat',
                'telegram',
                'pinterest'
            ]);
            $table->string('url');
            $table->string('username')->nullable();
            $table->string('display_name')->nullable();
            $table->integer('followers_count')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_public')->default(true);
            $table->integer('sort_order')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['organization_id', 'platform']);
            $table->index(['organization_id', 'is_public']);
            $table->index('platform');
   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_social_media');
    }
};
