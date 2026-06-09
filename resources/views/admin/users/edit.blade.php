@extends('layouts.app')
@section('page-title', 'Modifier l\'utilisateur')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index', ['role' => $user->role]) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour</a>
</div>

<div class="card card-premium col-lg-8">
    <div class="card-header">Modifier le compte de {{ $user->name }}</div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nouveau mot de passe <small class="text-muted">(laisser vide pour ne pas modifier)</small></label>
                    <input type="password" name="password" class="form-control" minlength="8">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rôle</label>
                    <select name="role" id="roleSelect" class="form-select" required>
                        <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Étudiant</option>
                        <option value="professor" {{ old('role', $user->role) === 'professor' ? 'selected' : '' }}>Professeur</option>
                        <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Personnel</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrateur</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Photo de profil</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    @if($user->photo)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo actuelle" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                    @endif
                </div>
            </div>

            <!-- Student specific fields -->
            <div id="studentFields" class="mt-3 border-top pt-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">CNE</label>
                        <input type="text" name="cne" class="form-control" value="{{ old('cne', $user->student?->cne) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date de naissance</label>
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $user->student?->birth_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Groupe</label>
                        <select name="group_id" class="form-select">
                            <option value="">— Choisir —</option>
                            @foreach($groups as $g)
                            <option value="{{ $g->id }}" {{ old('group_id', $user->student?->group_id) == $g->id ? 'selected' : '' }}>{{ $g->name }} ({{ $g->filiere->name }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Professor specific fields -->
            <div id="professorFields" class="mt-3 border-top pt-3 d-none">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Spécialité</label>
                        <input type="text" name="speciality" class="form-control" value="{{ old('speciality', $user->professor?->speciality) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Grade</label>
                        <input type="text" name="grade" class="form-control" value="{{ old('grade', $user->professor?->grade) }}" placeholder="Ex: PES, PH, PA">
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-upf">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
function toggleFields(role) {
    document.getElementById('studentFields').classList.toggle('d-none', role !== 'student');
    document.getElementById('professorFields').classList.toggle('d-none', role !== 'professor');
}

document.getElementById('roleSelect').addEventListener('change', function() {
    toggleFields(this.value);
});

toggleFields(document.getElementById('roleSelect').value);
</script>
@endpush
@endsection
