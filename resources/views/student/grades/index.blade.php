@extends('layouts.app')
@section('page-title', 'Mes notes')
@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a><i class="bi bi-chevron-right"></i><span class="current">Notes</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection

@push('styles')
<style>
    .grades-premium-hero {
        background: linear-gradient(135deg, #203a70 0%, #2b4c8c 58%, #256d85 100%);
        color: #fff;
        border-radius: 14px;
        padding: 1.65rem 1.85rem;
        box-shadow: 0 18px 44px rgba(32, 58, 112, 0.22);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
        position: relative;
        overflow: hidden;
    }

    .grades-premium-hero::after {
        content: "";
        position: absolute;
        right: -3.5rem;
        top: -4rem;
        width: 14rem;
        height: 14rem;
        border-radius: 50%;
        background: rgba(255,255,255,0.09);
    }

    .grades-premium-hero > * { position: relative; z-index: 1; }

    .grades-hero-title {
        font-size: 1.65rem;
        font-weight: 800;
        margin: 0 0 0.35rem;
        letter-spacing: 0;
    }

    .grades-hero-subtitle {
        margin: 0;
        color: rgba(255,255,255,0.82);
        max-width: 720px;
        font-size: 0.92rem;
    }

    .grades-hero-score {
        min-width: 172px;
        text-align: center;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.12);
    }

    .grades-hero-score strong {
        display: block;
        font-size: 2rem;
        font-weight: 850;
        line-height: 1;
    }

    .grades-hero-score span {
        display: block;
        margin-top: 0.3rem;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: rgba(255,255,255,0.74);
    }

    .grade-kpi-card {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 12px;
        padding: 1rem;
        height: 100%;
        box-shadow: var(--shadow-xs);
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .grade-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #2b4c8c;
        background: rgba(43,76,140,0.1);
        flex-shrink: 0;
    }

    .grade-kpi-icon.teal { color: #0f766e; background: rgba(15,118,110,0.12); }
    .grade-kpi-icon.amber { color: #b7791f; background: rgba(183,121,31,0.14); }
    .grade-kpi-icon.rose { color: #9f1239; background: rgba(159,18,57,0.1); }

    .grade-kpi-value {
        color: var(--upf-text);
        font-size: 1.25rem;
        font-weight: 850;
        line-height: 1.15;
    }

    .grade-kpi-label {
        color: var(--upf-muted);
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 0.2rem;
    }

    .grades-board {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 14px;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .grades-board-head {
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid var(--upf-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .grades-board-title {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        font-size: 1rem;
        font-weight: 850;
        color: var(--upf-text);
    }

    .grades-board-title i { color: var(--upf-primary); }

    .grades-formula {
        color: var(--upf-muted);
        background: var(--upf-bg);
        border: 1px solid var(--upf-border);
        border-radius: 999px;
        padding: 0.45rem 0.75rem;
        font-size: 0.74rem;
        font-weight: 650;
    }

    .grades-premium-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .grades-premium-table thead th {
        background: var(--upf-bg);
        color: var(--upf-muted);
        padding: 0.85rem 1rem;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--upf-border);
        white-space: nowrap;
    }

    .grades-premium-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid var(--upf-border);
        vertical-align: middle;
    }

    .grades-premium-table tbody tr:last-child td { border-bottom: 0; }
    .grades-premium-table tbody tr:hover { background: rgba(43,76,140,0.035); }

    .module-title {
        color: var(--upf-text);
        font-weight: 800;
        line-height: 1.25;
    }

    .module-code-pill {
        display: inline-flex;
        align-items: center;
        margin-top: 0.35rem;
        padding: 0.22rem 0.5rem;
        border-radius: 999px;
        background: rgba(43,76,140,0.1);
        color: var(--upf-primary);
        font-size: 0.68rem;
        font-weight: 800;
    }

    .grade-chip {
        min-width: 58px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.42rem 0.58rem;
        border-radius: 10px;
        background: var(--upf-bg);
        color: var(--upf-text);
        border: 1px solid var(--upf-border);
        font-weight: 800;
        font-size: 0.82rem;
    }

    .grade-chip.empty {
        color: var(--upf-muted);
        font-weight: 700;
    }

    .final-grade-cell {
        min-width: 180px;
    }

    .grade-progress {
        height: 7px;
        background: var(--upf-bg);
        border-radius: 999px;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .grade-progress span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #2b4c8c, #0f766e);
    }

    .grade-status {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.62rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .grade-status.validated { color: #0f766e; background: rgba(15,118,110,0.12); }
    .grade-status.pending { color: #64748b; background: rgba(100,116,139,0.12); }
    .grade-status.risk { color: #9f1239; background: rgba(159,18,57,0.1); }

    .grades-empty {
        padding: 3rem 1rem;
        text-align: center;
        color: var(--upf-muted);
    }

    .grades-empty i {
        font-size: 2.4rem;
        color: var(--upf-primary);
        opacity: 0.75;
        display: block;
        margin-bottom: 0.75rem;
    }

    [data-theme="dark"] .grades-premium-hero {
        background: linear-gradient(135deg, #0b1220 0%, #172554 56%, #134e4a 100%);
        box-shadow: 0 18px 44px rgba(0,0,0,0.34);
    }

    [data-theme="dark"] .grade-kpi-card,
    [data-theme="dark"] .grades-board {
        background: var(--upf-surface);
        border-color: var(--upf-border);
    }

    [data-theme="dark"] .grades-formula,
    [data-theme="dark"] .grades-premium-table thead th,
    [data-theme="dark"] .grade-chip,
    [data-theme="dark"] .grade-progress {
        background: #111827;
        border-color: var(--upf-border);
    }

    [data-theme="dark"] .grades-premium-table tbody tr:hover {
        background: rgba(110,168,254,0.06);
    }

    [data-theme="dark"] .module-code-pill {
        background: rgba(110,168,254,0.14);
        color: #bfdbfe;
    }

    @media (max-width: 768px) {
        .grades-premium-hero { padding: 1.25rem; }
        .grades-hero-score { width: 100%; }
        .grades-board-head { align-items: flex-start; }
        .grades-formula { border-radius: 10px; }
    }
</style>
@endpush

@section('content')
@php
    $publishedGrades = $grades->whereNotNull('final_grade');
    $avg = $publishedGrades->avg('final_grade');
    $validatedCount = $publishedGrades->where('final_grade', '>=', 10)->count();
    $riskCount = $publishedGrades->where('final_grade', '<', 10)->count();
    $bestGrade = $publishedGrades->max('final_grade');
    $completionRate = $grades->count() ? round(($publishedGrades->count() / $grades->count()) * 100) : 0;
    $avgDisplay = $publishedGrades->count() ? number_format($avg, 2) : '—';
    $bestDisplay = $bestGrade !== null ? number_format($bestGrade, 2) : '—';
@endphp

<div class="grades-premium-hero mb-4">
    <div>
        <h2 class="grades-hero-title">Relevé académique</h2>
        <p class="grades-hero-subtitle">
            Consultez vos notes par module, suivez votre moyenne générale et identifiez rapidement les modules validés ou à surveiller.
        </p>
    </div>
    <div class="grades-hero-score">
        <strong>{{ $avgDisplay }}</strong>
        <span>Moyenne générale</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="grade-kpi-card">
            <div class="grade-kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div>
                <div class="grade-kpi-value">{{ $avgDisplay }}</div>
                <div class="grade-kpi-label">Moyenne</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="grade-kpi-card">
            <div class="grade-kpi-icon teal"><i class="bi bi-check2-circle"></i></div>
            <div>
                <div class="grade-kpi-value">{{ $validatedCount }}</div>
                <div class="grade-kpi-label">Modules validés</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="grade-kpi-card">
            <div class="grade-kpi-icon amber"><i class="bi bi-award"></i></div>
            <div>
                <div class="grade-kpi-value">{{ $bestDisplay }}</div>
                <div class="grade-kpi-label">Meilleure note</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="grade-kpi-card">
            <div class="grade-kpi-icon {{ $riskCount > 0 ? 'rose' : 'teal' }}"><i class="bi {{ $riskCount > 0 ? 'bi-exclamation-triangle' : 'bi-shield-check' }}"></i></div>
            <div>
                <div class="grade-kpi-value">{{ $riskCount }}</div>
                <div class="grade-kpi-label">À surveiller</div>
            </div>
        </div>
    </div>
</div>

<div class="grades-board">
    <div class="grades-board-head">
        <div class="grades-board-title"><i class="bi bi-bar-chart-line"></i> Notes détaillées par module</div>
        <div class="grades-formula">
            <i class="bi bi-calculator me-1"></i> {{ $completionRate }}% publiées · Finale = ((CC1 + CC2) / 2 × 0,4) + (Examen × 0,6)
        </div>
    </div>
    <div class="table-responsive">
        <table class="grades-premium-table">
            <thead>
                <tr>
                    <th>Module</th>
                    <th class="text-center">CC1</th>
                    <th class="text-center">CC2</th>
                    <th class="text-center">Examen</th>
                    <th>Note finale</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $grade)
                    @php
                        $final = $grade->final_grade;
                        $progress = $final !== null ? min(100, max(0, ($final / 20) * 100)) : 0;
                        $isValidated = $final !== null && $final >= 10;
                        $isRisk = $final !== null && $final < 10;
                    @endphp
                    <tr>
                        <td>
                            <div class="module-title">{{ $grade->module->name }}</div>
                            <span class="module-code-pill">{{ $grade->module->code }}</span>
                        </td>
                        <td class="text-center">
                            <span class="grade-chip {{ $grade->cc1 === null ? 'empty' : '' }}">{{ $grade->cc1 !== null ? number_format($grade->cc1, 2) : '—' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="grade-chip {{ $grade->cc2 === null ? 'empty' : '' }}">{{ $grade->cc2 !== null ? number_format($grade->cc2, 2) : '—' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="grade-chip {{ $grade->exam === null ? 'empty' : '' }}">{{ $grade->exam !== null ? number_format($grade->exam, 2) : '—' }}</span>
                        </td>
                        <td class="final-grade-cell">
                            @if($final !== null)
                                @include('partials.grade-badge', ['grade' => $final])
                                <div class="grade-progress"><span style="width: {{ $progress }}%;"></span></div>
                            @else
                                <span class="grade-chip empty">Non publiée</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($isValidated)
                                <span class="grade-status validated"><i class="bi bi-check2"></i> Validé</span>
                            @elseif($isRisk)
                                <span class="grade-status risk"><i class="bi bi-exclamation-triangle"></i> À surveiller</span>
                            @else
                                <span class="grade-status pending"><i class="bi bi-clock"></i> En attente</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="grades-empty">
                                <i class="bi bi-journal-x"></i>
                                <strong>Aucune note publiée</strong>
                                <p class="mb-0 mt-1">Vos notes apparaîtront ici dès qu'elles seront saisies par l'administration.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
