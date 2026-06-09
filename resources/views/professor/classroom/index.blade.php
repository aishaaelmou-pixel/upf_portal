@extends('layouts.app')
@section('page-title', __('app.classroom'))
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Espace cours professeur</h5>
            <p class="text-muted mb-0">Publiez supports, annonces, vidéos, quiz et ressources par module.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $modules->count() }} module(s)</span>
    </div>
</div>

<div class="row g-3">
    @forelse($modules as $module)
        <div class="col-md-6 col-xl-4">
            <div class="card-app h-100">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <span class="badge bg-primary text-white mb-2">{{ $module->code }}</span>
                            <h5 class="fw-bold mb-1">{{ $module->name }}</h5>
                            <p class="text-muted small mb-0">{{ $module->groups->count() }} groupe(s)</p>
                        </div>
                        <i class="bi bi-collection-play fs-3 text-primary"></i>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-light text-dark border"><i class="bi bi-file-earmark-text me-1"></i>Supports</span>
                        <span class="badge bg-light text-dark border"><i class="bi bi-megaphone me-1"></i>Annonces</span>
                        <span class="badge bg-light text-dark border"><i class="bi bi-youtube me-1"></i>Vidéos</span>
                    </div>
                    <a href="{{ route('professor.classroom.show', $module) }}" class="btn btn-upf w-100">
                        <i class="bi bi-gear me-1"></i> Gérer le module
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-app"><div class="empty-state py-5">Aucun module assigné.</div></div>
        </div>
    @endforelse
</div>
@endsection
