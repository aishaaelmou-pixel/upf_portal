<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
@page {
    margin: 0;
    size: 85.6mm 53.98mm landscape;
}
* { margin:0; padding:0; box-sizing:border-box; }
html, body {
    width: 85.6mm;
    height: 53.98mm;
    overflow: hidden;
    font-family: DejaVu Sans, sans-serif;
    background: #fff;
    font-size: 10pt;
}

/* Layout: bande colorée gauche + contenu + QR droite */
.card {
    width: 85.6mm;
    height: 53.98mm;
    position: relative;
    background: #ffffff;
}

/* ── Bande gauche colorée ── */
.stripe {
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 15mm;
    background: {{ $roleColor }};
}
.stripe-label {
    position: absolute;
    bottom: 14mm;
    left: 0;
    width: 15mm;
    text-align: center;
    color: rgba(255,255,255,0.85);
    font-size: 5pt;
    font-weight: bold;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    /* rotate text */
    -webkit-transform: rotate(-90deg);
    transform: rotate(-90deg);
    white-space: nowrap;
}
.stripe-upf {
    position: absolute;
    top: 3.5mm;
    left: 0;
    width: 15mm;
    text-align: center;
    color: #fff;
    font-size: 7pt;
    font-weight: 900;
    letter-spacing: 0.05em;
}
.stripe-dot {
    position: absolute;
    bottom: 3.5mm;
    left: 50%;
    margin-left: -2mm;
    width: 4mm; height: 4mm;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
}

/* ── Zone centrale ── */
.center {
    position: absolute;
    left: 15mm; top: 0;
    width: 52mm;
    height: 53.98mm;
    padding: 3mm 3mm 2mm 3mm;
}

/* Header université */
.univ-name {
    font-size: 6.5pt;
    font-weight: 900;
    color: {{ $roleColor }};
    margin-bottom: 0.5mm;
}
.univ-sub {
    font-size: 4.5pt;
    color: #94a3b8;
    margin-bottom: 2mm;
    padding-bottom: 1.5mm;
    border-bottom: 0.5pt solid #e2e8f0;
}

/* Avatar + infos */
.avatar {
    width: 9mm; height: 9mm;
    border-radius: 50%;
    background: {{ $roleColor }};
    color: #fff;
    font-size: 5.5pt;
    font-weight: 900;
    text-align: center;
    line-height: 9mm;
    display: block;
    margin-bottom: 1.5mm;
}

.role-badge {
    display: inline-block;
    background: {{ $roleBg ?? '#eff6ff' }};
    border: 0.5pt solid {{ $roleColor }};
    border-radius: 1mm;
    padding: 0.4mm 1.5mm;
    font-size: 4.5pt;
    font-weight: 900;
    color: {{ $roleColor }};
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 1.5mm;
}

.u-name {
    font-size: 7.5pt;
    font-weight: 900;
    color: #0f172a;
    margin-bottom: 0.8mm;
}
.u-email {
    font-size: 4.8pt;
    color: #64748b;
    margin-bottom: 0.8mm;
}
.u-extra {
    font-size: 4.8pt;
    color: #374151;
    margin-bottom: 0.6mm;
}
.u-date {
    font-size: 4pt;
    color: #94a3b8;
    margin-bottom: 0.4mm;
}
.u-token {
    font-size: 3.8pt;
    color: #cbd5e1;
    font-family: monospace;
}

/* ── Zone QR droite ── */
.qr-zone {
    position: absolute;
    right: 0; top: 0;
    width: 18.6mm;
    height: 53.98mm;
    background: #f8fafc;
    border-left: 0.5pt solid #e2e8f0;
    display: table;
}
.qr-inner {
    display: table-cell;
    vertical-align: middle;
    text-align: center;
    padding: 2mm;
}
.qr-lbl {
    font-size: 3.5pt;
    color: #94a3b8;
    text-align: center;
    line-height: 1.3;
}

/* ── Pied de page ── */
.footer {
    position: absolute;
    bottom: 0; left: 15mm; right: 18.6mm;
    height: 5mm;
    background: #f1f5f9;
    border-top: 0.5pt solid #e2e8f0;
    padding: 0 2mm;
}
.footer-l { float: left; font-size: 3.8pt; color: #94a3b8; line-height: 5mm; }
.footer-r { float: right; font-size: 3.8pt; color: #94a3b8; line-height: 5mm; }
</style>
</head>
<body>
<div class="card">

    {{-- Bande latérale gauche --}}
    <div class="stripe">
        <div class="stripe-upf">UPF</div>
        <div class="stripe-label">{{ $roleLabel }}</div>
        <div class="stripe-dot"></div>
    </div>

    {{-- Contenu central --}}
    <div class="center">
        <div class="univ-name">Université Privée de Fès</div>
        <div class="univ-sub">UPF Portal · Carte d'identification officielle</div>

        <div class="avatar">{{ $initials }}</div>
        <div class="role-badge">{{ $roleLabel }}</div>
        <div class="u-name">{{ $user->name }}</div>
        <div class="u-email">{{ $user->email }}</div>
        <div class="u-extra">{{ $extraLabel }} : {{ $extraValue }}</div>
        <div class="u-date">Émise le {{ now()->format('d/m/Y') }}</div>
        <div class="u-token">{{ substr($user->id_card_token, 0, 24) }}...</div>
    </div>

    {{-- QR code à droite --}}
    <div class="qr-zone">
        <div class="qr-inner">
            @if(!empty($qrDataUri))
                <img src="{{ $qrDataUri }}" alt="QR Code" style="width:14mm;height:14mm;display:block;margin:0 auto 1mm;border:0.5pt solid #e2e8f0;background:#fff;border-radius:1mm;padding:0.5mm;" />
            @else
                <div style="width:14mm;height:14mm;background:#e2e8f0;border-radius:1mm;margin:0 auto 1mm;"></div>
            @endif
            <div class="qr-lbl">Scanner<br>pour se<br>connecter</div>
        </div>
    </div>

    {{-- Pied de carte --}}
    <div class="footer">
        <span class="footer-l">UPF Portal</span>
        <span class="footer-r">Confidentiel</span>
    </div>

</div>
</body>
</html>
