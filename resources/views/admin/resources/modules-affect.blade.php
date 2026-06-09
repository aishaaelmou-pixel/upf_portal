@extends('layouts.app')
@section('page-title', 'Affectation des Professeurs au Module')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.modules') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium col-lg-8">
    <div class="card-header bg-primary text-white">Affecter des professeurs au module : {{ $module->name }} ({{ $module->code }})</div>
    <div class="card-body">
        <form action="{{ route('admin.modules.affect.store', $module) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="form-label">Sélectionner les professeurs en charge</label>
                <div class="border rounded p-3 bg-light" style="max-height: 350px; overflow-y: auto;">
                    @foreach($allProfessors as $p)
                        @php
                            $isAssigned = $module->professors->contains($p->id);
                        @endphp
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="professor_ids[]" value="{{ $p->id }}" id="prof-{{ $p->id }}" {{ $isAssigned ? 'checked' : '' }}>
                            <label class="form-check-label" for="prof-{{ $p->id }}">
                                <strong>{{ $p->user->name }}</strong>
                                <span class="text-muted small">({{ $p->speciality ?? 'Pas de spécialité' }})</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-upf w-100">Enregistrer l'affectation</button>
        </form>
    </div>
</div>
@endsection
