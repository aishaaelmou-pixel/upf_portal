@extends('layouts.app')
@section('page-title', __('app.lesson_log'))
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Cahier de textes</h5>
            <p class="text-muted mb-0">Journal complet des séances enseignées avec objectifs et résumés IA.</p>
        </div>
        <a href="{{ route('professor.lesson-logs.create') }}" class="btn btn-upf"><i class="bi bi-plus-lg me-1"></i> Nouvelle entrée</a>
    </div>
</div>

<div class="card-app">
    <div class="table-responsive">
        <table class="table table-app align-middle mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Module</th>
                    <th>Type</th>
                    <th>Horaire</th>
                    <th>Objectif / Déroulement</th>
                    <th>Résumé IA</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td><strong>{{ $log->date->format('d/m/Y') }}</strong></td>
                        <td><strong>{{ $log->module->name }}</strong><small class="d-block text-muted">{{ $log->module->code }}</small></td>
                        <td><span class="badge {{ $log->session_type === 'cours' ? 'bg-primary' : ($log->session_type === 'td' ? 'bg-warning text-dark' : 'bg-success') }}">{{ strtoupper($log->session_type) }}</span></td>
                        <td><i class="bi bi-clock me-1 text-primary"></i>{{ substr($log->start_time, 0, 5) }} - {{ substr($log->end_time, 0, 5) }}</td>
                        <td><div style="max-width:320px">{{ Str::limit($log->objective, 120) }}</div></td>
                        <td>
                            @if($log->ai_summary)
                                <div class="p-2 rounded bg-light border-start border-primary border-3 small">{{ $log->ai_summary }}</div>
                            @else
                                <span class="text-muted small">Non généré</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-journal-x fs-2 d-block mb-2"></i>Aucune entrée dans le cahier de textes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
