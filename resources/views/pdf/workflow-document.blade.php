<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:DejaVu Sans, sans-serif; font-size:11px; color:#0f172a; background:#fff; }
    .page { padding:28px 32px; }
    .header { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:3px solid #1d4ed8; padding-bottom:14px; margin-bottom:18px; }
    .logo-block { font-size:18px; font-weight:bold; color:#1d4ed8; }
    .logo-block small { display:block; font-size:10px; font-weight:normal; color:#64748b; }
    .doc-ref { text-align:right; font-size:10px; color:#64748b; }
    .doc-ref strong { display:block; font-size:13px; color:#0f172a; font-family:monospace; }
    .title-block { text-align:center; margin:18px 0; padding:14px; background:#f0f7ff; border:1px solid #bfdbfe; border-radius:6px; }
    .title-block h1 { font-size:15px; color:#1e3a8a; font-weight:bold; }
    .title-block p { font-size:10px; color:#3b82f6; margin-top:4px; }
    .section { margin-bottom:14px; }
    .section-title { font-size:11px; font-weight:bold; color:#1e3a8a; border-bottom:1px solid #bfdbfe; padding-bottom:4px; margin-bottom:8px; text-transform:uppercase; letter-spacing:.04em; }
    .info-table { width:100%; border-collapse:collapse; }
    .info-table td { padding:5px 8px; border-bottom:1px solid #e2e8f0; font-size:10.5px; }
    .info-table td:first-child { color:#64748b; font-weight:bold; width:40%; }
    .info-table td:last-child { font-weight:600; }
    .payload-table { width:100%; border-collapse:collapse; margin-top:6px; }
    .payload-table th { background:#f0f7ff; padding:5px 8px; text-align:left; font-size:10px; color:#1e3a8a; border:1px solid #bfdbfe; }
    .payload-table td { padding:5px 8px; border:1px solid #e2e8f0; font-size:10px; }
    .timeline { margin-top:6px; }
    .tl-row { display:flex; margin-bottom:8px; gap:10px; }
    .tl-badge { min-width:18px; height:18px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:8px; color:#fff; font-weight:bold; flex-shrink:0; }
    .tl-approve { background:#059669; }
    .tl-submit  { background:#0891b2; }
    .tl-reject  { background:#dc2626; }
    .tl-archive { background:#374151; }
    .tl-content { flex:1; }
    .tl-title { font-weight:bold; font-size:10px; }
    .tl-meta { font-size:9px; color:#64748b; }
    .tl-sig { font-family:monospace; font-size:8px; color:#059669; word-break:break-all; margin-top:2px; }
    .prog-bar-wrap { width:100%; height:8px; background:#e2e8f0; border-radius:99px; }
    .prog-bar-fill { height:8px; border-radius:99px; background:#1d4ed8; }
    .status-badge { display:inline-block; padding:3px 10px; border-radius:99px; font-size:10px; font-weight:bold; }
    .status-approved { background:#dcfce7; color:#166534; }
    .status-pending  { background:#fef9c3; color:#854d0e; }
    .status-rejected { background:#fee2e2; color:#991b1b; }
    .footer { margin-top:24px; border-top:2px solid #e2e8f0; padding-top:12px; display:flex; justify-content:space-between; align-items:flex-start; font-size:9px; color:#64748b; }
    .sig-block { text-align:center; width:160px; }
    .sig-line { border-top:1px solid #0f172a; margin-top:32px; padding-top:4px; font-size:9px; }
    .hash-box { font-family:monospace; font-size:8px; word-break:break-all; background:#f8fafc; border:1px solid #e2e8f0; padding:5px 7px; border-radius:4px; color:#334155; margin-top:4px; }
    .watermark { position:fixed; top:50%; left:50%; transform:translate(-50%,-50%) rotate(-35deg); font-size:72px; font-weight:900; color:rgba(29,78,216,.04); white-space:nowrap; pointer-events:none; }
</style>
</head>
<body>
<div class="page">
    <div class="watermark">UPF OFFICIEL</div>

    {{-- En-tête --}}
    <div class="header">
        <div class="logo-block">
            🎓 UPF Portal
            <small>Université Privée de Fès</small>
            <small>Système de gestion universitaire</small>
        </div>
        <div class="doc-ref">
            Référence :
            <strong>{{ $doc->reference }}</strong>
            Émis le {{ $date }}<br>
            Statut : <span class="status-badge status-{{ $doc->status }}">{{ $doc->status_info['label'] }}</span>
        </div>
    </div>

    {{-- Titre --}}
    <div class="title-block">
        <h1>{{ $doc->type_info['label'] }}</h1>
        <p>{{ $doc->title }}</p>
    </div>

    {{-- Informations générales --}}
    <div class="section">
        <div class="section-title">Informations du document</div>
        <table class="info-table">
            <tr><td>Référence</td><td style="font-family:monospace;">{{ $doc->reference }}</td></tr>
            <tr><td>Type</td><td>{{ $doc->type_info['label'] }}</td></tr>
            <tr><td>Émis par</td><td>{{ $doc->creator->name }} — {{ $doc->creator->email }}</td></tr>
            <tr><td>Date de soumission</td><td>{{ $doc->submitted_at?->format('d/m/Y H:i') ?? $doc->created_at->format('d/m/Y') }}</td></tr>
            @if($doc->closed_at)<tr><td>Date de validation</td><td>{{ $doc->closed_at->format('d/m/Y H:i') }}</td></tr>@endif
            @if($doc->description)<tr><td>Description</td><td>{{ $doc->description }}</td></tr>@endif
        </table>
    </div>

    {{-- Données métier --}}
    @if($doc->payload && count($doc->payload))
    <div class="section">
        <div class="section-title">Informations spécifiques</div>
        <table class="payload-table">
            <thead><tr><th>Champ</th><th>Valeur</th></tr></thead>
            <tbody>
                @foreach($doc->payload as $k => $v)
                @if($v)<tr><td>{{ ucwords(str_replace('_', ' ', $k)) }}</td><td>{{ $v }}</td></tr>@endif
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Progression --}}
    <div class="section">
        <div class="section-title">Progression du circuit</div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
            <div class="prog-bar-wrap" style="flex:1;">
                <div class="prog-bar-fill" style="width:{{ $doc->progress_percent }}%;"></div>
            </div>
            <span style="font-size:9px;color:#64748b;">{{ $doc->current_step }}/{{ $doc->total_steps }} étapes</span>
        </div>
        @foreach($doc->circuit as $step)
        @php $done = $doc->steps->where('step_order', $step['order'])->isNotEmpty(); @endphp
        <div style="display:flex;gap:6px;align-items:center;padding:3px 0;">
            <span style="font-size:9px;color:{{ $done ? '#059669' : '#94a3b8' }};">{{ $done ? '✓' : '○' }}</span>
            <span style="font-size:9px;color:{{ $done ? '#0f172a' : '#94a3b8' }};">Étape {{ $step['order'] }} — {{ $step['label'] }}</span>
        </div>
        @endforeach
    </div>

    {{-- Historique --}}
    <div class="section">
        <div class="section-title">Historique des validations</div>
        <div class="timeline">
            @foreach($doc->steps as $step)
            @php $dotClass = 'tl-' . ($step->action === 'request_revision' ? 'submit' : $step->action); $actionInfo = $step->action_info; @endphp
            <div class="tl-row">
                <div class="tl-badge {{ $dotClass }}">{{ $step->step_order }}</div>
                <div class="tl-content">
                    <div class="tl-title">{{ $actionInfo['label'] }} — {{ $step->actor->name }}</div>
                    <div class="tl-meta">{{ ucfirst($step->role) }} · {{ \Carbon\Carbon::parse($step->acted_at)->format('d/m/Y H:i') }}</div>
                    @if($step->comment)<div class="tl-meta" style="margin-top:1px;">{{ $step->comment }}</div>@endif
                    @if($step->signature_data)<div class="tl-sig">✎ Sig: {{ substr($step->signature_data, 0, 72) }}...</div>@endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Footer avec signatures --}}
    <div class="footer">
        <div>
            <div style="font-weight:bold;margin-bottom:3px;">Empreinte numérique (SHA-256)</div>
            <div class="hash-box">{{ $doc->verification_hash }}</div>
            <div style="margin-top:4px;">Vérifiez sur : <strong>{{ $verifyUrl }}</strong></div>
        </div>
        <div class="sig-block">
            <div>Validé par</div>
            <div class="sig-line">{{ $signatory->name }}<br>{{ $date }}</div>
        </div>
        <div class="sig-block">
            <div>Direction UPF</div>
            <div class="sig-line">Cachet &amp; Signature<br>{{ $date }}</div>
        </div>
    </div>
</div>
</body>
</html>
