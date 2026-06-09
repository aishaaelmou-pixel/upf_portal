@extends('layouts.app')
@section('page-title', 'Traitement — ' . $doc->reference)
@section('breadcrumb')<a href="{{ route('admin.dashboard') }}">Dashboard</a> <span class="sep">/</span> <a href="{{ route('admin.workflow.index') }}">Workflow</a> <span class="sep">/</span> <span class="current">{{ $doc->reference }}</span>@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection

@push('styles')
<style>
.show-grid { display:grid; grid-template-columns:minmax(0,1fr) 340px; gap:1.2rem; align-items:start; }
.wf-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.wf-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); }
.wf-body { padding:1.1rem; }
.meta-row { display:flex; align-items:center; justify-content:space-between; padding:.55rem 0; border-bottom:1px solid var(--upf-border); font-size:.86rem; }
.meta-row:last-child { border-bottom:0; }
.timeline { position:relative; padding-left:2rem; }
.tl-item { position:relative; padding-bottom:1.2rem; }
.tl-item:last-child { padding-bottom:0; }
.tl-dot { position:absolute; left:-2rem; top:.1rem; width:20px; height:20px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.65rem; color:#fff; flex-shrink:0; }
.tl-line { position:absolute; left:-1.55rem; top:1.3rem; bottom:0; width:2px; background:var(--upf-border); }
.tl-item:last-child .tl-line { display:none; }
.tl-title { font-weight:800; color:var(--upf-text); font-size:.88rem; }
.tl-meta { font-size:.76rem; color:var(--upf-muted); margin-top:.1rem; }
.tl-comment { font-size:.82rem; color:var(--upf-text); margin-top:.3rem; padding:.4rem .65rem; background:rgba(100,116,139,.07); border-radius:6px; }
.sig-box { font-family:monospace; font-size:.7rem; color:var(--upf-muted); word-break:break-all; background:rgba(16,185,129,.07); padding:.4rem .6rem; border-radius:6px; margin-top:.3rem; border:1px solid rgba(16,185,129,.2); }
.prog-wrap { height:8px; background:rgba(100,116,139,.2); border-radius:999px; }
.prog-fill { height:8px; border-radius:999px; background:linear-gradient(90deg,#1d4ed8,#0f766e); }
.action-section { background:rgba(16,185,129,.05); border:1px solid rgba(16,185,129,.2); border-radius:8px; padding:1.2rem; }
.action-section.reject-section { background:rgba(239,68,68,.05); border-color:rgba(239,68,68,.2); }
.chip { display:inline-flex; align-items:center; padding:.3rem .65rem; border-radius:999px; font-size:.75rem; font-weight:900; white-space:nowrap; }
@media(max-width:900px){ .show-grid{grid-template-columns:1fr;} }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-3"><i class="bi bi-x-circle me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

@php
$typeInfo   = $doc->type_info;
$statusInfo = $doc->status_info;
$badgeMap = ['secondary'=>'bg-secondary','warning'=>'bg-warning text-dark','info'=>'bg-info text-dark','success'=>'bg-success','danger'=>'bg-danger','dark'=>'bg-dark'];
$badge = $badgeMap[$statusInfo['badge']] ?? 'bg-secondary';
$dotBg = ['submit'=>'#0891b2','approve'=>'#047857','reject'=>'#b91c1c','request_revision'=>'#b7791f','sign'=>'#1d4ed8','archive'=>'#374151'];
@endphp

<div class="show-grid">

    {{-- Colonne principale --}}
    <div>
        {{-- Entête document --}}
        <div class="wf-card mb-3">
            <div class="wf-head">
                <i class="bi {{ $typeInfo['icon'] }} text-{{ $typeInfo['color'] }}"></i>
                {{ $doc->title }}
                <span class="badge {{ $badge }} ms-auto">{{ $statusInfo['label'] }}</span>
            </div>
            <div class="wf-body">
                <div class="meta-row"><span style="color:var(--upf-muted)">Référence</span><strong style="font-family:monospace;">{{ $doc->reference }}</strong></div>
                <div class="meta-row"><span style="color:var(--upf-muted)">Type</span><strong>{{ $typeInfo['label'] }}</strong></div>
                <div class="meta-row"><span style="color:var(--upf-muted)">Soumis par</span><strong>{{ $doc->creator->name }} ({{ $doc->creator->email }})</strong></div>
                <div class="meta-row"><span style="color:var(--upf-muted)">Date de soumission</span><strong>{{ $doc->submitted_at?->format('d/m/Y H:i') ?? $doc->created_at->format('d/m/Y') }}</strong></div>
                @if($doc->closed_at)<div class="meta-row"><span style="color:var(--upf-muted)">Date de clôture</span><strong>{{ $doc->closed_at->format('d/m/Y H:i') }}</strong></div>@endif
                @if($doc->description)
                <div class="meta-row" style="flex-direction:column;align-items:flex-start;gap:.3rem;">
                    <span style="color:var(--upf-muted)">Description</span>
                    <span style="font-size:.85rem;">{{ $doc->description }}</span>
                </div>
                @endif
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size:.8rem;font-weight:800;color:var(--upf-text);">
                        <span>Progression</span><span>{{ $doc->current_step }}/{{ $doc->total_steps }} étapes</span>
                    </div>
                    <div class="prog-wrap"><div class="prog-fill" style="width:{{ $doc->progress_percent }}%;"></div></div>
                </div>

                @if($doc->payload && count($doc->payload))
                <div class="mt-3 p-3" style="background:rgba(37,99,235,.05);border:1px solid rgba(37,99,235,.12);border-radius:8px;">
                    <div style="font-weight:900;font-size:.85rem;color:var(--upf-text);margin-bottom:.5rem;"><i class="bi bi-info-circle me-1 text-primary"></i>Informations du document</div>
                    @foreach($doc->payload as $k => $v)
                    @if($v)
                    <div style="display:flex;justify-content:space-between;padding:.3rem 0;border-bottom:1px solid rgba(37,99,235,.1);font-size:.82rem;">
                        <span style="color:var(--upf-muted);">{{ ucwords(str_replace('_', ' ', $k)) }}</span>
                        <strong>{{ $v }}</strong>
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Zone d'action admin (seulement si pending) --}}
        @if(in_array($doc->status, ['pending', 'in_review']))
        <div class="row g-3 mb-3">
            {{-- Approuver --}}
            <div class="col-md-6">
                <div class="action-section">
                    <h6 class="fw-bold mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i>Approuver et signer</h6>
                    <form method="POST" action="{{ route('admin.workflow.approve', $doc) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;">Commentaire (optionnel)</label>
                            <textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="Observations, conditions..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;">Signature électronique</label>
                            <div style="border:1px solid var(--upf-border);border-radius:8px;overflow:hidden;background:#fff;">
                                <canvas id="sigCanvas" width="100%" height="100" style="width:100%;display:block;touch-action:none;cursor:crosshair;"></canvas>
                            </div>
                            <input type="hidden" name="signature_data" id="sigData">
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted">Dessinez votre signature ci-dessus</small>
                                <button type="button" onclick="clearSig()" class="btn btn-sm btn-link p-0 text-danger" style="font-size:.78rem;">Effacer</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100" onclick="captureSig()">
                            <i class="bi bi-pen-fill me-1"></i> Approuver &amp; Signer électroniquement
                        </button>
                    </form>
                </div>
            </div>
            {{-- Rejeter --}}
            <div class="col-md-6">
                <div class="action-section reject-section">
                    <h6 class="fw-bold mb-3"><i class="bi bi-x-circle-fill text-danger me-2"></i>Rejeter le document</h6>
                    <form method="POST" action="{{ route('admin.workflow.reject', $doc) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:.85rem;">Motif de rejet <span class="text-danger">*</span></label>
                            <textarea name="comment" class="form-control form-control-sm" rows="5" required placeholder="Expliquez clairement le motif du rejet..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm w-100"
                            onclick="return confirm('Confirmer le rejet de ce document ?')">
                            <i class="bi bi-x-circle me-1"></i> Rejeter
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- Archivage (si approuvé) --}}
        @if($doc->status === 'approved')
        <div class="wf-card mb-3" style="border-color:rgba(55,65,81,.3);">
            <div class="wf-head"><i class="bi bi-archive-fill text-dark"></i> Archivage légal</div>
            <div style="padding:1rem;">
                <p style="font-size:.85rem;color:var(--upf-muted);margin-bottom:.8rem;">Ce document est approuvé. Vous pouvez l'archiver définitivement pour conservation légale.</p>
                <form method="POST" action="{{ route('admin.workflow.archive', $doc) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-dark btn-sm"
                        onclick="return confirm('Archiver définitivement ce document ?')">
                        <i class="bi bi-archive-fill me-1"></i> Archiver légalement
                    </button>
                </form>
                @if($doc->pdf_path)
                <a href="{{ route('admin.workflow.download', $doc) }}" class="btn btn-outline-success btn-sm ms-2">
                    <i class="bi bi-download me-1"></i> Télécharger PDF
                </a>
                @endif
            </div>
        </div>
        @endif

        {{-- Historique --}}
        <div class="wf-card">
            <div class="wf-head"><i class="bi bi-clock-history text-primary"></i> Historique complet des validations</div>
            <div class="wf-body">
                <div class="timeline">
                    @foreach($doc->steps as $step)
                    @php $bg = $dotBg[$step->action] ?? '#374151'; $actionInfo = $step->action_info; @endphp
                    <div class="tl-item">
                        <div class="tl-dot" style="background:{{ $bg }};"><i class="bi {{ $actionInfo['icon'] }}" style="font-size:.7rem;"></i></div>
                        <div class="tl-line"></div>
                        <div class="tl-title">{{ $actionInfo['label'] }} par {{ $step->actor->name }}</div>
                        <div class="tl-meta">Étape {{ $step->step_order }} · {{ ucfirst($step->role) }} · {{ \Carbon\Carbon::parse($step->acted_at)->format('d/m/Y H:i') }}</div>
                        @if($step->comment)<div class="tl-comment">{{ $step->comment }}</div>@endif
                        @if($step->signature_data)
                        <div class="sig-box"><i class="bi bi-pen-fill me-1 text-success"></i>Signature électronique : {{ substr($step->signature_data, 0, 64) }}...</div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Panneau latéral --}}
    <div>
        <div class="wf-card mb-3">
            <div class="wf-head"><i class="bi bi-arrow-right-square-fill text-primary"></i> Circuit</div>
            <div style="padding:1rem;">
                @foreach($doc->circuit as $step)
                @php $done = $doc->steps->where('step_order', $step['order'])->isNotEmpty(); @endphp
                <div style="display:flex;align-items:flex-start;gap:.75rem;padding:.6rem 0;border-bottom:{{ !$loop->last ? '1px solid var(--upf-border)' : '0' }};">
                    <div style="width:24px;height:24px;border-radius:50%;background:{{ $done ? 'rgba(16,185,129,.2)' : 'rgba(100,116,139,.15)' }};color:{{ $done ? '#047857' : 'var(--upf-muted)' }};display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:900;flex-shrink:0;">
                        @if($done)<i class="bi bi-check-lg" style="font-size:.75rem;"></i>@else{{ $step['order'] }}@endif
                    </div>
                    <div><div style="font-size:.82rem;font-weight:800;color:var(--upf-text);">{{ $step['label'] }}</div><div style="font-size:.73rem;color:var(--upf-muted);">{{ ucfirst($step['role']) }}</div></div>
                </div>
                @endforeach
            </div>
        </div>

        @if($doc->verification_hash)
        <div class="wf-card mb-3">
            <div class="wf-head"><i class="bi bi-shield-check-fill text-success"></i> Empreinte SHA-256</div>
            <div style="padding:1rem;">
                <div style="font-size:.7rem;font-family:monospace;word-break:break-all;background:rgba(16,185,129,.07);padding:.5rem;border-radius:6px;border:1px solid rgba(16,185,129,.2);color:var(--upf-text);">{{ $doc->verification_hash }}</div>
                <a href="{{ route('workflow.verify', $doc->verification_hash) }}" target="_blank" class="btn btn-outline-info btn-sm w-100 mt-2">
                    <i class="bi bi-qr-code me-1"></i> Page de vérification publique
                </a>
            </div>
        </div>
        @endif

        <div class="wf-card">
            <div class="wf-head"><i class="bi bi-lightning-fill text-warning"></i> Actions rapides</div>
            <div style="padding:1rem;">
                <a href="{{ route('admin.workflow.index') }}" class="btn btn-outline-secondary btn-sm w-100 mb-2"><i class="bi bi-arrow-left me-1"></i> Retour à la liste</a>
                @if($doc->pdf_path)
                <a href="{{ route('admin.workflow.download', $doc) }}" class="btn btn-success btn-sm w-100"><i class="bi bi-download me-1"></i> Télécharger PDF signé</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const canvas = document.getElementById('sigCanvas');
