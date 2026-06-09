@extends('layouts.app')
@section('page-title', 'Salles')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-premium">
            <div class="card-header">Ajouter une salle</div>
            <div class="card-body">
                <form action="{{ route('admin.rooms.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Capacité</label>
                        <input type="number" name="capacity" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bâtiment</label>
                        <input type="text" name="building" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Équipement</label>
                        <input type="text" name="equipment" class="form-control" placeholder="Projecteur, PC...">
                    </div>
                    <button type="submit" class="btn btn-upf w-100">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-premium">
            <div class="table-responsive">
                <table class="table table-premium table-hover mb-0">
                    <thead><tr><th>Salle</th><th>Capacité</th><th>Bâtiment</th><th>Réservations</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->capacity }} places</td>
                            <td>{{ $item->building ?? '—' }}</td>
                            <td><span class="badge bg-primary">{{ $item->reservations_count }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Aucune salle.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
