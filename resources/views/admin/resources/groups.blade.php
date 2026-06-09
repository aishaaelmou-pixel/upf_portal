@extends('layouts.app')
@section('page-title', 'Groupes')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-premium">
            <div class="card-header">Ajouter un groupe</div>
            <div class="card-body">
                <form action="{{ route('admin.groups.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Filière</label>
                        <select name="filiere_id" class="form-select" required>
                            @foreach($filieres as $f)
                            <option value="{{ $f->id }}">{{ $f->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nom du groupe</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Niveau</label>
                        <input type="text" name="level" class="form-control" placeholder="Ex: L3">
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
                    <thead><tr><th>Groupe</th><th>Filière</th><th>Niveau</th><th>Étudiants</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->filiere->name }}</td>
                            <td>{{ $item->level ?? '—' }}</td>
                            <td><span class="badge bg-primary">{{ $item->students_count }}</span></td>
                            <td>
                                <a href="{{ route('admin.groups.affect', $item) }}" class="btn btn-sm btn-outline-success" title="Affecter des étudiants"><i class="bi bi-person-plus-fill"></i></a>
                                <a href="{{ route('admin.groups.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.groups.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce groupe ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Aucun groupe.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
