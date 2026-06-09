@extends('layouts.app')
@section('page-title', 'Affecter les Étudiants')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.filieres') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="row g-4">
    <!-- Assignment Form -->
    <div class="col-lg-6">
        <div class="card card-premium">
            <div class="card-header bg-primary text-white">Affecter des étudiants à la filière : {{ $filiere->name }}</div>
            <div class="card-body">
                @if($groups->isEmpty())
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Vous devez créer au moins un groupe dans cette filière avant d'y affecter des étudiants.
                    </div>
                @else
                    <form action="{{ route('admin.filieres.affect.store', $filiere) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Sélectionner les étudiants à affecter</label>
                            <div class="border rounded p-3 bg-light" style="max-height: 250px; overflow-y: auto;">
                                @forelse($unaffectedStudents as $student)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="student_ids[]" value="{{ $student->id }}" id="stud-{{ $student->id }}">
                                        <label class="form-check-label" for="stud-{{ $student->id }}">
                                            <strong>{{ $student->user->name }}</strong> 
                                            <span class="text-muted">({{ $student->cne }})</span>
                                            @if($student->group)
                                                <small class="badge bg-secondary ms-1">Actuel : {{ $student->group->name }} ({{ $student->group->filiere->code ?? '—' }})</small>
                                            @endif
                                        </label>
                                    </div>
                                @empty
                                    <div class="text-muted text-center py-3">Aucun étudiant disponible en dehors de cette filière.</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Choisir le groupe cible dans {{ $filiere->code }}</label>
                            <select name="group_id" class="form-select" required>
                                <option value="">— Sélectionner —</option>
                                @foreach($groups as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->level ?? 'Niveau' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-upf w-100" {{ $unaffectedStudents->isEmpty() ? 'disabled' : '' }}>Affecter les étudiants</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Currently Affected Students List -->
    <div class="col-lg-6">
        <div class="card card-premium">
            <div class="card-header bg-dark text-white">Étudiants affectés ({{ $affectedStudents->count() }})</div>
            <div class="table-responsive" style="max-height: 480px;">
                <table class="table table-premium table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>CNE</th>
                            <th>Groupe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($affectedStudents as $student)
                            <tr>
                                <td><strong>{{ $student->user->name }}</strong></td>
                                <td>{{ $student->cne }}</td>
                                <td><span class="badge bg-primary">{{ $student->group->name }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Aucun étudiant actuellement affecté.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
