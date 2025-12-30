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
        Schema::create('contact_us', function (Blueprint $table) {
           $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('mobile_number')->nullable();
            $table->string('subject');
            $table->text('message');
            
            // 🔍 Tracking info
            $table->string('ip_address')->nullable(); // Sender IP
            $table->text('browser_info')->nullable(); // User-Agent / Browser data

            // 🧭 Admin-side fields
            $table->boolean('is_read')->default(false); // Mark as read/unread
            $table->enum('status', ['new', 'in_progress', 'closed'])->default('new'); // Workflow status
            $table->text('admin_reply')->nullable(); // Optional reply or note from admin
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_us');
    }
};
