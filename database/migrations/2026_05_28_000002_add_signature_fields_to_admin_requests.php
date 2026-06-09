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
            if (!Schema::hasColumn('admin_requests', 'signature_path')) {
                $table->string('signature_path')->nullable()->after('verification_hash');
            }
            if (!Schema::hasColumn('admin_requests', 'status')) {
                $table->enum('status', ['pending', 'signed', 'verified', 'completed'])->default('pending')->after('signature_path');
            }
            if (!Schema::hasColumn('admin_requests', 'tracking_token')) {
                $table->string('tracking_token')->unique()->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_requests', function (Blueprint $table) {
            $table->dropColumn(['signature_path', 'status', 'tracking_token']);
        });
    }
};
