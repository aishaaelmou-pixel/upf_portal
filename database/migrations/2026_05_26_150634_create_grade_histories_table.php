<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('grade_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // who made the edit
            $table->decimal('old_cc1', 4, 2)->nullable();
            $table->decimal('old_cc2', 4, 2)->nullable();
            $table->decimal('old_exam', 4, 2)->nullable();
            $table->decimal('new_cc1', 4, 2)->nullable();
            $table->decimal('new_cc2', 4, 2)->nullable();
            $table->decimal('new_exam', 4, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_histories');
    }
};
