@extends('layouts.app')
@section('page-title', 'Affectation des Étudiants au Groupe')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.groups') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="row g-4">
    <!-- Assignment Form -->
    <div class="col-lg-6">
        <div class="card card-premium">
            <div class="card-header bg-primary text-white">Affecter des étudiants au groupe : {{ $group->name }}</div>
            <div class="card-body">
                <form action="{{ route('admin.groups.affect.store', $group) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Sélectionner les étudiants à ajouter</label>
                        <div class="border rounded p-3 bg-light" style="max-height: 350px; overflow-y: auto;">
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
                                <div class="text-muted text-center py-3">Aucun autre étudiant disponible.</div>
                            @endforelse
                        </div>
                    </div>

                    <button type="submit" class="btn btn-upf w-100" {{ $unaffectedStudents->isEmpty() ? 'disabled' : '' }}>Affecter au groupe</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Currently Affected Students List -->
    <div class="col-lg-6">
        <div class="card card-premium">
            <div class="card-header bg-dark text-white">Membres du groupe ({{ $affectedStudents->count() }})</div>
            <div class="table-responsive" style="max-height: 480px;">
                <table class="table table-premium table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>CNE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($affectedStudents as $student)
                            <tr>
                                <td><strong>{{ $student->user->name }}</strong></td>
                                <td>{{ $student->cne }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">Aucun étudiant dans ce groupe.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
