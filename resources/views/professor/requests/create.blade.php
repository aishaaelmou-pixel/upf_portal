@extends('layouts.app')
@section('page-title', \App\Models\AdminRequest::$types[$type] ?? 'Nouvelle demande')
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('professor.requests.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-file-earmark-plus"></i> {{ \App\Models\AdminRequest::$types[$type] ?? 'Demande' }}</div>
            <div class="card-body">
                <form action="{{ route('professor.requests.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">

                    @if($type === 'ordre_mission')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Destination</label>
                            <input type="text" name="destination" class="form-control" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date début</label>
                                <input type="date" name="date_debut" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Date fin</label>
                                <input type="date" name="date_fin" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Motif de la mission</label>
                            <textarea name="motif" class="form-control" rows="4" required></textarea>
                        </div>
                    @else
                        <div class="alert alert-info border-0">
                            Une attestation de travail sera générée à votre nom après validation par l'administration.
                        </div>
                    @endif

                    <button type="submit" class="btn btn-upf"><i class="bi bi-send me-1"></i> Soumettre la demande</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
