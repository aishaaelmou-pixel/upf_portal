<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion avec {{ $provider }} — UPF Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body style="background: #f0f2f5;">
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg p-4 text-center border-0" style="max-width: 440px; width: 100%; border-radius: 24px; background: #fff;">
        
        @if(strtolower($provider) === 'google')
            <div class="mb-3">
                <i class="bi bi-google text-danger" style="font-size: 3rem;"></i>
            </div>
            <h4 class="fw-bold mb-1">Se connecter avec Google</h4>
            <p class="text-muted small mb-4">Choisissez un compte Google pour continuer vers <strong>UPF Portal</strong></p>
        @else
            <div class="mb-3">
                <i class="bi bi-microsoft text-primary" style="font-size: 3rem;"></i>
            </div>
            <h4 class="fw-bold mb-1">Se connecter avec Microsoft</h4>
            <p class="text-muted small mb-4">Choisissez un compte Microsoft pour continuer vers <strong>UPF Portal</strong></p>
        @endif

        <div class="accounts-list d-flex flex-column gap-3 mb-4">
            @foreach($accounts as $acc)
                <button type="button" class="sso-acc-btn d-flex align-items-center justify-content-between p-3 border text-start bg-light w-100" 
                        style="border-radius: 16px; transition: all 0.2s ease; border: 1px solid #e2e8f0 !important;"
                        data-email="{{ $acc['email'] }}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-sso rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                             style="width: 42px; height: 42px; background: linear-gradient(135deg, var(--upf-primary), var(--upf-primary-light));">
                            {{ mb_substr($acc['name'], 0, 1) }}
                        </div>
                        <div>
                            <strong class="d-block text-dark">{{ $acc['name'] }}</strong>
                            <span class="text-muted small">{{ $acc['email'] }}</span>
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-muted"></i>
                </button>
            @endforeach

            <!-- Option to input custom email for demo registration -->
            <button type="button" class="sso-acc-btn d-flex align-items-center justify-content-between p-3 border text-start bg-white w-100" 
                    style="border-radius: 16px; transition: all 0.2s ease; border: 1px dashed #cbd5e1 !important;"
                    id="btnCustomAccount">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-sso rounded-circle d-flex align-items-center justify-content-center bg-light text-secondary" style="width: 42px; height: 42px;">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div>
                        <strong class="d-block text-dark">Utiliser un autre compte</strong>
                        <span class="text-muted small">Simuler un nouveau compte</span>
                    </div>
                </div>
                <i class="bi bi-plus text-muted"></i>
            </button>
        </div>

        <!-- Custom Account Selector Form (Hidden by default) -->
        <div id="customAccountForm" class="d-none mb-4 text-start p-3 bg-light" style="border-radius: 16px;">
            <div class="mb-3">
                <label class="form-label small fw-bold">Nom complet</label>
                <input type="text" id="customName" class="form-control" placeholder="Sarah Alami">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Adresse email</label>
                <input type="email" id="customEmail" class="form-control" placeholder="salami@upf.ma">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Rôle</label>
                <select id="customRole" class="form-select">
                    <option value="student">Étudiant</option>
                    <option value="professor">Professeur</option>
                </select>
            </div>
            <button type="button" class="btn btn-upf w-100 py-2" id="btnSubmitCustomSSO">Confirmer & Connexion</button>
        </div>

        <a href="{{ route('login') }}" class="text-muted text-decoration-none small"><i class="bi bi-arrow-left"></i> Retour au portail</a>
    </div>
</div>

<form id="ssoCallbackForm" action="{{ $callbackUrl }}" method="GET" class="d-none">
    <input type="hidden" name="email" id="ssoEmail" value="">
    <input type="hidden" name="name" id="ssoName" value="">
    <input type="hidden" name="role" id="ssoRole" value="">
    <input type="hidden" name="sso_token" id="ssoToken" value="mock-oauth-token">
</form>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle account selection click
        document.querySelectorAll('.sso-acc-btn[data-email]').forEach(btn => {
            btn.addEventListener('click', function() {
                const email = this.getAttribute('data-email');
                document.getElementById('ssoEmail').value = email;
                // Add loading spinner animation to button
                this.style.opacity = '0.7';
                this.querySelector('.bi-chevron-right').className = 'spinner-border spinner-border-sm text-muted';
                
                setTimeout(() => {
                    document.getElementById('ssoCallbackForm').submit();
                }, 1000);
            });
        });

        // Toggle custom account form
        const btnCustom = document.getElementById('btnCustomAccount');
        const customForm = document.getElementById('customAccountForm');
        if (btnCustom && customForm) {
            btnCustom.addEventListener('click', function() {
                this.classList.add('d-none');
                customForm.classList.remove('d-none');
            });
        }

        // Handle custom account submit
        const btnSubmitCustom = document.getElementById('btnSubmitCustomSSO');
        if (btnSubmitCustom) {
            btnSubmitCustom.addEventListener('click', function() {
                const name = document.getElementById('customName').value.trim();
                const email = document.getElementById('customEmail').value.trim();
                const role = document.getElementById('customRole').value;

                if (!name || !email) {
                    alert('Veuillez remplir tous les champs.');
                    return;
                }

                document.getElementById('ssoName').value = name;
                document.getElementById('ssoEmail').value = email;
                document.getElementById('ssoRole').value = role;

                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Connexion en cours...';

                setTimeout(() => {
                    document.getElementById('ssoCallbackForm').submit();
                }, 1000);
            });
        }
    });
</script>

<style>
    .sso-acc-btn:hover {
        background-color: #f8fafc !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }
</style>
</body>
</html>
