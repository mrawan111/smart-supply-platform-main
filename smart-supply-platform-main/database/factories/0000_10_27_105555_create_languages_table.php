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
        Schema::create('languages', function (Blueprint $table) {
           $table->id();
            $table->string('locale', 10)->unique()->comment('رمز اللغة المحلي (مثال: ar، en)');
            $table->string('code', 10)->unique()->comment('رمز اللغة الدولي (مثال: ar-EG، en-US)');
            $table->string('name')->comment('اسم اللغة (مثال: العربية، English)');
            $table->string('logo')->nullable()->comment('شعار اللغة');
            $table->string('icon')->nullable()->comment('أيقونة اللغة');
            $table->text('desc')->nullable()->comment('وصف اللغة');
            $table->boolean('status')->default(1)->comment('حالة اللغة (1 = نشط، 0 = غير نشط)');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
