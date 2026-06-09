@extends('layouts.app')
@section('page-title', __('app.my_requests'))
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Demandes administratives</h5>
            <p class="text-muted mb-0">Suivez vos attestations et ordres de mission.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('professor.requests.create', 'attestation_travail') }}" class="btn btn-upf btn-sm">Attestation de travail</a>
            <a href="{{ route('professor.requests.create', 'ordre_mission') }}" class="btn btn-outline-primary btn-sm">Ordre de mission</a>
        </div>
    </div>
</div>

<div class="card-app">
    <div class="table-responsive">
        <table class="table table-app align-middle mb-0">
            <thead><tr><th>Type</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td><strong>{{ \App\Models\AdminRequest::$types[$req->type] ?? $req->type }}</strong></td>
                        <td><span class="badge-status badge-{{ $req->status }}">{{ $req->status }}</span></td>
                        <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($req->status === 'approved' && $req->pdf_path)
                                <a href="{{ route('professor.requests.download', $req) }}" class="btn btn-sm btn-upf"><i class="bi bi-download"></i> PDF</a>
                            @elseif($req->status === 'rejected')
                                <small class="text-danger">{{ $req->rejection_reason }}</small>
                            @else
                                <span class="text-muted">En traitement</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Aucune demande.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
