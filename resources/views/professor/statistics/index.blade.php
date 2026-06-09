@extends('layouts.app')
@section('page-title', 'Statistiques pédagogiques')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Statistiques</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.stats-grid { display: grid; grid-template-columns: repeat(12, minmax(0,1fr)); gap: 1rem; }
.span-4 { grid-column: span 4; }
.span-6 { grid-column: span 6; }
.span-8 { grid-column: span 8; }
.span-12 { grid-column: span 12; }
.stat-panel { background: var(--upf-surface); border: 1px solid var(--upf-border); border-radius: 8px; overflow: hidden; }
.panel-head { display: flex; align-items: center; justify-content: space-between; gap: .8rem; padding: .9rem 1rem; border-bottom: 1px solid var(--upf-border); font-weight: 900; color: var(--upf-text); }
.panel-body { padding: 1rem; }
.kpi-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: .85rem; margin-bottom: 1rem; }
.kpi-box { background: var(--upf-surface); border: 1px solid var(--upf-border); border-radius: 8px; padding: 1rem; text-align: center; }
.kpi-val { font-size: 1.6rem; font-weight: 950; color: var(--upf-text); line-height:1; }
.kpi-lbl { font-size: .78rem; color: var(--upf-muted); font-weight: 800; margin-top: .3rem; }
.chart-box { position:relative; height:240px; }
.chart-sm { height: 200px; }
.tbl { width: 100%; border-collapse: collapse; font-size: .83rem; }
.tbl th { padding: .6rem .8rem; background: rgba(37,99,235,.08); color: var(--upf-text); font-weight: 900; border-bottom: 2px solid var(--upf-border); }
.tbl td { padding: .55rem .8rem; border-bottom: 1px solid var(--upf-border); color: var(--upf-text); }
.tbl tr:last-child td { border-bottom: 0; }
.chip { display:inline-flex; align-items:center; padding:.28rem .55rem; border-radius:999px; font-size:.75rem; font-weight:900; }
.chip-s { background:rgba(16,185,129,.1); color:#047857; border:1px solid rgba(16,185,129,.2); }
.chip-d { background:rgba(239,68,68,.1); color:#b91c1c; border:1px solid rgba(239,68,68,.2); }
.chip-b { background:rgba(37,99,235,.1); color:#1e40af; border:1px solid rgba(37,99,235,.16); }
@media(max-width:1100px){ .span-4,.span-6,.span-8 { grid-column: span 12; } .kpi-row { grid-template-columns: repeat(2,1fr); } }
@media(max-width:600px){ .kpi-row { grid-template-columns: 1fr 1fr; } }
</style>
@endpush

@section('content')

{{-- KPIs --}}
<div class="kpi-row">
    <div class="kpi-box">
        <div class="kpi-val">{{ number_format($averageGrade,2,',','') }}</div>
        <div class="kpi-lbl">Moyenne générale /20</div>
    </div>
    <div class="kpi-box">
        <div class="kpi-val" style="color:#047857;">{{ $successRate }}%</div>
        <div class="kpi-lbl">Taux de réussite</div>
    </div>
    <div class="kpi-box">
        <div class="kpi-val" style="color:#b91c1c;">{{ $failureRate }}%</div>
        <div class="kpi-lbl">Taux d'échec</div>
    </div>
    <div class="kpi-box">
        <div class="kpi-val">{{ $avgPresence }}%</div>
        <div class="kpi-lbl">Taux de présence</div>
    </div>
</div>

<div class="stats-grid">

    {{-- Répartition des notes --}}
    <div class="stat-panel span-4">
        <div class="panel-head"><i class="bi bi-pie-chart-fill text-primary"></i> Répartition des notes</div>
        <div class="panel-body"><div class="chart-box chart-sm"><canvas id="distChart"></canvas></div></div>
    </div>

    {{-- Moyenne par module --}}
    <div class="stat-panel span-8">
        <div class="panel-head"><i class="bi bi-bar-chart-fill text-primary"></i> Performance par module</div>
        <div class="panel-body"><div class="chart-box"><canvas id="moduleChart"></canvas></div></div>
    </div>

    {{-- Taux de réussite par groupe --}}
    <div class="stat-panel span-6">
        <div class="panel-head"><i class="bi bi-people-fill text-primary"></i> Réussite par groupe</div>
        <div class="panel-body"><div class="chart-box"><canvas id="groupChart"></canvas></div></div>
    </div>

    {{-- Absences par module --}}
    <div class="stat-panel span-6">
        <div class="panel-head"><i class="bi bi-person-x-fill text-warning"></i> Absences par module</div>
        <div class="panel-body"><div class="chart-box"><canvas id="absenceChart"></canvas></div></div>
    </div>

    {{-- Tableau détaillé par module --}}
    <div class="stat-panel span-12">
        <div class="panel-head"><i class="bi bi-table text-primary"></i> Tableau détaillé par module</div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Module</th>
                            <th>Étudiants notés</th>
                            <th>Moyenne</th>
                            <th>Reçus</th>
                            <th>Taux réussite</th>
                            <th>Absences</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($moduleAverages as $i => $m)
                        @php $rate = $m['total'] > 0 ? round(($m['success']/$m['total'])*100,1) : 0; @endphp
                        <tr>
                            <td><span class="chip chip-b">{{ $m['label'] }}</span></td>
                            <td><strong>{{ $m['name'] }}</strong></td>
                            <td class="text-center">{{ $m['total'] }}</td>
                            <td class="text-center"><strong>{{ number_format($m['avg'],2,',','') }}</strong></td>
                            <td class="text-center">{{ $m['success'] }}</td>
                            <td class="text-center">
                                <span class="chip {{ $rate >= 50 ? 'chip-s' : 'chip-d' }}">{{ $rate }}%</span>
                            </td>
                            <td class="text-center">{{ $absencesByModule[$i]['absences'] ?? 0 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tableau par groupe --}}
    <div class="stat-panel span-12">
        <div class="panel-head"><i class="bi bi-diagram-3-fill text-primary"></i> Tableau détaillé par groupe</div>
        <div class="panel-body">
            <div class="table-responsive">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>Groupe</th>
                            <th>Étudiants notés</th>
                            <th>Moyenne</th>
                            <th>Reçus</th>
                            <th>Taux de réussite</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groupSuccess as $g)
                        @php $rate = $g['total'] > 0 ? round(($g['success']/$g['total'])*100,1) : 0; @endphp
                        <tr>
                            <td><strong>{{ $g['group'] }}</strong></td>
                            <td class="text-center">{{ $g['total'] }}</td>
                            <td class="text-center"><strong>{{ number_format($g['avg'],2,',','') }}</strong></td>
                            <td class="text-center">{{ $g['success'] }}</td>
                            <td class="text-center"><span class="chip {{ $rate >= 50 ? 'chip-s' : 'chip-d' }}">{{ $rate }}%</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const palette = ['#1d4ed8','#0f766e','#b7791f','#64748b','#be123c','#7c3aed','#0369a1'];
const gridColor = getComputedStyle(document.documentElement).getPropertyValue('--upf-border').trim() || '#e2e8f0';

new Chart(document.getElementById('distChart'), {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($gradeDistribution)),
        datasets: [{ data: @json(array_values($gradeDistribution)), backgroundColor: palette, borderWidth: 0 }]
    },
    options: { responsive:true, maintainAspectRatio:false, cutout:'60%', plugins:{ legend:{ position:'bottom', labels:{ font:{ size:11 } } } } }
});

