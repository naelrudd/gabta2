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
        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('course_code', 50)->nullable();
            $table->string('location')->nullable();
            $table->timestamp('start_at');
            $table->timestamp('end_at');

            // QR Configuration
            $table->enum('qr_mode', ['static', 'dynamic', 'location', 'wifi', 'combined'])->default('static');
            $table->json('qr_settings')->nullable(); // Store QR-specific settings
            $table->string('qr_token')->nullable(); // For static/dynamic QR
            $table->integer('qr_refresh_interval')->default(60); // seconds, for dynamic QR

            // Location-based settings
            $table->decimal('location_lat', 10, 8)->nullable();
            $table->decimal('location_lng', 11, 8)->nullable();
            $table->integer('location_radius')->default(50); // meters

            // WiFi-based settings
            $table->json('allowed_wifi_ssids')->nullable(); // Array of allowed WiFi SSIDs

            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_sessions');
    }
};
