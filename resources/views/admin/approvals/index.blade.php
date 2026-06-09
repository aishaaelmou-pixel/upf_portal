@extends('layouts.app')
@section('page-title', 'Approbation des comptes')
@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Administration</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Approbation des comptes</span>
@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection

@section('content')
<div class="welcome-banner mb-4">
    <h2>Vérification et Approbations</h2>
    <p>Gérez les inscriptions des nouveaux étudiants et professeurs. Validez leur identité avant de leur permettre l'accès au portail UPF.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm rounded-3 py-3" role="alert" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
            <div>
                <strong>Succès !</strong> {{ session('success') }}
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card-app">
    <div class="card-head d-flex justify-content-between align-items-center">
        <span><i class="bi bi-shield-check me-2 text-primary"></i> Comptes en attente de vérification ({{ $users->total() }})</span>
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold"><i class="bi bi-hourglass-split"></i> Attente administration</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-app mb-0 align-middle">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Rôle</th>
                    <th>Identifiant / Spécialité</th>
                    <th>Date d'inscription</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-circle bg-light border text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px; border-radius: 50%; font-size: 1.2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <strong class="text-dark fs-6 d-block">{{ $user->name }}</strong>
                                <span class="text-muted small"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($user->role === 'student')
                            <span class="badge bg-info-subtle text-info border border-info rounded-pill px-3 py-1.5 fw-semibold">
                                <i class="bi bi-mortarboard-fill me-1"></i> Étudiant
                            </span>
                        @else
                            <span class="badge bg-purple-subtle text-purple border border-purple rounded-pill px-3 py-1.5 fw-semibold">
                                <i class="bi bi-person-workspace me-1"></i> Professeur
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($user->role === 'student')
                            <div>
                                <span class="d-block small"><strong class="text-secondary">CNE:</strong> <code class="text-dark fw-bold">{{ $user->student->cne ?? 'Non spécifié' }}</code></span>
                                <span class="text-muted small"><i class="bi bi-collection me-1"></i>{{ $user->student->group->name ?? 'Aucun groupe' }}</span>
                            </div>
                        @else
                            <div>
                                <span class="d-block small"><strong class="text-secondary">Spécialité:</strong> {{ $user->professor->speciality ?? 'Non spécifié' }}</span>
                                <span class="text-muted small"><strong class="text-secondary">Grade:</strong> {{ $user->professor->grade ?? 'Non spécifié' }}</span>
                            </div>
                        @endif
                    </td>
                    <td class="text-muted small">
                        <i class="bi bi-calendar-check me-1"></i>{{ $user->created_at->format('d/m/Y à H:i') }}
                        <small class="d-block text-secondary opacity-75">{{ $user->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-2">
                            <form action="{{ route('admin.approvals.approve', $user) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success px-3 py-2 rounded-3 fw-bold d-flex align-items-center gap-1.5 transition-transform hover-scale">
                                    <i class="bi bi-check-circle-fill"></i> Approuver
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.approvals.reject', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir rejeter cette inscription ? Le compte temporaire sera définitivement supprimé.');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3 py-2 rounded-3 fw-bold d-flex align-items-center gap-1.5 transition-transform hover-scale">
                                    <i class="bi bi-x-circle-fill"></i> Rejeter
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <div class="py-4">
                            <i class="bi bi-shield-check display-3 text-success mb-3 d-block opacity-50"></i>
                            <h5 class="fw-bold text-secondary">Aucune inscription en attente</h5>
                            <p class="small text-muted mb-0">Tous les comptes inscrits ont été vérifiés et approuvés !</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $users->links() }}
    </div>
    @endif
</div>

<style>
.transition-transform {
    transition: all 0.2s ease-in-out;
}
.hover-scale:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
</style>
@endsection
