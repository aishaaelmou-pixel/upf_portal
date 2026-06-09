@extends('layouts.app')
@section('page-title', 'Classement & Statistiques')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')

<!-- Header Action Buttons -->
<div class="d-flex flex-wrap gap-2 mb-4 justify-content-between align-items-center">
    <a href="{{ route('admin.grades.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Retour aux notes
    </a>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <select name="module_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">— Tous les modules —</option>
                @foreach($modules as $m)
                <option value="{{ $m->id }}" {{ $moduleId == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('admin.grades.export.pdf', ['module_id' => $moduleId]) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Exporter PDF
        </a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="card card-premium bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-2"><i class="bi bi-people"></i> Total Évalués</h6>
                <h2 class="mb-0">{{ $totalCount }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-premium bg-info text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-2"><i class="bi bi-bar-chart"></i> Moyenne Générale</h6>
                <h2 class="mb-0">{{ $averageGrade }} <small class="fs-6">/20</small></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-premium bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-2"><i class="bi bi-trophy"></i> Meilleure Note</h6>
                <h2 class="mb-0">{{ $maxGrade }} <small class="fs-6">/20</small></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-premium {{ $passRate >= 50 ? 'bg-success' : 'bg-danger' }} text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-2"><i class="bi bi-check-circle"></i> Taux de Réussite</h6>
                <h2 class="mb-0">{{ $passRate }}%</h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Chart: Grade Distribution -->
    <div class="col-lg-8">
        <div class="card card-premium h-100">
            <div class="card-header">Répartition des Notes</div>
            <div class="card-body">
                <canvas id="gradeDistributionChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <!-- Chart: Component Radar -->
    <div class="col-lg-4">
        <div class="card card-premium h-100">
            <div class="card-header">Performances par Composante</div>
            <div class="card-body d-flex justify-content-center">
                <canvas id="componentRadarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Rankings Table -->
<div class="card card-premium">
    <div class="card-header">
        <i class="bi bi-list-ol"></i> Classement des Étudiants
    </div>
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Étudiant</th>
                    <th>Module</th>
                    <th>Note Finale</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rankings as $index => $grade)
                <tr class="{{ $index < 3 ? 'table-warning font-weight-bold' : '' }}">
                    <td>
                        @if($index == 0) <i class="bi bi-trophy-fill text-warning"></i> 1er
                        @elseif($index == 1) <i class="bi bi-award-fill text-secondary"></i> 2ème
                        @elseif($index == 2) <i class="bi bi-award-fill" style="color: #cd7f32;"></i> 3ème
                        @else {{ $index + 1 }}
                        @endif
                    </td>
                    <td><strong>{{ $grade->student->user->name }}</strong><br><small class="text-muted">{{ $grade->student->cne }}</small></td>
                    <td>{{ $grade->module->name }}</td>
                    <td>
                        <span class="badge bg-{{ $grade->final_grade >= 10 ? 'success' : 'danger' }} fs-6">
                            {{ $grade->final_grade }} / 20
                        </span>
                    </td>
                    <td>
                        @if($grade->final_grade >= 12) <span class="text-success"><i class="bi bi-check2-all"></i> Validé (Bien)</span>
                        @elseif($grade->final_grade >= 10) <span class="text-info"><i class="bi bi-check2"></i> Validé (Passable)</span>
                        @else <span class="text-danger"><i class="bi bi-x"></i> Non Validé</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Aucune donnée de classement disponible.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Grade Distribution Chart (Bar)
    const ctxBar = document.getElementById('gradeDistributionChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: ['0-4', '5-7', '8-9', '10-11', '12-13', '14-15', '16-20'],
            datasets: [{
                label: 'Nombre d\'étudiants',
                data: [
                    {{ $distribution['0-4'] }},
                    {{ $distribution['5-7'] }},
                    {{ $distribution['8-9'] }},
                    {{ $distribution['10-11'] }},
                    {{ $distribution['12-13'] }},
                    {{ $distribution['14-15'] }},
                    {{ $distribution['16-20'] }}
                ],
                backgroundColor: [
                    'rgba(220, 53, 69, 0.7)',  // Danger
                    'rgba(253, 126, 20, 0.7)', // Warning/Orange
                    'rgba(255, 193, 7, 0.7)',  // Warning
                    'rgba(13, 202, 240, 0.7)', // Info
                    'rgba(25, 135, 84, 0.7)',  // Success
                    'rgba(32, 201, 151, 0.7)', // Teal
                    'rgba(13, 110, 253, 0.7)'  // Primary
                ],
                borderColor: [
                    'rgb(220, 53, 69)',
                    'rgb(253, 126, 20)',
                    'rgb(255, 193, 7)',
                    'rgb(13, 202, 240)',
                    'rgb(25, 135, 84)',
                    'rgb(32, 201, 151)',
                    'rgb(13, 110, 253)'
                ],
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Components Radar Chart
    const ctxRadar = document.getElementById('componentRadarChart').getContext('2d');
    new Chart(ctxRadar, {
        type: 'radar',
        data: {
            labels: ['CC1', 'CC2', 'Examen Final'],
            datasets: [{
                label: 'Moyenne / 20',
                data: [{{ $avgCc1 }}, {{ $avgCc2 }}, {{ $avgExam }}],
                fill: true,
                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                borderColor: 'rgb(13, 110, 253)',
                pointBackgroundColor: 'rgb(13, 110, 253)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgb(13, 110, 253)'
            }]
        },
        options: {
            responsive: true,
            elements: { line: { borderWidth: 3 } },
            scales: { r: { angleLines: { display: false }, suggestedMin: 0, suggestedMax: 20 } }
        }
    });
});
</script>
@endpush
