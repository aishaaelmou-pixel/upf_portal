<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table principale des documents workflow
        Schema::create('workflow_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('type'); // grade_validation, pv_exam, soutenance, conge, ordre_mission, financement, research_project
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('payload')->nullable();           // données métier spécifiques au type
            $table->string('status')->default('draft');    // draft, pending, in_review, approved, rejected, archived
            $table->string('reference')->unique();         // numéro de référence unique ex: WF-2026-001
            $table->string('pdf_path')->nullable();
            $table->string('qr_path')->nullable();
            $table->string('verification_hash')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });

        // Étapes du circuit de validation (une ligne par étape franchie)
        Schema::create('workflow_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workflow_document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users')->cascadeOnDelete(); // qui a agi
            $table->unsignedTinyInteger('step_order');    // 1, 2, 3 ...
            $table->string('role');                        // professor, admin, direction
            $table->string('action');                      // submit, approve, reject, request_revision, sign
            $table->text('comment')->nullable();
            $table->string('signature_data')->nullable();  // base64 ou hash signature
            $table->timestamp('acted_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_steps');
        Schema::dropIfExists('workflow_documents');
    }
};
