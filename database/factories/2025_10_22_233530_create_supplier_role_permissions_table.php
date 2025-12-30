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
        Schema::create('supplier_role_permissions', function (Blueprint $table) {
                 $table->id();
            $table->foreignId('role_id')->constrained('supplier_roles')->onDelete('cascade')->comment('الدور');
            $table->foreignId('permission_id')->constrained('supplier_permissions')->onDelete('cascade')->comment('الصلاحية');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['role_id', 'permission_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_role_permissions');
    }
};
