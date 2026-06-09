@extends('layouts.app')
@section('page-title', 'Centre de workflow')
@section('breadcrumb')<a href="{{ route('admin.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Workflow</span>@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection

@push('styles')
<style>
.kpi-row { display:grid; grid-template-columns:repeat(5,1fr); gap:.85rem; margin-bottom:1rem; }
.kpi-box { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:1rem; text-align:center; }
.kpi-val { font-size:1.6rem; font-weight:950; color:var(--upf-text); line-height:1; }
.kpi-lbl { font-size:.75rem; color:var(--upf-muted); font-weight:800; margin-top:.3rem; }
.wf-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.wf-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); flex-wrap:wrap; }
.wf-row { display:grid; grid-template-columns:auto 1fr auto auto; gap:1rem; align-items:center; padding:.9rem 1.1rem; border-bottom:1px solid var(--upf-border); transition:background .15s; }
.wf-row:last-child { border-bottom:0; }
.wf-row:hover { background:rgba(37,99,235,.04); }
.wf-type-icon { width:38px; height:38px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:1.1rem; flex-shrink:0; }
.wf-title { font-weight:800; color:var(--upf-text); font-size:.9rem; }
.wf-meta { font-size:.76rem; color:var(--upf-muted); margin-top:.15rem; }
.chip { display:inline-flex; align-items:center; padding:.28rem .6rem; border-radius:999px; font-size:.72rem; font-weight:900; white-space:nowrap; }
.banner { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:8px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
.banner h2 { font-size:1.3rem; font-weight:900; margin:0 0 .2rem; }
.banner p { margin:0; color:rgba(255,255,255,.8); font-size:.88rem; }
.filter-bar { display:flex; gap:.5rem; flex-wrap:wrap; align-items:center; }
.filter-bar select { min-width:160px; }
.prog-wrap { height:5px; background:rgba(100,116,139,.2); border-radius:999px; width:70px; }
.prog-fill { height:5px; border-radius:999px; background:linear-gradient(90deg,#1d4ed8,#0f766e); }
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
        <p>Gérez et validez tous les documents soumis par les professeurs avec signature électronique.</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span style="font-size:.85rem;color:rgba(255,255,255,.8);">{{ $stats['pending'] }} en attente</span>
        @if($stats['pending'] > 0)
        <span style="width:10px;height:10px;border-radius:50%;background:#f59e0b;display:inline-block;animation:pulse 1.5s infinite;"></span>
        @endif
    </div>
</div>

{{-- KPIs --}}
<div class="kpi-row">
    <div class="kpi-box"><div class="kpi-val">{{ $stats['total'] }}</div><div class="kpi-lbl">Total</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#b7791f;">{{ $stats['pending'] }}</div><div class="kpi-lbl">En attente</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#047857;">{{ $stats['approved'] }}</div><div class="kpi-lbl">Approuvés</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#b91c1c;">{{ $stats['rejected'] }}</div><div class="kpi-lbl">Rejetés</div></div>
    <div class="kpi-box"><div class="kpi-val" style="color:#374151;">{{ $stats['archived'] }}</div><div class="kpi-lbl">Archivés</div></div>
</div>

{{-- Filtres --}}
<div class="wf-card mb-3">
    <div class="wf-head"><i class="bi bi-funnel-fill text-primary"></i> Filtres</div>
    <div style="padding:.9rem 1rem;">
        <form method="GET" action="{{ route('admin.workflow.index') }}" class="filter-bar">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Tous les statuts</option>
                @foreach(\App\Models\WorkflowDocument::STATUSES as $k => $s)
                <option value="{{ $k }}" {{ $status === $k ? 'selected' : '' }}>{{ $s['label'] }}</option>
                @endforeach
            </select>
            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Tous les types</option>
                @foreach(\App\Models\WorkflowDocument::TYPES as $k => $info)
                <option value="{{ $k }}" {{ $type === $k ? 'selected' : '' }}>{{ $info['label'] }}</option>
                @endforeach
            </select>
            @if($status !== 'all' || $type !== 'all')
            <a href="{{ route('admin.workflow.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>Réinitialiser
            </a>
            @endif
        </form>
    </div>
</div>

{{-- Liste --}}
<div class="wf-card">
    <div class="wf-head">
        <i class="bi bi-list-check text-primary"></i> Documents soumis
        <span class="ms-auto" style="font-size:.78rem;color:var(--upf-muted);font-weight:700;">{{ $documents->total() }} document(s)</span>
    </div>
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
                <span style="font-family:monospace;">{{ $doc->reference }}</span> ·
                <strong>{{ $doc->creator->name }}</strong> ·
                {{ $doc->submitted_at?->format('d/m/Y H:i') ?? $doc->created_at->format('d/m/Y') }}
            </div>
            <div class="d-flex align-items-center gap-2 mt-1">
                <div class="prog-wrap"><div class="prog-fill" style="width:{{ $doc->progress_percent }}%;"></div></div>
                <span style="font-size:.71rem;color:var(--upf-muted);">{{ $doc->current_step }}/{{ $doc->total_steps }}</span>
            </div>
        </div>
        <span class="badge {{ $badge }}">{{ $statusInfo['label'] }}</span>
        <div class="d-flex gap-1">
            <a href="{{ route('admin.workflow.show', $doc) }}" class="btn btn-sm btn-upf">
                <i class="bi bi-eye me-1"></i>Traiter
            </a>
        </div>
    </div>
    @empty
    <div class="text-center py-5 text-muted">
        <i class="bi bi-diagram-2 fs-2 d-block mb-2"></i>
        Aucun document dans ce filtre.
    </div>
    @endforelse
</div>

<div class="mt-3">{{ $documents->links() }}</div>

@push('scripts')
<style>
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }
</style>
@endpush
@endsection
