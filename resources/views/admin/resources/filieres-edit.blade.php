@extends('layouts.app')
@section('page-title', 'Modifier la Filière')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.filieres') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium col-lg-6">
    <div class="card-header">Modifier Filière : {{ $filiere->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.filieres.update', $filiere) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $filiere->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $filiere->code) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $filiere->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-upf w-100">Enregistrer les modifications</button>
        </form>
    </div>
</div>
@endsection
