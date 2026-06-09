@extends('layouts.app')

@section('title', 'Mes Examens')
@section('page-title', 'Mes Examens')

@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a>
    <span class="current">Examens</span>
@endsection

@section('sidebar')
    @include('partials.sidebar-student')
@endsection

@section('content')
<div class="mb-4" style="background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%); border-radius: 16px; padding: 28px 32px; color: white; box-shadow: 0 10px 25px -5px rgba(29,78,216,0.4);">
    <h2 style="font-weight:700; font-size:1.6rem; margin-bottom:4px;"><i class="bi bi-journal-text me-2"></i> Planning des examens</h2>
    <p style="opacity:0.85; margin:0;">Consultez vos prochains examens et leurs dates.</p>
</div>

<div class="row g-4">
    @forelse($exams as $exam)
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 16px; overflow: hidden; transition: transform 0.2s;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-3 bg-primary-subtle text-primary rounded-3">
                            <i class="bi bi-laptop fs-3"></i>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-2">{{ $exam['status'] }}</span>
                    </div>
                    <h5 class="fw-bold mb-1" style="color: #1e293b;">{{ $exam['module_name'] }}</h5>
                    <p class="text-muted small mb-3">{{ $exam['type'] }}</p>
                    
                    <ul class="list-unstyled mb-4" style="font-size: 0.9rem;">
                        <li class="mb-2"><i class="bi bi-calendar-event text-primary me-2"></i> <strong>Date:</strong> {{ $exam['date'] }}</li>
                        <li class="mb-2"><i class="bi bi-clock text-primary me-2"></i> <strong>Heure:</strong> {{ $exam['time'] }}</li>
                        <li><i class="bi bi-geo-alt text-primary me-2"></i> <strong>Salle:</strong> {{ $exam['room'] }}</li>
                    </ul>
                    
                    <div class="alert alert-primary py-2 text-center mb-0" style="font-size: 0.85rem; font-weight: 500;">
                        <i class="bi bi-hourglass-split"></i> Dans {{ $exam['days_left'] }} jours
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
            <h4 class="mt-3">Aucun examen de prévu</h4>
            <p class="text-muted">Vous n'avez aucun examen programmé pour le moment.</p>
        </div>
    @endforelse
</div>
@endsection
