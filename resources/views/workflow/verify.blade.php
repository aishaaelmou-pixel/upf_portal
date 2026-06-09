<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification document — UPF Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background:#f8fafc; font-family:'Segoe UI',system-ui,sans-serif; }
        .verify-box { max-width:680px; margin:3rem auto; background:#fff; border-radius:12px; box-shadow:0 8px 32px rgba(15,23,42,.12); overflow:hidden; }
        .verify-header { background:linear-gradient(135deg,#0d2044,#1a597e); color:#fff; padding:2rem; text-align:center; }
        .verify-header h1 { font-size:1.5rem; font-weight:900; margin:0 0 .3rem; }
        .verify-header p { margin:0; color:rgba(255,255,255,.8); }
        .verify-body { padding:2rem; }
        .status-valid { background:#ecfdf5; border:2px solid #059669; border-radius:10px; padding:1.2rem; text-align:center; margin-bottom:1.5rem; }
        .status-invalid { background:#fef2f2; border:2px solid #dc2626; border-radius:10px; padding:1.2rem; text-align:center; margin-bottom:1.5rem; }
        .info-row { display:flex; justify-content:space-between; padding:.55rem 0; border-bottom:1px solid #e2e8f0; font-size:.88rem; }
        .info-row:last-child { border-bottom:0; }
        .info-label { color:#64748b; font-weight:700; }
        .info-val { font-weight:800; color:#0f172a; }
        .hash-box { font-family:monospace; font-size:.72rem; word-break:break-all; background:#f1f5f9; padding:.6rem; border-radius:6px; border:1px solid #e2e8f0; color:#334155; }
        .tl-item { display:flex; gap:.75rem; padding:.6rem 0; border-bottom:1px solid #e2e8f0; }
        .tl-item:last-child { border-bottom:0; }
        .tl-dot { width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.65rem; color:#fff; flex-shrink:0; margin-top:.1rem; }
        .badge-map-approve { background:#059669; }
        .badge-map-submit  { background:#0891b2; }
        .badge-map-reject  { background:#dc2626; }
        .badge-map-archive { background:#374151; }
        .upf-logo { font-size:1.3rem; font-weight:900; letter-spacing:.03em; }
    </style>
</head>
<body>
<div class="verify-box">
    <div class="verify-header">
        <div class="upf-logo mb-2">🎓 UPF Portal</div>
        <h1><i class="bi bi-shield-check me-2"></i>Vérification d'authenticité</h1>
        <p>Université Privée de Fès — Circuit de validation électronique</p>
    </div>
    <div class="verify-body">

        @if($doc)
        @php
            $isApproved = $doc->status === 'approved' || $doc->status === 'archived';
            $statusInfo = $doc->status_info;
            $typeInfo   = $doc->type_info;
        @endphp

        @if($isApproved)
        <div class="status-valid">
            <i class="bi bi-patch-check-fill text-success fs-2 d-block mb-2"></i>
            <strong class="d-block" style="font-size:1.1rem;color:#047857;">Document authentique et valide</strong>
            <small class="text-muted">Ce document a été validé et signé électroniquement via le circuit UPF Portal.</small>
        </div>
        @else
        <div class="status-invalid">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-2 d-block mb-2"></i>
            <strong class="d-block" style="font-size:1.1rem;color:#b91c1c;">Document non encore approuvé</strong>
            <small class="text-muted">Statut actuel : <strong>{{ $statusInfo['label'] }}</strong></small>
        </div>
        @endif

        <h6 class="fw-bold mb-3">Informations du document</h6>
        <div class="mb-4">
            <div class="info-row"><span class="info-label">Référence</span><span class="info-val" style="font-family:monospace;">{{ $doc->reference }}</span></div>
            <div class="info-row"><span class="info-label">Type</span><span class="info-val">{{ $typeInfo['label'] }}</span></div>
            <div class="info-row"><span class="info-label">Titre</span><span class="info-val">{{ $doc->title }}</span></div>
            <div class="info-row"><span class="info-label">Émis par</span><span class="info-val">{{ $doc->creator->name }}</span></div>
            <div class="info-row"><span class="info-label">Date de soumission</span><span class="info-val">{{ $doc->submitted_at?->format('d/m/Y H:i') ?? $doc->created_at->format('d/m/Y') }}</span></div>
            @if($doc->closed_at)<div class="info-row"><span class="info-label">Date de validation</span><span class="info-val">{{ $doc->closed_at->format('d/m/Y H:i') }}</span></div>@endif
            <div class="info-row"><span class="info-label">Statut</span><span class="badge bg-{{ $isApproved ? 'success' : 'warning text-dark' }}">{{ $statusInfo['label'] }}</span></div>
        </div>

        <h6 class="fw-bold mb-3">Historique des validations</h6>
        <div class="mb-4">
            @foreach($doc->steps as $step)
            @php
                $actionInfo = $step->action_info;
                $dotClass = 'badge-map-' . $step->action;
            @endphp
            <div class="tl-item">
                <div class="tl-dot {{ $dotClass }}"><i class="bi {{ $actionInfo['icon'] }}" style="font-size:.65rem;"></i></div>
                <div>
                    <div style="font-weight:800;font-size:.87rem;color:#0f172a;">{{ $actionInfo['label'] }} — {{ $step->actor->name }}</div>
                    <div style="font-size:.75rem;color:#64748b;">{{ ucfirst($step->role) }} · {{ \Carbon\Carbon::parse($step->acted_at)->format('d/m/Y H:i') }}</div>
                    @if($step->comment)<div style="font-size:.82rem;color:#334155;margin-top:.25rem;padding:.3rem .5rem;background:#f1f5f9;border-radius:5px;">{{ $step->comment }}</div>@endif
                    @if($step->signature_data && $isApproved)
                    <div style="font-family:monospace;font-size:.68rem;color:#059669;margin-top:.25rem;word-break:break-all;"><i class="bi bi-pen-fill me-1"></i>Sig: {{ substr($step->signature_data, 0, 56) }}...</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <h6 class="fw-bold mb-2">Empreinte numérique (SHA-256)</h6>
        <div class="hash-box mb-4">{{ $doc->verification_hash }}</div>

        <div class="text-center text-muted" style="font-size:.78rem;border-top:1px solid #e2e8f0;padding-top:1rem;">
            <i class="bi bi-building me-1"></i>Université Privée de Fès — UPF Portal<br>
            Vérification effectuée le {{ now()->format('d/m/Y à H:i') }}
        </div>

        @else
        <div class="status-invalid">
            <i class="bi bi-x-circle-fill text-danger fs-2 d-block mb-2"></i>
            <strong class="d-block" style="font-size:1.1rem;color:#b91c1c;">Document introuvable</strong>
            <small class="text-muted">Le hash de vérification fourni ne correspond à aucun document dans notre système.</small>
        </div>
        @endif

    </div>
</div>
</body>
</html>
