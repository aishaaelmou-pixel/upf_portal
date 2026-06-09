<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion QR Code — UPF Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Scanner caméra pour mobile --}}
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        * { box-sizing:border-box; }
        body {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(135deg,#0d1b35 0%,#1a3a6e 60%,#0f766e 100%);
            font-family:'Plus Jakarta Sans',system-ui,sans-serif;
            padding:1rem;
        }
        .qr-shell {
            background:#fff;
            border-radius:24px;
            box-shadow:0 32px 80px rgba(0,0,0,.28);
            width:100%;
            max-width:480px;
            overflow:hidden;
        }
        .qr-header {
            background:linear-gradient(135deg,#0d1b35,#1d4ed8);
            padding:1.4rem 1.5rem;
            text-align:center;
            color:#fff;
        }
        .qr-header h2 { font-size:1.25rem; font-weight:900; margin:0 0 .25rem; }
        .qr-header p { font-size:.82rem; color:rgba(255,255,255,.75); margin:0; }

        /* Tabs */
        .qr-tabs { display:flex; border-bottom:1px solid #e2e8f0; }
        .qr-tab {
            flex:1; padding:.8rem; text-align:center;
            font-size:.83rem; font-weight:800; color:#64748b;
            cursor:pointer; border:none; background:none;
            border-bottom:2px solid transparent; transition:.2s;
        }
        .qr-tab.active { color:#1d4ed8; border-bottom-color:#1d4ed8; background:#f8faff; }
        .qr-tab i { display:block; font-size:1.1rem; margin-bottom:.2rem; }
        .tab-panel { display:none; padding:1.25rem; }
        .tab-panel.active { display:block; }

        /* ── TAB 1 : Connexion directe par compte ── */
        .account-card {
            display:flex;
            align-items:center;
            gap:.85rem;
            padding:.9rem 1rem;
            border:1.5px solid #e2e8f0;
            border-radius:12px;
            cursor:pointer;
            transition:.2s;
            text-decoration:none;
            color:#0f172a;
            margin-bottom:.5rem;
            background:#f8fafc;
        }
        .account-card:hover { border-color:#1d4ed8; background:#eff6ff; }
        .account-card:active { transform:scale(.98); }
        .acc-avatar {
            width:42px; height:42px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:.9rem; font-weight:900; color:#fff;
            flex-shrink:0;
        }
        .acc-name { font-weight:800; font-size:.9rem; color:#0f172a; }
        .acc-email { font-size:.73rem; color:#64748b; }
        .acc-role-badge {
            margin-left:auto;
            padding:.25rem .6rem;
            border-radius:999px;
            font-size:.68rem;
            font-weight:900;
            flex-shrink:0;
        }

        /* QR modal */
        .qr-modal-overlay {
            display:none;
            position:fixed; inset:0;
            background:rgba(0,0,0,.7);
            z-index:1000;
            align-items:center;
            justify-content:center;
        }
        .qr-modal-overlay.show { display:flex; }
        .qr-modal {
            background:#fff;
            border-radius:20px;
            padding:2rem;
            max-width:320px;
            width:90%;
            text-align:center;
            box-shadow:0 24px 60px rgba(0,0,0,.3);
            position:relative;
        }
        .qr-modal h4 { font-weight:900; color:#0f172a; margin-bottom:.25rem; }
        .qr-modal p { font-size:.82rem; color:#64748b; margin-bottom:1rem; }
        .qr-modal-close {
            position:absolute; top:.75rem; right:.75rem;
            background:#f1f5f9; border:none; border-radius:50%;
            width:32px; height:32px; cursor:pointer;
            display:flex; align-items:center; justify-content:center;
            font-size:1rem; color:#64748b;
        }
        .qr-modal-close:hover { background:#e2e8f0; }
        .qr-img-wrap {
            background:#fff;
            border:2px solid #e2e8f0;
            border-radius:12px;
            padding:8px;
            display:inline-block;
            margin:0 auto .75rem;
        }
        .qr-img-wrap img { width:180px; height:180px; display:block; }
        .btn-connect {
            width:100%; padding:.8rem;
            background:linear-gradient(135deg,#1d4ed8,#0f766e);
            color:#fff; border:none; border-radius:10px;
            font-weight:800; font-size:.95rem; cursor:pointer;
            text-decoration:none; display:block;
            transition:.2s;
        }
        .btn-connect:hover { opacity:.9; color:#fff; }

        /* ── TAB 2 : Scanner caméra ── */
        .scan-status {
            text-align:center; padding:.7rem;
            border-radius:10px; font-size:.85rem;
            font-weight:700; margin-bottom:.85rem;
        }
        .scan-status.idle    { background:#f1f5f9; color:#64748b; }
        .scan-status.success { background:#ecfdf5; color:#047857; border:1px solid #bbf7d0; }
        .scan-status.error   { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; }
        .scan-status.loading { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }
        .scanner-container { border-radius:12px; overflow:hidden; background:#0f172a; margin-bottom:.85rem; display:none; }
        #qr-reader { width:100% !important; }
        #qr-reader video { width:100% !important; }
        #qr-reader__dashboard { display:none !important; }
        #qr-reader img { display:none !important; }
        .btn-cam {
            width:100%; padding:.85rem;
            background:linear-gradient(135deg,#1d4ed8,#0f766e);
            color:#fff; border:none; border-radius:12px;
            font-weight:800; font-size:.92rem; cursor:pointer;
            display:flex; align-items:center; justify-content:center; gap:.5rem;
        }
        .btn-cam:disabled { opacity:.5; cursor:not-allowed; }
        .btn-cam-stop {
            width:100%; padding:.7rem;
            background:#fee2e2; color:#b91c1c;
            border:1px solid #fecaca; border-radius:12px;
            font-weight:800; font-size:.85rem; cursor:pointer;
            margin-top:.5rem; display:none;
        }

        /* ── TAB 3 : Démo ── */
        .demo-btn {
            display:flex; align-items:center; gap:.7rem;
            width:100%; padding:.7rem .9rem; margin-bottom:.45rem;
            background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px;
            cursor:pointer; text-align:left; font-weight:700; color:#0f172a; transition:.2s;
        }
        .demo-btn:hover { border-color:#1d4ed8; background:#eff6ff; color:#1d4ed8; }
        .demo-btn i { font-size:1.1rem; color:#1d4ed8; }
        .demo-sub { font-size:.72rem; color:#64748b; font-weight:500; display:block; }

        .back-link { display:block; text-align:center; margin-top:1rem; color:#1d4ed8; font-weight:700; font-size:.85rem; text-decoration:none; }
        @keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
    </style>
</head>
<body>

{{-- ═══════════ QR Modal ═══════════ --}}
<div class="qr-modal-overlay" id="qrModalOverlay">
    <div class="qr-modal">
        <button class="qr-modal-close" onclick="closeModal()"><i class="bi bi-x"></i></button>
        <div id="modalAvatar" class="acc-avatar mx-auto mb-2" style="width:48px;height:48px;font-size:1rem;"></div>
        <h4 id="modalName">Nom</h4>
        <p id="modalEmail">email@upf.ma</p>
        <div class="qr-img-wrap">
            <img id="modalQrImg" src="" alt="QR Code">
        </div>
        <a id="modalLoginBtn" href="#" class="btn-connect">
            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter avec ce compte
        </a>
        <div style="margin-top:.6rem;font-size:.72rem;color:#94a3b8;">ou scannez le QR Code avec votre téléphone</div>
    </div>
</div>

<div class="qr-shell">
    {{-- Header --}}
    <div class="qr-header">
        <div style="font-size:.65rem;font-weight:900;letter-spacing:.1em;text-transform:uppercase;opacity:.7;margin-bottom:.4rem;">
            <i class="bi bi-mortarboard me-1"></i>UPF PORTAL
        </div>
        <h2><i class="bi bi-qr-code-scan me-2"></i>Connexion par QR Code</h2>
        <p>Carte d'identification universitaire numérique</p>
    </div>

    {{-- Tabs --}}
    <div class="qr-tabs">
        <button class="qr-tab active" onclick="switchTab('direct')" id="tab-direct">
            <i class="bi bi-person-badge-fill"></i>Ma carte
        </button>
        <button class="qr-tab" onclick="switchTab('camera')" id="tab-camera">
            <i class="bi bi-camera-fill"></i>Scanner
        </button>
        <button class="qr-tab" onclick="switchTab('demo')" id="tab-demo">
            <i class="bi bi-lightning-fill"></i>Démo
        </button>
    </div>

    {{-- TAB 1 : Connexion directe --}}
    <div class="tab-panel active" id="panel-direct">
        <p style="font-size:.82rem;color:#64748b;margin-bottom:1rem;">
            <i class="bi bi-info-circle me-1 text-primary"></i>
            Cliquez sur votre compte pour afficher votre QR Code et vous connecter.
        </p>

        @php
        // Charger les comptes avec leurs tokens courts
        $allUsers = \App\Models\User::whereNotNull('id_card_short')
            ->where('is_active', true)
            ->with(['student.group', 'professor'])
            ->orderBy('role')
            ->take(20)
            ->get();

        $roleColors = ['admin'=>'#7c3aed','professor'=>'#0f766e','student'=>'#1d4ed8'];
        $roleLabels = ['admin'=>'Admin','professor'=>'Prof.','student'=>'Étudiant'];
        $roleBadgeBg = ['admin'=>'rgba(124,58,237,.12)','professor'=>'rgba(15,118,110,.12)','student'=>'rgba(29,78,216,.12)'];
        @endphp

        @forelse($allUsers as $u)
        @php
            $color    = $roleColors[$u->role] ?? '#1d4ed8';
            $label    = $roleLabels[$u->role]  ?? 'Utilisateur';
            $badgeBg  = $roleBadgeBg[$u->role] ?? 'rgba(29,78,216,.12)';
            $initials = collect(explode(' ', $u->name))->map(fn($w)=>mb_strtoupper(mb_substr($w,0,1)))->take(2)->join('');
            $scanUrl  = route('id-card.scan-short', ['short' => $u->id_card_short]);

            // Générer le QR data URI
            try {
                $qrService = app(\App\Services\QrCodeService::class);
                $qrUri = $qrService->generateDataUri($scanUrl, 4);
            } catch (\Throwable) {
                $qrUri = '';
            }
        @endphp
        <div class="account-card"
             onclick="openModal('{{ addslashes($u->name) }}','{{ $u->email }}','{{ $initials }}','{{ $color }}','{{ $qrUri }}','{{ $scanUrl }}')"
        >
            <div class="acc-avatar" style="background:{{ $color }};">{{ $initials }}</div>
            <div>
                <div class="acc-name">{{ $u->name }}</div>
                <div class="acc-email">{{ $u->email }}</div>
            </div>
            <span class="acc-role-badge" style="background:{{ $badgeBg }};color:{{ $color }};">{{ $label }}</span>
        </div>
        @empty
        <div style="text-align:center;padding:2rem;color:#64748b;">
            <i class="bi bi-person-x fs-2 d-block mb-2"></i>
            Aucun compte avec carte disponible.
        </div>
        @endforelse
    </div>

    {{-- TAB 2 : Scanner caméra (pour téléphone) --}}
    <div class="tab-panel" id="panel-camera">
        <p style="font-size:.82rem;color:#64748b;margin-bottom:.85rem;">
            <i class="bi bi-phone me-1 text-primary"></i>
            Activez la caméra et pointez vers le QR code de votre carte UPF.
        </p>
        <div class="scan-status idle" id="scanStatus">
            <i class="bi bi-camera me-2"></i>Cliquez "Activer la caméra"
        </div>
        <div class="scanner-container" id="scannerContainer">
            <div id="qr-reader"></div>
        </div>
        <div class="success-overlay" id="successOverlay" style="display:none;text-align:center;padding:1rem;">
            <div style="width:56px;height:56px;border-radius:50%;background:#ecfdf5;border:3px solid #6ee7b7;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
                <i class="bi bi-check-lg" style="font-size:1.5rem;color:#047857;"></i>
            </div>
            <div style="font-weight:900;color:#047857;margin-bottom:.25rem;">Connexion en cours...</div>
            <div id="successMsg" style="font-size:.78rem;color:#64748b;word-break:break-all;"></div>
        </div>
        <button class="btn-cam" id="btnCamStart" onclick="startScanner()">
            <i class="bi bi-camera-fill"></i> Activer la caméra
        </button>
        <button class="btn-cam-stop" id="btnCamStop" onclick="stopScanner()">
            <i class="bi bi-stop-circle me-1"></i>Arrêter
        </button>
    </div>

    {{-- TAB 3 : Démo rapide --}}
    <div class="tab-panel" id="panel-demo">
        <p style="font-size:.82rem;color:#64748b;margin-bottom:.85rem;">
            <i class="bi bi-lightning-fill me-1 text-warning"></i>
            Connexion instantanée sans mot de passe pour les comptes de démonstration.
        </p>
        <form id="demoForm" action="{{ route('login.qr.submit') }}" method="POST">
            @csrf
            <input type="hidden" name="qr_token" value="demo-scan">
            <input type="hidden" name="selected_email" id="demoEmail" value="">
            @foreach($accounts as $acc)
            <button type="button" class="demo-btn" onclick="demoLogin('{{ $acc['email'] }}')">
                <i class="bi {{ $acc['icon'] }}"></i>
                <div>
                    {{ $acc['name'] }}
                    <span class="demo-sub">{{ $acc['email'] }} · {{ ucfirst($acc['role']) }}</span>
                </div>
            </button>
            @endforeach
        </form>
    </div>

    <div style="padding:0 1.25rem 1.25rem;">
        <a href="{{ route('login') }}" class="back-link">
            <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
        </a>
    </div>
</div>

<script>
// ── Tabs ──────────────────────────────────────────────────────
function switchTab(tab) {
    ['direct','camera','demo'].forEach(t => {
        document.getElementById('tab-' + t).classList.toggle('active', t === tab);
        document.getElementById('panel-' + t).classList.toggle('active', t === tab);
    });
    if (tab !== 'camera') stopScanner();
}

// ── QR Modal (connexion directe sur PC) ───────────────────────
function openModal(name, email, initials, color, qrUri, loginUrl) {
    document.getElementById('modalAvatar').textContent   = initials;
    document.getElementById('modalAvatar').style.background = color;
    document.getElementById('modalName').textContent     = name;
    document.getElementById('modalEmail').textContent    = email;
    document.getElementById('modalQrImg').src            = qrUri;
    document.getElementById('modalLoginBtn').href        = loginUrl;
    document.getElementById('qrModalOverlay').classList.add('show');
}

function closeModal() {
    document.getElementById('qrModalOverlay').classList.remove('show');
}

// Fermer en cliquant dehors
document.getElementById('qrModalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// ── Démo ──────────────────────────────────────────────────────
function demoLogin(email) {
    document.getElementById('demoEmail').value = email;
    document.getElementById('demoForm').submit();
}

// ── Scanner caméra ────────────────────────────────────────────
let html5QrCode = null;
let isScanning  = false;
let scanned     = false;

function startScanner() {
    if (isScanning) return;
    scanned = false;

    const status    = document.getElementById('scanStatus');
    const container = document.getElementById('scannerContainer');
    const btnStart  = document.getElementById('btnCamStart');
    const btnStop   = document.getElementById('btnCamStop');
    const success   = document.getElementById('successOverlay');

    success.style.display = 'none';
    status.className  = 'scan-status loading';
    status.innerHTML  = '<i class="bi bi-arrow-repeat me-2" style="animation:spin 1s linear infinite;display:inline-block;"></i>Activation...';
    btnStart.disabled = true;
    container.style.display = 'block';

    if (html5QrCode) { try { html5QrCode.clear(); } catch(e) {} }
    html5QrCode = new Html5Qrcode('qr-reader');

    html5QrCode.start(
        { facingMode: 'environment' },
        { fps: 25, qrbox: { width: 240, height: 240 }, experimentalFeatures: { useBarCodeDetectorIfSupported: true } },
        onScanSuccess,
        () => {}
    ).then(() => {
        isScanning = true;
        status.className = 'scan-status idle';
        status.innerHTML = '<i class="bi bi-camera-fill me-2" style="color:#1d4ed8;"></i>Pointez vers le QR Code de votre carte';
        btnStart.style.display = 'none';
        btnStop.style.display  = 'block';
    }).catch(err => {
        container.style.display = 'none';
        btnStart.disabled = false;
        status.className = 'scan-status error';
        status.innerHTML = '⛔ ' + (err.message || err.toString());
    });
}

function stopScanner() {
    if (html5QrCode && isScanning) {
        html5QrCode.stop().catch(() => {});
        isScanning = false;
    }
    const container = document.getElementById('scannerContainer');
    if (container) container.style.display = 'none';
    const btnStart = document.getElementById('btnCamStart');
    const btnStop  = document.getElementById('btnCamStop');
    if (btnStart) { btnStart.style.display = 'block'; btnStart.disabled = false; }
    if (btnStop)  { btnStop.style.display = 'none'; }
    const status = document.getElementById('scanStatus');
    if (status) { status.className = 'scan-status idle'; status.innerHTML = '<i class="bi bi-camera me-2"></i>Cliquez "Activer la caméra"'; }
}

function onScanSuccess(decodedText) {
    if (!decodedText || scanned) return;
    scanned = true;

    if (html5QrCode && isScanning) {
        html5QrCode.stop().catch(() => {});
        isScanning = false;
    }

    document.getElementById('scannerContainer').style.display = 'none';
    document.getElementById('btnCamStop').style.display = 'none';
    document.getElementById('btnCamStart').style.display = 'block';
    document.getElementById('btnCamStart').disabled = false;

    const status  = document.getElementById('scanStatus');
    const success = document.getElementById('successOverlay');

    const shortMatch = decodedText.match(/\/c\/([A-Za-z0-9]{4,12})/i);
    const longMatch  = decodedText.match(/\/id-card\/scan\/([a-f0-9]{50,70})/i);

    let url = null;
    if (shortMatch) url = window.location.origin + '/c/' + shortMatch[1];
    else if (longMatch) url = window.location.origin + '/id-card/scan/' + longMatch[1];

    if (url) {
        status.className = 'scan-status success';
        status.innerHTML = '✅ Carte UPF reconnue — connexion...';
        success.style.display = 'block';
        document.getElementById('successMsg').textContent = url;
        window.location.replace(url);
        setTimeout(() => { window.location.href = url; }, 600);
    } else {
        status.className = 'scan-status error';
        status.innerHTML = '⚠️ QR non reconnu. Contenu : <small style="word-break:break-all;">' + decodedText.substring(0, 100) + '</small>'
            + '<br><a href="' + encodeURI(decodedText) + '" style="color:#1d4ed8;font-weight:700;">Ouvrir quand même</a>';
        setTimeout(() => { scanned = false; }, 6000);
    }
}
</script>
</body>
</html>
