@extends('layouts.app')
@section('page-title', 'Centre de workflow')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Workflow</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('header-actions')
<a href="{{ route('professor.workflow.create') }}" class="btn btn-upf btn-sm"><i class="bi bi-plus-circle me-1"></i> Nouveau document</a>
@endsection

@push('styles')
<style>
.wf-grid { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:1rem; }
.span-12 { grid-column:span 12; }
.kpi-row { display:grid; grid-template-columns:repeat(5,1fr); gap:.85rem; margin-bottom:1rem; }
.kpi-box { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:1rem; text-align:center; }
.kpi-val { font-size:1.6rem; font-weight:950; color:var(--upf-text); line-height:1; }
.kpi-lbl { font-size:.75rem; color:var(--upf-muted); font-weight:800; margin-top:.3rem; }
.wf-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.wf-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); }
.wf-body { padding:0; }
.wf-row { display:grid; grid-template-columns:auto 1fr auto auto; gap:1rem; align-items:center; padding:.9rem 1.1rem; border-bottom:1px solid var(--upf-border); transition:background .15s; }
.wf-row:last-child { border-bottom:0; }
.wf-row:hover { background:rgba(37,99,235,.04); }
.wf-type-icon { width:38px; height:38px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }
.wf-title { font-weight:800; color:var(--upf-text); font-size:.9rem; }
.wf-meta { font-size:.76rem; color:var(--upf-muted); margin-top:.15rem; }
.wf-ref { font-family:monospace; font-size:.75rem; color:var(--upf-muted); }
.prog-wrap { height:5px; background:rgba(100,116,139,.2); border-radius:999px; width:80px; }
.prog-fill { height:5px; border-radius:999px; background:linear-gradient(90deg,#1d4ed8,#0f766e); }
.chip { display:inline-flex; align-items:center; padding:.28rem .6rem; border-radius:999px; font-size:.72rem; font-weight:900; white-space:nowrap; }
.banner { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:8px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
.banner h2 { font-size:1.3rem; font-weight:900; margin:0 0 .25rem; }
.banner p { margin:0; color:rgba(255,255,255,.8); font-size:.9rem; }
.type-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:.7rem; margin-bottom:1.2rem; }
.type-btn { display:flex; align-items:center; gap:.65rem; padding:.75rem .9rem; background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; color:var(--upf-text); text-decoration:none; font-weight:800; font-size:.85rem; transition:all .2s; }
.type-btn:hover { border-color:#1d4ed8; background:rgba(37,99,235,.06); color:#1d4ed8; transform:translateY(-1px); }
.type-btn i { font-size:1.15rem; }
@media(max-width:900px){ .kpi-row{grid-template-columns:repeat(3,1fr);} .wf-row{grid-template-columns:1fr auto;} }
@media(max-width:600px){ .kpi-row{grid-template-columns:1fr 1fr;} }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="banner">
    <div>
        <h2><i class="bi bi-diagram-2-fill me-2"></i>Centre de workflow &amp; validation électronique</h2>
        <p>Tous vos documents suivent un circuit numérique avec signature électronique, historique et archivage légal.</p>
    </div>
    <a href="{{ route('professor.workflow.create') }}" class="btn btn-light btn-sm fw-bold">
        <i class="bi bi-plus-circle me-1"></i> Nouveau document
    </a>
</div>

{{-- KPIs --}}
<div class="kpi-row">
    <div class="kpi-box"><div class="kpi-val">{{ $stats['total'] }}</div><div class="kpi-lbl">Total</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#b7791f;">{{ $stats['pending'] }}</div><div class="kpi-lbl">En attente</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#047857;">{{ $stats['approved'] }}</div><div class="kpi-lbl">Approuvés</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#b91c1c;">{{ $stats['rejected'] }}</div><div class="kpi-lbl">Rejetés</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#374151;">{{ $stats['archived'] }}</div><div class="kpi-lbl">Archivés</div></div>
</div>

{{-- Créer un nouveau document --}}
<div class="wf-card mb-3">
    <div class="wf-head"><i class="bi bi-plus-circle-fill text-primary"></i> Créer un nouveau document</div>
    <div style="padding:1rem;">
        <div class="type-grid">
            @foreach(\App\Models\WorkflowDocument::TYPES as $key => $info)
            <a href="{{ route('professor.workflow.create', ['type' => $key]) }}" class="type-btn">
                <i class="bi {{ $info['icon'] }} text-{{ $info['color'] }}"></i>
                <span>{{ $info['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Liste des documents --}}
<div class="wf-card">
    <div class="wf-head">
        <i class="bi bi-clock-history text-primary"></i> Mes documents
        <span class="ms-auto" style="font-size:.78rem;color:var(--upf-muted);font-weight:700;">{{ $documents->total() }} document(s)</span>
    </div>
    <div class="wf-body">
        @forelse($documents as $doc)
        @php
            $typeInfo   = $doc->type_info;
            $statusInfo = $doc->status_info;
            $bgMap = ['primary'=>'rgba(37,99,235,.12)','info'=>'rgba(6,182,212,.12)','success'=>'rgba(16,185,129,.12)','warning'=>'rgba(245,158,11,.15)','secondary'=>'rgba(100,116,139,.12)','danger'=>'rgba(239,68,68,.12)','dark'=>'rgba(55,65,81,.12)'];
            $clrMap = ['primary'=>'#1d4ed8','info'=>'#0891b2','success'=>'#047857','warning'=>'#92400e','secondary'=>'#374151','danger'=>'#b91c1c','dark'=>'#374151'];
            $bg  = $bgMap[$typeInfo['color']] ?? 'rgba(37,99,235,.12)';
            $clr = $clrMap[$typeInfo['color']] ?? '#1d4ed8';
            $badgeMap = ['secondary'=>'bg-secondary','warning'=>'bg-warning text-dark','info'=>'bg-info text-dark','success'=>'bg-success','danger'=>'bg-danger','dark'=>'bg-dark'];
            $badge = $badgeMap[$statusInfo['badge']] ?? 'bg-secondary';
        @endphp
        <div class="wf-row">
            <div class="wf-type-icon" style="background:{{ $bg }};color:{{ $clr }};"><i class="bi {{ $typeInfo['icon'] }}"></i></div>
            <div>
                <div class="wf-title">{{ $doc->title }}</div>
                <div class="wf-meta">
                    <span class="wf-ref">{{ $doc->reference }}</span> ·
                    {{ $doc->submitted_at?->format('d/m/Y H:i') ?? $doc->created_at->format('d/m/Y') }}
                </div>
                <div class="d-flex align-items-center gap-2 mt-1">
                    <div class="prog-wrap"><div class="prog-fill" style="width:{{ $doc->progress_percent }}%;"></div></div>
                    <span style="font-size:.72rem;color:var(--upf-muted);">{{ $doc->current_step }}/{{ $doc->total_steps }} étapes</span>
                </div>
            </div>
            <span class="chip badge {{ $badge }}">{{ $statusInfo['label'] }}</span>
            <div class="d-flex gap-1">
                <a href="{{ route('professor.workflow.show', $doc) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                @if($doc->pdf_path)
                <a href="{{ route('professor.workflow.download', $doc) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i></a>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-diagram-2 fs-2 d-block mb-2"></i>
            Aucun document soumis pour le moment.<br>
            <a href="{{ route('professor.workflow.create') }}" class="btn btn-upf btn-sm mt-3"><i class="bi bi-plus-circle me-1"></i> Créer votre premier document</a>
        </div>
        @endforelse
    </div>
</div>

<div class="mt-3">{{ $documents->links() }}</div>
@endsection
