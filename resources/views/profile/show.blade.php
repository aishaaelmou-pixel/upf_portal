@extends('layouts.app')
@section('title', 'Mon profil')
@section('page-title', 'Mon profil')
@section('breadcrumb')
    <a href="{{ auth()->user()->dashboardRoute() }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Profil</span>
@endsection
@section('sidebar')
    @if(auth()->user()->isStudent()) @include('partials.sidebar-student')
    @elseif(auth()->user()->isProfessor()) @include('partials.sidebar-professor')
    @else @include('partials.sidebar-admin') @endif
@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-app text-center">
            <div class="card-body py-4">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:80px;height:80px;background:linear-gradient(135deg,var(--upf-primary),var(--upf-primary-light));font-size:1.5rem;">
                    {{ collect(explode(' ', $user->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->join('') }}
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="badge-status badge-approved">{{ ucfirst($user->role) }}</span>
                @if($user->student)
                    <hr>
                    <p class="small mb-1"><strong>CNE :</strong> {{ $user->student->cne }}</p>
                    <p class="small mb-0"><strong>Groupe :</strong> {{ $user->student->group->name }}</p>
                    <p class="small text-muted">{{ $user->student->group->filiere->name ?? '' }}</p>
                @endif
                @if($user->professor)
                    <hr>
                    <p class="small mb-0"><strong>Spécialité :</strong> {{ $user->professor->speciality }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-shield-lock"></i> Changer le mot de passe</div>
            <div class="card-body">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmer</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-upf">Mettre à jour</button>
                </form>
            </div>
        </div>

        {{-- DOUBLE AUTHENTIFICATION (2FA) --}}
        <div class="card-app mt-4">
            <div class="card-head"><i class="bi bi-shield-check"></i> Double Authentification (2FA)</div>
            <div class="card-body">
                @if($user->hasTwoFactorEnabled())
                    <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-3" style="border-radius:12px;">
                        <i class="bi bi-check-circle-fill me-3 fs-3"></i>
                        <div>
                            <strong class="d-block">2FA Active</strong>
                            <span class="small text-muted">Votre compte est sécurisé par un code à usage unique temporaire.</span>
                        </div>
                    </div>
                    <form action="{{ route('profile.2fa.disable') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Désactiver la double authentification</button>
                    </form>
                @else
                    <p class="text-muted small mb-3">
                        Ajoutez une couche de sécurité supplémentaire en exigeant un code de validation à usage unique lors de la connexion.
                    </p>
                    <button type="button" class="btn btn-upf" data-bs-toggle="modal" data-bs-target="#setup2faModal">
                        Activer la double authentification
                    </button>
                @endif
            </div>
        </div>

        {{-- CARTE D'IDENTIFICATION NUMÉRIQUE --}}
        <div class="card-app mt-4">
            <div class="card-head"><i class="bi bi-person-badge-fill text-primary"></i> Carte d'identification numérique</div>
            <div class="card-body">
                @php
                    $roleLabel = match($user->role) {
                        'admin'     => 'ADMINISTRATEUR',
                        'professor' => 'PROFESSEUR',
                        default     => 'ÉTUDIANT',
                    };
                    $roleColor = match($user->role) {
                        'admin'     => '#7c3aed',
                        'professor' => '#0f766e',
                        default     => '#1d4ed8',
                    };
                    $roleBg = match($user->role) {
                        'admin'     => '#f5f3ff',
                        'professor' => '#f0fdf4',
                        default     => '#eff6ff',
                    };
                    $initials = collect(explode(' ', $user->name))
                        ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                        ->take(2)
                        ->join('');
                    $extraLabel = '';
                    $extraValue = '';
                    if ($user->student) {
                        $extraLabel = 'CNE';
                        $extraValue = $user->student->cne ?? '—';
                    } elseif ($user->professor) {
                        $extraLabel = 'Spécialité';
                        $extraValue = $user->professor->speciality ?? '—';
                    } else {
                        $extraLabel = 'Fonction';
                        $extraValue = 'Direction UPF';
                    }
                    // QR code SVG pour l'aperçu web
                    $qrSvgHtml = '';
                    $scanUrl   = '';
                    if ($user->id_card_short) {
                        $scanUrl = route('id-card.scan-short', ['short' => $user->id_card_short]);
                    } elseif ($user->id_card_token) {
                        $scanUrl = route('id-card.scan', ['token' => $user->id_card_token]);
                    }
                    if ($scanUrl) {
                        try {
                            $qrService  = app(\App\Services\QrCodeService::class);
                            $svg        = $qrService->buildSvgRects($scanUrl, 3);
                            $qrSvgHtml  = $svg;
                        } catch (\Throwable $e) {
                            $qrSvgHtml = '';
                        }
                    }
                @endphp

                <div class="d-flex align-items-start gap-4 flex-wrap">
                    {{-- Aperçu carte HTML --}}
                    <div style="flex-shrink:0;">
                        @include('profile.id-card-preview', [
                            'user'       => $user,
                            'roleLabel'  => $roleLabel,
                            'roleColor'  => $roleColor,
                            'roleBg'     => $roleBg,
                            'initials'   => $initials,
                            'extraLabel' => $extraLabel,
                            'extraValue' => $extraValue,
                            'qrSvgHtml'  => $qrSvgHtml,
                        ])
                    </div>

                    {{-- Infos et actions --}}
                    <div style="flex:1;min-width:200px;">
                        <h6 class="fw-bold mb-2">Votre carte d'identification UPF</h6>
                        <p class="text-muted small mb-3">
                            Votre carte contient un <strong>QR Code unique</strong>. En le scannant, l'application vous connecte automatiquement selon votre rôle.
                        </p>
                        @if($user->id_card_token)
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <a href="{{ route('id-card.download') }}" class="btn btn-upf btn-sm">
                                <i class="bi bi-download me-1"></i> Télécharger PDF
                            </a>
                            <form method="POST" action="{{ route('id-card.regenerate', $user) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Régénérer
                                </button>
                            </form>
                        </div>
                        <div class="p-2" style="background:rgba(37,99,235,.06);border-radius:8px;border:1px solid rgba(37,99,235,.15);">
                            <div style="font-size:.72rem;color:#64748b;font-weight:700;margin-bottom:2px;">URL de connexion QR :</div>
                            <div style="font-size:.7rem;font-family:monospace;color:#1e40af;word-break:break-all;">
                                @if($user->id_card_short)
                                    {{ route('id-card.scan-short', ['short' => $user->id_card_short]) }}
                                @elseif($user->id_card_token)
                                    {{ route('id-card.scan', ['token' => $user->id_card_token]) }}
                                @endif
                            </div>
                        </div>
                        @else
                        <form method="POST" action="{{ route('id-card.regenerate', $user) }}">
                            @csrf
                            <button type="submit" class="btn btn-upf btn-sm">
                                <i class="bi bi-person-badge-fill me-1"></i> Générer ma carte
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- AUTHENTIFICATION BIOMÉTRIQUE --}}
        <div class="card-app mt-4">
            <div class="card-head"><i class="bi bi-fingerprint"></i> Clé Biométrique (Face ID / Empreinte)</div>
            <div class="card-body">                @if($user->hasBiometricsEnabled())
                    <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-3" style="border-radius:12px;">
                        <i class="bi bi-patch-check-fill me-3 fs-3"></i>
                        <div>
                            <strong class="d-block">Clé biométrique enregistrée</strong>
                            <span class="small text-muted">Vous pouvez vous connecter en utilisant Face ID ou votre empreinte digitale sur cet appareil.</span>
                        </div>
                    </div>
                    <form action="{{ route('profile.biometric.delete') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Supprimer la clé biométrique</button>
                    </form>
                @else
                    <p class="text-muted small mb-3">
                        Enregistrez votre empreinte digitale ou votre visage sur votre navigateur pour vous connecter rapidement sans mot de passe.
                    </p>
                    <button type="button" class="btn btn-upf" id="btnRegisterBiometric">
                        Enregistrer une clé biométrique
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal 2FA Setup --}}
<div class="modal fade" id="setup2faModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 py-4 px-3" style="border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-qr-code-scan text-primary me-2"></i>Configurer le 2FA</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="text-muted small mb-3">Scannez ce QR Code avec une application d'authentification (Google/Microsoft Authenticator) ou saisissez la clé manuelle.</p>
                
                <div class="qr-code-sim mx-auto mb-3 p-2 bg-white border rounded" style="width:160px; height:160px;">
                    <!-- Mock QR code -->
                    <svg viewBox="0 0 100 100" style="width: 100%; height: 100%;">
                        <rect width="100" height="100" fill="white"/>
                        <path d="M5,5 h25 v25 h-25 z M10,10 h15 v15 h-15 z M15,15 h5 v5 h-5 z" fill="black"/>
                        <path d="M70,5 h25 v25 h-25 z M75,10 h15 v15 h-15 z M80,15 h5 v5 h-5 z" fill="black"/>
                        <path d="M5,70 h25 v25 h-25 z M10,75 h15 v15 h-15 z M15,80 h5 v5 h-5 z" fill="black"/>
                        <path d="M40,5 h20 v20 h-20 z M45,45 h25 v25 h-25 z M75,45 h15 v15 h-15 z M45,75 h25 v15 h-25 z" fill="black" opacity="0.8"/>
                    </svg>
                </div>
                
                <div class="bg-light p-2 mb-3 rounded" style="font-family: monospace; font-size: 0.9rem;">
                    Clé de sécurité : <strong>ABCDEF1234567890</strong>
                </div>

                <form action="{{ route('profile.2fa.enable') }}" method="POST" class="text-start">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Saisissez le code de validation (OTP)</label>
                        <input type="text" name="code" class="form-control text-center fw-bold fs-4" placeholder="000000" maxlength="6" required>
                    </div>
                    <div class="bg-light p-2 small text-muted mb-3" style="border-radius:8px;">
                        <i class="bi bi-info-circle me-1"></i> Utilisez le code de simulation <code>123456</code> pour activer la démo.
                    </div>
                    <button type="submit" class="btn btn-upf w-100 py-3">Confirmer et Activer</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Biometric Setup --}}
