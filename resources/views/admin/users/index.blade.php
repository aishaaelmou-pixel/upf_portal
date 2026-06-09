@extends('layouts.app')
@section('page-title', 'Utilisateurs')
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div class="btn-group">
        <a href="{{ route('admin.users.index', ['role' => 'student']) }}" class="btn btn-sm {{ $role === 'student' ? 'btn-upf' : 'btn-outline-secondary' }}">Étudiants</a>
        <a href="{{ route('admin.users.index', ['role' => 'professor']) }}" class="btn btn-sm {{ $role === 'professor' ? 'btn-upf' : 'btn-outline-secondary' }}">Professeurs</a>
        <a href="{{ route('admin.users.index', ['role' => 'staff']) }}" class="btn btn-sm {{ $role === 'staff' ? 'btn-upf' : 'btn-outline-secondary' }}">Personnel</a>
        <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn btn-sm {{ $role === 'admin' ? 'btn-upf' : 'btn-outline-secondary' }}">Admins</a>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-upf"><i class="bi bi-person-plus"></i> Nouvel utilisateur</a>
</div>

<div class="card card-premium">
    <div class="table-responsive">
        <table class="table table-premium table-hover mb-0">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Nom</th>
                    <th>Email</th>
                    @if($role === 'student')<th>CNE</th><th>Groupe</th>@endif
                    @if($role === 'professor')<th>Spécialité</th><th>Grade</th>@endif
                    @if($role === 'staff')<th>Téléphone</th>@endif
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo de {{ $user->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-secondary border" style="width: 40px; height: 40px;">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    @if($role === 'student')
                    <td>{{ $user->student?->cne }}</td>
                    <td>{{ $user->student?->group?->name ?? '—' }}</td>
                    @endif
                    @if($role === 'professor')
                    <td>{{ $user->professor?->speciality ?? '—' }}</td>
                    <td>{{ $user->professor?->grade ?? '—' }}</td>
                    @endif
                    @if($role === 'staff')
                    <td>{{ $user->phone ?? '—' }}</td>
                    @endif
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-info" title="Voir le profil"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="bi bi-pencil"></i></a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer">{{ $users->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
