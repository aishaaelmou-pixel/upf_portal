@extends('layouts.app')
@section('page-title', 'Statistiques & Heatmap des Absences')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-4">
    <a href="{{ route('admin.absences.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour aux absences</a>
</div>

<div class="row g-4">
    <!-- Heatmap -->
    <div class="col-12">
        <div class="card card-premium">
            <div class="card-header bg-dark text-white"><i class="bi bi-grid-3x3"></i> Heatmap des Absences par Date</div>
            <div class="card-body">
                <div class="alert alert-info small">
                    Ce graphique montre l'intensité des absences jour par jour. Plus la couleur est foncée, plus il y a eu d'absents ce jour-là.
                </div>
                <div id="heatmapChart" style="min-height: 250px;"></div>
            </div>
        </div>
    </div>
    
    <!-- Répartition par module -->
    <div class="col-lg-6">
        <div class="card card-premium h-100">
            <div class="card-header"><i class="bi bi-pie-chart"></i> Absences par Module</div>
            <div class="card-body d-flex justify-content-center">
                <canvas id="moduleChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="col-lg-6">
        <div class="card card-premium h-100">
            <div class="card-header"><i class="bi bi-activity"></i> Analyse globale</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Total absolu d'absences
                        <span class="badge bg-primary rounded-pill">{{ collect($data)->sum() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Moyenne d'absence par module
                        <span class="badge bg-info rounded-pill">{{ count($data) > 0 ? round(collect($data)->avg(), 1) : 0 }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Module le plus touché
                        @if(count($data) > 0)
                            @php
                                $maxIndex = collect($data)->keys()->reduce(function ($carry, $key) use ($data) {
                                    return $data[$key] > ($data[$carry] ?? -1) ? $key : $carry;
                                });
                            @endphp
                            <span class="badge bg-danger rounded-pill">{{ collect($labels)->get($maxIndex) }}</span>
                        @else
                            <span class="badge bg-secondary rounded-pill">—</span>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- ApexCharts for Heatmap (Chart.js doesn't have native Heatmap, ApexCharts is better for this) -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. ApexCharts Heatmap
    var rawHeatmapData = {!! json_encode($heatmapData) !!};
    
    // Reformater pour ApexCharts Heatmap (Séries par mois ou global)
    // On va créer une seule série "Absences"
    var options = {
        series: [{
            name: 'Absences',
            data: rawHeatmapData
        }],
        chart: {
            height: 250,
            type: 'heatmap',
            toolbar: { show: false }
        },
        dataLabels: {
            enabled: false
        },
        colors: ["#dc3545"],
        title: {
            text: 'Volume d\'absences au cours de l\'année'
        },
        xaxis: {
            type: 'category' // Affiche les dates "Y-m-d" sur l'axe X
        }
    };
    
    // Si pas de données, on met une dummy data pour afficher le chart vide
    if(rawHeatmapData.length === 0) {
        options.series = [{ name: 'Absences', data: [{x: 'Aucune donnée', y: 0}] }];
    }

    var heatmap = new ApexCharts(document.querySelector("#heatmapChart"), options);
    heatmap.render();

    // 2. Chart.js Doughnut (Par Module)
    const ctx = document.getElementById('moduleChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                data: {!! json_encode($data) !!},
                backgroundColor: [
                    '#0d6efd', '#6610f2', '#6f42c1', '#d63384', 
                    '#dc3545', '#fd7e14', '#ffc107', '#198754', '#20c997', '#0dcaf0'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>
@endpush
