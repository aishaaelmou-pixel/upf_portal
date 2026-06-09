@extends('layouts.app')
@section('page-title', 'Profil de l\'utilisateur')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index', ['role' => $user->role]) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-upf btn-sm ms-2"><i class="bi bi-pencil"></i> Modifier le profil</a>
</div>

<div class="row g-4">
    <!-- Profil Card Info -->
    <div class="col-lg-4">
        <div class="card card-premium text-center py-4">
            <div class="position-relative d-inline-block mx-auto mb-3">
                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo de {{ $user->name }}" class="rounded-circle border border-primary p-1" style="width: 140px; height: 140px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-secondary mx-auto" style="width: 140px; height: 140px; font-size: 3rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
                <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'professor' ? 'info' : ($user->role === 'staff' ? 'warning' : 'primary')) }} px-3 py-2" style="font-size: 0.8rem;">
                    {{ ucfirst($user->role === 'student' ? 'Étudiant' : ($user->role === 'professor' ? 'Professeur' : ($user->role === 'staff' ? 'Personnel' : 'Administrateur'))) }}
                </span>
            </div>
            <h4 class="mt-2 mb-1">{{ $user->name }}</h4>
            <p class="text-muted small">{{ $user->email }}</p>
            <div class="border-top pt-3 mt-3 px-4 text-start">
                <p class="mb-2"><strong>Téléphone :</strong> {{ $user->phone ?? '—' }}</p>
                <p class="mb-2"><strong>Statut du compte :</strong> 
                    <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                        {{ $user->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </p>
                @if($user->role === 'student')
                    <p class="mb-2"><strong>CNE :</strong> {{ $user->student?->cne ?? '—' }}</p>
                    <p class="mb-2"><strong>Groupe :</strong> {{ $user->student?->group?->name ?? '—' }}</p>
                    <p class="mb-2"><strong>Filière :</strong> {{ $user->student?->group?->filiere?->name ?? '—' }}</p>
                    <p class="mb-2"><strong>Date de naissance :</strong> {{ $user->student?->birth_date?->format('d/m/Y') ?? '—' }}</p>
                @elseif($user->role === 'professor')
                    <p class="mb-2"><strong>Spécialité :</strong> {{ $user->professor?->speciality ?? '—' }}</p>
                    <p class="mb-2"><strong>Grade :</strong> {{ $user->professor?->grade ?? '—' }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Student Cards and Badge Display -->
    @if($user->role === 'student')
    <div class="col-lg-8">
        <div class="card card-premium mb-4">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                <span><i class="bi bi-person-badge-fill me-2"></i> Badge Étudiant</span>
                <button onclick="window.print()" class="btn btn-sm btn-light"><i class="bi bi-printer"></i> Imprimer</button>
            </div>
            <div class="card-body d-flex justify-content-center py-4 bg-light">
                <!-- Badge design -->
                <div class="student-badge bg-white shadow-sm border border-secondary rounded p-3 text-center position-relative" style="width: 280px; min-height: 400px; border-top: 8px solid #2B4C8C !important;">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="fw-bold text-primary" style="font-size: 0.9rem; tracking: 1px;">UNIVERSITÉ POLYTECHNIQUE</div>
                    </div>
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo badge" class="rounded border mb-3" style="width: 100px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded border bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 120px; font-size: 2rem;">
                            <i class="bi bi-person-fill text-muted"></i>
                        </div>
                    @endif
                    <h5 class="mb-1 text-dark fw-bold text-uppercase" style="font-size: 1.1rem;">{{ $user->name }}</h5>
                    <p class="text-primary fw-semibold mb-2" style="font-size: 0.9rem;">ÉTUDIANT</p>
                    
                    <div class="bg-light p-2 rounded text-start mb-3" style="font-size: 0.8rem;">
                        <div class="mb-1"><strong>CNE :</strong> {{ $user->student?->cne ?? '—' }}</div>
                        <div class="mb-1"><strong>Filière :</strong> {{ $user->student?->group?->filiere?->code ?? '—' }}</div>
                        <div><strong>Niveau :</strong> {{ $user->student?->group?->level ?? '—' }}</div>
                    </div>
                    
                    <div class="text-center mt-3 pt-2 border-top">
                        <!-- Simulated barcode -->
                        <div class="barcode bg-dark mx-auto mb-1" style="height: 30px; width: 80%; background: repeating-linear-gradient(90deg, #000, #000 2px, #fff 2px, #fff 5px);"></div>
                        <small class="text-muted" style="font-size: 0.7rem;">UPF-{{ $user->student?->cne ?? $user->id }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-premium">
            <div class="card-header bg-success text-white d-flex align-items-center justify-content-between">
                <span><i class="bi bi-phone me-2"></i> Carte Numérique (Mobile Wallet Mockup)</span>
            </div>
            <div class="card-body d-flex justify-content-center py-4 bg-light">
                <!-- Mobile card design -->
                <div class="digital-card bg-gradient shadow rounded-4 p-4 text-white text-start position-relative" style="width: 320px; height: 200px; background: linear-gradient(135deg, #2B4C8C 0%, #B02A7C 100%);">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="fw-bold" style="font-size: 0.85rem; letter-spacing: 1px;">CARTE ÉTUDIANT</div>
                            <div class="opacity-75" style="font-size: 0.65rem;">UPF PORTAL</div>
                        </div>
                        <i class="bi bi-wifi-2 fs-4 rotate-90"></i>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3 mt-2">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo wallet" class="rounded-circle border border-white" style="width: 50px; height: 50px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.5rem;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold" style="font-size: 1rem;">{{ $user->name }}</div>
                            <div class="opacity-75" style="font-size: 0.75rem;">CNE: {{ $user->student?->cne ?? '—' }}</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-end mt-4 pt-1" style="font-size: 0.7rem;">
                        <div>
                            <div class="opacity-50">FILIÈRE</div>
                            <div class="fw-semibold">{{ $user->student?->group?->filiere?->name ?? '—' }}</div>
                        </div>
                        <div>
                            <div class="opacity-50">VALIDE JUSQU'AU</div>
                            <div class="fw-semibold">31/07/2026</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