if (canvas) {
    const ctx = canvas.getContext('2d');
    canvas.width = canvas.offsetWidth;
    canvas.height = 100;
    ctx.strokeStyle = '#1d4ed8';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    let drawing = false;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        if (e.touches) return { x: e.touches[0].clientX - rect.left, y: e.touches[0].clientY - rect.top };
        return { x: e.clientX - rect.left, y: e.clientY - rect.top };
    }

    canvas.addEventListener('mousedown', e => { drawing = true; ctx.beginPath(); const p = getPos(e); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('mousemove', e => { if (!drawing) return; const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); });
    canvas.addEventListener('mouseup', () => drawing = false);
    canvas.addEventListener('touchstart', e => { e.preventDefault(); drawing = true; ctx.beginPath(); const p = getPos(e); ctx.moveTo(p.x, p.y); }, { passive: false });
    canvas.addEventListener('touchmove', e => { e.preventDefault(); if (!drawing) return; const p = getPos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); }, { passive: false });
    canvas.addEventListener('touchend', () => drawing = false);

    window.clearSig = () => ctx.clearRect(0, 0, canvas.width, canvas.height);
    window.captureSig = () => {
        const sigInput = document.getElementById('sigData');
        if (sigInput) sigInput.value = canvas.toDataURL('image/png');
    };
}
</script>
@endpush
