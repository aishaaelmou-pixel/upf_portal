@extends('layouts.app')
@section('page-title', 'Gestion des notes')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')

<!-- Header Action Buttons -->
<div class="d-flex flex-wrap gap-2 mb-4 justify-content-between align-items-center">
    <div class="d-flex gap-2">
        <a href="{{ route('admin.grades.ranking', ['module_id' => $moduleId]) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart-line-fill"></i> Classement & Stats
        </a>
        <a href="{{ route('admin.grades.ia-analyse', ['module_id' => $moduleId]) }}" class="btn btn-outline-info btn-sm">
            <i class="bi bi-cpu"></i> Analyse IA
        </a>
        <a href="{{ route('admin.grades.history') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-clock-history"></i> Historique des modifications
        </a>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.grades.export.pdf', ['module_id' => $moduleId]) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="{{ route('admin.grades.export.excel', ['module_id' => $moduleId]) }}" class="btn btn-success btn-sm" target="_blank">
            <i class="bi bi-file-earmark-excel"></i> Excel
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Filter card -->
    <div class="col-lg-4">
        <div class="card card-premium">
            <div class="card-header">Filtrer / Saisir</div>
            <div class="card-body">
                <form method="GET" class="mb-4">
                    <div class="mb-3">
                        <label class="form-label">Filtrer par module</label>
                        <select name="module_id" class="form-select" onchange="this.form.submit()">
                            <option value="">— Tous les modules —</option>
                            @foreach($modules as $m)
                            <option value="{{ $m->id }}" {{ $moduleId == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <div class="border-top pt-3">
                    <h5 class="mb-3">Saisir une nouvelle note</h5>
                    <form action="{{ route('admin.grades.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small">Étudiant</label>
                            <select name="student_id" class="form-select form-select-sm" required>
                                <option value="">— Choisir —</option>
                                @foreach($students as $s)
                                <option value="{{ $s->id }}">{{ $s->user->name }} ({{ $s->cne }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Module</label>
                            <select name="module_id" class="form-select form-select-sm" required>
                                <option value="">— Choisir —</option>
                                @foreach($modules as $m)
                                <option value="{{ $m->id }}" {{ $moduleId == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <label class="form-label small">CC1</label>
                                <input type="number" step="0.01" min="0" max="20" name="cc1" class="form-control form-control-sm">
                            </div>
                            <div class="col-4">
                                <label class="form-label small">CC2</label>
                                <input type="number" step="0.01" min="0" max="20" name="cc2" class="form-control form-control-sm">
                            </div>
                            <div class="col-4">
                                <label class="form-label small">Exam</label>
                                <input type="number" step="0.01" min="0" max="20" name="exam" class="form-control form-control-sm">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-upf w-100">Enregistrer la note</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes List -->
    <div class="col-lg-8">
        <div class="card card-premium">
            <div class="table-responsive">
                <table class="table table-premium table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Module</th>
                            <th>Saisie des Notes (CC1 / CC2 / Examen)</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                        <tr>
                            <td><strong>{{ $grade->student->user->name }}</strong><br><small class="text-muted">{{ $grade->student->cne }}</small></td>
                            <td>{{ $grade->module->name }}</td>
                            <td>
                                <form action="{{ route('admin.grades.update', $grade) }}" method="POST" class="d-flex flex-wrap gap-2 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" step="0.01" name="cc1" class="form-control form-control-sm" style="width:65px" value="{{ $grade->cc1 }}" placeholder="CC1" min="0" max="20">
                                    <input type="number" step="0.01" name="cc2" class="form-control form-control-sm" style="width:65px" value="{{ $grade->cc2 }}" placeholder="CC2" min="0" max="20">
                                    <input type="number" step="0.01" name="exam" class="form-control form-control-sm" style="width:65px" value="{{ $grade->exam }}" placeholder="Ex." min="0" max="20">
                                    <span class="badge bg-{{ $grade->final_grade >= 10 ? 'success' : 'danger' }}" title="Note finale calculée automatiquement">
                                        {{ $grade->final_grade ?? '—' }}
                                    </span>
                                    <button type="submit" class="btn btn-sm btn-upf-outline"><i class="bi bi-save"></i></button>
                                </form>
                            </td>
                            <td>
                                @if($grade->is_validated)
                                    <span class="badge bg-success"><i class="bi bi-patch-check"></i> Validée</span>
                                @else
                                    <form action="{{ route('admin.grades.validate', $grade) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning text-dark px-2" style="font-size: 0.75rem;"><i class="bi bi-hourglass-split"></i> Valider</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Aucune note.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($grades->hasPages())
            <div class="card-footer">{{ $grades->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
