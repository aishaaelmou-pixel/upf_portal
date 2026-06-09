<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\AdminRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminRequestController extends Controller
{
    public function index()
    {
        $requests = Auth::user()->adminRequests()->latest()->get();

        return view('professor.requests.index', compact('requests'));
    }

    public function create(string $type)
    {
        if (! in_array($type, ['attestation_travail', 'ordre_mission'])) {
            abort(404);
        }

        return view('professor.requests.create', compact('type'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:attestation_travail,ordre_mission'],
            'destination' => ['required_if:type,ordre_mission', 'nullable', 'string'],
            'date_debut' => ['required_if:type,ordre_mission', 'nullable', 'date'],
            'date_fin' => ['required_if:type,ordre_mission', 'nullable', 'date', 'after_or_equal:date_debut'],
            'motif' => ['required_if:type,ordre_mission', 'nullable', 'string'],
        ]);

        $payload = $data['type'] === 'ordre_mission' ? [
            'destination' => $data['destination'],
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
            'motif' => $data['motif'],
        ] : ['professor_name' => Auth::user()->name];

        AdminRequest::create([
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'payload' => $payload,
            'status' => 'pending',
        ]);

        return redirect()->route('professor.requests.index')
            ->with('success', 'Demande soumise.');
    }

    public function download(AdminRequest $adminRequest)
    {
        if ($adminRequest->user_id !== Auth::id() || $adminRequest->status !== 'approved' || ! $adminRequest->pdf_path) {
            abort(403);
        }

        return response()->download(storage_path('app/'.$adminRequest->pdf_path));
    }
}
