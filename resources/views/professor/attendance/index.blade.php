@extends('layouts.app')
@section('page-title', __('app.attendance'))
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Nouvelle séance de présence</h5>
                <p class="text-muted mb-0">Sélectionnez un module pour créer une liste de présence.</p>
            </div>
        </div>
        <div class="row g-2">
            @forelse(auth()->user()->professor->modules as $module)
                <div class="col-md-6 col-xl-3">
                    <a href="{{ route('professor.attendance.create', $module) }}" class="quick-action-btn h-100">
                        <i class="bi bi-clipboard-check"></i>
                        <span>{{ $module->code }}<small class="d-block text-muted">{{ $module->name }}</small></span>
                    </a>
                </div>
            @empty
                <div class="col-12 text-muted">Aucun module assigné.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="card-app">
    <div class="card-head"><i class="bi bi-clock-history"></i> Historique des séances</div>
    <div class="table-responsive">
        <table class="table table-app mb-0">
            <thead>
                <tr>
                    <th>Module</th>
                    <th>Date</th>
                    <th>Horaire</th>
                    <th>Présents / Total</th>
                    <th>Taux</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                    @php
                        $present = $session->records->where('is_present', true)->count();
                        $total = $session->records->count();
                        $rate = $total ? round(($present / $total) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td><strong>{{ $session->module->name }}</strong><small class="d-block text-muted">{{ $session->module->code }}</small></td>
                        <td>{{ $session->date->format('d/m/Y') }}</td>
                        <td>{{ $session->start_time ? substr($session->start_time, 0, 5) : '-' }} @if($session->end_time) - {{ substr($session->end_time, 0, 5) }}@endif</td>
                        <td>{{ $present }} / {{ $total }}</td>
                        <td><span class="badge {{ $rate >= 80 ? 'bg-success' : ($rate >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">{{ $rate }}%</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucune séance enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
