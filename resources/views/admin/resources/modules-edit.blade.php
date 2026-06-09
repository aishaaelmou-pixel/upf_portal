@extends('layouts.app')
@section('page-title', 'Modifier le Module')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.modules') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium col-lg-8">
    <div class="card-header">Modifier Module : {{ $module->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.modules.update', $module) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Filière</label>
                <select name="filiere_id" class="form-select" required>
                    @foreach($filieres as $f)
                    <option value="{{ $f->id }}" {{ $module->filiere_id == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Nom du module</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $module->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $module->code) }}" required>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <label class="form-label">Semestre</label>
                    <input type="number" name="semester" class="form-control" min="1" max="6" value="{{ old('semester', $module->semester) }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Crédits</label>
                    <input type="number" name="credits" class="form-control" min="1" value="{{ old('credits', $module->credits) }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Groupes</label>
                <select name="group_ids[]" class="form-select" multiple size="4">
                    @foreach($groups as $g)
                    <option value="{{ $g->id }}" {{ in_array($g->id, $module->groups->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Professeurs</label>
                <select name="professor_ids[]" class="form-select" multiple size="4">
                    @foreach($professors as $p)
                    <option value="{{ $p->id }}" {{ in_array($p->id, $module->professors->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $p->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-upf w-100">Enregistrer les modifications</button>
        </form>
    </div>
</div>
@endsection
