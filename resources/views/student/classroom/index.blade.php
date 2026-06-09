@extends('layouts.app')
@section('page-title', 'Espace cours')
@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Espace cours</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection

@push('styles')
<style>
    .classroom-hero {
        background: linear-gradient(135deg, #203a70 0%, #2b4c8c 62%, #0f766e 100%);
        color: #fff;
        border-radius: 8px;
        padding: 1.55rem 1.65rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.25rem;
        flex-wrap: wrap;
        box-shadow: 0 18px 44px rgba(32,58,112,.22);
    }

    .classroom-hero h2 {
        margin: 0 0 .35rem;
        font-size: 1.55rem;
        font-weight: 900;
        letter-spacing: 0;
    }

    .classroom-hero p {
        margin: 0;
        color: rgba(255,255,255,.82);
        max-width: 680px;
    }

    .classroom-stat {
        min-width: 150px;
        padding: .9rem 1rem;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.12);
    }

    .classroom-stat strong {
        display: block;
        font-size: 1.45rem;
        line-height: 1;
    }

    .classroom-stat span {
        display: block;
        margin-top: .25rem;
        color: rgba(255,255,255,.74);
        font-size: .78rem;
        font-weight: 750;
    }

    .course-card {
        height: 100%;
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        box-shadow: var(--shadow-xs);
        padding: 1.1rem;
        display: flex;
        flex-direction: column;
        gap: .95rem;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .course-card:hover {
        transform: translateY(-3px);
        border-color: rgba(43,76,140,.35);
        box-shadow: var(--shadow-sm);
    }

    .course-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: .75rem;
    }

    .course-code {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .35rem .6rem;
        border-radius: 999px;
        background: rgba(43,76,140,.1);
        color: var(--upf-primary);
        font-size: .74rem;
        font-weight: 900;
    }

    .course-semester {
        color: var(--upf-muted);
        font-size: .75rem;
        font-weight: 800;
    }

    .course-card h5 {
        margin: 0;
        color: var(--upf-text);
        font-weight: 900;
        font-size: 1rem;
        line-height: 1.35;
    }

    .course-meta {
        display: grid;
        gap: .55rem;
        color: var(--upf-muted);
        font-size: .84rem;
    }

    .course-meta span {
        display: flex;
        align-items: center;
        gap: .45rem;
    }

    .course-meta i { color: var(--upf-primary); }

    .course-foot {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding-top: .85rem;
        border-top: 1px solid var(--upf-border);
    }

    .course-counts {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
    }

    .course-count {
        border-radius: 999px;
        padding: .28rem .5rem;
        background: var(--upf-bg);
        border: 1px solid var(--upf-border);
        color: var(--upf-muted);
        font-size: .72rem;
        font-weight: 800;
    }

    .course-open {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        border: 0;
        background: var(--upf-primary);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex: 0 0 auto;
    }

    .course-open:hover { color: #fff; filter: brightness(.96); }

    .classroom-empty {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        padding: 3rem 1.5rem;
        text-align: center;
        color: var(--upf-muted);
        box-shadow: var(--shadow-xs);
    }

    .classroom-empty i {
        display: block;
        font-size: 2rem;
        color: var(--upf-primary);
        margin-bottom: .75rem;
    }

    [data-theme="dark"] .classroom-hero {
        background: linear-gradient(135deg, #0b1220 0%, #172554 58%, #134e4a 100%);
        box-shadow: 0 18px 44px rgba(0,0,0,.34);
    }
</style>
@endpush

@section('content')
@php
    $totalMaterials = $modules->sum(fn ($module) => $module->materials->count());
    $totalQuizzes = $modules->sum(fn ($module) => $module->quizzes->count());
@endphp

<div class="classroom-hero mb-4">
    <div>
        <h2>Espace cours</h2>
        <p>Retrouvez vos modules, supports pédagogiques, annonces, vidéos, sessions live et quiz dans un espace clair et organisé.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <div class="classroom-stat">
            <strong>{{ $modules->count() }}</strong>
            <span>Modules actifs</span>
        </div>
        <div class="classroom-stat">
            <strong>{{ $totalMaterials }}</strong>
            <span>Supports</span>
        </div>
        <div class="classroom-stat">
            <strong>{{ $totalQuizzes }}</strong>
            <span>Quiz</span>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($modules as $module)
        <div class="col-md-6 col-xl-4">
            <div class="course-card">
                <div class="course-top">
                    <span class="course-code"><i class="bi bi-bookmark"></i>{{ $module->code }}</span>
                    <span class="course-semester">S{{ $module->semester }} · {{ $module->credits }} crédits</span>
                </div>

                <h5>{{ $module->name }}</h5>

                <div class="course-meta">
                    <span><i class="bi bi-person-badge"></i>{{ $module->professors->first()?->user?->name ?? 'Professeur assigné' }}</span>
                    <span><i class="bi bi-mortarboard"></i>{{ $module->filiere->name ?? 'Filière' }}</span>
                </div>

                <div class="course-foot">
                    <div class="course-counts">
                        <span class="course-count">{{ $module->materials->count() }} supports</span>
                        <span class="course-count">{{ $module->announcements->count() }} annonces</span>
                        <span class="course-count">{{ $module->quizzes->count() }} quiz</span>
                    </div>
                    <a href="{{ route('student.classroom.show', $module) }}" class="course-open" title="Ouvrir le cours">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="classroom-empty">
                <i class="bi bi-collection"></i>
                <h6 class="fw-bold text-body mb-1">Aucun module</h6>
                <p class="mb-0">Aucun cours n'est associé à votre groupe pour le moment.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
