@extends('layouts.app')
@section('page-title', 'Rapports')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Rapports</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.rep-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:1rem; }
.rep-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; overflow:hidden; }
.rep-head { padding:1.2rem; border-bottom:1px solid var(--upf-border); }
.rep-icon { width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; color:#fff; margin-bottom:.7rem; }
.rep-title { font-weight:900; color:var(--upf-text); font-size:1rem; margin:0 0 .2rem; }
.rep-desc { font-size:.8rem; color:var(--upf-muted); margin:0; }
.rep-body { padding:1rem; }
.banner { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:10px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1rem; }
.banner h2 { font-size:1.3rem; font-weight:900; margin:0 0 .25rem; }
.banner p  { margin:0; color:rgba(255,255,255,.8); font-size:.88rem; }
[data-theme="dark"] .form-control, [data-theme="dark"] .form-select { background:#111827; color:var(--upf-text); border-color:var(--upf-border); }
</style>
@endpush

@section('content')

<div class="banner">
    <h2><i class="bi bi-file-earmark-bar-graph-fill me-2"></i>Rapports exportables</h2>
    <p>Générez et exportez vos rapports pédagogiques en PDF ou CSV.</p>
</div>

<div class="rep-grid">

    @php
    $reports = [
        ['type'=>'presence','color'=>'#1d4ed8','icon'=>'bi-person-check-fill','title'=>'Rapport de Présences','desc'=>'Synthèse des sessions, taux de présence par module et par groupe.'],
        ['type'=>'notes','color'=>'#047857','icon'=>'bi-graph-up-arrow','title'=>'Rapport de Notes','desc'=>'Notes CC1, CC2, Exam, Finale. Statistiques et statut de validation.'],
        ['type'=>'module','color'=>'#7c3aed','icon'=>'bi-book-fill','title'=>'Rapport de Module','desc'=>'Détail complet d\'un module : étudiants, notes, présences, progression.'],
        ['type'=>'activity','color'=>'#b7791f','icon'=>'bi-journal-text','title'=>'Rapport d\'Activité','desc'=>'Historique des séances enseignées depuis le cahier de textes.'],
    ];
    @endphp

    @foreach($reports as $r)
    <div class="rep-card">
        <div class="rep-head">
            <div class="rep-icon" style="background:{{ $r['color'] }};"><i class="bi {{ $r['icon'] }}"></i></div>
            <h5 class="rep-title">{{ $r['title'] }}</h5>
            <p class="rep-desc">{{ $r['desc'] }}</p>
        </div>
        <div class="rep-body">
            <form method="POST" action="{{ route('professor.reports.generate') }}">
                @csrf
                <input type="hidden" name="type" value="{{ $r['type'] }}">
                @if($r['type'] === 'module' || $r['type'] === 'notes')
                <div class="mb-3">
                    <label class="form-label fw-bold" style="font-size:.82rem;">Module (optionnel)</label>
                    <select name="module_id" class="form-select form-select-sm">
                        <option value="">Tous les modules</option>
                        @foreach($modules as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="mb-3">
                    <label class="form-label fw-bold" style="font-size:.82rem;">Format d'export</label>
                    <div class="d-flex gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="format" value="pdf" id="pdf_{{ $r['type'] }}" checked>
                            <label class="form-check-label fw-bold" for="pdf_{{ $r['type'] }}" style="font-size:.82rem;"><i class="bi bi-file-pdf-fill text-danger me-1"></i>PDF</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="format" value="csv" id="csv_{{ $r['type'] }}">
                            <label class="form-check-label fw-bold" for="csv_{{ $r['type'] }}" style="font-size:.82rem;"><i class="bi bi-filetype-csv text-success me-1"></i>CSV / Excel</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-sm w-100" style="background:{{ $r['color'] }};color:#fff;font-weight:800;">
                    <i class="bi bi-download me-1"></i> Générer et télécharger
                </button>
            </form>
        </div>
    </div>
    @endforeach

</div>
@endsection
