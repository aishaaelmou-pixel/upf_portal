@extends('layouts.app')
@section('page-title', 'Nouvelle demande')
@section('sidebar')@include('partials.sidebar-student')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('student.requests.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium col-lg-8">
    <div class="card-header">Soumettre une demande</div>
    <div class="card-body">
        <form action="{{ route('student.requests.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Type de document</label>
                <select name="type" class="form-select" required>
                    <option value="">— Choisir —</option>
                    <option value="attestation_scolarite">Attestation de scolarité</option>
                    <option value="releve_notes">Relevé de notes</option>
                    <option value="certificat_inscription">Certificat d'inscription</option>
                </select>
            </div>
            <p class="small text-muted">Votre demande sera traitée par l'administration. Vous recevrez une notification lorsque le document sera prêt.</p>
            <button type="submit" class="btn btn-upf">Soumettre la demande</button>
        </form>
    </div>
</div>
@endsection
