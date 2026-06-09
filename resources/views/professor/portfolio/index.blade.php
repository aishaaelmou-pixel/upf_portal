@extends('layouts.app')
@section('page-title', 'Mon Portfolio académique')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Portfolio</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.pf-grid { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:1rem; }
.span-4 { grid-column:span 4; }
.span-6 { grid-column:span 6; }
.span-8 { grid-column:span 8; }
.span-12 { grid-column:span 12; }
.pf-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.pf-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); }
.pf-body { padding:1rem; }
.hero-pf { display:grid; grid-template-columns:auto 1fr; gap:1.5rem; align-items:center; background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:8px; padding:1.5rem; color:#fff; margin-bottom:1.2rem; }
.pf-avatar { width:80px; height:80px; background:rgba(255,255,255,.18); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:1.8rem; font-weight:900; color:#fff; flex-shrink:0; }
.pf-hero-name { font-size:1.4rem; font-weight:900; margin:0 0 .3rem; }
.pf-hero-sub { color:rgba(255,255,255,.8); margin:0; }
.pf-tags { display:flex; flex-wrap:wrap; gap:.4rem; margin-top:.6rem; }
.pf-tag { display:inline-flex; align-items:center; padding:.25rem .55rem; border-radius:8px; font-size:.75rem; font-weight:800; background:rgba(255,255,255,.15); color:#fff; }
.kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:.8rem; margin-bottom:1rem; }
.kpi-box { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:.85rem; text-align:center; }
.kpi-val { font-size:1.5rem; font-weight:950; color:var(--upf-text); line-height:1; }
.kpi-lbl { font-size:.75rem; color:var(--upf-muted); font-weight:800; margin-top:.3rem; }
.meta-row { display:flex; align-items:center; justify-content:space-between; padding:.55rem 0; border-bottom:1px solid var(--upf-border); font-size:.85rem; }
.meta-row:last-child { border-bottom:0; }
.chip { display:inline-flex; align-items:center; padding:.28rem .55rem; border-radius:999px; font-size:.75rem; font-weight:900; }
.chip-b { background:rgba(37,99,235,.1); color:#1e40af; border:1px solid rgba(37,99,235,.16); }
.chip-s { background:rgba(16,185,129,.1); color:#047857; border:1px solid rgba(16,185,129,.2); }
.timeline-row { padding:.6rem 0; border-bottom:1px solid var(--upf-border); display:flex; align-items:flex-start; gap:.7rem; }
.timeline-row:last-child { border-bottom:0; }
.tl-dot { width:10px; height:10px; background:#1d4ed8; border-radius:50%; flex-shrink:0; margin-top:.3rem; }
@media(max-width:1000px){ .span-4,.span-6,.span-8 { grid-column:span 12; } .kpi-row { grid-template-columns:repeat(2,1fr); } .hero-pf { grid-template-columns:1fr; } }
@media print{
    .sidebar,.top-header,.breadcrumb-bar,.no-print { display:none!important; }
    .main-wrapper { margin:0!important; }
}
</style>
@endpush

@section('content')

{{-- Carte d'identité académique --}}
@php
$initials = collect(explode(' ', $user->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->join('');
@endphp
<div class="hero-pf">
    <div class="pf-avatar">{{ $initials }}</div>
    <div>
        <div class="pf-hero-name">{{ $user->name }}</div>
        <div class="pf-hero-sub">{{ $professor->speciality ?? 'Enseignant' }} · {{ $professor->grade ?? 'Professeur' }} · UPF</div>
        <div class="pf-hero-sub mt-1"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</div>
        <div class="pf-tags">
            @foreach($modules->take(5) as $m)
                <span class="pf-tag">{{ $m->name }}</span>
            @endforeach
        </div>
    </div>
</div>

{{-- KPIs --}}
<div class="kpi-row">
    <div class="kpi-box"><div class="kpi-val">{{ $modulesCount }}</div><div class="kpi-lbl">Modules enseignés</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ $taughtHours }}h</div><div class="kpi-lbl">Heures d'enseignement</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ $studentsReached }}</div><div class="kpi-lbl">Étudiants encadrés</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ $sessionsCount }}</div><div class="kpi-lbl">Sessions de présence</div></div>
</div>

<div class="pf-grid">

    {{-- Modules enseignés --}}
    <div class="pf-card span-6">
        <div class="pf-head"><i class="bi bi-book-fill text-primary"></i> Modules enseignés</div>
        <div class="pf-body">
            @foreach($modules as $m)
            <div class="meta-row">
                <div>
                    <strong>{{ $m->name }}</strong>
                    <div style="font-size:.77rem;color:var(--upf-muted);">{{ $m->filiere?->name ?? '—' }} · S{{ $m->semester }}</div>
                </div>
                <span class="chip chip-b">{{ $m->code }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Activités récentes --}}
    <div class="pf-card span-6">
        <div class="pf-head"><i class="bi bi-journal-text text-primary"></i> Activités pédagogiques récentes</div>
        <div class="pf-body">
            @forelse($recentLogs as $log)
            <div class="timeline-row">
                <div class="tl-dot"></div>
                <div>
                    <strong>{{ $log->module?->name ?? 'Module' }}</strong>
                    <div style="font-size:.77rem;color:var(--upf-muted);">{{ $log->date->format('d/m/Y') }} · {{ ucfirst($log->session_type) }} · {{ substr($log->start_time,0,5) }}–{{ substr($log->end_time,0,5) }}</div>
                    <div style="font-size:.8rem;color:var(--upf-text);">{{ \Illuminate\Support\Str::limit($log->objective,80) }}</div>
                </div>
            </div>
            @empty
            <div class="text-center py-4 text-muted"><i class="bi bi-journal-x fs-2 d-block mb-2"></i>Aucune activité récente.</div>
            @endforelse
        </div>
    </div>

    {{-- Compétences & certifications --}}
    <div class="pf-card span-4">
        <div class="pf-head"><i class="bi bi-award-fill text-warning"></i> Compétences &amp; Certifications</div>
        <div class="pf-body">
            @php
            $skills = [
                ['name'=>$professor->speciality ?? 'Informatique','level'=>90],
                ['name'=>'Pédagogie universitaire','level'=>85],
                ['name'=>'Recherche scientifique','level'=>75],
                ['name'=>'Outils numériques','level'=>80],
                ['name'=>'Encadrement PFE','level'=>70],
            ];
            @endphp
            @foreach($skills as $s)
            <div class="mb-2">
                <div class="d-flex justify-content-between" style="font-size:.82rem;font-weight:800;color:var(--upf-text);">
                    <span>{{ $s['name'] }}</span><span>{{ $s['level'] }}%</span>
                </div>
                <div style="height:6px;background:rgba(100,116,139,.18);border-radius:999px;">
                    <div style="width:{{ $s['level'] }}%;height:6px;border-radius:999px;background:linear-gradient(90deg,#1d4ed8,#0f766e);"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Informations administratives --}}
    <div class="pf-card span-8">
        <div class="pf-head"><i class="bi bi-building-fill text-primary"></i> Informations administratives</div>
        <div class="pf-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="meta-row"><span style="color:var(--upf-muted)">Nom complet</span><strong>{{ $user->name }}</strong></div>
                    <div class="meta-row"><span style="color:var(--upf-muted)">Email</span><strong>{{ $user->email }}</strong></div>
                    <div class="meta-row"><span style="color:var(--upf-muted)">Téléphone</span><strong>{{ $user->phone ?? '—' }}</strong></div>
                    <div class="meta-row"><span style="color:var(--upf-muted)">Grade</span><strong>{{ $professor->grade ?? 'Professeur' }}</strong></div>
                </div>
                <div class="col-md-6">
                    <div class="meta-row"><span style="color:var(--upf-muted)">Spécialité</span><strong>{{ $professor->speciality ?? '—' }}</strong></div>
                    <div class="meta-row"><span style="color:var(--upf-muted)">Modules</span><span class="chip chip-b">{{ $modulesCount }}</span></div>
                    <div class="meta-row"><span style="color:var(--upf-muted)">Heures enseignées</span><span class="chip chip-s">{{ $taughtHours }}h</span></div>
                    <div class="meta-row"><span style="color:var(--upf-muted)">Membre depuis</span><strong>{{ $user->created_at->format('d/m/Y') }}</strong></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="pf-card span-12 no-print">
        <div class="pf-head"><i class="bi bi-lightning-fill text-warning"></i> Actions rapides</div>
        <div class="pf-body">
            <div class="d-flex flex-wrap gap-2">
                <button onclick="window.print()" class="btn btn-upf btn-sm"><i class="bi bi-printer me-1"></i> Imprimer le CV académique</button>
                <a href="{{ route('professor.research.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-journal-richtext me-1"></i> Voir mes recherches</a>
                <a href="{{ route('professor.supervision.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-mortarboard me-1"></i> Encadrements PFE</a>
                <a href="{{ route('professor.requests.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark me-1"></i> Demandes admin</a>
            </div>
        </div>
    </div>

</div>
@endsection
