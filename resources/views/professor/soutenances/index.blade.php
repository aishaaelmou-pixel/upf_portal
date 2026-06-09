@extends('layouts.app')
@section('page-title', 'Soutenances')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Soutenances</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('header-actions')
<button class="btn btn-upf btn-sm" data-bs-toggle="modal" data-bs-target="#modalSoutenance"><i class="bi bi-plus-circle me-1"></i> Planifier une soutenance</button>
@endsection

@push('styles')
<style>
.sout-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(340px,1fr)); gap:1rem; }
.sout-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; overflow:hidden; }
.sout-head { padding:1rem; border-bottom:1px solid var(--upf-border); display:flex; justify-content:space-between; align-items:flex-start; gap:.7rem; }
.sout-title { font-weight:900; color:var(--upf-text); font-size:.92rem; }
.sout-meta { font-size:.77rem; color:var(--upf-muted); margin-top:.2rem; }
.sout-body { padding:1rem; }
.meta-row { display:flex; justify-content:space-between; padding:.45rem 0; border-bottom:1px solid var(--upf-border); font-size:.83rem; }
.meta-row:last-child { border-bottom:0; }
.chip { display:inline-flex; align-items:center; padding:.28rem .6rem; border-radius:999px; font-size:.74rem; font-weight:900; }
.banner { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:10px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1rem; }
.banner h2 { font-size:1.3rem; font-weight:900; margin:0 0 .25rem; }
.banner p  { margin:0; color:rgba(255,255,255,.8); font-size:.88rem; }
.kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:.75rem; margin-bottom:1rem; }
.kpi-box { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:.85rem; text-align:center; }
.kpi-val { font-size:1.5rem; font-weight:950; color:var(--upf-text); }
.kpi-lbl { font-size:.74rem; color:var(--upf-muted); font-weight:800; margin-top:.2rem; }
[data-theme="dark"] .modal-content { background:var(--upf-surface); color:var(--upf-text); }
[data-theme="dark"] .modal-header, [data-theme="dark"] .modal-footer { border-color:var(--upf-border); }
[data-theme="dark"] .form-control, [data-theme="dark"] .form-select { background:#111827; color:var(--upf-text); border-color:var(--upf-border); }
[data-theme="dark"] .btn-close { filter:invert(1); }
@media(max-width:600px){ .kpi-row{grid-template-columns:1fr 1fr;} }
@media print{
    .sidebar,.top-header,.breadcrumb-bar,.no-print{display:none!important;}
    .main-wrapper{margin:0!important;}
}
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="banner">
    <h2><i class="bi bi-award-fill me-2"></i>Gestion des soutenances</h2>
    <p>Planifiez, organisez et archivez les soutenances de PFE et mémoires.</p>
</div>

<div class="kpi-row">
    <div class="kpi-box"><div class="kpi-val">{{ count($soutenances) }}</div><div class="kpi-lbl">Soutenances planifiées</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ count(array_filter($soutenances, fn($s) => ($s['status']??'') === 'planifiée')) }}</div><div class="kpi-lbl">À venir</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ $pfeStudents->count() }}</div><div class="kpi-lbl">Étudiants PFE</div></div>
    <div class="kpi-box"><div class="kpi-val">{{ now()->format('d/m') }}</div><div class="kpi-lbl">Aujourd'hui</div></div>
</div>

@if(count($soutenances))
<div class="sout-grid mb-3">
    @foreach($soutenances as $s)
    <div class="sout-card">
        <div class="sout-head">
            <div>
                <div class="sout-title">{{ $s['pfe_title'] }}</div>
                <div class="sout-meta">{{ $s['student_name'] }} · Réf : <span style="font-family:monospace;">{{ $s['reference'] }}</span></div>
            </div>
            <span class="chip bg-success text-white">{{ ucfirst($s['status']) }}</span>
        </div>
        <div class="sout-body">
            <div class="meta-row"><span style="color:var(--upf-muted);">Date</span><strong>{{ $s['defense_date'] }}</strong></div>
            <div class="meta-row"><span style="color:var(--upf-muted);">Heure</span><strong>{{ $s['defense_time'] }}</strong></div>
            <div class="meta-row"><span style="color:var(--upf-muted);">Salle</span><strong>{{ $s['room'] }}</strong></div>
            <div class="meta-row"><span style="color:var(--upf-muted);">Durée</span><strong>{{ $s['duration_min'] }} min</strong></div>
            <div class="meta-row"><span style="color:var(--upf-muted);">Jury</span><span style="font-size:.8rem;">{{ $s['jury'] }}</span></div>
        </div>
        <div style="padding:.75rem 1rem;border-top:1px solid var(--upf-border);display:flex;gap:.5rem;" class="no-print">
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Imprimer convocation</button>
        </div>
    </div>
    @endforeach
