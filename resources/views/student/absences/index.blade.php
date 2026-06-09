@extends('layouts.app')
@section('page-title', 'Absences')
@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a><i class="bi bi-chevron-right"></i><span class="current">Absences</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection

@push('styles')
<style>
    .absence-hero {
        background: linear-gradient(135deg, #203a70 0%, #2b4c8c 58%, #256d85 100%);
        color: #fff;
        border-radius: 8px;
        padding: 1.55rem 1.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 44px rgba(32,58,112,0.22);
    }

    .absence-hero::after {
        content: "";
        position: absolute;
        right: -3rem;
        top: -4rem;
        width: 14rem;
        height: 14rem;
        border-radius: 50%;
        background: rgba(255,255,255,0.09);
    }

    .absence-hero > * { position: relative; z-index: 1; }

    .absence-hero h2 {
        font-size: 1.6rem;
        font-weight: 850;
        margin: 0 0 0.35rem;
        letter-spacing: 0;
    }

    .absence-hero p {
        margin: 0;
        color: rgba(255,255,255,0.82);
        font-size: 0.92rem;
        max-width: 720px;
    }

    .absence-hero-meter {
        min-width: 178px;
        text-align: center;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 8px;
        padding: 1rem 1.25rem;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.12);
    }

    .absence-hero-meter strong {
        display: block;
        font-size: 2rem;
        font-weight: 850;
        line-height: 1;
    }

    .absence-hero-meter span {
        display: block;
        margin-top: 0.32rem;
        color: rgba(255,255,255,0.74);
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .absence-kpi {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        padding: 1rem;
        height: 100%;
        box-shadow: var(--shadow-xs);
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .absence-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #2b4c8c;
        background: rgba(43,76,140,0.1);
        flex-shrink: 0;
    }

    .absence-kpi-icon.teal { color: #0f766e; background: rgba(15,118,110,0.12); }
    .absence-kpi-icon.amber { color: #b7791f; background: rgba(183,121,31,0.14); }
    .absence-kpi-icon.rose { color: #9f1239; background: rgba(159,18,57,0.1); }
    .absence-kpi-icon.slate { color: #475569; background: rgba(100,116,139,0.12); }

    .absence-kpi-value {
        color: var(--upf-text);
        font-size: 1.25rem;
        font-weight: 850;
        line-height: 1.15;
    }

    .absence-kpi-label {
        color: var(--upf-muted);
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 0.18rem;
    }

    .absence-filter-bar,
    .absence-board,
    .absence-justifications {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        box-shadow: var(--shadow-xs);
    }

    .absence-filter-bar {
        padding: 1rem;
    }

    .absence-filter-bar label {
        color: var(--upf-muted);
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.35rem;
    }

    .absence-filter-bar .form-control,
    .absence-filter-bar .form-select {
        border-radius: 8px;
        border: 1px solid var(--upf-border);
        box-shadow: none;
    }

    .absence-board-head,
    .absence-justifications-head {
        padding: 1.05rem 1.2rem;
        border-bottom: 1px solid var(--upf-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .absence-board-title {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        color: var(--upf-text);
        font-size: 1rem;
        font-weight: 850;
    }

    .absence-board-title i { color: var(--upf-primary); }

    .absence-upload-btn {
        border: 0;
        border-radius: 8px;
        background: var(--upf-primary);
        color: #fff;
        padding: 0.55rem 0.85rem;
        font-size: 0.82rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        box-shadow: 0 8px 18px rgba(43,76,140,0.18);
    }

    .absence-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .absence-table thead th {
        background: var(--upf-bg);
        color: var(--upf-muted);
        padding: 0.85rem 1rem;
        font-size: 0.72rem;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--upf-border);
        white-space: nowrap;
    }

    .absence-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid var(--upf-border);
        vertical-align: middle;
    }

    .absence-table tbody tr:last-child td { border-bottom: 0; }
    .absence-table tbody tr:hover { background: rgba(43,76,140,0.035); }

    .absence-module-title {
        color: var(--upf-text);
        font-weight: 850;
        line-height: 1.25;
    }

    .absence-module-meta {
        display: inline-flex;
        align-items: center;
        margin-top: 0.35rem;
        padding: 0.22rem 0.5rem;
        border-radius: 999px;
        background: rgba(43,76,140,0.1);
        color: var(--upf-primary);
        font-size: 0.68rem;
        font-weight: 850;
    }

    .absence-count {
        min-width: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.4rem 0.58rem;
        border-radius: 8px;
        background: var(--upf-bg);
        color: var(--upf-text);
        border: 1px solid var(--upf-border);
        font-weight: 850;
        font-size: 0.82rem;
    }

    .absence-count.justified { color: #0f766e; background: rgba(15,118,110,0.1); border-color: rgba(15,118,110,0.18); }
    .absence-count.unjustified { color: #b7791f; background: rgba(183,121,31,0.12); border-color: rgba(183,121,31,0.22); }

    .attendance-cell {
        min-width: 150px;
    }

    .attendance-value {
        color: var(--upf-text);
        font-weight: 850;
        font-size: 0.95rem;
    }

    .attendance-progress {
        height: 7px;
        background: var(--upf-bg);
        border-radius: 999px;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .attendance-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #2b4c8c, #0f766e);
    }

    .absence-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.38rem 0.65rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 850;
        white-space: nowrap;
    }

    .absence-status.excellent { color: #0f766e; background: rgba(15,118,110,0.12); }
    .absence-status.risk { color: #b7791f; background: rgba(183,121,31,0.14); }
    .absence-status.critical { color: #9f1239; background: rgba(159,18,57,0.1); }
    .absence-status.pending { color: #64748b; background: rgba(100,116,139,0.12); }

    .absence-action {
        width: 34px;
        height: 34px;
        border: 1px solid var(--upf-border);
        background: var(--upf-surface);
        color: var(--upf-primary);
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .absence-action:hover {
        background: var(--upf-primary);
        color: #fff;
        border-color: var(--upf-primary);
    }

    .absence-no-results {
        display: none;
        padding: 2rem 1rem;
        text-align: center;
        color: var(--upf-muted);
        border-top: 1px solid var(--upf-border);
    }

    .absence-legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
    }

    .absence-justification-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--upf-border);
    }

    .absence-justification-item:last-child { border-bottom: 0; }

    .absence-modal-head {
        border-bottom: 1px solid var(--upf-border);
        background: var(--upf-bg);
    }

    [data-theme="dark"] .absence-hero {
        background: linear-gradient(135deg, #0b1220 0%, #172554 56%, #134e4a 100%);
        box-shadow: 0 18px 44px rgba(0,0,0,0.34);
    }

    [data-theme="dark"] .absence-filter-bar,
    [data-theme="dark"] .absence-board,
    [data-theme="dark"] .absence-justifications,
    [data-theme="dark"] .absence-kpi {
        background: var(--upf-surface);
        border-color: var(--upf-border);
    }

    [data-theme="dark"] .absence-table thead th,
    [data-theme="dark"] .absence-count,
    [data-theme="dark"] .attendance-progress,
    [data-theme="dark"] .absence-filter-bar .form-control,
    [data-theme="dark"] .absence-filter-bar .form-select,
    [data-theme="dark"] .absence-modal-head {
        background: #111827;
        border-color: var(--upf-border);
        color: var(--upf-text);
    }

    [data-theme="dark"] .absence-table tbody tr:hover {
        background: rgba(110,168,254,0.06);
    }

    [data-theme="dark"] .absence-module-meta {
        background: rgba(110,168,254,0.14);
        color: #bfdbfe;
    }

    [data-theme="dark"] .absence-action {
        background: #111827;
        border-color: var(--upf-border);
        color: #bfdbfe;
    }

    @media (max-width: 768px) {
        .absence-hero { padding: 1.25rem; }
        .absence-hero-meter { width: 100%; }
    }
</style>
@endpush

@section('content')
@php
    $statusIcon = fn (string $status) => $status === 'Excellent' ? 'bi-check2-circle' : ($status === 'À risque' ? 'bi-exclamation-triangle' : 'bi-exclamation-octagon');
    $statusClass = fn (string $status) => $status === 'Excellent' ? 'excellent' : ($status === 'À risque' ? 'risk' : 'critical');
    $statusLabel = fn (?string $status) => match($status) {
        'approved' => 'Validé',
        'rejected' => 'Refusé',
        'pending' => 'En attente',
        default => ucfirst((string) $status),
    };
    $statusBadgeClass = fn (?string $status) => match($status) {
        'approved' => 'excellent',
        'rejected' => 'critical',
        default => 'pending',
    };
@endphp

<div class="absence-hero mb-4">
    <div>
        <h2>Suivi des absences</h2>
        <p>Vue consolidée par module, taux de présence global et justificatifs déposés.</p>
    </div>
    <div class="absence-hero-meter">
        <strong>{{ $globalKpi['global_attendance'] }}%</strong>
        <span>Taux de présence</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg">
        <div class="absence-kpi">
            <div class="absence-kpi-icon amber"><i class="bi bi-file-earmark-x"></i></div>
            <div>
                <div class="absence-kpi-value">{{ $globalKpi['total_unjustified'] }}</div>
                <div class="absence-kpi-label">Injustifiées</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="absence-kpi">
            <div class="absence-kpi-icon teal"><i class="bi bi-file-earmark-check"></i></div>
            <div>
                <div class="absence-kpi-value">{{ $globalKpi['total_justified'] }}</div>
                <div class="absence-kpi-label">Justifiées</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="absence-kpi">
            <div class="absence-kpi-icon"><i class="bi bi-activity"></i></div>
            <div>
                <div class="absence-kpi-value">{{ $globalKpi['global_attendance'] }}%</div>
                <div class="absence-kpi-label">Présence</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="absence-kpi">
            <div class="absence-kpi-icon {{ $globalKpi['modules_at_risk'] > 0 ? 'rose' : 'teal' }}"><i class="bi bi-shield-exclamation"></i></div>
            <div>
                <div class="absence-kpi-value">{{ $globalKpi['modules_at_risk'] }}</div>
                <div class="absence-kpi-label">À surveiller</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg">
        <div class="absence-kpi">
            <div class="absence-kpi-icon slate"><i class="bi bi-file-text"></i></div>
            <div>
                <div class="absence-kpi-value">{{ $globalKpi['total_absences'] }}</div>
                <div class="absence-kpi-label">Total</div>
            </div>
        </div>
    </div>
</div>

<div class="absence-filter-bar mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-2">
            <label for="filterSemester">Semestre</label>
            <select class="form-select" id="filterSemester">
                <option value="">Tous</option>
                @foreach($modules->pluck('semester')->unique() as $sem)
                    <option value="S{{ $sem }}">Semestre {{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="filterStatus">Statut</label>
            <select class="form-select" id="filterStatus">
                <option value="">Tous</option>
                <option value="Excellent">Excellent</option>
                <option value="À risque">À risque</option>
                <option value="Critique">Critique</option>
            </select>
        </div>
        <div class="col-md-4">
            <label for="filterModule">Module</label>
            <select class="form-select" id="filterModule">
                <option value="">Tous les modules</option>
                @foreach($modules as $m)
                    <option value="{{ $m->name }}">{{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="filterSearch">Recherche</label>
            <div class="input-group">
                <input type="text" class="form-control" id="filterSearch" placeholder="Nom du module">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="absence-board mb-4">
    <div class="absence-board-head">
        <div class="absence-board-title"><i class="bi bi-calendar-x"></i> Absences par module</div>
        <button class="absence-upload-btn" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="bi bi-cloud-arrow-up"></i> Déposer un justificatif
        </button>
    </div>
    <div class="table-responsive">
        <table class="absence-table" id="absencesTable">
            <thead>
                <tr>
                    <th>Module</th>
                    <th class="text-center">Séances</th>
                    <th class="text-center">Justifiées</th>
                    <th class="text-center">Injustifiées</th>
                    <th>Présence</th>
                    <th class="text-center">Statut</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($modulesData as $data)
                    <tr class="module-row"
                        data-semester="S{{ $data['semester'] }}"
                        data-status="{{ $data['status'] }}"
                        data-module="{{ $data['name'] }}">
                        <td>
                            <div class="absence-module-title">{{ $data['name'] }}</div>
                            <span class="absence-module-meta">Semestre {{ $data['semester'] }}</span>
                        </td>
                        <td class="text-center"><span class="absence-count">{{ $data['expected'] }}</span></td>
                        <td class="text-center"><span class="absence-count justified">{{ $data['justified'] }}</span></td>
                        <td class="text-center"><span class="absence-count unjustified">{{ $data['unjustified'] }}</span></td>
                        <td class="attendance-cell">
                            <div class="attendance-value">{{ $data['attendance_rate'] }}%</div>
                            <div class="attendance-progress"><span style="width: {{ $data['attendance_rate'] }}%;"></span></div>
                        </td>
                        <td class="text-center">
                            <span class="absence-status {{ $statusClass($data['status']) }}">
                                <i class="bi {{ $statusIcon($data['status']) }}"></i> {{ $data['status'] }}
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="absence-action me-1" title="Voir le détail" data-bs-toggle="modal" data-bs-target="#detailModal{{ $data['id'] }}">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="absence-action" title="Déposer justificatif" data-bs-toggle="modal" data-bs-target="#uploadModal" onclick="document.getElementById('uploadModuleSelect').value = '{{ $data['id'] }}'">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="absence-no-results" id="absenceNoResults">
            <i class="bi bi-search d-block fs-3 mb-2"></i>
            Aucun module ne correspond aux filtres.
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex flex-wrap gap-3 small">
        <span class="d-inline-flex align-items-center gap-2 text-muted"><span class="absence-legend-dot" style="background:#0f766e"></span> Excellent (≥ 75%)</span>
        <span class="d-inline-flex align-items-center gap-2 text-muted"><span class="absence-legend-dot" style="background:#b7791f"></span> À risque (&lt; 75%)</span>
        <span class="d-inline-flex align-items-center gap-2 text-muted"><span class="absence-legend-dot" style="background:#9f1239"></span> Critique (&lt; 60%)</span>
    </div>
</div>

@if($justifications->count())
<div class="absence-justifications mb-4">
    <div class="absence-justifications-head">
        <div class="absence-board-title"><i class="bi bi-folder-check"></i> Justificatifs déposés</div>
    </div>
    @foreach($justifications->take(5) as $justification)
        <div class="absence-justification-item">
            <div>
                <div class="fw-bold text-dark">{{ $justification->module->name ?? 'Tous les modules' }}</div>
                <div class="small text-muted">Déposé {{ $justification->created_at->diffForHumans() }}</div>
            </div>
            <span class="absence-status {{ $statusBadgeClass($justification->status) }}">{{ $statusLabel($justification->status) }}</span>
        </div>
    @endforeach
</div>
@endif

@foreach($modulesData as $data)
    <div class="modal fade" id="detailModal{{ $data['id'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header absence-modal-head">
                    <h5 class="modal-title fw-bold">Détails : {{ $data['name'] }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($data['absences_list'] as $ab)
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <strong>{{ \Carbon\Carbon::parse($ab->date)->format('d/m/Y') }}</strong><br>
                                    <small class="text-muted">{{ ucfirst($ab->session_type ?? 'Séance') }}</small>
                                </div>
                                @if($ab->is_justified)
                                    <span class="absence-status excellent">Justifiée</span>
                                @else
                                    <span class="absence-status risk">Injustifiée</span>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-center py-4 text-muted">Aucune absence enregistrée.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header absence-modal-head">
                <h5 class="modal-title fw-bold">Déposer un justificatif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('student.absences.justification') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Module</label>
                        <select name="module_id" class="form-select" id="uploadModuleSelect">
                            <option value="">Tous les modules</option>
                            @foreach($modules as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Fichier</label>
                        <input type="file" name="file" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text small mt-2">Formats acceptés : PDF, JPG, PNG · Taille maximale : 5 Mo.</div>
                    </div>
                    <button type="submit" class="btn btn-upf w-100">
                        <i class="bi bi-send me-1"></i> Envoyer le justificatif
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterSemester = document.getElementById('filterSemester');
    const filterStatus = document.getElementById('filterStatus');
    const filterModule = document.getElementById('filterModule');
    const filterSearch = document.getElementById('filterSearch');
    const rows = document.querySelectorAll('.module-row');
    const noResults = document.getElementById('absenceNoResults');

    function applyFilters() {
        const sem = filterSemester.value;
        const stat = filterStatus.value;
        const mod = filterModule.value;
        const search = filterSearch.value.toLowerCase().trim();
        let visibleRows = 0;

        rows.forEach(row => {
            let show = true;

            if (sem && row.getAttribute('data-semester') !== sem) show = false;
            if (stat && row.getAttribute('data-status') !== stat) show = false;
            if (mod && row.getAttribute('data-module') !== mod) show = false;

            const name = row.querySelector('.absence-module-title').textContent.toLowerCase();
            if (search && !name.includes(search)) show = false;

            row.style.display = show ? '' : 'none';
            if (show) visibleRows++;
        });

        if (noResults) noResults.style.display = visibleRows ? 'none' : 'block';
    }

    filterSemester?.addEventListener('change', applyFilters);
    filterStatus?.addEventListener('change', applyFilters);
    filterModule?.addEventListener('change', applyFilters);
    filterSearch?.addEventListener('input', applyFilters);
});
</script>
@endpush
