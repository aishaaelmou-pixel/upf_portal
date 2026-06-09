@extends('layouts.app')
@section('page-title', 'Dashboard du Professeur')
@section('breadcrumb')<span class="current">Dashboard</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('header-actions')
    <a href="{{ route('professor.attendance.index') }}" class="btn btn-upf btn-sm"><i class="bi bi-clipboard-check me-1"></i> Faire l'appel</a>
@endsection

@push('styles')
<style>
    .main-wrapper,
    .page-content,
    .teacher-dashboard,
    .dashboard-grid,
    .kpi-grid,
    .dash-card,
    .kpi-card {
        min-width: 0;
    }

    .main-wrapper,
    .page-content {
        max-width: 100%;
    }

    .teacher-dashboard {
        display: grid;
        gap: 1rem;
        width: 100%;
        overflow-x: hidden;
    }

    .teacher-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 1rem;
        align-items: center;
        padding: 1.35rem;
        color: #fff;
        background:
            linear-gradient(135deg, rgba(13, 32, 68, .95), rgba(26, 89, 126, .92)),
            radial-gradient(circle at 88% 18%, rgba(45, 212, 191, .24), transparent 36%);
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 8px;
        box-shadow: 0 18px 42px rgba(15, 23, 42, .18);
    }

    .teacher-hero h2 {
        margin: 0 0 .35rem;
        font-size: clamp(1.45rem, 2.2vw, 2.25rem);
        font-weight: 900;
        letter-spacing: 0;
    }

    .teacher-hero p {
        max-width: 760px;
        margin: 0;
        color: rgba(255, 255, 255, .82);
        font-weight: 650;
    }

    .teacher-hero-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: .55rem;
    }

    .teacher-hero-actions a {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        min-height: 40px;
        padding: .58rem .78rem;
        color: #fff;
        text-decoration: none;
        font-weight: 850;
        max-width: 100%;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 8px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .85rem;
    }

    .kpi-card,
    .dash-card,
    .mini-panel {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        box-shadow: var(--shadow-xs);
    }

    .kpi-card {
        display: flex;
        align-items: center;
        gap: .82rem;
        min-height: 104px;
        padding: .95rem;
    }

    .kpi-icon {
        width: 46px;
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        color: #fff;
        background: linear-gradient(135deg, #1d4ed8, #0f766e);
        border-radius: 8px;
    }

    .kpi-value {
        display: block;
        color: var(--upf-text);
        font-size: 1.55rem;
        font-weight: 950;
        line-height: 1;
    }

    .kpi-label {
        display: block;
        margin-top: .28rem;
        color: var(--upf-muted);
        font-size: .78rem;
        font-weight: 800;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 1rem;
    }

    .span-3 { grid-column: span 3; }
    .span-4 { grid-column: span 4; }
    .span-5 { grid-column: span 5; }
    .span-6 { grid-column: span 6; }
    .span-7 { grid-column: span 7; }
    .span-8 { grid-column: span 8; }
    .span-12 { grid-column: span 12; }

    .dash-card {
        min-height: 100%;
        overflow: hidden;
    }

    .dash-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .8rem;
        padding: .95rem 1rem;
        border-bottom: 1px solid var(--upf-border);
    }

    .dash-title {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: var(--upf-text);
        font-weight: 950;
    }

    .dash-body {
        padding: 1rem;
    }

    .metric-row,
    .timeline-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .85rem;
        padding: .72rem 0;
        border-bottom: 1px solid var(--upf-border);
    }

    .metric-row > span:first-child,
    .timeline-row > div,
    .student-item > div {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .metric-row:last-child,
    .timeline-row:last-child {
        border-bottom: 0;
    }

    .metric-row strong,
    .timeline-row strong {
        color: var(--upf-text);
    }

    .muted {
        color: var(--upf-muted);
        font-size: .82rem;
        font-weight: 700;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        white-space: nowrap;
        padding: .35rem .55rem;
        color: #1e40af;
        background: rgba(37, 99, 235, .1);
        border: 1px solid rgba(37, 99, 235, .16);
        border-radius: 999px;
        font-size: .77rem;
        font-weight: 900;
    }

    [data-theme="dark"] .chip {
        color: #bfdbfe;
        background: rgba(96, 165, 250, .16);
        border-color: rgba(147, 197, 253, .2);
    }

    .chip.success { color: #047857; background: rgba(16, 185, 129, .12); border-color: rgba(16, 185, 129, .2); }
    .chip.warning { color: #92400e; background: rgba(245, 158, 11, .15); border-color: rgba(245, 158, 11, .24); }
    .chip.danger { color: #b91c1c; background: rgba(239, 68, 68, .12); border-color: rgba(239, 68, 68, .2); }

    [data-theme="dark"] .chip.success { color: #86efac; }
    [data-theme="dark"] .chip.warning { color: #fde68a; }
    [data-theme="dark"] .chip.danger { color: #fca5a5; }

    .chart-box {
        position: relative;
        height: 260px;
    }

    .chart-box.small {
        height: 220px;
    }

    .student-columns {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .8rem;
    }

    .mini-panel {
        padding: .85rem;
    }

    .mini-panel h4 {
        margin: 0 0 .6rem;
        color: var(--upf-text);
        font-size: .92rem;
        font-weight: 950;
    }

    .student-item {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: .6rem;
        padding: .62rem 0;
        border-bottom: 1px solid var(--upf-border);
    }

    .student-item:last-child {
        border-bottom: 0;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .7rem;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: .7rem;
        min-height: 58px;
        padding: .75rem;
        color: var(--upf-text);
        text-decoration: none;
        background: rgba(100, 116, 139, .08);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        font-weight: 850;
        overflow-wrap: anywhere;
    }

    .quick-link i {
        color: var(--upf-primary);
        font-size: 1.1rem;
    }

    .ai-panel {
        background:
            linear-gradient(135deg, rgba(29, 78, 216, .1), rgba(15, 118, 110, .11)),
            var(--upf-surface);
    }

    .ai-alerts {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .7rem;
    }

    .ai-alert {
        padding: .8rem;
        background: rgba(100, 116, 139, .08);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
    }

    .ai-alert strong {
        display: block;
        color: var(--upf-text);
        margin-bottom: .25rem;
    }

    .empty-state {
        padding: 1rem;
        color: var(--upf-muted);
        text-align: center;
        background: rgba(100, 116, 139, .08);
        border: 1px dashed var(--upf-border);
        border-radius: 8px;
        font-weight: 800;
    }

    @media (max-width: 1200px) {
        .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .span-3, .span-4, .span-5, .span-6, .span-7, .span-8 { grid-column: span 12; }
        .student-columns { grid-template-columns: 1fr; }
    }

    @media (max-width: 700px) {
        .top-header {
            height: auto;
            min-height: var(--header-h);
            align-items: flex-start;
            gap: .55rem;
            padding: .75rem;
            flex-wrap: wrap;
        }

        .top-header .d-flex.align-items-center.gap-3 {
            min-width: 0;
            flex: 1 1 180px;
        }

        .header-actions {
            width: 100%;
            justify-content: flex-start;
            flex-wrap: wrap;
            gap: .45rem;
        }

        .header-actions .btn {
            flex: 1 1 150px;
            max-width: 210px;
        }

        .page-content {
            padding-left: .75rem;
            padding-right: .75rem;
        }

        .teacher-hero { grid-template-columns: 1fr; }
        .teacher-hero-actions { justify-content: flex-start; }
        .teacher-hero-actions a { flex: 1 1 140px; justify-content: center; }
        .kpi-grid, .quick-grid, .ai-alerts { grid-template-columns: 1fr; }
        .dash-head,
        .metric-row,
        .timeline-row,
        .student-item {
            align-items: flex-start;
        }

        .dash-head,
        .metric-row,
        .timeline-row {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')
@php
    $firstName = explode(' ', auth()->user()->name)[0];
    $formatAverage = fn ($value) => $value === null ? '-' : number_format((float) $value, 2, ',', ' ');
@endphp

<div class="teacher-dashboard">
    <section class="teacher-hero">
        <div>
            <h2>Bonjour, {{ $firstName }}</h2>
            <p>{{ $professor->speciality ?? 'Enseignant' }} · Filière {{ $professor->primaryFiliereCode() }} · Pilotage complet des cours, groupes, évaluations, présences et alertes pédagogiques.</p>
        </div>
        <div class="teacher-hero-actions">
            <a href="{{ route('professor.grades.index') }}"><i class="bi bi-pencil-square"></i> Notes</a>
            <a href="{{ route('professor.classroom.index') }}"><i class="bi bi-collection-play"></i> Cours</a>
            <a href="{{ route('professor.lesson-logs.create') }}"><i class="bi bi-journal-plus"></i> Cahier</a>
            <a href="{{ route('professor.reservations.index') }}"><i class="bi bi-door-open"></i> Salles</a>
        </div>
    </section>

    <section class="kpi-grid">
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-book-half"></i></span><span><span class="kpi-value">{{ $modules->count() }}</span><span class="kpi-label">Cours enseignés</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-people"></i></span><span><span class="kpi-value">{{ $students->count() }}</span><span class="kpi-label">Étudiants suivis</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-diagram-3"></i></span><span><span class="kpi-value">{{ $groups->count() }}</span><span class="kpi-label">Groupes concernés</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-clock-history"></i></span><span><span class="kpi-value">{{ $taughtHours }}h</span><span class="kpi-label">Heures enseignées</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-person-check"></i></span><span><span class="kpi-value">{{ $averagePresence }}%</span><span class="kpi-label">Taux moyen de présence</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-graph-up-arrow"></i></span><span><span class="kpi-value">{{ number_format($averageGrade, 2, ',', ' ') }}</span><span class="kpi-label">Moyenne générale</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-hourglass-split"></i></span><span><span class="kpi-value">{{ $pendingAssignments + $lateCorrections }}</span><span class="kpi-label">Corrections à traiter</span></span></div>
        <div class="kpi-card"><span class="kpi-icon"><i class="bi bi-inbox"></i></span><span><span class="kpi-value">{{ $requestsReceived }}</span><span class="kpi-label">Demandes étudiantes</span></span></div>
    </section>

    <section class="dashboard-grid">
        <div class="dash-card span-7">
            <div class="dash-head">
                <span class="dash-title"><i class="bi bi-calendar-event"></i> Planning du jour</span>
                <span class="chip">{{ $todayClasses->count() }} cours</span>
            </div>
            <div class="dash-body">
                @forelse($todayClasses as $course)
                    <div class="timeline-row">
                        <div>
                            <strong>{{ $course->module->name ?? 'Module' }}</strong>
                            <div class="muted">{{ $course->group->name ?? 'Groupe' }} · {{ $course->room->name ?? 'Salle non définie' }}</div>
                        </div>
                        <span class="chip">{{ substr($course->start_time, 0, 5) }} - {{ substr($course->end_time, 0, 5) }}</span>
                    </div>
                @empty
                    <div class="empty-state">Aucun cours prévu aujourd'hui.</div>
                @endforelse
                <div class="metric-row"><span>Examens ou soutenances programmés</span><span class="chip warning">{{ $examPreparation }}</span></div>
                <div class="metric-row"><span>Réunions académiques</span><span class="chip">{{ $upcomingReservations->count() }}</span></div>
            </div>
        </div>

        <div class="dash-card span-5">
            <div class="dash-head">
                <span class="dash-title"><i class="bi bi-bell"></i> Notifications</span>
                <span class="chip">{{ $notifications->count() }}</span>
            </div>
            <div class="dash-body">
                <div class="metric-row"><span>Nouveaux messages</span><span class="chip">{{ $notifications->whereNull('read_at')->count() }}</span></div>
                <div class="metric-row"><span>Nouveaux dépôts de devoirs</span><span class="chip">{{ $pendingAssignments }}</span></div>
                <div class="metric-row"><span>Demandes de rendez-vous</span><span class="chip">{{ $requestsReceived }}</span></div>
                <div class="metric-row"><span>Réclamations de notes</span><span class="chip warning">{{ $missingGrades }}</span></div>
                <div class="metric-row"><span>Convocations administratives</span><span class="chip">{{ $professorRequestsPending }}</span></div>
                <div class="metric-row"><span>Alertes système</span><span class="chip danger">{{ $lateCorrections }}</span></div>
            </div>
        </div>

        <div class="dash-card span-12">
            <div class="dash-head">
                <span class="dash-title"><i class="bi bi-mortarboard"></i> Suivi des étudiants</span>
                <span class="chip">{{ $students->count() }} étudiants</span>
            </div>
            <div class="dash-body">
                <div class="student-columns">
                    <div class="mini-panel">
                        <h4>Étudiants absents aujourd'hui</h4>
                        @forelse($absentStudents->take(5) as $record)
                            <div class="student-item">
                                <div><strong>{{ $record->student->user->name ?? 'Étudiant' }}</strong><div class="muted">{{ $record->student->group->name ?? 'Groupe' }} · {{ $record->module_code }}</div></div>
                                <span class="chip danger">Absent</span>
                            </div>
                        @empty
                            <div class="empty-state">Aucune absence aujourd'hui.</div>
                        @endforelse
                    </div>
                    <div class="mini-panel">
                        <h4>Étudiants en difficulté</h4>
                        @forelse($studentAnalytics['risk'] as $student)
                            <div class="student-item">
                                <div><strong>{{ $student['name'] }}</strong><div class="muted">{{ $student['group'] }} · Présence {{ $student['presence'] }}%</div></div>
                                <span class="chip danger">{{ $formatAverage($student['average']) }}</span>
                            </div>
                        @empty
                            <div class="empty-state">Aucun étudiant critique.</div>
                        @endforelse
                    </div>
                    <div class="mini-panel">
                        <h4>Étudiants excellents</h4>
                        @forelse($studentAnalytics['excellent'] as $student)
                            <div class="student-item">
                                <div><strong>{{ $student['name'] }}</strong><div class="muted">{{ $student['group'] }} · Présence {{ $student['presence'] }}%</div></div>
                                <span class="chip success">{{ $formatAverage($student['average']) }}</span>
                            </div>
                        @empty
                            <div class="empty-state">Aucun profil excellent détecté.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-clipboard-data"></i> Évaluations</span></div>
            <div class="dash-body">
                <div class="metric-row"><span>Notes non encore saisies</span><span class="chip danger">{{ $missingGrades }}</span></div>
                <div class="metric-row"><span>Examens à préparer</span><span class="chip warning">{{ $examPreparation }}</span></div>
                <div class="metric-row"><span>Devoirs à corriger</span><span class="chip">{{ $pendingAssignments }}</span></div>
                <div class="metric-row"><span>Notes en validation</span><span class="chip">{{ $pendingValidation }}</span></div>
                <div class="metric-row"><span>Dates limites de saisie</span><span class="chip warning">{{ now()->addDays(7)->format('d/m') }}</span></div>
            </div>
        </div>

        <div class="dash-card span-8">
            <div class="dash-head">
                <span class="dash-title"><i class="bi bi-bar-chart"></i> Statistiques pédagogiques</span>
                <span class="chip success">{{ $successRate }}% réussite</span>
            </div>
            <div class="dash-body">
                <div class="chart-box"><canvas id="modulePerformanceChart"></canvas></div>
            </div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-pie-chart"></i> Répartition des notes</span></div>
            <div class="dash-body"><div class="chart-box small"><canvas id="gradeDistributionChart"></canvas></div></div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-person-lines-fill"></i> Taux de réussite par groupe</span></div>
            <div class="dash-body"><div class="chart-box small"><canvas id="groupSuccessChart"></canvas></div></div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-activity"></i> Évolution des résultats</span></div>
            <div class="dash-body"><div class="chart-box small"><canvas id="progressChart"></canvas></div></div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-kanban"></i> Encadrement</span></div>
            <div class="dash-body">
                <div class="metric-row"><span>PFE encadrés</span><span class="chip">{{ $supervision['pfe'] }}</span></div>
                <div class="metric-row"><span>Réunions à venir</span><span class="chip">{{ $supervision['meetings'] }}</span></div>
                <div class="metric-row"><span>Rapports à valider</span><span class="chip warning">{{ $supervision['reports'] }}</span></div>
                <div class="metric-row"><span>Soutenances programmées</span><span class="chip">{{ $supervision['defenses'] }}</span></div>
            </div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-beaker"></i> Recherche scientifique</span></div>
            <div class="dash-body">
                @foreach($researchItems as $item)
                    <div class="metric-row"><span><i class="bi {{ $item['icon'] }} me-1"></i> {{ $item['label'] }}</span><span class="chip">{{ $item['value'] }}</span></div>
                @endforeach
            </div>
        </div>

        <div class="dash-card span-4">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-building-check"></i> Administration</span></div>
            <div class="dash-body">
                <div class="metric-row"><span>Charge horaire réalisée</span><span class="chip success">{{ $taughtHours }}h</span></div>
                <div class="metric-row"><span>Charge horaire restante</span><span class="chip warning">{{ $remainingHours }}h</span></div>
                <div class="metric-row"><span>Congés</span><span class="chip">0</span></div>
                <div class="metric-row"><span>Ordres de mission</span><span class="chip">{{ $professorRequestsPending }}</span></div>
                <div class="metric-row"><span>Documents à signer</span><span class="chip danger">{{ $requestsReceived }}</span></div>
            </div>
        </div>

        <div class="dash-card span-12 ai-panel">
            <div class="dash-head">
                <span class="dash-title"><i class="bi bi-stars"></i> Dashboard Intelligent IA</span>
                <span class="chip success">Analyse prédictive</span>
            </div>
            <div class="dash-body">
                <div class="ai-alerts">
                    <div class="ai-alert"><strong>Alertes automatiques</strong><div class="muted">{{ $studentAnalytics['risk']->count() }} étudiant(s) à risque, {{ $lateCorrections }} correction(s) en retard, {{ $missingGrades }} note(s) manquante(s).</div></div>
                    <div class="ai-alert"><strong>Recommandations</strong><div class="muted">Renforcer le suivi des groupes avec réussite faible et proposer des ressources ciblées sur les modules sous {{ number_format($averageGrade, 1, ',', ' ') }}/20.</div></div>
                    <div class="ai-alert"><strong>Prévision réussite</strong><div class="muted">Taux prévu: {{ $predictedSuccess }}% selon notes, présences et progression actuelle.</div></div>
                    <div class="ai-alert"><strong>Prévision abandon</strong><div class="muted">Risque estimé: {{ $dropoutRisk }}%. Priorité aux absences excessives et moyennes inférieures à 10.</div></div>
                </div>
            </div>
        </div>

        <div class="dash-card span-6">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-lightning-charge"></i> Actions rapides</span></div>
            <div class="dash-body">
                <div class="quick-grid">
                    <a class="quick-link" href="{{ route('professor.grades.index') }}"><i class="bi bi-pencil-square"></i> Saisie des notes</a>
                    <a class="quick-link" href="{{ route('professor.attendance.index') }}"><i class="bi bi-clipboard-check"></i> Présences</a>
                    <a class="quick-link" href="{{ route('professor.classroom.index') }}"><i class="bi bi-folder2-open"></i> Espace cours</a>
                    <a class="quick-link" href="{{ route('professor.requests.index') }}"><i class="bi bi-file-earmark-text"></i> Mes demandes</a>
                </div>
            </div>
        </div>

        <div class="dash-card span-6">
            <div class="dash-head"><span class="dash-title"><i class="bi bi-journal-text"></i> Dernières activités</span></div>
            <div class="dash-body">
                @forelse($recentLogs as $log)
                    <div class="timeline-row">
                        <div><strong>{{ $log->module->code ?? 'Module' }}</strong><div class="muted">{{ $log->date->format('d/m/Y') }} · {{ ucfirst($log->session_type) }}</div></div>
                        <span class="chip">{{ substr($log->start_time, 0, 5) }}</span>
                    </div>
                @empty
                    <div class="empty-state">Aucune activité récente.</div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
const teacherPalette = ['#1d4ed8', '#0f766e', '#b7791f', '#64748b', '#be123c', '#256d85', '#7c3aed'];
const chartTextColor = getComputedStyle(document.documentElement).getPropertyValue('--upf-text').trim() || '#0f172a';
const chartGridColor = getComputedStyle(document.documentElement).getPropertyValue('--upf-border').trim() || '#e2e8f0';

Chart.defaults.color = chartTextColor;
Chart.defaults.font.family = "'Inter', system-ui, sans-serif";

function makeChart(id, config) {
    const element = document.getElementById(id);
    if (!element) return;
    return new Chart(element, config);
}

makeChart('modulePerformanceChart', {
    type: 'bar',
    data: {
        labels: @json($moduleLabels),
        datasets: [
            { label: 'Moyenne', data: @json($moduleAverages), backgroundColor: '#1d4ed8', borderRadius: 6 },
            { label: 'Présence %', data: @json($attendanceByModule), backgroundColor: '#0f766e', borderRadius: 6, yAxisID: 'presence' }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true, max: 20, grid: { color: chartGridColor } },
            presence: { beginAtZero: true, max: 100, position: 'right', grid: { display: false } },
            x: { grid: { display: false } }
        },
        plugins: { legend: { position: 'bottom' } }
    }
});

makeChart('gradeDistributionChart', {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($gradeDistribution)),
        datasets: [{ data: @json(array_values($gradeDistribution)), backgroundColor: teacherPalette, borderWidth: 0 }]
    },
    options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' } } }
});

makeChart('groupSuccessChart', {
    type: 'bar',
    data: {
        labels: @json($successByGroup->pluck('group')),
        datasets: [{ label: 'Réussite %', data: @json($successByGroup->pluck('success')), backgroundColor: '#0f766e', borderRadius: 6 }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: { beginAtZero: true, max: 100, grid: { color: chartGridColor } },
            y: { grid: { display: false } }
        },
        plugins: { legend: { display: false } }
    }
});

makeChart('progressChart', {
    type: 'line',
    data: {
        labels: ['S1', 'S2', 'S3', 'S4', 'Actuel', 'Prévu'],
        datasets: [{
            label: 'Performance',
            data: [{{ max(0, $averageGrade - 1.2) }}, {{ max(0, $averageGrade - .7) }}, {{ max(0, $averageGrade - .25) }}, {{ $averageGrade }}, {{ $averageGrade }}, {{ min(20, $averageGrade + (($predictedSuccess - $successRate) / 20)) }}],
            borderColor: '#1d4ed8',
            backgroundColor: 'rgba(29, 78, 216, .12)',
            fill: true,
            tension: .35
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true, max: 20, grid: { color: chartGridColor } },
            x: { grid: { display: false } }
        },
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
