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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'microsoft_id')) {
                $table->string('microsoft_id')->nullable()->after('google_id');
            }
            if (!Schema::hasColumn('users', 'two_factor_secret')) {
                $table->string('two_factor_secret')->nullable()->after('microsoft_id');
            }
            if (!Schema::hasColumn('users', 'qr_secret')) {
                $table->string('qr_secret')->nullable()->after('two_factor_secret');
            }
            if (!Schema::hasColumn('users', 'face_id')) {
                $table->string('face_id')->nullable()->after('qr_secret');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'email_verified_at',
                'google_id',
                'microsoft_id',
                'two_factor_secret',
                'qr_secret',
                'face_id',
            ]);
        });
    }
};
?>
