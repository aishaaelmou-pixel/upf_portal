<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\WorkflowDocument;
use App\Models\WorkflowStep;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowController extends Controller
{
    public function __construct(private WorkflowService $workflowService) {}

    public function index()
    {
        $documents = WorkflowDocument::where('created_by', Auth::id())
            ->with(['steps.actor'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total'    => WorkflowDocument::where('created_by', Auth::id())->count(),
            'pending'  => WorkflowDocument::where('created_by', Auth::id())->where('status', 'pending')->count(),
            'approved' => WorkflowDocument::where('created_by', Auth::id())->where('status', 'approved')->count(),
            'rejected' => WorkflowDocument::where('created_by', Auth::id())->where('status', 'rejected')->count(),
            'archived' => WorkflowDocument::where('created_by', Auth::id())->where('status', 'archived')->count(),
        ];

        return view('professor.workflow.index', compact('documents', 'stats'));
    }

    public function create(Request $request)
    {
        $type = $request->get('type');
        return view('professor.workflow.create', compact('type'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'        => ['required', 'in:' . implode(',', array_keys(WorkflowDocument::TYPES))],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'payload'     => ['nullable', 'array'],
        ]);

        $doc = $this->workflowService->create(
            Auth::user(),
            $data['type'],
            $data['title'],
            $data['description'] ?? null,
            $data['payload'] ?? []
        );

        return redirect()
            ->route('professor.workflow.show', $doc)
            ->with('success', "Document « {$doc->title} » soumis avec succès. Référence : {$doc->reference}");
    }

    public function show(WorkflowDocument $workflowDocument)
    {
        // Only creator can view their own document (or admin)
        if ($workflowDocument->created_by !== Auth::id()) {
            abort(403);
        }

        $workflowDocument->load(['steps.actor', 'creator']);
        return view('professor.workflow.show', ['doc' => $workflowDocument]);
    }

    public function download(WorkflowDocument $workflowDocument)
    {
        if ($workflowDocument->created_by !== Auth::id()) {
            abort(403);
        }
        if (!$workflowDocument->pdf_path || !file_exists(storage_path('app/' . $workflowDocument->pdf_path))) {
            return back()->with('error', 'Le PDF n\'est pas encore disponible.');
        }
        return response()->file(storage_path('app/' . $workflowDocument->pdf_path));
    }
}
