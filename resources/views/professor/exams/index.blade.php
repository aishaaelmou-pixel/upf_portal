@extends('layouts.app')
@section('page-title', 'Gestion des examens')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Examens</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.exam-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem; }
.exam-card { background: var(--upf-surface); border: 1px solid var(--upf-border); border-radius: 8px; padding: 1.2rem; }
.exam-card-header { display: flex; justify-content: space-between; align-items: flex-start; gap: .8rem; margin-bottom: 1rem; }
.exam-card-title { font-size: 1rem; font-weight: 900; color: var(--upf-text); }
.exam-card-sub { font-size: .8rem; color: var(--upf-muted); margin-top: .2rem; }
.chip { display: inline-flex; align-items: center; padding: .3rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 900; }
.chip-blue { background: rgba(37,99,235,.1); color: #1e40af; border: 1px solid rgba(37,99,235,.16); }
.chip-green { background: rgba(16,185,129,.1); color: #047857; border: 1px solid rgba(16,185,129,.2); }
.meta-row { display: flex; align-items: center; justify-content: space-between; padding: .5rem 0; border-bottom: 1px solid var(--upf-border); font-size: .85rem; }
.meta-row:last-child { border-bottom: 0; }
.page-banner { background: linear-gradient(135deg, rgba(13,32,68,.95), rgba(26,89,126,.92)); border-radius: 8px; padding: 1.4rem 1.6rem; color: #fff; margin-bottom: 1.2rem; }
.page-banner h2 { font-size: 1.4rem; font-weight: 900; margin: 0 0 .3rem; }
.page-banner p { margin: 0; color: rgba(255,255,255,.8); }
</style>
@endpush

@section('content')

<div class="page-banner">
    <h2><i class="bi bi-file-earmark-ruled me-2"></i>Gestion des examens</h2>
    <p>Planifiez vos examens, générez les listes d'émargement et gérez les sujets par module.</p>
</div>

{{-- Stats rapides --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="exam-card text-center">
            <div style="font-size:1.8rem;font-weight:900;color:var(--upf-text);">{{ $modules->count() }}</div>
            <div style="font-size:.8rem;color:var(--upf-muted);font-weight:800;">Modules</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="exam-card text-center">
            <div style="font-size:1.8rem;font-weight:900;color:var(--upf-text);">{{ $modules->sum(fn($m) => $m->groups->sum(fn($g) => $g->students->count())) }}</div>
            <div style="font-size:.8rem;color:var(--upf-muted);font-weight:800;">Étudiants à évaluer</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="exam-card text-center">
            <div style="font-size:1.8rem;font-weight:900;color:var(--upf-text);">{{ $modules->count() * 2 }}</div>
            <div style="font-size:.8rem;color:var(--upf-muted);font-weight:800;">Épreuves (CC + Exam)</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="exam-card text-center">
            <div style="font-size:1.8rem;font-weight:900;color:#047857;">{{ now()->addDays(14)->format('d/m') }}</div>
            <div style="font-size:.8rem;color:var(--upf-muted);font-weight:800;">Prochaine session</div>
        </div>
    </div>
</div>

<div class="exam-grid">
@forelse($modules as $module)
@php $studentsCount = $module->groups->sum(fn($g) => $g->students->count()); @endphp
<div class="exam-card">
    <div class="exam-card-header">
        <div>
            <div class="exam-card-title">{{ $module->name }}</div>
            <div class="exam-card-sub"><span class="chip chip-blue">{{ $module->code }}</span></div>
        </div>
        <span class="chip chip-green"><i class="bi bi-people me-1"></i>{{ $studentsCount }}</span>
    </div>

    <div class="meta-row">
        <span style="color:var(--upf-muted);font-weight:700;">Groupes</span>
        <span>
            @foreach($module->groups as $g)
                <span class="chip chip-blue me-1" style="font-size:.7rem;">{{ $g->name }}</span>
            @endforeach
        </span>
    </div>
    <div class="meta-row">
        <span style="color:var(--upf-muted);font-weight:700;">Semestre</span>
        <strong>S{{ $module->semester }}</strong>
    </div>
    <div class="meta-row">
        <span style="color:var(--upf-muted);font-weight:700;">Filière</span>
        <strong>{{ $module->filiere?->code ?? '—' }}</strong>
    </div>

    <div class="mt-3 d-grid gap-2">
        <a href="{{ route('professor.exams.emargement', $module) }}" class="btn btn-upf btn-sm">
            <i class="bi bi-list-check me-1"></i> Liste d'émargement
        </a>
        <a href="{{ route('professor.grades.edit', $module) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-pencil me-1"></i> Saisir les notes d'examen
        </a>
    </div>
</div>
@empty
<div class="col-12">
    <div class="exam-card text-center py-5 text-muted">
        <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
        Aucun module assigné.
    </div>
</div>
@endforelse
</div>

@endsection
