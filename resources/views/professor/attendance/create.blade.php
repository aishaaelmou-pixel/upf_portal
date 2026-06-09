@extends('layouts.app')
@section('page-title', 'Présence - '.$module->name)
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <a href="{{ route('professor.attendance.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Retour</a>
            <h5 class="fw-bold mb-1">Liste de présence</h5>
            <p class="text-muted mb-0">{{ $module->name }} - {{ $module->code }}</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $students->count() }} étudiant(s)</span>
    </div>
</div>

<div class="card-app">
    @if($errors->any())
        <div class="alert alert-danger border-0 m-3 mb-0">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('professor.attendance.store', $module) }}" method="POST">
        @csrf
        <div class="card-body border-bottom">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Heure début</label>
                    <input type="time" name="start_time" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Heure fin</label>
                    <input type="time" name="end_time" class="form-control">
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-app align-middle mb-0">
                <thead><tr><th>CNE</th><th>Étudiant</th><th class="text-center">Présent</th></tr></thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td><span class="badge bg-light text-dark border">{{ $student->cne }}</span></td>
                            <td><strong>{{ $student->user->name }}</strong></td>
                            <td class="text-center">
                                <input type="hidden" name="presence[{{ $student->id }}]" value="0">
                                <input type="checkbox" name="presence[{{ $student->id }}]" value="1" class="form-check-input" checked>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Aucun étudiant dans ce module.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Les étudiants décochés seront enregistrés comme absents.</small>
            <button type="submit" class="btn btn-upf"><i class="bi bi-check2-circle me-1"></i> Enregistrer la liste</button>
        </div>
    </form>
</div>
@endsection
