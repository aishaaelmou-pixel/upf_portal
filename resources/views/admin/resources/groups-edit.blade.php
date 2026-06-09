@extends('layouts.app')
@section('page-title', 'Modifier le Groupe')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.groups') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium col-lg-6">
    <div class="card-header">Modifier Groupe : {{ $group->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.groups.update', $group) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Filière</label>
                <select name="filiere_id" class="form-select" required>
                    @foreach($filieres as $f)
                    <option value="{{ $f->id }}" {{ $group->filiere_id == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Nom du groupe</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $group->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Niveau</label>
                <input type="text" name="level" class="form-control" value="{{ old('level', $group->level) }}" placeholder="Ex: L3">
            </div>
            <button type="submit" class="btn btn-upf w-100">Enregistrer les modifications</button>
        </form>
    </div>
</div>
@endsection
