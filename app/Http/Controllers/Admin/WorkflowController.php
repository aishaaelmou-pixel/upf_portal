<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkflowDocument;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowController extends Controller
{
    public function __construct(private WorkflowService $workflowService) {}

    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $type   = $request->get('type', 'all');

        $query = WorkflowDocument::with(['creator', 'steps.actor'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $documents = $query->paginate(20);

        $stats = [
            'total'    => WorkflowDocument::count(),
            'pending'  => WorkflowDocument::where('status', 'pending')->count(),
            'approved' => WorkflowDocument::where('status', 'approved')->count(),
            'rejected' => WorkflowDocument::where('status', 'rejected')->count(),
            'archived' => WorkflowDocument::where('status', 'archived')->count(),
        ];

        return view('admin.workflow.index', compact('documents', 'stats', 'status', 'type'));
    }

    public function show(WorkflowDocument $workflowDocument)
    {
        $workflowDocument->load(['steps.actor', 'creator']);
        return view('admin.workflow.show', ['doc' => $workflowDocument]);
    }

    public function approve(Request $request, WorkflowDocument $workflowDocument)
    {
        $data = $request->validate([
            'comment'        => ['nullable', 'string', 'max:1000'],
            'signature_data' => ['nullable', 'string'],
        ]);

        if (!in_array($workflowDocument->status, ['pending', 'in_review'])) {
            return back()->with('error', 'Ce document ne peut plus être approuvé.');
        }

        $this->workflowService->approve(
            $workflowDocument,
            Auth::user(),
            $data['comment'] ?? null,
            $data['signature_data'] ?? null
        );

        return back()->with('success', "Document « {$workflowDocument->title} » approuvé et signé électroniquement.");
    }

    public function reject(Request $request, WorkflowDocument $workflowDocument)
    {
        $data = $request->validate([
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $this->workflowService->reject($workflowDocument, Auth::user(), $data['comment']);

        return back()->with('success', "Document « {$workflowDocument->title} » rejeté.");
    }

    public function archive(WorkflowDocument $workflowDocument)
    {
        if ($workflowDocument->status !== 'approved') {
            return back()->with('error', 'Seuls les documents approuvés peuvent être archivés.');
        }

        $this->workflowService->archive($workflowDocument, Auth::user());

        return back()->with('success', "Document archivé légalement.");
    }

    public function verify(string $hash)
    {
        $doc = WorkflowDocument::where('verification_hash', $hash)
            ->with(['steps.actor', 'creator'])
            ->first();

        return view('workflow.verify', compact('doc'));
    }

    public function download(WorkflowDocument $workflowDocument)
    {
        if (!$workflowDocument->pdf_path || !file_exists(storage_path('app/' . $workflowDocument->pdf_path))) {
            return back()->with('error', 'PDF non disponible.');
        }
        return response()->file(storage_path('app/' . $workflowDocument->pdf_path));
    }
}
