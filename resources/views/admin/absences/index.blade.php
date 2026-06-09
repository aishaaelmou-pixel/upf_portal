@extends('layouts.app')
@section('page-title', 'Gestion des Absences')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')

<div class="d-flex flex-wrap gap-2 mb-4 justify-content-between align-items-center">
    <div class="d-flex gap-2">
        <a href="{{ route('admin.absences.scanner') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-qr-code-scan"></i> Scanner QR Code
        </a>
        <a href="{{ route('admin.absences.statistics') }}" class="btn btn-outline-info btn-sm">
            <i class="bi bi-bar-chart-fill"></i> Statistiques & Heatmap
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.justifications') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-earmark-medical"></i> Validation Justificatifs
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Formulaire d'ajout manuel -->
    <div class="col-lg-4">
        <div class="card card-premium h-100">
            <div class="card-header bg-dark text-white"><i class="bi bi-plus-circle"></i> Marquer une absence (Manuel)</div>
            <div class="card-body">
                <form action="{{ route('admin.absences.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small">Étudiant</label>
                        <select name="student_id" class="form-select form-select-sm" required>
                            <option value="">— Sélectionner —</option>
                            @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->user->name }} ({{ $s->cne }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Module</label>
                        <select name="module_id" class="form-select form-select-sm" required>
                            <option value="">— Sélectionner —</option>
                            @foreach($modules as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Date</label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Type de session</label>
                            <select name="session_type" class="form-select form-select-sm" required>
                                <option value="Cours">Cours</option>
                                <option value="TD">TD</option>
                                <option value="TP">TP</option>
                                <option value="Examen">Examen</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-upf w-100">Enregistrer l'absence</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Totaux par étudiant -->
    <div class="col-lg-8">
        <div class="card card-premium h-100">
            <div class="card-header"><i class="bi bi-calculator"></i> Bilan des absences par module</div>
            <div class="table-responsive" style="max-height: 350px;">
                <table class="table table-premium table-sm table-hover mb-0">
                    <thead class="sticky-top bg-white">
                        <tr>
                            <th>Étudiant</th>
                            <th>Module</th>
                            <th class="text-center">Total Absences</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($totals as $t)
                        <tr>
                            <td><strong>{{ $t->student->user->name ?? '—' }}</strong><br><small class="text-muted">{{ $t->student->cne ?? '' }}</small></td>
                            <td>{{ $t->module->name ?? '—' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $t->total >= 3 ? 'bg-danger' : 'bg-warning text-dark' }} fs-6">{{ $t->total }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4">Aucune donnée statistique.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Liste détaillée des absences -->
<div class="card card-premium">
    <div class="card-header"><i class="bi bi-list-ul"></i> Historique détaillé des absences</div>
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Module</th>
                    <th>Date / Session</th>
                    <th>Statut (Justificatif)</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absences as $absence)
                <tr>
                    <td><strong>{{ $absence->student->user->name }}</strong><br><small class="text-muted">{{ $absence->student->cne }}</small></td>
                    <td>{{ $absence->module->name }}</td>
                    <td>{{ $absence->date->format('d/m/Y') }} <span class="badge bg-light text-dark ms-1">{{ $absence->session_type ?? 'Cours' }}</span></td>
                    <td>
                        @if($absence->is_justified)
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Justifiée</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Non Justifiée</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form action="{{ route('admin.absences.notify', $absence) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Notifier les parents par SMS/Email">
                                <i class="bi bi-bell"></i> Alerter Parents
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aucune absence enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($absences->hasPages())
    <div class="card-footer">{{ $absences->links() }}</div>
    @endif
</div>
@endsection
