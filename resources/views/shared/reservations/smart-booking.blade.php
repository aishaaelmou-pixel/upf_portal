@extends('layouts.app')
@section('page-title', 'Smart Booking')
@section('breadcrumb')
    <a href="{{ auth()->user()->dashboardRoute() }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Smart Booking</span>
@endsection
@section('sidebar')
    @if(auth()->user()->isProfessor())@include('partials.sidebar-professor')
    @else @include('partials.sidebar-admin') @endif
@endsection
@section('content')

<div class="mb-4 btn-group">
    <a href="{{ auth()->user()->isAdmin() ? route('admin.reservations.index') : route('professor.reservations.index') }}" class="btn btn-outline-secondary btn-sm">Mes Réservations</a>
    <a href="{{ route('reservations.calendar') }}" class="btn btn-outline-secondary btn-sm">Calendrier</a>
    <a href="{{ route('reservations.campus') }}" class="btn btn-outline-secondary btn-sm">Carte Campus</a>
    <a href="{{ route('reservations.smart') }}" class="btn btn-primary btn-sm active">Smart Booking</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-premium h-100 border-primary">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-magic"></i> Que cherchez-vous ?
            </div>
            <div class="card-body">
                <form id="smartSearchForm">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Date souhaitée</label>
                        <input type="date" id="s_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-muted small">De</label>
                            <input type="time" id="s_start" class="form-control" value="08:00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-muted small">À</label>
                            <input type="time" id="s_end" class="form-control" value="10:00" required>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Capacité minimale (personnes)</label>
                        <input type="number" id="s_capacity" class="form-control" placeholder="ex: 30">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small">Équipement requis (optionnel)</label>
                        <input type="text" id="s_equipment" class="form-control" placeholder="ex: Projecteur, Ordinateurs...">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm">
                        <i class="bi bi-search"></i> Trouver la salle idéale
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card card-premium h-100">
            <div class="card-header"><i class="bi bi-stars"></i> Salles Suggérées par l'IA</div>
            <div class="card-body bg-light" id="resultsArea">
                <div class="text-center text-muted my-5">
                    <i class="bi bi-robot display-1 opacity-25"></i>
                    <p class="mt-3">Remplissez vos critères à gauche.<br>Le système vérifiera les conflits et trouvera les meilleures salles disponibles.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour finaliser -->
<div class="modal fade" id="finalizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ auth()->user()->isAdmin() ? route('admin.reservations.store') : route('professor.reservations.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Finaliser la réservation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="room_id" id="f_room_id">
                    <input type="hidden" name="date" id="f_date">
                    <input type="hidden" name="start_time" id="f_start">
                    <input type="hidden" name="end_time" id="f_end">
                    
                    <div class="alert alert-success">
                        Réservation de <strong id="lbl_room"></strong> le <strong id="lbl_date"></strong> de <strong id="lbl_time"></strong>.
                    </div>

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
                        <label class="form-label">Motif de réservation</label>
                        <input type="text" name="purpose" class="form-control" required placeholder="Ex: Examen rattrapage">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success w-100">Confirmer Définitivement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('smartSearchForm');
    const resultsArea = document.getElementById('resultsArea');
    const finalizeModal = new bootstrap.Modal(document.getElementById('finalizeModal'));

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        resultsArea.innerHTML = '<div class="text-center my-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Recherche en cours...</p></div>';
        
        let date = document.getElementById('s_date').value;
        let start = document.getElementById('s_start').value;
        let end = document.getElementById('s_end').value;
        let capacity = document.getElementById('s_capacity').value;
        let equipment = document.getElementById('s_equipment').value;

        fetch('{{ route('api.reservations.smart') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ date, start_time: start, end_time: end, capacity, equipment })
        })
        .then(res => res.json())
        .then(data => {
            if (data.count === 0) {
                resultsArea.innerHTML = '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Aucune salle ne correspond à vos critères ou n\'est disponible pour ce créneau.</div>';
                return;
            }

            let html = '<div class="list-group">';
            data.rooms.forEach(room => {
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center mb-2 shadow-sm rounded border-0">
                        <div>
                            <h5 class="mb-1 text-primary">${room.name}</h5>
                            <small class="text-muted"><i class="bi bi-people"></i> Capacité: ${room.capacity} | <i class="bi bi-pc-display"></i> Équipement: ${room.equipment || 'Standard'}</small>
                        </div>
                        <button class="btn btn-success btn-sm btn-book" data-id="${room.id}" data-name="${room.name}">
                            <i class="bi bi-check2-circle"></i> Sélectionner
                        </button>
                    </div>
                `;
            });
            html += '</div>';
            resultsArea.innerHTML = html;

            document.querySelectorAll('.btn-book').forEach(btn => {
                btn.addEventListener('click', function() {
                    let roomId = this.getAttribute('data-id');
                    let roomName = this.getAttribute('data-name');
                    
                    document.getElementById('f_room_id').value = roomId;
                    document.getElementById('f_date').value = date;
                    document.getElementById('f_start').value = start;
                    document.getElementById('f_end').value = end;
                    
                    document.getElementById('lbl_room').textContent = roomName;
                    document.getElementById('lbl_date').textContent = date;
                    document.getElementById('lbl_time').textContent = start + ' à ' + end;
                    
                    finalizeModal.show();
                });
            });
        })
        .catch(err => {
            resultsArea.innerHTML = '<div class="alert alert-danger">Une erreur est survenue lors de la recherche.</div>';
        });
    });
});
</script>
@endpush
