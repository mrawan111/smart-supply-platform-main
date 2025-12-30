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
        Schema::create('visitors', function (Blueprint $table) {
              $table->id();

    $table->string('ip_address')->nullable();          // 105.103.22.88
    $table->string('user_agent')->nullable();          // Browser + Device
    $table->string('browser')->nullable();             // Chrome, Safari, Firefox...
    $table->string('device')->nullable();              // Desktop, Mobile, Tablet
    $table->string('os')->nullable();                  // Windows, macOS, Android...

    $table->string('country')->nullable();             // Egypt, Saudi Arabia...
    $table->string('city')->nullable();                // Cairo, Riyadh...
    $table->string('language')->nullable();            // ar, en, fr...

    $table->string('page')->nullable();                // /about, /courses/12
    $table->string('referrer')->nullable();            // من أين أتى؟ Google, Facebook, Direct

    $table->boolean('is_bot')->default(false);         // Google Bot, Bing Bot, etc.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
