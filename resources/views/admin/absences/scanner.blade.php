@extends('layouts.app')
@section('page-title', 'Scanner QR Code Présence')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-4">
    <a href="{{ route('admin.absences.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour aux absences</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-premium">
            <div class="card-header bg-dark text-white text-center">
                <i class="bi bi-qr-code-scan"></i> Scanner un Badge Étudiant
            </div>
            <div class="card-body">
                <div class="alert alert-info small text-center mb-4">
                    Assurez-vous que l'étudiant présente le QR Code de son <strong>Badge Numérique</strong> devant la caméra.
                </div>
                
                <form id="scanContextForm" class="mb-3">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small">Module concerné</label>
                            <select id="moduleSelect" class="form-select form-select-sm" required>
                                @foreach(\App\Models\Module::all() as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Type de session</label>
                            <select id="sessionTypeSelect" class="form-select form-select-sm" required>
                                <option value="Cours">Cours</option>
                                <option value="TD">TD</option>
                                <option value="TP">TP</option>
                                <option value="Examen">Examen</option>
                            </select>
                        </div>
                    </div>
                </form>

                <div id="reader" style="width: 100%; max-width: 500px; margin: 0 auto; border-radius: 10px; overflow: hidden; border: 2px solid #e0e0e0;"></div>
                
                <div id="scanResult" class="mt-4 text-center" style="display: none;">
                    <h5 class="mb-0 text-success"><i class="bi bi-check-circle-fill"></i> Présence validée</h5>
                    <p id="scannedStudentName" class="fw-bold fs-5 mt-2"></p>
                </div>
                <div id="scanError" class="mt-4 text-center" style="display: none;">
                    <p class="text-danger mb-0"><i class="bi bi-exclamation-triangle-fill"></i> <span id="scanErrorMessage">Erreur</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Include HTML5 QR Code Library -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: {width: 250, height: 250} }, /* verbose= */ false);
    
    let isProcessing = false;

    function onScanSuccess(decodedText, decodedResult) {
        if (isProcessing) return; // Prevent multiple submissions
        isProcessing = true;
        
        // Pause scanner visually
        html5QrcodeScanner.pause();
        
        let cne = decodedText; // Assuming the QR code just contains the CNE string
        let moduleId = document.getElementById('moduleSelect').value;
        let sessionType = document.getElementById('sessionTypeSelect').value;

        // Perform AJAX request to validate presence
        fetch('{{ route('admin.absences.scan') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                cne: cne,
                module_id: moduleId,
                session_type: sessionType
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('scanResult').style.display = 'block';
                document.getElementById('scanError').style.display = 'none';
                document.getElementById('scannedStudentName').textContent = data.student;
                
                // Play a success beep if possible
                let audio = new Audio('data:audio/wav;base64,UklGRl9vT19XQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YU'); // fake short beep
                audio.play().catch(e => {});
                
                setTimeout(() => {
                    document.getElementById('scanResult').style.display = 'none';
                    html5QrcodeScanner.resume();
                    isProcessing = false;
                }, 3000);
            } else {
                showError(data.message || 'Erreur lors du traitement.');
            }
        })
        .catch(err => {
            showError('Erreur réseau.');
        });
    }
    
    function showError(msg) {
        document.getElementById('scanError').style.display = 'block';
        document.getElementById('scanResult').style.display = 'none';
        document.getElementById('scanErrorMessage').textContent = msg;
        setTimeout(() => {
            document.getElementById('scanError').style.display = 'none';
            html5QrcodeScanner.resume();
            isProcessing = false;
        }, 3000);
    }

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning
    }

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
});
</script>
@endpush
