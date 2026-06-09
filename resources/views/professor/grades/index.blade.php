@extends('layouts.app')
@section('page-title', __('app.grade_entry'))
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Modules enseignés</h5>
            <p class="text-muted mb-0">Choisissez un module pour saisir ou mettre à jour les notes des étudiants.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $modules->count() }} module(s)</span>
    </div>
</div>

<div class="row g-3">
    @forelse($modules as $module)
        @php
            $groupsCount = $module->groups->count();
            $studentsCount = $module->groups->sum(fn($g) => $g->students->count());
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card-app h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <span class="badge bg-primary text-white mb-2">{{ $module->code }}</span>
                            <h5 class="fw-bold mb-1">{{ $module->name }}</h5>
                            <p class="text-muted small mb-0">{{ $groupsCount }} groupe(s) - {{ $studentsCount }} étudiant(s)</p>
                        </div>
                        <i class="bi bi-pencil-square fs-3 text-primary"></i>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @forelse($module->groups as $g)
                            <span class="badge bg-light text-dark border">{{ $g->name }}</span>
                        @empty
                            <span class="text-muted small">Aucun groupe associé</span>
                        @endforelse
                    </div>
                    <a href="{{ route('professor.grades.edit', $module) }}" class="btn btn-upf w-100">
                        <i class="bi bi-pencil me-1"></i> Saisir les notes
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-app">
                <div class="empty-state py-5">
                    <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                    <p class="mb-0">Aucun module assigné.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection
