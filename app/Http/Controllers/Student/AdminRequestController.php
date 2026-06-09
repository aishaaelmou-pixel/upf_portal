<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AdminRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminRequestController extends Controller
{
    public function index()
    {
        $requests = Auth::user()->adminRequests()->latest()->get();

        return view('student.requests.index', compact('requests'));
    }

    public function create()
    {
        return view('student.requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:attestation_scolarite,releve_notes,certificat_inscription'],
        ]);

        AdminRequest::create([
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'status' => 'pending',
        ]);

        return redirect()->route('student.requests.index')
            ->with('success', 'Demande soumise. Vous serez notifié après traitement.');
    }

    public function download(AdminRequest $adminRequest)
    {
        if ($adminRequest->user_id !== Auth::id() || $adminRequest->status !== 'approved' || ! $adminRequest->pdf_path) {
            abort(403);
        }

        return response()->download(storage_path('app/'.$adminRequest->pdf_path));
    }
}
