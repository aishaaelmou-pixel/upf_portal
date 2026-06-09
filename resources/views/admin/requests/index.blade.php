@extends('layouts.app')
@section('page-title', 'Demandes administratives')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="card card-premium">
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>{{ $req->user->name }}<br><small class="text-muted">{{ $req->user->email }}</small></td>
                    <td>{{ \App\Models\AdminRequest::$types[$req->type] ?? $req->type }}</td>
                    <td><span class="badge-status badge-{{ $req->status }}">{{ $req->status }}</span></td>
                    <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($req->status === 'pending')
                        <div class="d-flex gap-1 flex-wrap">
                            <form action="{{ route('admin.requests.approve', $req) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Approuver</button>
                            </form>
                            <form action="{{ route('admin.requests.reject', $req) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Motif" required style="min-width:120px">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Refuser</button>
                            </form>
                        </div>
                        @elseif($req->processed_at)
                        <small class="text-muted">Traité le {{ $req->processed_at->format('d/m/Y') }}</small>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aucune demande en attente.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div class="card-footer">{{ $requests->links() }}</div>
    @endif
</div>
@endsection
