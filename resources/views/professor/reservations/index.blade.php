@extends('layouts.app')
@section('page-title', __('app.reservations'))
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Réservation de salles</h5>
            <p class="text-muted mb-0">Réservez une salle, consultez vos demandes et les disponibilités.</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('professor.reservations.index') }}" class="btn btn-primary btn-sm active">Mes réservations</a>
            <a href="{{ route('reservations.calendar') }}" class="btn btn-outline-secondary btn-sm">Calendrier</a>
            <a href="{{ route('reservations.campus') }}" class="btn btn-outline-secondary btn-sm">Carte campus</a>
            <a href="{{ route('reservations.smart') }}" class="btn btn-outline-secondary btn-sm">Smart booking</a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-plus-circle"></i> Nouvelle réservation</div>
            <div class="card-body">
                <form action="{{ route('professor.reservations.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Salle</label>
                        <select name="room_id" class="form-select" required>
                            <option value="">Choisir une salle</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->capacity }} places)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date</label>
                        <input type="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Début</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Fin</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motif</label>
                        <textarea name="purpose" class="form-control" rows="3" required placeholder="Cours, réunion, soutenance..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-upf w-100"><i class="bi bi-calendar-check me-1"></i> Réserver</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-app mb-4">
            <div class="card-head"><i class="bi bi-calendar2-check"></i> Mes réservations</div>
            <div class="table-responsive">
                <table class="table table-app align-middle mb-0">
                    <thead><tr><th>Salle</th><th>Date</th><th>Horaire</th><th>Motif</th></tr></thead>
                    <tbody>
                        @forelse($myReservations as $r)
                            <tr>
                                <td><strong>{{ $r->room->name }}</strong></td>
                                <td>{{ $r->date->format('d/m/Y') }}</td>
                                <td>{{ substr($r->start_time, 0, 5) }} - {{ substr($r->end_time, 0, 5) }}</td>
                                <td>{{ Str::limit($r->purpose, 48) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Aucune réservation.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-app">
            <div class="card-head"><i class="bi bi-door-open"></i> Disponibilité des salles</div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach($rooms as $room)
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <strong>{{ $room->name }}</strong>
                                        <small class="d-block text-muted">{{ $room->building ?? 'Bâtiment principal' }} - {{ $room->capacity }} places</small>
                                    </div>
                                    @if($room->reservations->isNotEmpty())
                                        <span class="badge bg-warning text-dark">Occupée</span>
                                    @else
                                        <span class="badge bg-success">Libre</span>
                                    @endif
                                </div>
                                @if($room->reservations->isNotEmpty())
                                    <div class="mt-2 small text-muted">
                                        @foreach($room->reservations->take(3) as $res)
                                            <div>{{ $res->date->format('d/m') }} - {{ substr($res->start_time, 0, 5) }} à {{ substr($res->end_time, 0, 5) }}</div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
