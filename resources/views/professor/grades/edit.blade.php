@extends('layouts.app')
@section('page-title', 'Notes - '.$module->name)
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')
<div class="card-app mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <a href="{{ route('professor.grades.index') }}" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left"></i> Retour</a>
            <h5 class="fw-bold mb-1">{{ $module->name }}</h5>
            <p class="text-muted mb-0">{{ $module->code }} - Note finale = moyenne CC × 0,4 + examen × 0,6</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $students->count() }} étudiant(s)</span>
    </div>
</div>

<div class="card-app">
    <form action="{{ route('professor.grades.update', $module) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="table-responsive">
            <table class="table table-app align-middle mb-0">
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>CNE</th>
                        <th style="width:120px">CC1</th>
                        <th style="width:120px">CC2</th>
                        <th style="width:120px">Examen</th>
                        <th>Finale</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php $g = $grades[$student->id] ?? null; @endphp
                        <tr>
                            <td><strong>{{ $student->user->name }}</strong></td>
                            <td><span class="badge bg-light text-dark border">{{ $student->cne }}</span></td>
                            <td><input type="number" step="0.01" min="0" max="20" name="grades[{{ $student->id }}][cc1]" class="form-control form-control-sm" value="{{ $g?->cc1 }}"></td>
                            <td><input type="number" step="0.01" min="0" max="20" name="grades[{{ $student->id }}][cc2]" class="form-control form-control-sm" value="{{ $g?->cc2 }}"></td>
                            <td><input type="number" step="0.01" min="0" max="20" name="grades[{{ $student->id }}][exam]" class="form-control form-control-sm" value="{{ $g?->exam }}"></td>
                            <td><span class="badge bg-primary">{{ $g?->final_grade ?? '-' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Aucun étudiant dans ce module.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Les notes sont limitées entre 0 et 20.</small>
            <button type="submit" class="btn btn-upf"><i class="bi bi-check2-circle me-1"></i> Enregistrer les notes</button>
        </div>
    </form>
</div>
@endsection