<div class="modal fade" id="biometricSetupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 py-4 px-3" style="border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-body text-center">
                <div class="biometric-icon-container mb-4">
                    <i class="bi bi-fingerprint" id="biometricSetupIcon" style="font-size: 4.5rem; color: var(--upf-primary); transition: all 0.3s ease;"></i>
                    <div class="scanner-bar" id="setupScannerBar"></div>
                </div>
                <h4 class="fw-bold mb-2">Enregistrement Biométrique</h4>
                <p class="text-muted" id="biometricSetupStatus">Veuillez scanner votre visage (Face ID) ou poser votre doigt sur le capteur...</p>
                
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-upf px-4" id="btnSimulateBiometricSetupSuccess">Confirmer le Scan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnRegister = document.getElementById('btnRegisterBiometric');
        const setupModalEl = document.getElementById('biometricSetupModal');
        let setupModal;
        
        if (btnRegister && setupModalEl) {
            setupModal = new bootstrap.Modal(setupModalEl);
            btnRegister.addEventListener('click', function() {
                setupModal.show();
                resetSetupUI();
            });
        }

        function resetSetupUI() {
            const icon = document.getElementById('biometricSetupIcon');
            const status = document.getElementById('biometricSetupStatus');
            const scanner = document.getElementById('setupScannerBar');
            
            icon.style.color = 'var(--upf-primary)';
            icon.className = 'bi bi-fingerprint';
            status.innerText = 'Veuillez scanner votre visage (Face ID) ou poser votre doigt sur le capteur...';
            status.className = 'text-muted';
            scanner.style.display = 'block';
        }

        const btnSimulateSetup = document.getElementById('btnSimulateBiometricSetupSuccess');
        if (btnSimulateSetup) {
            btnSimulateSetup.addEventListener('click', function() {
                const icon = document.getElementById('biometricSetupIcon');
                const status = document.getElementById('biometricSetupStatus');
                const scanner = document.getElementById('setupScannerBar');
                
                scanner.style.display = 'none';
                icon.style.color = '#10b981';
                icon.className = 'bi bi-check-circle-fill';
                status.innerText = 'Enregistrement réussi ! Clé créée.';
                status.className = 'text-success fw-semibold';

                // Send AJAX request to register biometric key
                fetch("{{ route('profile.biometric.register') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        setTimeout(() => {
                            setupModal.hide();
                            window.location.reload();
                        }, 1200);
                    }
                })
                .catch(err => {
                    console.error("Biometric registration error", err);
                    status.innerText = 'Erreur lors de l\'enregistrement.';
                    status.className = 'text-danger';
                });
            });
        }
    });
</script>
@endsection
