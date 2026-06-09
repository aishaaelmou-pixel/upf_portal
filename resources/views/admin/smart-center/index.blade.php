@extends('layouts.app')
@section('page-title', '🧠 Centre de Décision Intelligent')
@section('breadcrumb')<span class="current">Smart Center IA</span>@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection

@push('styles')
<style>
/* Smart Center Theme - NASA / ERP Command Center Vibe */
.smart-center-hub {
    background: #0f172a;
    color: #f8fafc;
    min-height: 100vh;
    padding: 24px;
    margin: -24px; /* offset layout padding */
    font-family: 'Inter', sans-serif;
}
.sc-title { font-weight: 800; font-size: 1.8rem; background: linear-gradient(90deg, #38bdf8, #818cf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
.sc-card {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(51, 65, 85, 0.8);
    border-radius: 16px;
    padding: 20px;
    backdrop-filter: blur(12px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    margin-bottom: 20px;
    transition: transform 0.3s;
}
.sc-card:hover { transform: translateY(-2px); border-color: rgba(56, 189, 248, 0.4); box-shadow: 0 12px 40px rgba(56, 189, 248, 0.1); }
.sc-header { font-size: 1.1rem; font-weight: 600; color: #e2e8f0; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 12px; }
.sc-header i { color: #38bdf8; }

/* Score global */
.score-row { display: flex; align-items: center; justify-content: space-between; padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); }
.score-row:last-child { border-bottom: none; }
.score-avatar { width: 32px; height: 32px; border-radius: 50%; background: #38bdf8; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #0f172a; }
.score-badge { padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; }
.score-badge.gold { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; text-shadow: 0 1px 2px rgba(0,0,0,0.2); }
.score-badge.silver { background: linear-gradient(135deg, #94a3b8, #64748b); color: #fff; }

/* Anomalies */
.anomaly-alert { border-left: 4px solid #ef4444; background: rgba(239, 68, 68, 0.1); padding: 12px 16px; border-radius: 4px 8px 8px 4px; margin-bottom: 12px; }
.anomaly-alert.high { border-color: #f59e0b; background: rgba(245, 158, 11, 0.1); }
.anomaly-title { font-weight: 600; color: #f8fafc; font-size: 0.95rem; }
.anomaly-desc { color: #cbd5e1; font-size: 0.85rem; margin-top: 4px; }

/* Jumeau Numérique / ERP */
.twin-stat { text-align: center; padding: 15px; background: rgba(0,0,0,0.2); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.1); }
.twin-val { font-size: 1.8rem; font-weight: bold; color: #38bdf8; }
.twin-lbl { font-size: 0.75rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-top: 5px; }

/* Assistant Vocal */
.voice-assistant { text-align: center; padding: 30px; }
.mic-btn { width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #38bdf8, #818cf8); border: none; color: white; font-size: 2rem; cursor: pointer; position: relative; outline: none; transition: transform 0.2s; box-shadow: 0 0 30px rgba(56, 189, 248, 0.4); }
.mic-btn:hover { transform: scale(1.05); }
.mic-btn.listening { animation: pulse 1.5s infinite; background: #ef4444; box-shadow: 0 0 40px rgba(239, 68, 68, 0.6); }
@keyframes pulse { 0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239,68,68,0.7); } 70% { transform: scale(1.1); box-shadow: 0 0 0 20px rgba(239,68,68,0); } 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239,68,68,0); } }
.ai-response { margin-top: 20px; font-size: 0.95rem; color: #38bdf8; min-height: 40px; font-weight: 500; }

/* Interactive Campus */
.campus-map { position: relative; height: 200px; background: rgba(0,0,0,0.3); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); overflow: hidden; display: flex; align-items: center; justify-content: center; }
.room-node { position: absolute; width: 14px; height: 14px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 10px #22c55e; cursor: pointer; transition: transform 0.2s; }
.room-node:hover { transform: scale(1.5); }
.room-node.occupied { background: #ef4444; box-shadow: 0 0 10px #ef4444; }

.btn-ai { background: linear-gradient(135deg, #8b5cf6, #d946ef); color: white; border: none; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.8rem; box-shadow: 0 4px 15px rgba(217, 70, 239, 0.3); }
.btn-ai:hover { color: white; background: linear-gradient(135deg, #7c3aed, #c026d3); box-shadow: 0 6px 20px rgba(217, 70, 239, 0.5); }
</style>

<!-- Includ chart.js matrix plugin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@2.0.1/dist/chartjs-chart-matrix.min.js"></script>
@endpush

@section('content')
<div class="smart-center-hub">
    <div class="sc-title">
        <i class="bi bi-cpu"></i> Centre de Décision Intelligent (IA)
    </div>
    
    <div class="row g-4">
        
        <!-- Assistant Vocal & Actions IA -->
        <div class="col-lg-4">
            <div class="sc-card" style="height: 100%;">
                <div class="sc-header"><i class="bi bi-mic-fill"></i> Assistant Vocal Admin</div>
                <div class="voice-assistant">
                    <button class="mic-btn" id="micBtn" onclick="toggleVoice()"><i class="bi bi-mic"></i></button>
                    <div class="mt-4 text-muted small">Cliquez et dites : "Générer l'emploi du temps" ou "Qui sont les absents ?"</div>
                    <div class="ai-response" id="aiResponse">Prêt à vous écouter...</div>
                </div>
                
                <hr style="border-color: rgba(255,255,255,0.1); margin: 24px 0;">
                
                <div class="sc-header"><i class="bi bi-magic"></i> Actions Automatisées</div>
                <div class="d-grid gap-2">
                    <button class="btn btn-ai" onclick="simulateAI('Générer emploi du temps')">
                        <i class="bi bi-calendar2-range me-2"></i> Générer Emploi du Temps IA
                    </button>
                    <button class="btn btn-outline-info text-start border-0 text-white" style="background:rgba(56,189,248,0.1)">
                        <i class="bi bi-shield-check me-2 text-info"></i> Lancer Audit de Fraude
                    </button>
                </div>
            </div>
        </div>

        <!-- Détection Anomalies & Score -->
        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="sc-card" style="height: 100%;">
                        <div class="sc-header">
                            <div><i class="bi bi-exclamation-triangle-fill text-warning"></i> Détection d'Anomalies de Notes</div>
                        </div>
                        @foreach($anomalies as $anomaly)
                        <div class="anomaly-alert {{ $anomaly['severity'] }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="anomaly-title">{{ $anomaly['module'] }}</div>
                                <span class="badge bg-danger rounded-pill" style="font-size:0.65rem">Alerte</span>
                            </div>
                            <div class="text-white-50" style="font-size:0.75rem"><i class="bi bi-person"></i> {{ $anomaly['prof'] }}</div>
                            <div class="anomaly-desc">{{ $anomaly['description'] }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="sc-card" style="height: 100%;">
                        <div class="sc-header"><i class="bi bi-trophy-fill text-warning"></i> Score Global Étudiant</div>
                        <div style="font-size:0.7rem; color:#94a3b8; margin-bottom: 12px;">Notes (50%) | Présence (20%) | Projets (20%) | Participation (10%)</div>
                        
                        @foreach($topStudents as $idx => $student)
                        <div class="score-row">
                            <div class="d-flex align-items-center gap-3">
                                <div class="score-avatar">{{ substr($student->user->name ?? '?', 0, 2) }}</div>
                                <div>
                                    <div style="font-size:0.85rem; font-weight:600;">{{ $student->user->name }}</div>
                                    <div style="font-size:0.7rem; color:#94a3b8;">{{ $student->group?->filiere?->name }}</div>
                                </div>
                            </div>
                            <div class="score-badge {{ $idx === 0 ? 'gold' : ($idx === 1 ? 'silver' : '') }}" style="{{ $idx > 1 ? 'background:rgba(255,255,255,0.1); color:#cbd5e1;' : '' }}">
                                {{ $student->score_details['global'] }} / 100
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <!-- Heatmap -->
        <div class="col-lg-6">
            <div class="sc-card">
                <div class="sc-header"><i class="bi bi-grid-3x3-gap-fill text-danger"></i> Heatmap des Absences</div>
                <div style="height: 250px;">
                    <canvas id="heatmapChart"></canvas>
                </div>
                <div class="text-center mt-2" style="font-size:0.7rem; color:#94a3b8;">Zones rouges = Haut risque d'absentéisme (Jours vs Modules)</div>
            </div>
        </div>

        <!-- Campus interactif -->
        <div class="col-lg-6">
            <div class="sc-card">
                <div class="sc-header d-flex justify-content-between">
                    <span><i class="bi bi-map-fill text-success"></i> Campus Numérique Interactif</span>
                    <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-broadcast"></i> Live</span>
                </div>
                <div class="campus-map" id="campusMap">
                    <!-- Nodes added by JS -->
                    <div style="position:absolute; bottom:10px; left:10px; display:flex; gap:10px; font-size:0.7rem;">
                        <span style="color:#22c55e;"><i class="bi bi-circle-fill"></i> Salle Libre</span>
                        <span style="color:#ef4444;"><i class="bi bi-circle-fill"></i> Salle Occupée</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jumeau Numérique / Simulation ERP -->
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="sc-card" style="border-color: rgba(139, 92, 246, 0.4);">
                <div class="sc-header"><i class="bi bi-boxes" style="color:#8b5cf6"></i> Jumeau Numérique (Simulation)</div>
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div style="font-size:0.85rem; color:#cbd5e1; margin-bottom: 10px;">Scénario de simulation :</div>
                        <select class="form-select bg-dark text-white border-secondary mb-3" onchange="runSimulation(this.value)">
                            <option value="ia">Ouvrir filière : Intelligence Artificielle</option>
                            <option value="cyber">Ouvrir filière : Cybersécurité</option>
                        </select>
                        <button class="btn btn-outline-primary w-100 btn-sm"><i class="bi bi-play-fill"></i> Exécuter Simulation</button>
                    </div>
                    <div class="col-md-9">
                        <div class="row g-3" id="simResults">
                            <div class="col-3"><div class="twin-stat"><div class="twin-val" id="simRooms">4</div><div class="twin-lbl">Salles Requises</div></div></div>
                            <div class="col-3"><div class="twin-stat"><div class="twin-val" id="simProfs">6</div><div class="twin-lbl">Profs Requis</div></div></div>
                            <div class="col-3"><div class="twin-stat"><div class="twin-val text-warning" id="simBudget">12.5M</div><div class="twin-lbl">Budget Estimé</div></div></div>
                            <div class="col-3"><div class="twin-stat"><div class="twin-val text-danger" id="simImpact">+15%</div><div class="twin-lbl">Impact Occupation</div></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// --- Voice Assistant Simulation ---
let isListening = false;
function toggleVoice() {
    const btn = document.getElementById('micBtn');
    const response = document.getElementById('aiResponse');
    
    if(!isListening) {
        btn.classList.add('listening');
        response.innerHTML = 'Écoute en cours... Parlez maintenant.';
        isListening = true;
        
        // Simuler la fin de l'écoute après 3 secondes
        setTimeout(() => {
            btn.classList.remove('listening');
            response.innerHTML = 'Traitement audio... <i class="bi bi-hourglass-split"></i>';
            simulateAI('générer emploi du temps');
            isListening = false;
        }, 3000);
    }
}

function simulateAI(query) {
    const responseDiv = document.getElementById('aiResponse');
    responseDiv.innerHTML = '<span class="spinner-border spinner-border-sm text-info"></span> Analyse de la requête par le LLM...';
    
    fetch('{{ route("admin.smart-center.simulate") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ query: query })
    })
    .then(res => res.json())
    .then(data => {
        responseDiv.innerHTML = `<span class="text-${data.type === 'success' ? 'success' : 'info'}"><i class="bi bi-check-circle-fill"></i> ${data.message}</span>`;
    })
    .catch(err => {
        responseDiv.innerHTML = '<span class="text-danger">Erreur de connexion à l\'IA.</span>';
    });
}

// --- Digital Twin Simulation Data ---
const simData = @json($simulations);
function runSimulation(type) {
    const data = type === 'ia' ? simData.intelligence_artificielle : simData.cybersecurite;
    
    // Animation fade out in
    const res = document.getElementById('simResults');
    res.style.opacity = '0.3';
    
    setTimeout(() => {
        document.getElementById('simRooms').innerText = data.salles_requises;
        document.getElementById('simProfs').innerText = data.profs_requis;
        document.getElementById('simBudget').innerText = data.budget_estime;
        document.getElementById('simImpact').innerText = data.impact_occupation;
        res.style.opacity = '1';
    }, 400);
}

// --- Interactive Campus Map Simulation ---
const map = document.getElementById('campusMap');
for(let i=0; i<15; i++) {
    const node = document.createElement('div');
    node.className = 'room-node ' + (Math.random() > 0.6 ? 'occupied' : '');
    node.style.left = (10 + Math.random() * 80) + '%';
    node.style.top = (10 + Math.random() * 80) + '%';
    node.title = 'Salle ' + (i+1);
    map.appendChild(node);
}

// --- Heatmap Chart ---
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('heatmapChart').getContext('2d');
    
    // Setup heatmap data
    const rawData = @json($heatmapData);
    
    // We use a bubble chart as a simplified heatmap/matrix since chartjs-matrix requires complex parsing
    // To keep it simple and beautiful:
    new Chart(ctx, {
        type: 'bubble',
        data: {
            datasets: [{
                label: 'Absences',
                data: rawData.map(d => ({
                    x: d.x,
                    y: d.y,
                    r: d.v * 1.5 // size based on value
                })),
                backgroundColor: function(context) {
                    const value = context.raw ? context.raw.r / 1.5 : 0;
                    if (value > 15) return 'rgba(239, 68, 68, 0.8)'; // Red
                    if (value > 8) return 'rgba(245, 158, 11, 0.8)'; // Orange
                    return 'rgba(34, 197, 94, 0.8)'; // Green
                },
                borderColor: 'transparent'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) { return 'Absences: ' + (ctx.raw.r / 1.5); }
                    }
                }
            },
            scales: {
                x: {
                    ticks: { callback: function(val, idx) { return ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi'][idx]; }, color: '#94a3b8' },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                },
                y: {
                    ticks: { callback: function(val, idx) { return 'Mod. ' + (idx+1); }, color: '#94a3b8' },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                }
            }
        }
    });
});
</script>
@endpush