new Chart(document.getElementById('moduleChart'), {
    type: 'bar',
    data: {
        labels: @json($moduleAverages->pluck('label')),
        datasets: [
            { label:'Moyenne /20', data: @json($moduleAverages->pluck('avg')), backgroundColor:'#1d4ed8', borderRadius:5 },
            { label:'Réussite %', data: @json($moduleAverages->map(fn($m) => $m['total']>0 ? round(($m['success']/$m['total'])*100,1) : 0)), backgroundColor:'#0f766e', borderRadius:5, yAxisID:'pct' }
        ]
    },
    options: { responsive:true, maintainAspectRatio:false,
        scales: {
            y:{ beginAtZero:true, max:20, grid:{ color:gridColor } },
            pct:{ beginAtZero:true, max:100, position:'right', grid:{ display:false } },
            x:{ grid:{ display:false } }
        },
        plugins:{ legend:{ position:'bottom' } }
    }
});

new Chart(document.getElementById('groupChart'), {
    type: 'bar',
    data: {
        labels: @json($groupSuccess->pluck('group')),
        datasets: [{ label:'Réussite %', data: @json($groupSuccess->map(fn($g) => $g['total']>0?round(($g['success']/$g['total'])*100,1):0)), backgroundColor:'#0f766e', borderRadius:5 }]
    },
    options: { indexAxis:'y', responsive:true, maintainAspectRatio:false,
        scales: { x:{ beginAtZero:true, max:100, grid:{ color:gridColor } }, y:{ grid:{ display:false } } },
        plugins:{ legend:{ display:false } }
    }
});

new Chart(document.getElementById('absenceChart'), {
    type: 'bar',
    data: {
        labels: @json($absencesByModule->pluck('label')),
        datasets: [{ label:'Absences', data: @json($absencesByModule->pluck('absences')), backgroundColor:'#be123c', borderRadius:5 }]
    },
    options: { responsive:true, maintainAspectRatio:false,
        scales: { y:{ beginAtZero:true, grid:{ color:gridColor } }, x:{ grid:{ display:false } } },
        plugins:{ legend:{ display:false } }
    }
});
</script>
@endpush
