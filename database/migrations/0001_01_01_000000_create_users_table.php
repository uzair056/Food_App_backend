<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable();
            $table->string('phone', 20)->nullable()->unique();
            $table->string('email', 100)->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('google_id', 100)->nullable()->unique();
            $table->string('avatar', 255)->nullable();
            $table->enum('user_type', ['customer', 'driver', 'restaurant_owner', 'staff'])
                  ->default('customer');
            $table->enum('role', ['super_admin', 'manager', 'driver_manager', 'employee'])
                  ->nullable();
            $table->enum('subscription', ['standard', 'special'])->default('standard');
            $table->enum('driver_rank', ['standard', 'premium', 'diamond', 'platinum'])
                  ->nullable();
            $table->boolean('is_verified')->default(false);
            $table->enum('status', ['active', 'blocked'])->default('active');
            $table->timestamps();

            $table->index(['user_type', 'status']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
    }
};