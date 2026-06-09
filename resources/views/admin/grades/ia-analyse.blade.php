@extends('layouts.app')
@section('page-title', 'Analyse IA des Performances')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')

<div class="d-flex flex-wrap gap-2 mb-4 justify-content-between align-items-center">
    <a href="{{ route('admin.grades.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour aux notes
    </a>
    <form method="GET" class="d-flex gap-2">
        <select name="module_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">— Tous les modules —</option>
            @foreach($modules as $m)
            <option value="{{ $m->id }}" {{ $moduleId == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card card-premium h-100 border-{{ $performanceColor }}">
            <div class="card-header bg-{{ $performanceColor }} text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-speedometer2"></i> Niveau Global</span>
                <span class="badge bg-light text-{{ $performanceColor }}">{{ $performanceLevel }}</span>
            </div>
            <div class="card-body text-center">
                <div class="display-1 mb-2 text-{{ $performanceColor }}"><i class="bi bi-robot"></i></div>
                <h3 class="mb-3">Score IA</h3>
                <div class="d-flex justify-content-around mb-4">
                    <div>
                        <h4 class="mb-0 text-primary">{{ $averageGrade }}/20</h4>
                        <small class="text-muted">Moyenne</small>
                    </div>
                    <div>
                        <h4 class="mb-0 text-{{ $passedRate >= 50 ? 'success' : 'danger' }}">{{ $passedRate }}%</h4>
                        <small class="text-muted">Réussite</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card card-premium h-100">
            <div class="card-header bg-dark text-white"><i class="bi bi-lightbulb"></i> Déductions de l'IA</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($aiInsights as $insight)
                    <li class="list-group-item d-flex align-items-start border-0 px-0">
                        <div class="ms-2 me-auto">
                            <div class="fw-bold text-{{ $insight['color'] }}">
                                <i class="bi bi-{{ $insight['icon'] }} me-2"></i> {{ $insight['text'] }}
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item border-0 text-muted">Pas assez de données pour générer des déductions.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-premium">
            <div class="card-header text-warning"><i class="bi bi-exclamation-triangle"></i> Étudiants en difficulté (Top 5)</div>
            <div class="list-group list-group-flush">
                @forelse($weakStudents as $student)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">{{ $student->student->user->name }}</h6>
                        <small class="text-muted">{{ $student->module->name }}</small>
                    </div>
                    <span class="badge bg-danger rounded-pill">{{ $student->final_grade }}/20</span>
                </div>
                @empty
                <div class="list-group-item text-muted">Aucun étudiant n'est en situation d'échec critique (< 8/20).</div>
                @endforelse
            </div>
        </div>
        
        <div class="card card-premium mt-4">
            <div class="card-header text-success"><i class="bi bi-stars"></i> Étudiants excellents (Top 5)</div>
            <div class="list-group list-group-flush">
                @forelse($strongStudents as $student)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">{{ $student->student->user->name }}</h6>
                        <small class="text-muted">{{ $student->module->name }}</small>
                    </div>
                    <span class="badge bg-success rounded-pill">{{ $student->final_grade }}/20</span>
                </div>
                @empty
                <div class="list-group-item text-muted">Pas de données.</div>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card card-premium h-100">
            <div class="card-header bg-primary text-white"><i class="bi bi-list-check"></i> Recommandations Actionnables</div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill me-2"></i> Basé sur l'analyse des résultats actuels, l'IA suggère les actions suivantes :
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($recommendations as $rec)
                    <li class="list-group-item border-0 px-0 d-flex gap-3">
                        <i class="bi bi-arrow-right-circle-fill text-primary mt-1"></i>
                        <span>{{ $rec }}</span>
                    </li>
                    @empty
                    <li class="list-group-item border-0 text-muted">Aucune recommandation spécifique pour le moment. Maintenir le cap.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
