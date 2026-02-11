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
        Schema::create('user_tokens', function (Blueprint $table) {

            //PK -> user id
            $table->id();

            // FK → users.id
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // JWT or hashed token
            $table->string('token', 500);

            // Refresh token (optional)
            $table->string('refresh_token', 500)->nullable();

            // Token expiration
            $table->timestamp('expires_at');

            // Device / browser info
            $table->string('device_info', 255)->nullable();

            // IP address (IPv4 / IPv6)
            $table->string('ip_address', 45)->nullable();

            // Soft revoke token
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tokens');
    }
};
