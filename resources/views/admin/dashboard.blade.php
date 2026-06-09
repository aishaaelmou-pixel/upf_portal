@extends('layouts.app')
@section('page-title', 'Administration')
@section('breadcrumb')<span class="current">Tableau de bord</span>@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('header-actions')
    <a href="{{ route('admin.requests.index') }}" class="btn btn-upf btn-sm">
        <i class="bi bi-inbox me-1"></i> Demandes ({{ $stats['pending_requests'] }})
    </a>
@endsection
@section('content')

<style>
.dashboard-grid { display: grid; gap: 16px; }
.stats-mega { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin-bottom: 20px; }
.mega-stat {
    background: var(--upf-surface-alt, #fff); border-radius: 12px; padding: 16px; position: relative; overflow: hidden;
    border: 1px solid var(--upf-border, #e2e8f0); transition: transform .2s, box-shadow .2s;
}
.mega-stat:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
.mega-stat::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background: var(--ms-color); }
.mega-stat .ms-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:10px; font-size:1.1rem; background: var(--ms-bg); color: var(--ms-color); }
.mega-stat .ms-val { font-size:1.5rem; font-weight:700; color: var(--upf-text, #1e293b); line-height:1; }
.mega-stat .ms-lbl { font-size:.72rem; color: var(--upf-text-muted, #64748b); margin-top:2px; }

.notif-item { display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
.notif-item:last-child { border-bottom: none; }
.notif-dot { width:8px; height:8px; border-radius:50%; background:#2B4C8C; margin-top:6px; flex-shrink:0; }
.notif-title { font-weight:600; font-size:.85rem; color:#1e293b; }
.notif-meta { font-size:.72rem; color:#94a3b8; }

.cal-event { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
.cal-event:last-child { border-bottom:none; }
.cal-date { width:42px; height:42px; border-radius:8px; display:flex; flex-direction:column; align-items:center; justify-content:center; font-weight:700; font-size:.85rem; line-height:1; }
.cal-date small { font-size:.6rem; font-weight:400; }

.risk-row { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f1f5f9; }
.risk-row:last-child { border-bottom: none; }
.risk-avatar { width:32px; height:32px; border-radius:50%; background:linear-gradient(135deg,#dc2626,#ef4444); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:.75rem; flex-shrink:0; }
.risk-bar { height:6px; border-radius:3px; flex:1; background:#fee2e2; overflow:hidden; }
.risk-bar-fill { height:100%; border-radius:3px; }

[data-theme="dark"] .mega-stat { background:#1e293b; border-color:#334155; }
[data-theme="dark"] .mega-stat .ms-val { color:#f1f5f9; }
</style>

<div class="welcome-banner">
    <h2>🎓 Panneau d'administration</h2>
    <p>Vue d'ensemble complète de l'établissement — Gestion centralisée UPF Portal</p>
</div>

{{-- ===== STATS MÉGA-GRILLE ===== --}}
<div class="stats-mega">
    @foreach([
        ['Étudiants',        $stats['students'],        '#2B4C8C', 'rgba(43,76,140,.1)',   'bi-people-fill'],
        ['Professeurs',      $stats['professors'],      '#7c3aed', 'rgba(124,58,237,.1)',  'bi-person-workspace'],
        ['Filières',         $stats['filieres'],        '#0f766e', 'rgba(15,118,110,.1)',  'bi-diagram-3-fill'],
        ['Modules',          $stats['modules'],         '#b45309', 'rgba(180,83,9,.1)',    'bi-book-fill'],
        ['Absences Auj.',    $stats['absences_today'],  '#dc2626', 'rgba(220,38,38,.1)',   'bi-calendar-x-fill'],
        ['Taux Présence',    $stats['presence_rate'].'%', '#0f766e', 'rgba(15,118,110,.1)', 'bi-person-check-fill'],
        ['Moy. Générale',    $stats['avg_grade'].'/20', '#2B4C8C', 'rgba(43,76,140,.1)',   'bi-graph-up-arrow'],
        ['Étudiants à Risque', $stats['at_risk_count'], '#dc2626', 'rgba(220,38,38,.1)',   'bi-exclamation-triangle-fill'],
        ['Taux Réussite',    $stats['success_rate'].'%', '#0f766e', 'rgba(15,118,110,.1)', 'bi-trophy-fill'],
        ['Taux Échec',       $stats['failure_rate'].'%', '#9f1239', 'rgba(159,18,57,.1)',  'bi-x-octagon-fill'],
        ['Salles',           $stats['rooms'],           '#64748b', 'rgba(100,116,139,.1)', 'bi-building'],
        ['Demandes',         $stats['pending_requests'],'#b45309', 'rgba(180,83,9,.1)',    'bi-hourglass-split'],
    ] as $s)
    <div class="mega-stat" style="--ms-color:{{ $s[2] }};--ms-bg:{{ $s[3] }}">
        <div class="ms-icon"><i class="bi {{ $s[4] }}"></i></div>
        <div class="ms-val">{{ $s[1] }}</div>
        <div class="ms-lbl">{{ $s[0] }}</div>
    </div>
    @endforeach
</div>

{{-- ===== GRAPHIQUES LIGNE 1 ===== --}}
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card-app" style="height:100%">
            <div class="card-head"><i class="bi bi-pie-chart"></i> Demandes par statut</div>
            <div class="card-body"><canvas id="requestsChart" height="200"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-app" style="height:100%">
            <div class="card-head"><i class="bi bi-bar-chart-fill"></i> Performance Filières</div>
            <div class="card-body"><canvas id="filiereChart" height="200"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-app" style="height:100%">
            <div class="card-head"><i class="bi bi-calendar-week"></i> Absences (7 jours)</div>
            <div class="card-body"><canvas id="absencesWeekChart" height="200"></canvas></div>
        </div>
    </div>
</div>

{{-- ===== NOTIFICATIONS + CALENDRIER ===== --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card-app" style="height:100%">
            <div class="card-head d-flex justify-content-between">
                <span><i class="bi bi-bell-fill text-warning"></i> Notifications Importantes</span>
                <span class="badge bg-danger">{{ $importantNotifications->count() }}</span>
            </div>
            <div class="card-body" style="max-height:280px;overflow-y:auto">
                @forelse($importantNotifications as $notif)
                <div class="notif-item">
                    <div class="notif-dot"></div>
                    <div>
                        <div class="notif-title">{{ $notif->title }}</div>
                        <div class="notif-meta">{{ Str::limit($notif->message, 60) }} · {{ $notif->created_at?->diffForHumans() }}</div>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center small py-3"><i class="bi bi-check-circle"></i> Aucune notification en attente</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-app" style="height:100%">
            <div class="card-head"><i class="bi bi-calendar3-event text-primary"></i> Calendrier Académique</div>
            <div class="card-body" style="max-height:280px;overflow-y:auto">
                @foreach($calendarEvents as $ev)
                <div class="cal-event">
                    @php
                        $dt = \Carbon\Carbon::parse($ev['date']);
                        $colors = ['info'=>'#2B4C8C','danger'=>'#dc2626','success'=>'#0f766e','primary'=>'#7c3aed','warning'=>'#b45309'];
                        $c = $colors[$ev['type']] ?? '#64748b';
                    @endphp
                    <div class="cal-date" style="background:{{ $c }}15;color:{{ $c }}">
                        {{ $dt->format('d') }}
                        <small>{{ strtoupper($dt->format('M')) }}</small>
                    </div>
                    <div>
                        <div class="fw-semibold" style="font-size:.85rem">{{ $ev['title'] }}</div>
                        <div class="text-muted" style="font-size:.72rem">{{ $dt->translatedFormat('l d F Y') }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ===== ÉTUDIANTS À RISQUE ===== --}}
@if(count($atRiskDetails) > 0)
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card-app">
            <div class="card-head d-flex justify-content-between">
                <span><i class="bi bi-exclamation-triangle-fill text-danger"></i> Étudiants à Risque d'Échec (IA)</span>
                <span class="badge bg-danger">{{ $stats['at_risk_count'] }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-app mb-0">
                    <thead>
                        <tr><th>Étudiant</th><th>Filière</th><th>Moyenne</th><th>Absences</th><th>Niveau de Risque</th><th>Action IA</th></tr>
                    </thead>
                    <tbody>
                        @foreach($atRiskDetails as $rs)
                        @php
                            $pct = min(100, max(0, ($rs->avg_grade / 20) * 100));
                            $riskLevel = $rs->avg_grade < 5 ? '🔴 Critique' : ($rs->avg_grade < 8 ? '🟠 Élevé' : '🟡 Modéré');
                            $barColor = $rs->avg_grade < 5 ? '#dc2626' : ($rs->avg_grade < 8 ? '#f59e0b' : '#eab308');
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="risk-avatar">{{ strtoupper(substr($rs->user->name ?? 'E', 0, 2)) }}</div>
                                    <div>
                                        <strong style="font-size:.85rem">{{ $rs->user->name ?? '—' }}</strong>
                                        <div class="text-muted" style="font-size:.7rem">{{ $rs->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $rs->group?->filiere?->name ?? '—' }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold" style="color:{{ $barColor }}">{{ $rs->avg_grade }}/20</span>
                                    <div class="risk-bar" style="width:60px">
                                        <div class="risk-bar-fill" style="width:{{ $pct }}%;background:{{ $barColor }}"></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-warning bg-opacity-20 text-warning">{{ $rs->absence_count }} abs.</span></td>
                            <td><span class="fw-semibold" style="font-size:.8rem">{{ $riskLevel }}</span></td>
                            <td>
                                <a href="{{ route('admin.premium.index', ['tab'=>'analytics']) }}" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-robot me-1"></i>Analyser
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

{{-- ===== DEMANDES + ANALYTICS ===== --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card-app">
            <div class="card-head d-flex justify-content-between">
                <span><i class="bi bi-inbox-fill"></i> Demandes récentes</span>
                <a href="{{ route('admin.requests.index') }}" class="btn btn-sm btn-outline-primary">Tout voir</a>
            </div>
            <div class="table-responsive">
                <table class="table table-app mb-0">
                    <thead><tr><th>Utilisateur</th><th>Type</th><th>Statut</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                        @foreach($recentRequests as $req)
                        <tr>
                            <td><strong>{{ $req->user->name }}</strong><small class="d-block text-muted">{{ $req->user->email }}</small></td>
                            <td>{{ \App\Models\AdminRequest::$types[$req->type] ?? $req->type }}</td>
                            <td><span class="badge-status badge-{{ $req->status }}">{{ $req->status }}</span></td>
                            <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>
                            <td>@if($req->status === 'pending')<a href="{{ route('admin.requests.index') }}" class="btn btn-sm btn-upf">Traiter</a>@endif</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-app" style="height:100%">
            <div class="card-head"><i class="bi bi-bar-chart"></i> Modules Top Notes</div>
            <div class="card-body"><canvas id="advancedAnalyticsChart" height="200"></canvas></div>
        </div>
    </div>
</div>

{{-- ===== ACTIVITÉ EN TEMPS RÉEL + ACCÈS RAPIDE PREMIUM ===== --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-activity"></i> Activité utilisateurs (live)</div>
            <div class="card-body"><canvas id="realTimeChart" height="180"></canvas></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-stars text-warning"></i> Accès Rapide Premium</div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach([
                        ['tab'=>'students',      'icon'=>'bi-mortarboard-fill',      'label'=>'Gestion Étudiants',   'color'=>'#2B4C8C'],
                        ['tab'=>'professors',    'icon'=>'bi-person-workspace',      'label'=>'Gestion Professeurs', 'color'=>'#7c3aed'],
                        ['tab'=>'exams',         'icon'=>'bi-pencil-square',         'label'=>'Examens & Notes',     'color'=>'#b45309'],
                        ['tab'=>'finance',       'icon'=>'bi-cash-coin',             'label'=>'Finance',             'color'=>'#0f766e'],
                        ['tab'=>'analytics',     'icon'=>'bi-graph-up-arrow',        'label'=>'Analytics & IA',      'color'=>'#dc2626'],
                        ['tab'=>'communication', 'icon'=>'bi-megaphone-fill',        'label'=>'Communication',       'color'=>'#64748b'],
                        ['tab'=>'documents',     'icon'=>'bi-file-earmark-pdf-fill', 'label'=>'Documents PDF',       'color'=>'#7c3aed'],
                        ['tab'=>'security',      'icon'=>'bi-shield-lock-fill',      'label'=>'Sécurité & 2FA',      'color'=>'#0f766e'],
                    ] as $link)
                    <div class="col-6 col-md-3">
                        <a href="{{ route('admin.premium.index', ['tab' => $link['tab']]) }}" class="d-block text-center text-decoration-none p-3 rounded-3" 
                           style="background:{{ $link['color'] }}10;border:1px solid {{ $link['color'] }}25;transition:all .2s"
                           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px {{ $link['color'] }}30'"
                           onmouseout="this.style.transform='';this.style.boxShadow=''">
                            <i class="bi {{ $link['icon'] }} d-block mb-1" style="font-size:1.4rem;color:{{ $link['color'] }}"></i>
                            <div style="font-size:.72rem;font-weight:600;color:{{ $link['color'] }}">{{ $link['label'] }}</div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
const dashboardPalette = {
    primary: '#2B4C8C',
    accent: '#64748B',
    success: '#0F766E',
    warning: '#B7791F',
    danger: '#9F1239'
};

// Demandes par statut
new Chart(document.getElementById('requestsChart'), {
    type: 'doughnut',
    data: {
        labels: ['En attente', 'Approuvées', 'Refusées'],
        datasets: [{
            data: [@json($requestsByStatus['pending']), @json($requestsByStatus['approved']), @json($requestsByStatus['rejected'])],
            backgroundColor: [dashboardPalette.warning, dashboardPalette.success, dashboardPalette.danger],
            borderWidth: 0,
        }]
    },
    options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } } } }
});

// Performance par filière
new Chart(document.getElementById('filiereChart'), {
    type: 'bar',
    data: {
        labels: @json($filiereStats->pluck('name')),
        datasets: [{
            label: 'Moyenne /20',
            data: @json($filiereStats->pluck('avg')),
            backgroundColor: 'rgba(43,76,140,0.7)',
            borderRadius: 6, borderSkipped: false,
        }]
    },
    options: { responsive: true, scales: { y: { min: 0, max: 20, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }, plugins: { legend: { display: false } } }
});

// Absences 7 jours
new Chart(document.getElementById('absencesWeekChart'), {
    type: 'line',
    data: {
        labels: @json(collect($absencesByDay)->pluck('label')),
        datasets: [{
            label: 'Absences',
            data: @json(collect($absencesByDay)->pluck('count')),
            borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,0.1)',
            fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#dc2626',
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } }, plugins: { legend: { display: false } } }
});

// Modules top notes
new Chart(document.getElementById('advancedAnalyticsChart'), {
    type: 'bar',
    data: {
        labels: @json($topModules->pluck('label')),
        datasets: [{
            label: 'Notes saisies',
            data: @json($topModules->pluck('count')),
            backgroundColor: dashboardPalette.primary,
            borderRadius: 6,
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

// Activité temps réel
const ctx = document.getElementById('realTimeChart').getContext('2d');
const realTimeChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: Array.from({ length: 20 }, (_, i) => i + 1),
        datasets: [{
            label: 'Activité',
            data: Array(20).fill(0),
            borderColor: dashboardPalette.accent,
            backgroundColor: 'rgba(100,116,139,0.1)',
            fill: true, tension: 0.4,
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true, max: 100 } }, plugins: { legend: { display: false } } }
});
setInterval(() => {
    const newVal = Math.floor(Math.random() * 100);
    realTimeChart.data.datasets[0].data.push(newVal);
    realTimeChart.data.datasets[0].data.shift();
    realTimeChart.update();
}, 2000);
</script>
@endpush
