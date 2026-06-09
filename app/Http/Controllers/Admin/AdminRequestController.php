<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRequest;
use App\Models\Notification;
use App\Services\PdfDocumentService;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    public function index()
    {
        $requests = AdminRequest::with('user')->latest()->paginate(20);

        return view('admin.requests.index', compact('requests'));
    }

    public function approve(AdminRequest $adminRequest, PdfDocumentService $pdfService)
    {
        $path = $pdfService->generateForRequest($adminRequest);

        $adminRequest->update([
            'status' => 'approved',
            'pdf_path' => $path,
            'processed_at' => now(),
        ]);

        Notification::create([
            'user_id' => $adminRequest->user_id,
            'title' => 'Demande validée',
            'message' => 'Votre demande « '.(AdminRequest::$types[$adminRequest->type] ?? $adminRequest->type).' » a été approuvée. Téléchargez votre document.',
            'link' => route('notifications.index'),
        ]);

        return back()->with('success', 'Demande validée et PDF généré.');
    }

    public function reject(Request $request, AdminRequest $adminRequest)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);

        $adminRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'processed_at' => now(),
        ]);

        Notification::create([
            'user_id' => $adminRequest->user_id,
            'title' => 'Demande refusée',
            'message' => 'Motif : '.$data['rejection_reason'],
        ]);

        return back()->with('success', 'Demande refusée.');
    }
}
