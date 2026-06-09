<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\WorkflowDocument;
use App\Models\WorkflowStep;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkflowService
{
    public function __construct(private QrCodeService $qrService) {}

    // ── Créer et soumettre un document ──────────────────────────────
    public function create(User $creator, string $type, string $title, ?string $description, array $payload = []): WorkflowDocument
    {
        $doc = WorkflowDocument::create([
            'created_by'         => $creator->id,
            'type'               => $type,
            'title'              => $title,
            'description'        => $description,
            'payload'            => $payload,
            'status'             => 'pending',
            'reference'          => WorkflowDocument::generateReference($type),
            'verification_hash'  => hash('sha256', $type . $creator->id . now()->timestamp . Str::random(16)),
            'submitted_at'       => now(),
        ]);

        // Étape 1 : soumission
        WorkflowStep::create([
            'workflow_document_id' => $doc->id,
            'actor_id'             => $creator->id,
            'step_order'           => 1,
            'role'                 => $creator->role,
            'action'               => 'submit',
            'comment'              => 'Document soumis au circuit de validation.',
            'acted_at'             => now(),
        ]);

        // Notifier les admins
        $this->notifyAdmins($doc, 'Nouveau document en attente de validation',
            "{$creator->name} a soumis « {$title} » ({$doc->reference}) pour validation.");

        return $doc;
    }

    // ── Approuver avec signature ─────────────────────────────────────
    public function approve(WorkflowDocument $doc, User $actor, ?string $comment = null, ?string $signatureData = null): void
    {
        $stepOrder = $doc->steps()->count() + 1;

        WorkflowStep::create([
            'workflow_document_id' => $doc->id,
            'actor_id'             => $actor->id,
            'step_order'           => $stepOrder,
            'role'                 => $actor->role,
            'action'               => 'approve',
            'comment'              => $comment ?? 'Document approuvé.',
            'signature_data'       => $signatureData ?? $this->generateSignatureHash($actor, $doc),
            'acted_at'             => now(),
        ]);

        $doc->update(['status' => 'approved', 'closed_at' => now()]);

        // Générer le PDF officiel
        $this->generateOfficialPdf($doc, $actor);

        // Notifier le créateur
        $this->notifyUser($doc->creator, 'Document approuvé ✅',
            "Votre document « {$doc->title} » ({$doc->reference}) a été approuvé et signé par {$actor->name}.",
            route('professor.workflow.show', $doc));
    }

    // ── Rejeter ─────────────────────────────────────────────────────
    public function reject(WorkflowDocument $doc, User $actor, string $comment): void
    {
        $stepOrder = $doc->steps()->count() + 1;

        WorkflowStep::create([
            'workflow_document_id' => $doc->id,
            'actor_id'             => $actor->id,
            'step_order'           => $stepOrder,
            'role'                 => $actor->role,
            'action'               => 'reject',
            'comment'              => $comment,
            'acted_at'             => now(),
        ]);

        $doc->update(['status' => 'rejected', 'closed_at' => now()]);

        $this->notifyUser($doc->creator, 'Document rejeté ❌',
            "Votre document « {$doc->title} » ({$doc->reference}) a été rejeté. Motif : {$comment}",
            route('professor.workflow.show', $doc));
    }

    // ── Archiver ─────────────────────────────────────────────────────
    public function archive(WorkflowDocument $doc, User $actor): void
    {
        WorkflowStep::create([
            'workflow_document_id' => $doc->id,
            'actor_id'             => $actor->id,
            'step_order'           => $doc->steps()->count() + 1,
            'role'                 => $actor->role,
            'action'               => 'archive',
            'comment'              => 'Document archivé légalement.',
            'acted_at'             => now(),
        ]);

        $doc->update(['status' => 'archived']);
    }

    // ── Générer le PDF officiel signé ────────────────────────────────
    private function generateOfficialPdf(WorkflowDocument $doc, User $signatory): void
    {
        // QR de vérification
        $verifyUrl = url('/workflow/verify/' . $doc->verification_hash);
        try {
            $qrPath = $this->qrService->generate($verifyUrl, 'workflow_' . $doc->id);
            $doc->update(['qr_path' => $qrPath]);
        } catch (\Throwable) {
            // QR non bloquant
        }

        try {
            $pdf = Pdf::loadView('pdf.workflow-document', [
                'doc'       => $doc->fresh(['steps.actor', 'creator']),
                'signatory' => $signatory,
                'date'      => now()->format('d/m/Y'),
                'verifyUrl' => $verifyUrl,
            ])->setPaper('a4');

            $filename = 'documents/workflow_' . $doc->id . '_' . time() . '.pdf';
            $path     = storage_path('app/public/' . $filename);
            $dir      = dirname($path);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $pdf->save($path);
            $doc->update(['pdf_path' => 'public/' . $filename]);
        } catch (\Throwable) {
            // PDF non bloquant si DomPDF échoue
        }
    }

    // ── Hash de signature électronique ──────────────────────────────
    private function generateSignatureHash(User $user, WorkflowDocument $doc): string
    {
        return hash('sha256', $user->email . $doc->reference . now()->timestamp . $user->id);
    }

    // ── Notifications ───────────────────────────────────────────────
    private function notifyAdmins(WorkflowDocument $doc, string $title, string $message): void
    {
        User::where('role', 'admin')->each(function (User $admin) use ($title, $message, $doc) {
            Notification::create([
                'user_id' => $admin->id,
                'title'   => $title,
                'message' => $message,
                'link'    => route('admin.workflow.show', $doc),
            ]);
        });
    }

    private function notifyUser(User $user, string $title, string $message, ?string $link = null): void
    {
        Notification::create([
            'user_id' => $user->id,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
        ]);
    }
}
