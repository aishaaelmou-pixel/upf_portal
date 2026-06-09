@extends('layouts.app')
@section('page-title', 'Demandes administratives')
@section('sidebar')@include('partials.sidebar-student')@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0">Attestations et certificats délivrés par la scolarité.</p>
    <a href="{{ route('student.requests.create') }}" class="btn btn-upf"><i class="bi bi-plus-lg"></i> Nouvelle demande</a>
</div>

<div class="card card-premium">
    <div class="card-header">Historique des demandes</div>
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>{{ \App\Models\AdminRequest::$types[$req->type] ?? $req->type }}</td>
                    <td><span class="badge-status badge-{{ $req->status }}">{{ $req->status }}</span></td>
                    <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($req->status === 'approved' && $req->pdf_path)
                            <a href="{{ route('student.requests.download', $req) }}" class="btn btn-sm btn-upf">
                                <i class="bi bi-download"></i> PDF
                            </a>
                        @elseif($req->status === 'rejected')
                            <small class="text-danger">{{ $req->rejection_reason }}</small>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Aucune demande soumise.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
