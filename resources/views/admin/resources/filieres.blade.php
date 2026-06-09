@extends('layouts.app')
@section('page-title', 'Filières')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-premium">
            <div class="card-header">Ajouter une filière</div>
            <div class="card-body">
                <form action="{{ route('admin.filieres.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-upf w-100">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-premium">
            <div class="card-header">Liste des filières</div>
            <div class="table-responsive">
                <table class="table table-premium table-hover mb-0">
                    <thead><tr><th>Code</th><th>Nom</th><th>Groupes</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->code }}</strong></td>
                            <td>{{ $item->name }}</td>
                            <td><span class="badge bg-primary">{{ $item->groups_count }}</span></td>
                            <td>
                                <a href="{{ route('admin.filieres.affect', $item) }}" class="btn btn-sm btn-outline-success" title="Affecter des étudiants"><i class="bi bi-person-plus-fill"></i></a>
                                <a href="{{ route('admin.filieres.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.filieres.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette filière ainsi que ses groupes et modules ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Aucune filière.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
