@extends('layouts.app')
@section('page-title', 'Modules')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-premium">
            <div class="card-header">Créer un module</div>
            <div class="card-body">
                <form action="{{ route('admin.modules.store') }}" method="POST">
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
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Semestre</label>
                            <input type="number" name="semester" class="form-control" min="1" max="6" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Crédits</label>
                            <input type="number" name="credits" class="form-control" min="1" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Groupes</label>
                        <select name="group_ids[]" class="form-select" multiple size="4">
                            @foreach($groups as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Professeurs</label>
                        <select name="professor_ids[]" class="form-select" multiple size="4">
                            @foreach($professors as $p)
                            <option value="{{ $p->id }}">{{ $p->user->name }}</option>
                            @endforeach
                        </select>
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
                    <thead><tr><th>Code</th><th>Module</th><th>Sem.</th><th>Groupes</th><th>Professeurs</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>{{ $item->code }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->semester }}</td>
                            <td>@foreach($item->groups as $g)<span class="badge bg-light text-dark">{{ $g->name }}</span> @endforeach</td>
                            <td>@foreach($item->professors as $p)<small>{{ $p->user->name }}</small><br>@endforeach</td>
                            <td>
                                <a href="{{ route('admin.modules.affect', $item) }}" class="btn btn-sm btn-outline-success" title="Affecter des professeurs"><i class="bi bi-person-plus-fill"></i></a>
                                <a href="{{ route('admin.modules.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.modules.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce module ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucun module.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
