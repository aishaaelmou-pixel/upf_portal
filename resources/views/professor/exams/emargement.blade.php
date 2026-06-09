@extends('layouts.app')
@section('page-title', 'Liste d\'émargement — ' . $module->name)
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <a href="{{ route('professor.exams.index') }}">Examens</a> <span class="sep">/</span> <span class="current">Émargement</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.ema-card { background: var(--upf-surface); border: 1px solid var(--upf-border); border-radius: 8px; overflow: hidden; }
.ema-head { display: flex; align-items: center; justify-content: space-between; gap: .8rem; padding: 1rem 1.2rem; border-bottom: 1px solid var(--upf-border); }
.ema-head-title { font-weight: 900; font-size: 1.05rem; color: var(--upf-text); }
@media print {
    .sidebar, .top-header, .breadcrumb-bar, .no-print { display: none !important; }
    .main-wrapper { margin: 0 !important; }
    body { background: white !important; }
    .ema-card { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>
@endpush

@section('content')
<div class="ema-card">
    <div class="ema-head">
        <div>
            <div class="ema-head-title"><i class="bi bi-list-check me-2 text-primary"></i>{{ $module->name }} — Liste d'émargement</div>
            <div style="font-size:.82rem;color:var(--upf-muted);">{{ $students->count() }} étudiant(s) · Session : {{ now()->format('d/m/Y') }}</div>
        </div>
        <button onclick="window.print()" class="btn btn-upf btn-sm no-print"><i class="bi bi-printer me-1"></i> Imprimer</button>
    </div>
    <div style="padding:1.2rem;">
        {{-- En-tête officiel --}}
        <div class="mb-4 p-3" style="background:rgba(37,99,235,.06);border:1px solid rgba(37,99,235,.15);border-radius:8px;">
            <div class="row g-2 text-center" style="font-size:.85rem;font-weight:700;">
                <div class="col-md-4">Module : <strong>{{ $module->name }}</strong> ({{ $module->code }})</div>
                <div class="col-md-4">Filière : <strong>{{ $module->filiere?->name ?? '—' }}</strong></div>
                <div class="col-md-4">Date : <strong>{{ now()->format('d/m/Y') }}</strong></div>
            </div>
            <div class="row g-2 text-center mt-1" style="font-size:.85rem;font-weight:700;">
                <div class="col-md-4">Salle : <strong>_______________</strong></div>
                <div class="col-md-4">Horaire : <strong>_____ h _____ — _____ h _____</strong></div>
                <div class="col-md-4">Durée : <strong>_______</strong></div>
            </div>
        </div>

        <table class="table table-bordered" style="font-size:.84rem;">
            <thead style="background:rgba(37,99,235,.1);">
                <tr>
                    <th style="width:40px;">#</th>
                    <th>CNE</th>
                    <th>Nom et Prénom</th>
                    <th>Groupe</th>
                    <th style="width:100px;text-align:center;">Émargement</th>
                    <th style="width:80px;text-align:center;">Note /20</th>
                    <th style="width:80px;text-align:center;">Obs.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $i => $student)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td><strong>{{ $student->cne }}</strong></td>
                    <td>{{ $student->user->name }}</td>
                    <td>{{ $student->group->name ?? '—' }}</td>
                    <td style="text-align:center;height:36px;"></td>
                    <td style="text-align:center;"></td>
                    <td style="text-align:center;"></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Signatures --}}
        <div class="row g-4 mt-3">
            <div class="col-md-4 text-center">
                <div style="font-weight:800;margin-bottom:.5rem;">Surveillant(s)</div>
                <div style="border-bottom:1px solid var(--upf-border);height:60px;"></div>
                <div style="font-size:.8rem;color:var(--upf-muted);">Signature + Cachet</div>
            </div>
            <div class="col-md-4 text-center">
                <div style="font-weight:800;margin-bottom:.5rem;">Responsable du module</div>
                <div style="border-bottom:1px solid var(--upf-border);height:60px;"></div>
                <div style="font-size:.8rem;color:var(--upf-muted);">{{ auth()->user()->name }}</div>
            </div>
            <div class="col-md-4 text-center">
                <div style="font-weight:800;margin-bottom:.5rem;">Chef de département</div>
                <div style="border-bottom:1px solid var(--upf-border);height:60px;"></div>
                <div style="font-size:.8rem;color:var(--upf-muted);">Signature + Cachet</div>
            </div>
        </div>
    </div>
</div>
@endsection
