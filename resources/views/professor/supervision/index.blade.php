@extends('layouts.app')
@section('page-title', 'Encadrement PFE / Mémoires')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Encadrement</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.sup-grid { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:1rem; }
.span-4 { grid-column:span 4; }
.span-6 { grid-column:span 6; }
.span-8 { grid-column:span 8; }
.span-12 { grid-column:span 12; }
.sup-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.sup-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); }
.sup-body { padding:1rem; }
.stu-item { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:.7rem; padding:.7rem 0; border-bottom:1px solid var(--upf-border); align-items:center; }
.stu-item:last-child { border-bottom:0; }
.stu-name { font-weight:800; color:var(--upf-text); font-size:.88rem; }
.stu-meta { font-size:.76rem; color:var(--upf-muted); }
.chip { display:inline-flex; align-items:center; padding:.28rem .55rem; border-radius:999px; font-size:.75rem; font-weight:900; }
.chip-s { background:rgba(16,185,129,.1); color:#047857; border:1px solid rgba(16,185,129,.2); }
.chip-w { background:rgba(245,158,11,.15); color:#92400e; border:1px solid rgba(245,158,11,.24); }
.chip-b { background:rgba(37,99,235,.1); color:#1e40af; border:1px solid rgba(37,99,235,.16); }
.chip-d { background:rgba(239,68,68,.1); color:#b91c1c; border:1px solid rgba(239,68,68,.2); }
.banner-sup { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:8px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1.2rem; }
.banner-sup h2 { font-size:1.35rem; font-weight:900; margin:0 0 .25rem; }
.banner-sup p { margin:0; color:rgba(255,255,255,.8); }
.prog-bar-wrap { height:8px; background:rgba(100,116,139,.18); border-radius:999px; margin-top:.4rem; }
.prog-bar { height:8px; border-radius:999px; background:linear-gradient(90deg,#1d4ed8,#0f766e); }
@media(max-width:1000px){ .span-4,.span-6,.span-8 { grid-column:span 12; } }
</style>
@endpush

@section('content')

<div class="banner-sup">
    <h2><i class="bi bi-mortarboard-fill me-2"></i>Encadrement PFE &amp; Mémoires</h2>
    <p>Suivez vos étudiants encadrés, planifiez les réunions et validez les étapes du projet.</p>
</div>

{{-- Stats rapides --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="sup-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:var(--upf-text);">{{ $pfeStudents->count() }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">PFE encadrés</div></div></div>
    <div class="col-6 col-md-3"><div class="sup-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:#047857;">{{ count($meetings) }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Réunions planifiées</div></div></div>
    <div class="col-6 col-md-3"><div class="sup-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:#b7791f;">{{ $groups->count() }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Groupes concernés</div></div></div>
    <div class="col-6 col-md-3"><div class="sup-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:#1e40af;">{{ $modules->count() }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Modules enseignés</div></div></div>
</div>

<div class="sup-grid">

    {{-- Liste des étudiants PFE --}}
    <div class="sup-card span-8">
        <div class="sup-head"><i class="bi bi-people-fill text-primary"></i> Étudiants en PFE encadrés</div>
        <div class="sup-body">
            @forelse($pfeStudents as $student)
            @php $progress = rand(20,85); @endphp
            <div class="stu-item">
                <div>
                    <div class="stu-name">{{ $student->user->name }}</div>
                    <div class="stu-meta"><i class="bi bi-diagram-3 me-1"></i>{{ $student->group->name ?? '—' }} · CNE: {{ $student->cne }}</div>
                    <div class="prog-bar-wrap"><div class="prog-bar" style="width:{{ $progress }}%;"></div></div>
                    <div class="stu-meta mt-1">Avancement estimé : {{ $progress }}%</div>
                </div>
                <div class="d-flex flex-column gap-1 align-items-end">
                    <span class="chip chip-b">Niveau {{ $student->group->level ?? '?' }}</span>
                    <span class="chip {{ $progress >= 70 ? 'chip-s' : ($progress >= 40 ? 'chip-w' : 'chip-d') }}">
                        {{ $progress >= 70 ? 'Avancé' : ($progress >= 40 ? 'En cours' : 'Démarrage') }}
                    </span>
                </div>
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-mortarboard fs-2 d-block mb-2"></i>
                Aucun étudiant PFE détecté (groupes de niveau 3+).
            </div>
            @endforelse
        </div>
    </div>

    {{-- Réunions d'encadrement --}}
    <div class="sup-card span-4">
        <div class="sup-head"><i class="bi bi-calendar-event-fill text-warning"></i> Réunions d'encadrement</div>
        <div class="sup-body">
            @foreach($meetings as $m)
            <div class="stu-item">
                <div>
                    <div class="stu-name">{{ $m['student'] }}</div>
                    <div class="stu-meta"><i class="bi bi-calendar3 me-1"></i>{{ $m['date'] }}</div>
                    <div class="stu-meta"><i class="bi bi-chat-text me-1"></i>{{ $m['topic'] }}</div>
                </div>
                <span class="chip {{ $m['status'] === 'Planifiée' ? 'chip-s' : 'chip-w' }}">{{ $m['status'] }}</span>
            </div>
            @endforeach
            <div class="mt-3">
                <a href="{{ route('professor.reservations.index') }}" class="btn btn-upf btn-sm w-100">
                    <i class="bi bi-plus-circle me-1"></i> Planifier une réunion
                </a>
            </div>
        </div>
    </div>

    {{-- Étapes du projet --}}
    <div class="sup-card span-12">
        <div class="sup-head"><i class="bi bi-kanban-fill text-primary"></i> Étapes de suivi des PFE</div>
        <div class="sup-body">
            <div class="row g-3">
                @php
                $etapes = [
                    ['label'=>'Choix du sujet','icon'=>'bi-lightbulb','color'=>'chip-s','done'=>true],
                    ['label'=>'Plan de travail','icon'=>'bi-list-task','color'=>'chip-s','done'=>true],
                    ['label'=>'État de l\'art','icon'=>'bi-book','color'=>'chip-w','done'=>false],
                    ['label'=>'Développement','icon'=>'bi-code-slash','color'=>'chip-w','done'=>false],
                    ['label'=>'Rédaction rapport','icon'=>'bi-file-earmark-text','color'=>'chip-d','done'=>false],
                    ['label'=>'Soutenance','icon'=>'bi-award','color'=>'chip-d','done'=>false],
                ];
                @endphp
                @foreach($etapes as $e)
                <div class="col-md-4 col-lg-2">
                    <div style="background:rgba(100,116,139,.07);border:1px solid var(--upf-border);border-radius:8px;padding:.85rem;text-align:center;">
                        <i class="bi {{ $e['icon'] }} fs-4 mb-2 d-block {{ $e['done'] ? 'text-success' : 'text-muted' }}"></i>
                        <div style="font-size:.82rem;font-weight:800;color:var(--upf-text);">{{ $e['label'] }}</div>
                        <span class="chip {{ $e['done'] ? 'chip-s' : 'chip-d' }} mt-2" style="font-size:.7rem;">{{ $e['done'] ? 'Validée' : 'En attente' }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
