@extends('layouts.app')
@section('page-title', 'Cahiers de textes')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="card card-premium">
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Professeur</th>
                    <th>Module</th>
                    <th>Type</th>
                    <th>Horaire</th>
                    <th>Objectif</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->date->format('d/m/Y') }}</td>
                    <td>{{ $log->professor->user->name }}</td>
                    <td><strong>{{ $log->module->name }}</strong></td>
                    <td>{{ strtoupper($log->session_type) }}</td>
                    <td>{{ substr($log->start_time, 0, 5) }} — {{ substr($log->end_time, 0, 5) }}</td>
                    <td>{{ Str::limit($log->objective, 60) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune entrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="card-footer">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
