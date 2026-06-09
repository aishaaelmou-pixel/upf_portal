@extends('layouts.app')
@section('page-title', 'Nouvelle entrée - Cahier de textes')
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('professor.lesson-logs.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-journal-plus"></i> Enregistrer une séance</div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger border-0">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('professor.lesson-logs.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Module</label>
                            <select name="module_id" class="form-select" required>
                                <option value="">Choisir un module</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}">{{ $module->name }} ({{ $module->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date de la séance</label>
                            <input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Heure début</label>
                            <input type="time" name="start_time" class="form-control" required value="08:30">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Heure fin</label>
                            <input type="time" name="end_time" class="form-control" required value="10:30">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Type de séance</label>
                            <select name="session_type" class="form-select" required>
                                <option value="cours">Cours magistral</option>
                                <option value="td">Travaux dirigés</option>
                                <option value="tp">Travaux pratiques</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Objectif pédagogique et déroulement</label>
                        <textarea name="objective" class="form-control" rows="5" required placeholder="Décrivez les notions abordées, chapitres traités, exercices faits..."></textarea>
                    </div>
                    <div class="alert alert-info border-0 d-flex gap-3">
                        <i class="bi bi-stars fs-3"></i>
                        <div><strong>Résumé IA automatique</strong><br><span class="small">Après validation, un résumé professionnel de la séance sera généré et enregistré.</span></div>
                    </div>
                    <button type="submit" class="btn btn-upf w-100 py-2"><i class="bi bi-check-circle me-1"></i> Enregistrer et générer le résumé IA</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-app">
            <div class="card-head"><i class="bi bi-lightbulb text-warning"></i> Conseils</div>
            <div class="card-body text-muted small">
                <p>Pour un résumé utile, indiquez clairement le chapitre, les exercices traités, les notions clés et le travail demandé pour la séance suivante.</p>
            </div>
        </div>
    </div>
</div>
@endsection
