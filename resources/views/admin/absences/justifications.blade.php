@extends('layouts.app')
@section('page-title', 'Justificatifs d\'absence')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="card card-premium">
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Module</th>
                    <th>Date dépôt</th>
                    <th>Statut</th>
                    <th>Fichier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->student->user->name }}</td>
                    <td>{{ $item->module?->name ?? 'Général' }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                    <td><span class="badge-status badge-{{ $item->status }}">{{ $item->status }}</span></td>
                    <td>
                        <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-file-earmark"></i> Voir
                        </a>
                    </td>
                    <td>
                        @if($item->status === 'pending')
                        <div class="d-flex flex-column gap-1">
                            <form action="{{ route('admin.justifications.review', [$item, 'approved']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success w-100">Valider</button>
                            </form>
                            <form action="{{ route('admin.justifications.review', [$item, 'rejected']) }}" method="POST">
                                @csrf
                                <input type="text" name="admin_note" class="form-control form-control-sm mb-1" placeholder="Motif refus">
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">Rejeter</button>
                            </form>
                        </div>
                        @else
                        <small class="text-muted">{{ $item->admin_note }}</small>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucun justificatif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
