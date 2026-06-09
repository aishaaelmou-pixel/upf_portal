@extends('layouts.app')
@section('page-title', 'Carte du Campus')
@section('breadcrumb')
    <a href="{{ auth()->user()->dashboardRoute() }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Carte Interactive</span>
@endsection
@section('sidebar')
    @if(auth()->user()->isProfessor())@include('partials.sidebar-professor')
    @else @include('partials.sidebar-admin') @endif
@endsection
@section('content')

<style>
    .campus-map {
        position: relative;
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }
    .room-box {
        background: #e9ecef;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        padding: 20px 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .room-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .room-box h5 { margin-bottom: 5px; font-weight: bold; }
    .room-status { font-size: 0.85rem; font-weight: 500; }
    .status-free { background-color: rgba(25, 135, 84, 0.1); border-color: #198754; color: #198754; }
    .status-busy { background-color: rgba(220, 53, 69, 0.1); border-color: #dc3545; color: #dc3545; }
</style>

<div class="mb-4 btn-group">
    <a href="{{ auth()->user()->isAdmin() ? route('admin.reservations.index') : route('professor.reservations.index') }}" class="btn btn-outline-secondary btn-sm">Mes Réservations</a>
    <a href="{{ route('reservations.calendar') }}" class="btn btn-outline-secondary btn-sm">Calendrier</a>
    <a href="{{ route('reservations.campus') }}" class="btn btn-primary btn-sm active">Carte Campus</a>
    <a href="{{ route('reservations.smart') }}" class="btn btn-outline-secondary btn-sm">Smart Booking</a>
</div>

<div class="card card-premium mb-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span><i class="bi bi-map"></i> État des salles en temps réel</span>
        <button id="refreshMap" class="btn btn-sm btn-outline-light"><i class="bi bi-arrow-clockwise"></i> Actualiser</button>
    </div>
    <div class="card-body text-center">
        <p class="text-muted mb-4">Cliquez sur une salle pour la réserver immédiatement.</p>
        
        <div class="campus-map" id="mapContainer">
            <div class="spinner-border text-primary m-auto" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

<!-- Quick Book Modal -->
<div class="modal fade" id="quickBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ auth()->user()->isAdmin() ? route('admin.reservations.store') : route('professor.reservations.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Réserver la salle <span id="modalRoomName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="room_id" id="modalRoomId">
                    @if(auth()->user()->isAdmin())
                    <div class="mb-3">
                        <label class="form-label">Professeur</label>
                        <select name="professor_id" class="form-select" required>
                            @foreach(\App\Models\Professor::with('user')->get() as $p)
                            <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">De</label>
                            <input type="time" name="start_time" class="form-control" value="{{ date('H:00') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">À</label>
                            <input type="time" name="end_time" class="form-control" value="{{ date('H:00', strtotime('+2 hours')) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motif</label>
                        <input type="text" name="purpose" class="form-control" required placeholder="Ex: Réunion, Rattrapage...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Confirmer la réservation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mapContainer = document.getElementById('mapContainer');
    const refreshBtn = document.getElementById('refreshMap');
    const quickBookModal = new bootstrap.Modal(document.getElementById('quickBookModal'));

    function loadMap() {
        mapContainer.innerHTML = '<div class="spinner-border text-primary m-auto" role="status"></div>';
        
        fetch('{{ route('api.reservations.map') }}')
            .then(res => res.json())
            .then(data => {
                mapContainer.innerHTML = '';
                for (const [id, room] of Object.entries(data)) {
                    let isFree = !room.occupied;
                    let statusClass = isFree ? 'status-free' : 'status-busy';
                    let statusText = isFree ? '<i class="bi bi-check-circle"></i> Libre' : '<i class="bi bi-x-circle"></i> Occupée';
                    
                    let box = document.createElement('div');
                    box.className = `room-box ${statusClass}`;
                    box.innerHTML = `
                        <h5>${room.name}</h5>
                        <div class="small text-muted mb-2"><i class="bi bi-people"></i> Cap: ${room.capacity}</div>
                        <div class="room-status">${statusText}</div>
                    `;
                    
                    box.addEventListener('click', function() {
                        document.getElementById('modalRoomName').textContent = room.name;
                        document.getElementById('modalRoomId').value = id;
                        quickBookModal.show();
                    });
                    
                    mapContainer.appendChild(box);
                }
            })
            .catch(err => {
                mapContainer.innerHTML = '<div class="text-danger">Erreur de chargement de la carte.</div>';
            });
    }

    refreshBtn.addEventListener('click', loadMap);
    loadMap(); // Initial load
});
</script>
@endpush
