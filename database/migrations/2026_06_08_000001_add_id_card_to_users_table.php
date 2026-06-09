<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'id_card_token')) {
                $table->string('id_card_token', 64)->unique()->nullable()->after('qr_secret');
            }
            if (!Schema::hasColumn('users', 'id_card_path')) {
                $table->string('id_card_path')->nullable()->after('id_card_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['id_card_token', 'id_card_path']);
        });
    }
};
