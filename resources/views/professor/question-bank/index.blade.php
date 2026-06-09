@extends('layouts.app')
@section('page-title', 'Banque de questions')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Banque de questions</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('header-actions')
<button class="btn btn-upf btn-sm" data-bs-toggle="modal" data-bs-target="#modalQuestion"><i class="bi bi-plus-circle me-1"></i> Ajouter une question</button>
@endsection

@push('styles')
<style>
.qb-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; padding:1rem; margin-bottom:.7rem; }
.qb-text { font-weight:800; color:var(--upf-text); font-size:.9rem; }
.qb-meta { font-size:.76rem; color:var(--upf-muted); margin-top:.25rem; }
.qb-answer { font-size:.82rem; color:var(--upf-text); margin-top:.4rem; padding:.4rem .65rem; background:rgba(16,185,129,.07); border-left:3px solid #10b981; border-radius:0 6px 6px 0; }
.chip { display:inline-flex; align-items:center; padding:.22rem .55rem; border-radius:999px; font-size:.7rem; font-weight:900; }
.banner { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:10px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; }
.banner h2 { font-size:1.3rem; font-weight:900; margin:0 0 .2rem; }
.banner p  { margin:0; color:rgba(255,255,255,.8); font-size:.88rem; }
.kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:.75rem; margin-bottom:1rem; }
.kpi-box { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:.85rem; text-align:center; }
.kpi-val { font-size:1.5rem; font-weight:950; color:var(--upf-text); }
.kpi-lbl { font-size:.74rem; color:var(--upf-muted); font-weight:800; margin-top:.2rem; }
.filter-bar { display:flex; gap:.5rem; flex-wrap:wrap; background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; padding:.8rem 1rem; margin-bottom:1rem; }
[data-theme="dark"] .modal-content { background:var(--upf-surface); color:var(--upf-text); }
[data-theme="dark"] .modal-header, [data-theme="dark"] .modal-footer { border-color:var(--upf-border); }
[data-theme="dark"] .form-control, [data-theme="dark"] .form-select { background:#111827; color:var(--upf-text); border-color:var(--upf-border); }
[data-theme="dark"] .btn-close { filter:invert(1); }
@media(max-width:600px){ .kpi-row{grid-template-columns:1fr 1fr;} }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="banner">
    <div>
        <h2><i class="bi bi-collection-fill me-2"></i>Banque de questions</h2>
        <p>Créez et réutilisez vos questions pour vos évaluations, QCM et examens.</p>
    </div>
    <button class="btn btn-light btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalQuestion"><i class="bi bi-plus-circle me-1"></i> Ajouter</button>
</div>

@php
$allQ = session('question_bank', []);
$typeColors = ['qcm'=>'bg-primary text-white','vrai_faux'=>'bg-info text-dark','ouverte'=>'bg-success text-white','calcul'=>'bg-warning text-dark'];
$diffColors = ['facile'=>'chip-s','intermediaire'=>'chip-w','difficile'=>'chip-d'];
$chipS = 'background:rgba(16,185,129,.1);color:#047857;border:1px solid rgba(16,185,129,.2);';
$chipW = 'background:rgba(245,158,11,.15);color:#92400e;border:1px solid rgba(245,158,11,.24);';
$chipD = 'background:rgba(239,68,68,.1);color:#b91c1c;border:1px solid rgba(239,68,68,.2);';
$diffStyle = ['facile'=>$chipS,'intermediaire'=>$chipW,'difficile'=>$chipD];
@endphp

<div class="kpi-row">
    <div class="kpi-box"><div class="kpi-val">{{ count($allQ) }}</div><div class="kpi-lbl">Total questions</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ count(array_filter($allQ, fn($q)=>$q['type']==='qcm')) }}</div><div class="kpi-lbl">QCM</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ count(array_filter($allQ, fn($q)=>$q['difficulty']==='difficile')) }}</div><div class="kpi-lbl">Difficiles</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ count(array_filter($allQ, fn($q)=>$q['type']==='ouverte')) }}</div><div class="kpi-lbl">Ouvertes</div></div>
</div>

