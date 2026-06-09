@extends('layouts.app')
@section('page-title', 'Historique des modifications de notes')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.grades.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium">
    <div class="card-header bg-dark text-white">Journal d'audit de modification des notes</div>
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Auteur</th>
                    <th>Étudiant / Module</th>
                    <th>Ancienne Saisie</th>
                    <th>Nouvelle Saisie</th>
                </tr>
            </thead>
            <tbody>
                @forelse($histories as $h)
                <tr>
                    <td>{{ $h->created_at->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $h->user->name }}</strong></td>
                    <td>{{ $h->grade->student->user->name }}<br><small class="text-muted">{{ $h->grade->module->name }}</small></td>
                    <td>
                        <span class="text-danger small">
                            CC1: {{ $h->old_cc1 ?? '—' }} | CC2: {{ $h->old_cc2 ?? '—' }} | Exam: {{ $h->old_exam ?? '—' }}
                        </span>
                    </td>
                    <td>
                        <span class="text-success small">
                            CC1: {{ $h->new_cc1 ?? '—' }} | CC2: {{ $h->new_cc2 ?? '—' }} | Exam: {{ $h->new_exam ?? '—' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Aucun historique de modification enregistré.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($histories->hasPages())
    <div class="card-footer">{{ $histories->links() }}</div>
    @endif
</div>
@endsection
