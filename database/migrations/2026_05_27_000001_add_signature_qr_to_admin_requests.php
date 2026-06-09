<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
                Schema::table('admin_requests', function (Blueprint $table) {
            // Add QR code and verification fields if they don't already exist
            if (!\Schema::hasColumn('admin_requests', 'qr_code_path')) {
                $table->string('qr_code_path')->nullable();
            }
            if (!\Schema::hasColumn('admin_requests', 'verification_hash')) {
                $table->string('verification_hash')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_requests', function (Blueprint $table) {
            $table->dropColumn(['qr_code_path', 'verification_hash']);
        });
    }
};