</div>
@else
<div style="background:var(--upf-surface);border:2px dashed var(--upf-border);border-radius:10px;padding:2.5rem;text-align:center;color:var(--upf-muted);margin-bottom:1rem;">
    <i class="bi bi-award fs-2 d-block mb-2"></i>
    Aucune soutenance planifiée.<br>
    <button class="btn btn-upf btn-sm mt-3 no-print" data-bs-toggle="modal" data-bs-target="#modalSoutenance"><i class="bi bi-plus-circle me-1"></i>Planifier la première</button>
</div>
@endif

{{-- Étudiants PFE --}}
<div style="background:var(--upf-surface);border:1px solid var(--upf-border);border-radius:10px;overflow:hidden;">
    <div style="padding:.9rem 1rem;border-bottom:1px solid var(--upf-border);font-weight:900;color:var(--upf-text);display:flex;align-items:center;gap:.6rem;">
        <i class="bi bi-people-fill text-primary"></i> Étudiants PFE disponibles
        <span style="font-size:.78rem;color:var(--upf-muted);font-weight:700;margin-left:auto;">{{ $pfeStudents->count() }} étudiant(s)</span>
    </div>
    @forelse($pfeStudents as $s)
    <div style="display:flex;align-items:center;justify-content:space-between;padding:.75rem 1rem;border-bottom:1px solid var(--upf-border);gap:1rem;">
        <div>
            <div style="font-weight:800;font-size:.88rem;color:var(--upf-text);">{{ $s->user->name }}</div>
            <div style="font-size:.76rem;color:var(--upf-muted);">{{ $s->group->name ?? '—' }} · CNE: {{ $s->cne }}</div>
        </div>
        <button class="btn btn-outline-primary btn-sm no-print" onclick="prefillStudent('{{ $s->user->name }}')" data-bs-toggle="modal" data-bs-target="#modalSoutenance">
            <i class="bi bi-calendar-plus me-1"></i>Planifier
        </button>
    </div>
    @empty
    <div style="padding:1.5rem;text-align:center;color:var(--upf-muted);">Aucun étudiant PFE (niveau 3+) détecté.</div>
    @endforelse
</div>

{{-- MODAL --}}
<div class="modal fade" id="modalSoutenance" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('professor.soutenances.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-award-fill text-primary me-2"></i>Planifier une soutenance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Étudiant(s) <span class="text-danger">*</span></label>
                            <input type="text" name="student_name" id="soutStudentName" class="form-control" required placeholder="Nom et prénom de l'étudiant">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Module</label>
                            <select name="module_id" class="form-select">
                                <option value="">— Module concerné —</option>
                                @foreach($modules as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Titre du PFE / Mémoire <span class="text-danger">*</span></label>
                            <input type="text" name="pfe_title" class="form-control" required placeholder="Titre complet du projet">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="defense_date" class="form-control" required value="{{ date('Y-m-d', strtotime('+7 days')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Heure <span class="text-danger">*</span></label>
                            <input type="time" name="defense_time" class="form-control" required value="10:00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Durée (min) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_min" class="form-control" required min="15" max="180" value="45">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Salle <span class="text-danger">*</span></label>
                            <input type="text" name="room" class="form-control" required placeholder="Ex: Amphi A, Salle B101">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Membres du jury <span class="text-danger">*</span></label>
                            <input type="text" name="jury" class="form-control" required placeholder="Pr. X (Président), Dr. Y (Examinateur)">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-upf"><i class="bi bi-check-circle me-1"></i> Planifier la soutenance</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function prefillStudent(name) {
    const input = document.getElementById('soutStudentName');
    if (input) input.value = name;
}
</script>
@endpush
@endsection