{{-- Filtres --}}
<form method="GET" action="{{ route('professor.question-bank.index') }}" class="filter-bar">
    <select name="module" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="all">Tous les modules</option>
        @foreach($modules as $m)
        <option value="{{ $m->name }}" {{ $filterMod === $m->name ? 'selected' : '' }}>{{ $m->name }}</option>
        @endforeach
    </select>
    <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="all">Toutes catégories</option>
        @foreach(array_unique(array_column($allQ, 'category')) as $cat)
        <option value="{{ $cat }}" {{ $filterCat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
        @endforeach
    </select>
    @if($filterMod !== 'all' || $filterCat !== 'all')
    <a href="{{ route('professor.question-bank.index') }}" class="btn btn-sm btn-outline-secondary">Réinitialiser</a>
    @endif
</form>

@forelse($questions as $q)
<div class="qb-card">
    <div class="d-flex justify-content-between align-items-start gap-2">
        <div style="flex:1;">
            <div class="qb-text">{{ $q['question'] }}</div>
            <div class="qb-meta">
                <span class="chip {{ $typeColors[$q['type']] ?? 'bg-secondary text-white' }} me-1">{{ strtoupper(str_replace('_',' ',$q['type'])) }}</span>
                <span class="chip me-1" style="{{ $diffStyle[$q['difficulty']] ?? '' }}">{{ ucfirst($q['difficulty']) }}</span>
                <span class="chip bg-light border me-1" style="color:var(--upf-text);">{{ $q['module'] }}</span>
                <span class="chip bg-light border me-1" style="color:var(--upf-text);">{{ $q['category'] }}</span>
                <span class="chip bg-light border" style="color:var(--upf-text);">{{ $q['points'] }} pts</span>
            </div>
            @if(!empty($q['options']))<div class="qb-meta mt-1"><i class="bi bi-list-ul me-1"></i>Options: {{ $q['options'] }}</div>@endif
            @if(!empty($q['answer']))<div class="qb-answer"><i class="bi bi-check-circle-fill text-success me-1"></i>{{ $q['answer'] }}</div>@endif
        </div>
        <form method="POST" action="{{ route('professor.question-bank.destroy') }}">
            @csrf @method('DELETE')
            <input type="hidden" name="id" value="{{ $q['id'] }}">
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette question ?')"><i class="bi bi-trash"></i></button>
        </form>
    </div>
    <div class="qb-meta mt-1"><i class="bi bi-clock me-1"></i>{{ $q['created_at'] }} · {{ $q['author'] }}</div>
</div>
@empty
<div style="background:var(--upf-surface);border:2px dashed var(--upf-border);border-radius:10px;padding:2.5rem;text-align:center;color:var(--upf-muted);">
    <i class="bi bi-collection fs-2 d-block mb-2"></i>
    Aucune question dans la banque.<br>
    <button class="btn btn-upf btn-sm mt-3" data-bs-toggle="modal" data-bs-target="#modalQuestion"><i class="bi bi-plus-circle me-1"></i>Ajouter la première</button>
</div>
@endforelse

{{-- MODAL --}}
<div class="modal fade" id="modalQuestion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('professor.question-bank.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Nouvelle question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Question <span class="text-danger">*</span></label>
                            <textarea name="question" class="form-control" rows="3" required placeholder="Rédigez la question..."></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="qcm">QCM</option>
                                <option value="vrai_faux">Vrai / Faux</option>
                                <option value="ouverte">Question ouverte</option>
                                <option value="calcul">Calcul / Problème</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Difficulté <span class="text-danger">*</span></label>
                            <select name="difficulty" class="form-select" required>
                                <option value="facile">Facile</option>
                                <option value="intermediaire" selected>Intermédiaire</option>
                                <option value="difficile">Difficile</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Points <span class="text-danger">*</span></label>
                            <input type="number" name="points" class="form-control" required step="0.5" min="0.5" max="20" value="2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Module <span class="text-danger">*</span></label>
                            <select name="module" class="form-select" required>
                                @foreach($modules as $m)
                                <option value="{{ $m->name }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Catégorie / Chapitre <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control" required placeholder="Ex: Chapitre 2 — SQL, Récursivité...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Options (pour QCM) <span class="text-muted fw-normal">optionnel</span></label>
                            <input type="text" name="options" class="form-control" placeholder="A) ... B) ... C) ... D) ...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Réponse correcte <span class="text-muted fw-normal">optionnel</span></label>
                            <textarea name="answer" class="form-control" rows="2" placeholder="Réponse attendue ou corrigé..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-upf"><i class="bi bi-check-circle me-1"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
