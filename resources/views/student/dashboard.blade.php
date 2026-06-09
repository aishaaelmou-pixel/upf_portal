@extends('layouts.app')
@section('title', 'Espace Étudiant')
@section('page-title', 'Tableau de bord')
@section('breadcrumb')
    <span class="current">Accueil</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection
@section('header-actions')
    <a href="{{ route('student.requests.create') }}" class="btn btn-upf btn-sm"><i class="bi bi-plus-lg me-1"></i> Nouvelle demande</a>
@endsection

@push('styles')
<style>
    .daily-quote-card {
        background: linear-gradient(135deg, #fff7ed 0%, #fffbeb 100%) !important;
        border: 1px solid #fbbf24 !important;
        box-shadow: 0 12px 28px rgba(146, 64, 14, .10);
    }

    .daily-quote-card .card-head {
        border-bottom: 1px solid rgba(146, 64, 14, .18) !important;
        color: #7c2d12 !important;
        font-weight: 900;
    }

    .daily-quote-card .card-head span,
    .daily-quote-card .card-head i {
        color: #7c2d12 !important;
    }

    .daily-quote-text {
        font-size: .98rem;
        font-style: italic;
        color: #7c2d12;
        line-height: 1.65;
        border-left: 4px solid #d97706;
        padding-left: 16px;
        margin-bottom: 1rem;
    }

    .daily-quote-author {
        font-size: .82rem;
        font-weight: 850;
        color: #92400e;
    }

    [data-theme="dark"] .daily-quote-card {
        background: linear-gradient(135deg, #172033 0%, #1f2937 100%) !important;
        border-color: #475569 !important;
        box-shadow: 0 14px 34px rgba(0, 0, 0, .28);
    }

    [data-theme="dark"] .daily-quote-card .card-head {
        border-bottom-color: rgba(148, 163, 184, .22) !important;
        color: #f8fafc !important;
    }

    [data-theme="dark"] .daily-quote-card .card-head span,
    [data-theme="dark"] .daily-quote-card .card-head i {
        color: #facc15 !important;
    }

    [data-theme="dark"] .daily-quote-text {
        color: #f8fafc;
        border-left-color: #facc15;
    }

    [data-theme="dark"] .daily-quote-author {
        color: #fde68a;
    }
</style>
@endpush

@section('content')

<!-- Premium Welcome Banner -->
<div class="dashboard-hero mb-4">
    <div class="welcome-text" style="flex: 1; min-width: 300px;">
        <h2 style="font-weight: 700; margin-bottom: 6px; font-size: 1.75rem; letter-spacing: -0.5px;">Bonjour, {{ explode(' ', auth()->user()->name)[0] }}</h2>
        <div style="opacity: 0.85; font-size: 0.9rem; line-height: 1.5; font-weight: 300;">
            <p class="mb-0">Étudiant en {{ $student->group->filiere->name ?? 'Génie Informatique' }}</p>
            <p class="mb-0">Semestre {{ $student->group->semester ?? 1 }} &middot; Groupe {{ $student->group->name }}</p>
            <p class="mb-0">Année universitaire {{ date('Y') }}/{{ date('Y')+1 }}</p>
        </div>
    </div>
    
    <div class="welcome-stats d-flex align-items-center gap-4 flex-wrap" style="background: rgba(255,255,255,0.06); padding: 16px 24px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
        
        <!-- Objectif Personnel -->
        <div class="d-flex align-items-start gap-3">
            <div class="hero-icon" style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="bi bi-bullseye"></i>
            </div>
            <div>
                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.8; margin-bottom: 2px;">Objectif personnel</div>
                <div style="font-size: 1.25rem; font-weight: 700; margin-bottom: 6px;">{{ number_format($targetGrade, 2) }} <span style="font-size: 0.85rem; font-weight: 400; opacity: 0.7;">/ 20</span></div>
                <div class="progress" style="height: 4px; background: rgba(255,255,255,0.2); border-radius: 2px; width: 140px;">
                    <div class="progress-bar bg-warning" style="width: {{ $goalProgress }}%"></div>
                </div>
                <div style="font-size: 0.65rem; margin-top: 4px; opacity: 0.8;">Progression : {{ number_format($goalProgress, 1) }}%</div>
            </div>
        </div>

        <div style="width: 1px; height: 60px; background: rgba(255,255,255,0.15); margin: 0 8px;"></div>
        
        <!-- Classement -->
        <div class="d-flex align-items-start gap-3">
            <div class="hero-icon" style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="bi bi-trophy-fill"></i>
            </div>
            <div>
                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.8; margin-bottom: 2px;">Classement groupe</div>
                <div style="font-size: 1.25rem; font-weight: 700; margin-bottom: 2px;">{{ $rank }} <span style="font-size: 0.85rem; font-weight: 400; opacity: 0.7;">/ {{ $totalGroupStudents }}</span></div>
                <a href="{{ route('student.ranking') }}" class="text-white text-decoration-none d-flex align-items-center gap-1" style="font-size: 0.7rem; opacity: 0.8; transition: opacity 0.2s;">Voir le classement <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div style="width: 1px; height: 60px; background: rgba(255,255,255,0.15); margin: 0 8px;"></div>

        <!-- Progression -->
        <div class="d-flex align-items-start gap-3">
            <div class="hero-icon" style="width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div>
                <div style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.8; margin-bottom: 2px;">Progression semestre</div>
                <div style="font-size: 1.25rem; font-weight: 700; color: #86efac; margin-bottom: 2px;">+1.20 pts</div>
                <div style="font-size: 0.7rem; opacity: 0.8;">Depuis le début du semestre</div>
            </div>
        </div>
    </div>
</div>

<!-- Widgets Row (Row 2) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card-pro">
            <div class="icon-box text-primary" style="background: #eff6ff;"><i class="bi bi-graph-up"></i></div>
            <div class="stat-details">
                <div class="stat-val">{{ $avgGrade ? number_format($avgGrade, 2) : '-' }}</div>
                <div class="stat-lab">Moyenne générale</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card-pro">
            <div class="icon-box text-warning" style="background: #fffbeb; color: #b7791f !important;"><i class="bi bi-award"></i></div>
            <div class="stat-details">
                <div class="stat-val">{{ $rank }} <span style="font-size: 0.85rem; font-weight: 500; color: #94a3b8;">/ {{ $totalGroupStudents }}</span></div>
                <div class="stat-lab">Classement groupe</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card-pro">
            <div class="icon-box text-success" style="background: #ecfdf5; color: #0f766e !important;"><i class="bi bi-journal-check"></i></div>
            <div class="stat-details">
                <div class="stat-val">{{ $validatedModules }} <span style="font-size: 0.85rem; font-weight: 500; color: #94a3b8;">/ {{ $totalModules }}</span></div>
                <div class="stat-lab">Modules validés</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card-pro">
            <div class="icon-box text-danger" style="background: #fff7ed; color: #b45309 !important;"><i class="bi bi-shield-exclamation"></i></div>
            <div class="stat-details">
                <div class="stat-val">{{ $atRiskModulesCount }}</div>
                <div class="stat-lab">Module(s) à risque</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card-pro">
            <div class="icon-box text-secondary" style="background: #f8fafc; color: #64748b !important;"><i class="bi bi-clock-history"></i></div>
            <div class="stat-details">
                <div class="stat-val">{{ $absencesCount }}</div>
                <div class="stat-lab">Absences</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card-pro">
            <div class="icon-box text-info" style="background: #f0f9ff; color: #0284c7 !important;"><i class="bi bi-file-earmark-text"></i></div>
            <div class="stat-details">
                <div class="stat-val">{{ $pendingRequests }}</div>
                <div class="stat-lab">Demandes attente</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Bar Chart: Notes détaillées par module (CC1, CC2, Exam) -->
    <div class="col-lg-5">
        <div class="card-app h-100">
            <div class="card-head"><span><i class="bi bi-bar-chart-line text-primary"></i> Notes détaillées par module</span></div>
            <div class="card-body" style="min-height: 260px; position: relative;">
                @if(count($detailedGrades) > 0)
                    <canvas id="gradesChart" height="220"></canvas>
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center py-4">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); display: flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                            <i class="bi bi-bar-chart-line" style="font-size: 2rem; color: var(--upf-primary);"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">Aucune note disponible</h6>
                        <p class="text-muted mb-0" style="font-size: 0.78rem; max-width: 220px;">Vos résultats par module (CC1, CC2, Examen) apparaîtront ici dès qu'ils seront saisis.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Donut Chart: Répartition des notes -->
    <div class="col-lg-4">
        <div class="card-app h-100" style="display:flex; flex-direction:column;">
            <div class="card-head"><span><i class="bi bi-pie-chart-fill text-primary"></i> Répartition des notes</span></div>
            <div class="card-body d-flex flex-column justify-content-center" style="flex:1; padding: 16px 20px;">
                @php
                    $distTotal = array_sum($gradeDistData);
                    $distColors = ['#0F766E','#2B4C8C','#B45309','#B91C1C'];
                    $distFrLabels = ['Excellent (>=16)','Bien (12-15.99)','Moyen (8-11.99)','Faible (<8)'];
                    $hasGrades = $distTotal > 0;
                @endphp
                @if($hasGrades)
                <div class="d-flex align-items-center justify-content-between gap-3 h-100">
                    <div style="position:relative; flex:2; min-width:0; aspect-ratio:1/1; max-height:100%;">
                        <canvas id="gradeDistChart" style="width:100% !important; height:100% !important;"></canvas>
                        <div id="donutCenter" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none;">
                            <div style="font-size:1.25rem;font-weight:800;color:#1e293b;line-height:1;">{{ $avgGrade ? number_format($avgGrade,2) : '-' }}</div>
                            <div style="font-size:0.68rem;color:#64748b;font-weight:500;margin-top:2px;">Moyenne</div>
                        </div>
                    </div>
<div class="legend flex-1">
    @foreach($gradeDistData as $index => $value)
        <div class="d-flex align-items-center mb-2">
            <span class="legend-color" style="background-color: {{ $distColors[$index] }}; width:12px; height:12px; display:inline-block; border-radius:50%; margin-right:8px;"></span>
            <span class="legend-label">{{ $distFrLabels[$index] }}</span>
            <span class="ms-auto" style="color:var(--upf-primary);">{{ $distTotal ? number_format($value / $distTotal * 100, 1) : '0' }}%</span>
        </div>
    @endforeach
</div>
                </div>
                @else
                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center py-4">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #fefce8 0%, #fef3c7 100%); display: flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                        <i class="bi bi-pie-chart" style="font-size: 2rem; color: #f59e0b;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">Pas encore de répartition</h6>
                    <p class="text-muted mb-0" style="font-size: 0.78rem; max-width: 200px;">La distribution de vos notes sera visible une fois vos premiers résultats publiés.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Objectif Personnel -->
    <div class="col-lg-3">
        <div class="card-app h-100" style="background: linear-gradient(135deg, #1A365D 0%, #2A4365 100%); color: white; border: none; box-shadow: 0 10px 20px rgba(30,60,114,0.15);">
            <div class="card-head border-0 d-flex justify-content-between align-items-center" style="color: white; border-bottom: 1px solid rgba(255,255,255,0.1) !important;">
                <span><i class="bi bi-bullseye"></i> Objectif personnel</span>
                <button class="btn btn-sm btn-light btn-icon-only rounded-circle" data-bs-toggle="modal" data-bs-target="#editGoalModal" style="opacity: 0.8; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;"><i class="bi bi-pencil" style="font-size: 0.75rem;"></i></button>
            </div>
            <div class="card-body d-flex flex-column justify-content-center pt-2">
                <span class="d-block mb-1" style="font-size: 0.7rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Objectif semestre</span>
                <h2 class="fw-bold mb-4">{{ number_format($targetGrade, 2) }}<span style="font-size:1.2rem; font-weight:normal; opacity:0.7;">/20</span></h2>
                
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <span style="font-size: 0.7rem; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px;">Progression</span>
                    <span class="fw-bold fs-5">{{ number_format($goalProgress, 1) }}%</span>
                </div>
                <div class="progress mb-4" style="height: 8px; background: rgba(255,255,255,0.2); border-radius: 4px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $goalProgress }}%; border-radius: 4px;"></div>
                </div>
                
                <div class="text-center p-2 rounded" style="background: rgba(0,0,0,0.15);">
                    <p class="mb-0 small fw-medium">
                        <i class="bi bi-star-fill text-warning me-1"></i>
                        @if($pointsToGain > 0)
                            Encore <span class="text-warning fw-bold">{{ number_format($pointsToGain, 2) }} points</span> à gagner !
                        @else
                            Objectif atteint !
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Calendar, Exam, Announcements -->
<div class="row g-4 mb-4">
    <!-- Aujourd'hui -->
    <div class="col-lg-4">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event text-primary"></i> Aujourd'hui</span>
                <a href="{{ route('student.schedule') }}" class="small text-decoration-none">Voir tout &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @php $todayEvents = $fullSchedule->get(date('N')) ?? collect(); @endphp
                    @forelse($todayEvents->sortBy('start_time')->take(3) as $event)
                        <div class="list-group-item d-flex align-items-center py-3 border-0 border-bottom">
                            <span class="badge bg-success-subtle text-success me-3" style="width: 50px;">{{ substr($event->start_time, 0, 5) }}</span>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $event->module->name }}</div>
                            </div>
                            <span class="text-muted small">Salle {{ $event->room->name }}</span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted"><i class="bi bi-calendar-minus d-block fs-3 mb-2" style="opacity: 0.4;"></i><span style="font-size: 0.8rem;">Aucun cours prévu</span></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <!-- Prochain examen -->
    <div class="col-lg-4">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-check text-primary"></i> Prochain examen</span>
                <a href="{{ route('student.exams.index') }}" class="small text-decoration-none">Voir tout &rarr;</a>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($nextExam)
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 bg-primary-subtle text-primary rounded-3"><i class="bi bi-laptop fs-3"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">{{ $nextExam['module_name'] }}</h6>
                            <span class="text-muted small">{{ $nextExam['type'] }}</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-3">
                        <span>Date: <strong class="text-dark">{{ $nextExam['date'] }}</strong></span>
                        <span>Heure: <strong class="text-dark">{{ $nextExam['time'] }}</strong></span>
                    </div>
                    <div class="alert alert-primary py-2 text-center mb-0" style="font-size: 0.8rem;">
                        <i class="bi bi-clock"></i> Dans {{ $nextExam['days_left'] }} jours
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-check d-block fs-3 mb-2" style="opacity: 0.4;"></i>
                        <span style="font-size: 0.8rem;">Aucun examen à venir</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Dernières annonces -->
    <div class="col-lg-4">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-megaphone text-primary"></i> Dernières annonces</span>
                <a href="{{ route('student.classroom.index') }}" class="small text-decoration-none">Voir tout &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentAnnouncements->take(3) as $announcement)
                        <div class="list-group-item py-3 border-0 border-bottom">
                            <div class="d-flex align-items-start gap-2">
                                <div class="mt-1"><span class="d-inline-block bg-primary rounded-circle" style="width: 10px; height: 10px;"></span></div>
                                <div>
                                    <h6 class="fw-bold mb-1" style="font-size: 0.85rem;">{{ $announcement->title }}</h6>
                                    <p class="text-muted small mb-1 text-truncate" style="max-width: 200px;">{{ $announcement->content }}</p>
                                    <span class="text-muted" style="font-size: 0.7rem;">{{ $announcement->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted"><span style="font-size: 0.8rem;">Aucune annonce</span></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Documents, Taux de présence, Absences par module, Progression -->
<div class="row g-4 mb-4">
    <!-- Documents récents -->
    <div class="col-lg-3">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-text text-primary"></i> Documents récents</span>
                <a href="{{ route('student.classroom.index') }}" class="small text-decoration-none">Voir tout &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentMaterials as $material)
                        <a href="{{ route('student.material.download', $material) }}" target="_blank" class="list-group-item list-group-item-action py-3 border-0 border-bottom d-flex align-items-center gap-3 text-decoration-none">
                            <div class="text-danger"><i class="bi bi-file-earmark-pdf fs-4"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.8rem;">{{ $material->title }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    {{ $material->module->name ?? 'Module' }} &bull; Par {{ $material->professor->user->name ?? 'Professeur' }}
                                    <br>
                                    <span style="opacity:0.8;">Ajouté {{ $material->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div>
                                <i class="bi bi-download text-muted" style="font-size:0.9rem;"></i>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-4 text-muted"><span style="font-size: 0.8rem;">Aucun document</span></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Taux de présence (Gauge visuel) -->
    <div class="col-lg-3">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-check text-primary"></i> Taux de présence</span>
                <a href="{{ route('student.absences.index') }}" class="small text-decoration-none">Détails &rarr;</a>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-3">
                <div style="position: relative; width: 180px; height: 180px; margin: 8px auto;">
                    <canvas id="attendanceGauge" width="180" height="180"></canvas>
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none;">
                        <div style="font-size:2rem;font-weight:800;color:{{ $attendanceRate >= 80 ? '#0f766e' : ($attendanceRate >= 60 ? '#b7791f' : '#9f1239') }};line-height:1;">{{ $attendanceRate }}%</div>
                        <div style="font-size:0.7rem;color:#64748b;font-weight:500;margin-top:4px;">Présence</div>
                    </div>
                </div>
                <div class="d-flex justify-content-center gap-3 mt-3" style="font-size: 0.75rem;">
                    <div class="d-flex align-items-center gap-1">
                        <span style="width:9px;height:9px;border-radius:50%;background:#0f766e;display:inline-block;"></span>
                        <span class="text-muted fw-medium">Présences : <strong class="text-dark">{{ $totalSessions - $absencesCount }}</strong></span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span style="width:9px;height:9px;border-radius:50%;background:#b7791f;display:inline-block;"></span>
                        <span class="text-muted fw-medium">Absences : <strong class="text-dark">{{ $absencesCount }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Absences par module -->
    <div class="col-lg-3">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle text-warning"></i> Absences par module</span>
            </div>
            <div class="card-body" style="min-height: 280px; position: relative;">
                @if(count($absencesByModule) > 0)
                    <div style="position: relative; width: 100%; height: 280px;">
                        <canvas id="absencesModuleChart" height="280"></canvas>
                    </div>
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center py-3">
                        <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                            <i class="bi bi-check-circle" style="font-size: 1.6rem; color: #0f766e;"></i>
                        </div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.85rem; color:#0f766e;">Aucune absence !</h6>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Continuez comme ça</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Progression académique -->
    <div class="col-lg-3">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-mortarboard text-primary"></i> Progression académique</span>
                <a href="{{ route('student.grades.index') }}" class="small text-decoration-none">Détails &rarr;</a>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center p-3">
                <div style="position: relative; width: 140px; height: 140px;">
                    <canvas id="progressGauge"></canvas>
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                        <div style="font-size:1.6rem;font-weight:800;color:var(--upf-primary);line-height:1;">{{ $academicProgress }}%</div>
                        <div style="font-size:0.65rem;color:#64748b;font-weight:500;">Complété</div>
                    </div>
                </div>
                <div class="d-flex gap-3 mt-3" style="font-size: 0.75rem;">
                    <div class="d-flex align-items-center gap-1">
                        <span style="width:8px;height:8px;border-radius:50%;background:var(--upf-primary);display:inline-block;"></span>
                        <span class="text-muted">Validés: <strong class="text-dark">{{ $validatedModules }}</strong></span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span style="width:8px;height:8px;border-radius:50%;background:#e2e8f0;display:inline-block;"></span>
                        <span class="text-muted">Total: <strong class="text-dark">{{ $totalModules }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 5: Chatbot plateforme, Activité récente -->
<div class="row g-4 mb-4">
    <!-- Chatbot plateforme -->
    <div class="col-lg-4">
        <div class="platform-chatbot-shell h-100">
            <button type="button" id="platformChatToggle" class="platform-chatbot-toggle" aria-expanded="false" aria-controls="platformChatPanel">
                <i class="bi bi-robot"></i>
                <span>Assistant plateforme</span>
            </button>
        <div class="platform-chatbot d-none" id="platformChatPanel">
            <div class="platform-chatbot-head">
                <span><i class="bi bi-robot"></i> Assistant plateforme</span>
                <div class="platform-chatbot-head-actions">
                    <span class="platform-chatbot-status">En ligne</span>
                    <button type="button" id="platformChatClose" class="platform-chatbot-close" aria-label="Fermer le chatbot"><i class="bi bi-x-lg"></i></button>
                </div>
            </div>
            <div class="platform-chatbot-body">
                <div class="platform-chatbot-messages" id="platformChatMessages">
                    <div class="chat-message bot">
                        <div class="chat-bubble">
                            Bonjour <strong>{{ explode(' ', auth()->user()->name)[0] }}</strong>.<br>
                            Posez-moi une question sur vos notes, absences, emploi du temps, documents, examens, demandes ou votre profil.
                        </div>
                    </div>
                </div>
                <div class="platform-chatbot-suggestions">
                    <button type="button" data-chat-question="Quelle est ma moyenne ?">Moyenne</button>
                    <button type="button" data-chat-question="Combien j'ai d'absences ?">Absences</button>
                    <button type="button" data-chat-question="Ou trouver mon emploi du temps ?">Emploi du temps</button>
                    <button type="button" data-chat-question="Comment faire une demande administrative ?">Demandes</button>
                </div>
                <div class="platform-chatbot-form">
                    <input type="text" id="platformChatInput" autocomplete="off" placeholder="Posez votre question sur la plateforme...">
                    <button type="button" id="platformChatMic" class="platform-chatbot-mic" aria-label="Parler au chatbot"><i class="bi bi-mic-fill"></i></button>
                    <button type="button" id="platformChatSend" aria-label="Envoyer"><i class="bi bi-send-fill"></i></button>
                </div>
            </div>
        </div>
        </div>
    </div>
    <!-- Activité récente -->
    <div class="col-lg-4">
        <div class="card-app h-100">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="bi bi-activity text-primary"></i> Activité récente</span>
            </div>
            <div class="card-body p-3">
                <div class="d-flex align-items-start gap-2 mb-3">
                    <div class="text-success"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; font-weight: 500;">Note ajoutée en Technologie Web 2</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Il y a 2h</div>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-2 mb-3">
                    <div class="text-info"><i class="bi bi-check-square"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; font-weight: 500;">Justificatif d'absence validé</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Il y a 5h</div>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-2 mb-3">
                    <div class="text-primary"><i class="bi bi-download"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; font-weight: 500;">Document téléchargé</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Il y a 1 jour</div>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-2">
                    <div class="text-primary"><i class="bi bi-send-check"></i></div>
                    <div>
                        <div style="font-size: 0.8rem; font-weight: 500;">Demande d'attestation envoyée</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Il y a 2 jours</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Citation du jour -->
    <div class="col-lg-4">
        <div class="card-app daily-quote-card h-100">
            <div class="card-head">
                <span><i class="bi bi-quote text-warning"></i> Citation du jour</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center p-4">
                <blockquote class="daily-quote-text">
                    "{{ $quote['text'] }}"
                </blockquote>
                <div class="text-end">
                    <span class="daily-quote-author">- {{ $quote['author'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Objectif -->
<div class="modal fade" id="editGoalModal" tabindex="-1" aria-labelledby="editGoalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="editGoalModalLabel"><i class="bi bi-bullseye text-primary me-2"></i>Définir mon objectif</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('student.goal.update') }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="modal-body">
            <p class="text-muted small mb-3">Fixez-vous un objectif de moyenne pour ce semestre pour suivre votre progression.</p>
            <div class="form-floating mb-3">
                <input type="number" step="0.01" min="10" max="20" class="form-control" id="targetGradeInput" name="target_grade" value="{{ $targetGrade }}" placeholder="Ex: 14.5" required>
                <label for="targetGradeInput">Objectif (sur 20)</label>
            </div>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-upf">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dashboardPalette = {
        primary: '#2B4C8C',
        primarySoft: '#43659E',
        accent: '#64748B',
        success: '#0F766E',
        presence: '#0F766E',
        justified: '#43659E',
        warning: '#B45309',
        absence: '#B7791F',
        danger: '#9F1239',
        muted: '#CBD5E1',
        gridLight: '#E2E8F0',
        gridDark: '#26364F',
        textLight: '#334155',
        textDark: '#CBD5E1'
    };

    const chartTheme = () => {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        return {
            text: isDark ? dashboardPalette.textDark : dashboardPalette.textLight,
            grid: isDark ? dashboardPalette.gridDark : dashboardPalette.gridLight,
            border: isDark ? '#162033' : '#ffffff'
        };
    };

    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
    Chart.defaults.color = chartTheme().text;

    function refreshDashboardChartsTheme() {
        const theme = chartTheme();
        Chart.defaults.color = theme.text;

        Object.values(Chart.instances || {}).forEach((chart) => {
            if (chart.options.plugins?.legend?.labels) {
                chart.options.plugins.legend.labels.color = theme.text;
            }

            Object.values(chart.options.scales || {}).forEach((scale) => {
                if (scale.ticks) scale.ticks.color = theme.text;
                if (scale.grid && scale.grid.display !== false) scale.grid.color = theme.grid;
            });

            chart.data.datasets.forEach((dataset) => {
                if (chart.config.type === 'doughnut') {
                    dataset.borderColor = theme.border;
                }
            });

            chart.update('none');
        });
    }

    const platformAssistantData = {
        firstName: @json(explode(' ', auth()->user()->name)[0]),
        avgGrade: @json($avgGrade ? number_format($avgGrade, 2) : null),
        rank: @json($rank),
        totalGroupStudents: @json($totalGroupStudents),
        absencesCount: @json($absencesCount),
        attendanceRate: @json($attendanceRate),
        pendingRequests: @json($pendingRequests),
        validatedModules: @json($validatedModules),
        totalModules: @json($totalModules),
        targetGrade: @json(number_format($targetGrade, 2)),
        goalProgress: @json(number_format($goalProgress, 1)),
        nextExam: @json($nextExam),
        routes: {
            grades: @json(route('student.grades.index')),
            absences: @json(route('student.absences.index')),
            schedule: @json(route('student.schedule')),
            exams: @json(route('student.exams.index')),
            academicAi: @json(route('student.academic-ai.index')),
            classroom: @json(route('student.classroom.index')),
            ranking: @json(route('student.ranking')),
            requests: @json(route('student.requests.index')),
            newRequest: @json(route('student.requests.create')),
            chatbotAsk: @json(route('student.chatbot.ask')),
            chatbotTranscribe: @json(route('student.chatbot.transcribe')),
            profile: @json(route('profile.show')),
            notifications: @json(route('notifications.index'))
        }
    };

    function normalizeQuestion(value) {
        return value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^\w\s']/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function platformLink(url, label) {
        return `<a href="${url}" class="fw-bold text-decoration-none">${label}</a>`;
    }

    function stripChatHtml(value) {
        const wrapper = document.createElement('div');
        wrapper.innerHTML = value;
        return wrapper.textContent || wrapper.innerText || '';
    }

    function speakPlatformAnswer(content) {
        if (!('speechSynthesis' in window)) return;

        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(stripChatHtml(content));
        utterance.lang = 'fr-FR';
        utterance.rate = 0.98;
        utterance.pitch = 1;
        window.speechSynthesis.speak(utterance);
    }

    function escapeChatHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function answerPlatformQuestion(question) {
        const q = normalizeQuestion(question);
        const data = platformAssistantData;

        if (!q) {
            return 'Posez-moi une question sur la plateforme: notes, absences, emploi du temps, examens, IA académique, fiches de révision, documents, demandes, classement, objectif ou profil.';
        }

        if (q.includes('moyenne') || q.includes('note') || q.includes('notes') || q.includes('resultat')) {
            const avg = data.avgGrade ? `Votre moyenne generale est <strong>${data.avgGrade}/20</strong>.` : 'Votre moyenne generale n est pas encore disponible.';
            return `${avg} Vous avez valide <strong>${data.validatedModules}/${data.totalModules}</strong> module(s). Consultez le detail ici: ${platformLink(data.routes.grades, 'mes notes')}.`;
        }

        if (q.includes('absence') || q.includes('absences') || q.includes('presence') || q.includes('present')) {
            return `Vous avez <strong>${data.absencesCount}</strong> absence(s), avec un taux de presence de <strong>${data.attendanceRate}%</strong>. Pour voir les details et justificatifs: ${platformLink(data.routes.absences, 'mes absences')}.`;
        }

        if (q.includes('emploi') || q.includes('planning') || q.includes('horaire') || q.includes('cours aujourd') || q.includes('edt')) {
            return `Votre emploi du temps est disponible dans la rubrique ${platformLink(data.routes.schedule, 'emploi du temps')}. Vous y trouverez les cours, horaires et salles.`;
        }

        if (q.includes('examen') || q.includes('exam') || q.includes('controle') || q.includes('evaluation')) {
            if (data.nextExam) {
                return `Votre prochain examen est <strong>${escapeChatHtml(data.nextExam.module_name)}</strong> (${escapeChatHtml(data.nextExam.type)}) le <strong>${escapeChatHtml(data.nextExam.date)}</strong> a <strong>${escapeChatHtml(data.nextExam.time)}</strong>, dans <strong>${escapeChatHtml(data.nextExam.days_left)}</strong> jour(s). Voir tous les examens: ${platformLink(data.routes.exams, 'examens')}.`;
            }
            return `Aucun examen a venir n est affiche pour le moment. La page ${platformLink(data.routes.exams, 'examens')} sera mise a jour des qu un examen sera programme.`;
        }

        if (q.includes('document') || q.includes('cours') || q.includes('support') || q.includes('telecharger') || q.includes('classroom')) {
            return `Les supports de cours, annonces, videos et documents se trouvent dans ${platformLink(data.routes.classroom, 'l espace classroom')}. Vous pouvez aussi telecharger les documents depuis cette rubrique.`;
        }

        if (q.includes('demande') || q.includes('attestation') || q.includes('certificat') || q.includes('administratif') || q.includes('scolarite')) {
            return `Vous avez <strong>${data.pendingRequests}</strong> demande(s) en attente. Pour creer une demande administrative: ${platformLink(data.routes.newRequest, 'nouvelle demande')}. Pour suivre vos demandes: ${platformLink(data.routes.requests, 'mes demandes')}.`;
        }

        if (q.includes('classement') || q.includes('rang') || q.includes('rank')) {
            return `Votre classement actuel est <strong>${data.rank}/${data.totalGroupStudents}</strong> dans votre groupe. Le detail est disponible ici: ${platformLink(data.routes.ranking, 'classement')}.`;
        }

        if (q.includes('objectif') || q.includes('progression') || q.includes('but')) {
            return `Votre objectif personnel est <strong>${data.targetGrade}/20</strong>, avec une progression de <strong>${data.goalProgress}%</strong>. Vous pouvez le modifier depuis la carte "Objectif personnel" du dashboard.`;
        }

        if (q.includes('profil') || q.includes('mot de passe') || q.includes('password') || q.includes('2fa') || q.includes('biometrique')) {
            return `Pour modifier vos informations, votre mot de passe, la double authentification ou la cle biometrique, allez dans ${platformLink(data.routes.profile, 'mon profil')}.`;
        }

        if (q.includes('notification') || q.includes('message') || q.includes('alerte')) {
            return `Vos alertes et messages importants sont dans ${platformLink(data.routes.notifications, 'notifications')}. L icone en haut a droite indique les notifications non lues.`;
        }

        if (q.includes('bonjour') || q.includes('salut') || q.includes('hello')) {
            return `Bonjour <strong>${escapeChatHtml(data.firstName)}</strong>. Je peux vous aider sur les notes, absences, emploi du temps, examens, documents, demandes administratives, classement, objectif, profil et notifications.`;
        }

        if (q.includes('aide') || q.includes('help') || q.includes('quoi faire') || q.includes('fonction')) {
            return `Je reponds aux questions liees a la plateforme: notes, absences, emploi du temps, examens, documents, demandes, classement, objectif, profil et notifications. Exemple: "ou sont mes notes ?" ou "comment faire une attestation ?".`;
        }

        return `Je peux repondre aux questions liees a la plateforme UPF. Essayez de preciser le sujet: notes, absences, emploi du temps, examens, documents, demandes administratives, classement, objectif, profil ou notifications.`;
    }

    function detectPlatformNavigation(question) {
        const q = normalizeQuestion(question);
        const routes = platformAssistantData.routes;
        const wantsPage = [
            'ouvrir', 'ouvre', 'aller', 'va', 'vas', 'emmene', 'affiche', 'afficher',
            'montre', 'voir', 'page', 'rubrique', 'acceder', 'acces'
        ].some((word) => q.includes(word));

        const targets = [
            { url: routes.schedule, label: 'emploi du temps', words: ['emploi', 'planning', 'horaire', 'edt'] },
            { url: routes.grades, label: 'notes', words: ['note', 'notes', 'moyenne', 'resultat'] },
            { url: routes.absences, label: 'absences', words: ['absence', 'absences', 'presence'] },
            { url: routes.exams, label: 'examens', words: ['examen', 'examens', 'exam', 'controle', 'evaluation'] },
            { url: routes.academicAi, label: 'IA académique', words: ['ia academique', 'academique', 'resume', 'resumer', 'fiche', 'revision', 'orientation', 'assistant ia'] },
            { url: routes.classroom, label: 'classroom', words: ['classroom', 'document', 'documents', 'cours', 'support', 'video'] },
            { url: routes.ranking, label: 'classement', words: ['classement', 'rang', 'rank'] },
            { url: routes.newRequest, label: 'nouvelle demande', words: ['nouvelle demande', 'creer demande', 'faire une demande', 'attestation', 'certificat'] },
            { url: routes.requests, label: 'demandes', words: ['demande', 'demandes', 'administratif', 'scolarite'] },
            { url: routes.profile, label: 'profil', words: ['profil', 'mot de passe', 'password', '2fa', 'biometrique'] },
            { url: routes.notifications, label: 'notifications', words: ['notification', 'notifications', 'message', 'alerte'] },
        ];

        const target = targets.find((item) => item.words.some((word) => q.includes(word)));
        if (!target) return null;

        return {
            ...target,
            shouldOpen: wantsPage || q.length < 40
        };
    }

    function openPlatformPageIfNeeded(question) {
        const destination = detectPlatformNavigation(question);
        if (!destination?.shouldOpen) return;

        appendChatMessage('bot', `J ouvre la page ${destination.label}...`, false);
        setTimeout(() => {
            window.location.href = destination.url;
        }, 850);
    }

    function appendChatMessage(role, content, asHtml = false) {
        const messages = document.getElementById('platformChatMessages');
        if (!messages) return;

        const item = document.createElement('div');
        item.className = `chat-message ${role}`;
        const bubble = document.createElement('div');
        bubble.className = 'chat-bubble';
        if (asHtml) {
            bubble.innerHTML = content;
        } else {
            bubble.textContent = content;
        }
        item.appendChild(bubble);
        messages.appendChild(item);
        messages.scrollTop = messages.scrollHeight;
    }

    async function askGroqAssistant(question) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        try {
            const response = await fetch(platformAssistantData.routes.chatbotAsk, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ message: question })
            });

            if (!response.ok) {
                throw new Error('Groq request failed');
            }

            const data = await response.json();
            return data.answer || answerPlatformQuestion(question);
        } catch (error) {
            return answerPlatformQuestion(question);
        }
    }

    async function sendPlatformQuestion(value) {
        const input = document.getElementById('platformChatInput');
        const question = (value ?? input?.value ?? '').trim();
        if (!question) return;

        appendChatMessage('user', question);
        if (input) input.value = '';

        appendChatMessage('bot', 'Je cherche la meilleure reponse...', false);
        const answer = await askGroqAssistant(question);
        const messages = document.getElementById('platformChatMessages');
        const waitingBubble = messages?.lastElementChild;
        if (waitingBubble?.classList.contains('bot')) {
            waitingBubble.remove();
        }
        appendChatMessage('bot', answer, false);
        speakPlatformAnswer(answer);
        openPlatformPageIfNeeded(question);
    }

    document.getElementById('platformChatSend')?.addEventListener('click', () => sendPlatformQuestion());
    document.getElementById('platformChatInput')?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            sendPlatformQuestion();
        }
    });
    document.querySelectorAll('[data-chat-question]').forEach((button) => {
        button.addEventListener('click', () => sendPlatformQuestion(button.dataset.chatQuestion));
    });

    const chatToggle = document.getElementById('platformChatToggle');
    const chatPanel = document.getElementById('platformChatPanel');
    const chatClose = document.getElementById('platformChatClose');

    function setChatVisible(isVisible) {
        if (!chatPanel || !chatToggle) return;
        chatPanel.classList.toggle('d-none', !isVisible);
        chatToggle.setAttribute('aria-expanded', String(isVisible));
        chatToggle.classList.toggle('is-open', isVisible);
        if (isVisible) {
            document.getElementById('platformChatInput')?.focus();
        }
    }

    chatToggle?.addEventListener('click', () => {
        setChatVisible(chatPanel?.classList.contains('d-none'));
    });
    chatClose?.addEventListener('click', () => setChatVisible(false));

    const micButton = document.getElementById('platformChatMic');
    let platformRecorder = null;
    let platformAudioChunks = [];
    let platformMicListening = false;
    let platformMicErrorAt = 0;
    let platformMicStream = null;
    let platformRecordingTimeout = null;

    function showMicMessage(message) {
        const now = Date.now();
        if (now - platformMicErrorAt < 1800) return;
        platformMicErrorAt = now;
        appendChatMessage('bot', message, false);
    }

    function setMicListening(isListening) {
        platformMicListening = isListening;
        micButton?.classList.toggle('listening', isListening);
        micButton?.setAttribute('aria-label', isListening ? 'Arreter et envoyer la voix' : 'Parler au chatbot');
    }

    async function transcribeWithGroq(blob) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const formData = new FormData();
        formData.append('audio', blob, 'question.webm');

        const response = await fetch(platformAssistantData.routes.chatbotTranscribe, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: formData
        });

        if (!response.ok) {
            throw new Error('Transcription failed');
        }

        const data = await response.json();
        return (data.text || '').trim();
    }

    async function stopPlatformRecording() {
        if (!platformRecorder || platformRecorder.state === 'inactive') return;
        platformRecorder.stop();
    }

    async function startPlatformRecording() {
        if (!navigator.mediaDevices?.getUserMedia || !window.MediaRecorder) {
            showMicMessage('Votre navigateur ne supporte pas l enregistrement vocal. Essayez avec Chrome ou Edge.');
            return;
        }

        if (!window.isSecureContext && !['localhost', '127.0.0.1'].includes(window.location.hostname)) {
            showMicMessage('Le micro fonctionne seulement sur une page securisee ou en localhost. Ouvrez la plateforme en localhost ou en HTTPS.');
            return;
        }

        try {
            platformAudioChunks = [];
            platformMicStream = await navigator.mediaDevices.getUserMedia({ audio: true });
            const recorderOptions = MediaRecorder.isTypeSupported('audio/webm') ? { mimeType: 'audio/webm' } : {};
            platformRecorder = new MediaRecorder(platformMicStream, recorderOptions);

            platformRecorder.addEventListener('dataavailable', (event) => {
                if (event.data?.size) {
                    platformAudioChunks.push(event.data);
                }
            });

            platformRecorder.addEventListener('stop', async () => {
                clearTimeout(platformRecordingTimeout);
                platformRecordingTimeout = null;
                setMicListening(false);
                platformMicStream?.getTracks().forEach((track) => track.stop());
                platformMicStream = null;

                const audioBlob = new Blob(platformAudioChunks, { type: 'audio/webm' });
                if (audioBlob.size < 500) {
                    showMicMessage('Je n ai rien entendu. Cliquez sur le micro, parlez clairement, puis recliquez pour envoyer.');
                    return;
                }

                appendChatMessage('bot', 'Je transcris votre question...', false);

                try {
                    const transcript = await transcribeWithGroq(audioBlob);
                    const messages = document.getElementById('platformChatMessages');
                    const waitingBubble = messages?.lastElementChild;
                    if (waitingBubble?.classList.contains('bot')) {
                        waitingBubble.remove();
                    }

                    if (!transcript) {
                        showMicMessage('Je n ai pas compris la voix. Reessayez en parlant plus pres du micro.');
                        return;
                    }

                    const input = document.getElementById('platformChatInput');
                    if (input) input.value = transcript;
                    await sendPlatformQuestion(transcript);
                } catch (error) {
                    const messages = document.getElementById('platformChatMessages');
                    const waitingBubble = messages?.lastElementChild;
                    if (waitingBubble?.classList.contains('bot')) {
                        waitingBubble.remove();
                    }
                    showMicMessage('La transcription Groq n a pas fonctionne. Vous pouvez taper la question ou reessayer.');
                }
            });

            platformRecorder.start();
            setMicListening(true);
            appendChatMessage('bot', 'Micro actif: parlez maintenant, puis cliquez encore sur le micro pour envoyer.', false);
            platformRecordingTimeout = setTimeout(() => {
                if (platformMicListening) {
                    stopPlatformRecording();
                }
            }, 9000);
        } catch (event) {
            platformMicListening = false;
            micButton.classList.remove('listening');
            const name = event?.name || '';
            if (name === 'NotAllowedError' || name === 'PermissionDeniedError') {
                showMicMessage('Le navigateur bloque le micro. Autorisez le micro dans les parametres du site, puis rechargez la page.');
                return;
            }
            showMicMessage('Je ne peux pas demarrer le micro. Verifiez votre micro ou essayez avec Chrome/Edge.');
        }
    }

    micButton?.addEventListener('click', async () => {
        if (platformMicListening) {
            await stopPlatformRecording();
            return;
        }
        await startPlatformRecording();
    });

    // 1. Grade Distribution Chart
    if (document.getElementById('gradeDistChart')) {
        const theme = chartTheme();
        new Chart(document.getElementById('gradeDistChart'), {
            type: 'doughnut',
            data: {
                labels: ['Excellent (>=16)', 'Bien (12-15.99)', 'Moyen (8-11.99)', 'Faible (<8)'],
                datasets: [{
                    data: @json($gradeDistData),
                    backgroundColor: [dashboardPalette.success, dashboardPalette.primary, dashboardPalette.warning, dashboardPalette.danger],
                    borderColor: theme.border,
                    borderWidth: 3,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false } }
            }
        });
    }

    // 2. Grades Chart (Comparative)
    if (document.getElementById('gradesChart')) {
        const theme = chartTheme();
        new Chart(document.getElementById('gradesChart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    { label: 'Ma note', data: @json($chartData), backgroundColor: dashboardPalette.primary, borderRadius: 8 },
                    { label: 'Moyenne de classe', data: @json($classAverageData), type: 'line', borderColor: dashboardPalette.presence, backgroundColor: dashboardPalette.presence, tension: 0.35, borderWidth: 2.5, pointRadius: 3 }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: theme.text, usePointStyle: true, boxWidth: 8 } }
                },
                scales: {
                    x: {
                        ticks: { color: theme.text },
                        grid: { color: theme.grid, drawBorder: false }
                    },
                    y: {
                        min: 0,
                        max: 20,
                        ticks: { color: theme.text },
                        grid: { color: theme.grid, drawBorder: false }
                    }
                }
            }
        });
    }

    // 3. Attendance Gauge
    const attendanceCanvas = document.getElementById('attendanceGauge');
    if (attendanceCanvas) {
        const theme = chartTheme();
        new Chart(attendanceCanvas, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [{{ $totalSessions - $absencesCount }}, {{ $absencesCount }}],
                    backgroundColor: [dashboardPalette.presence, dashboardPalette.absence],
                    borderColor: theme.border,
                    borderWidth: 3,
                    borderRadius: 6
                }]
            },
            options: {
                cutout: '75%',
                plugins: { legend: { display: false }, tooltip: { enabled: true } }
            }
        });
    }

    // 4. Progression Gauge
    const progressCanvas = document.getElementById('progressGauge');
    if (progressCanvas) {
        const theme = chartTheme();
        new Chart(progressCanvas, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [{{ $academicProgress }}, {{ max(0, 100 - $academicProgress) }}],
                    backgroundColor: [dashboardPalette.primary, dashboardPalette.muted],
                    borderColor: theme.border,
                    borderWidth: 3,
                    borderRadius: 6
                }]
            },
            options: { cutout: '80%' }
        });
    }

    // 5. Absences by Module Chart
    const absencesCanvas = document.getElementById('absencesModuleChart');
    const absencesData = @json($absencesByModule);
    if (absencesCanvas && absencesData.length > 0) {
        const theme = chartTheme();
        new Chart(absencesCanvas, {
            type: 'bar',
            data: {
                labels: absencesData.map(a => a.module),
                datasets: [
                    { label: 'Justifiées', data: absencesData.map(a => a.justified), backgroundColor: dashboardPalette.justified, borderRadius: 6, barThickness: 22 },
                    { label: 'Non justifiées', data: absencesData.map(a => a.unjustified), backgroundColor: dashboardPalette.absence, borderRadius: 6, barThickness: 22 }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: theme.text,
                            usePointStyle: true,
                            boxWidth: 8,
                            padding: 14
                        }
                    }
                },
                scales: {
                    x: {
                        stacked: true,
                        ticks: { color: theme.text, precision: 0 },
                        grid: { color: theme.grid, drawBorder: false }
                    },
                    y: {
                        stacked: true,
                        ticks: { color: theme.text },
                        grid: { display: false, drawBorder: false }
                    }
                }
            }
        });
    }

    document.getElementById('themeToggle')?.addEventListener('click', () => {
        setTimeout(refreshDashboardChartsTheme, 80);
    });
</script>
@endpush
