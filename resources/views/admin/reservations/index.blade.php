@extends('layouts.app')
@section('page-title', 'Réservations de salles')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-4 btn-group">
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-primary btn-sm active">Mes Réservations</a>
    <a href="{{ route('reservations.calendar') }}" class="btn btn-outline-secondary btn-sm">Calendrier</a>
    <a href="{{ route('reservations.campus') }}" class="btn btn-outline-secondary btn-sm">Carte Campus</a>
    <a href="{{ route('reservations.smart') }}" class="btn btn-outline-secondary btn-sm">Smart Booking</a>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-premium">
            <div class="card-header">Créer une réservation</div>
            <div class="card-body">
                <form action="{{ route('admin.reservations.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Salle</label>
                        <select name="room_id" class="form-select" required>
                            @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Professeur</label>
                        <select name="professor_id" class="form-select" required>
                            @foreach($professors as $p)
                            <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Début</label>
                            <input type="time" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Fin</label>
                            <input type="time" name="end_time" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motif</label>
                        <textarea name="purpose" class="form-control" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-upf w-100">Créer</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-premium">
            <div class="table-responsive">
                <table class="table table-premium table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Salle</th>
                            <th>Professeur</th>
                            <th>Date</th>
                            <th>Horaire</th>
                            <th>Motif</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $r)
                        <tr>
                            <td>{{ $r->room->name }}</td>
                            <td>{{ $r->professor->user->name }}</td>
                            <td>{{ $r->date->format('d/m/Y') }}</td>
                            <td>{{ substr($r->start_time, 0, 5) }} — {{ substr($r->end_time, 0, 5) }}</td>
                            <td>{{ Str::limit($r->purpose, 40) }}</td>
                            <td>
                                <form action="{{ route('admin.reservations.destroy', $r) }}" method="POST" onsubmit="return confirm('Annuler ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucune réservation.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
