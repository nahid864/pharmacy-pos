<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_info_user', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'manager', 'cashier', 'vendor', 'customer'])->default('cashier');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('salary')->nullable();
            $table->string('address')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('customer_type')->default('Regular')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_info_user');
    }
};
