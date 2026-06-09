@extends('layouts.app')
@section('page-title', 'Notifications')
@section('breadcrumb')
    <a href="{{ auth()->user()->dashboardRoute() }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Notifications</span>
@endsection
@section('sidebar')
    @if(auth()->user()->isStudent()) @include('partials.sidebar-student')
    @elseif(auth()->user()->isProfessor()) @include('partials.sidebar-professor')
    @else @include('partials.sidebar-admin') @endif
@endsection
@section('content')

<div class="card-app">
    <div class="card-head">
        <span><i class="bi bi-bell-fill"></i> Mes notifications</span>
        @if($notifications->whereNull('read_at')->count())
        <span class="badge bg-danger">{{ $notifications->whereNull('read_at')->count() }} non lue(s)</span>
        @endif
    </div>
    <div class="card-body p-0">
        @forelse($notifications as $n)
        <div class="activity-item px-4 {{ $n->read_at ? 'opacity-75' : '' }}">
            <div class="act-icon" style="background:{{ $n->read_at ? '#f1f5f9' : '#dbeafe' }};color:{{ $n->read_at ? '#64748b' : '#1d4ed8' }}">
                <i class="bi bi-{{ $n->read_at ? 'check-circle' : 'bell-fill' }}"></i>
            </div>
            <div class="flex-grow-1">
                <strong>
                    @if($n->link)
                        <a href="{{ $n->link }}" class="text-decoration-none text-primary hover-underline">{{ $n->title }} <i class="bi bi-box-arrow-up-right small ms-1"></i></a>
                    @else
                        {{ $n->title }}
                    @endif
                </strong>
                <p class="mb-1 small text-muted">{{ $n->message }}</p>
                <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
            </div>
            @unless($n->read_at)
            <form action="{{ route('notifications.read', $n->id) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-sm btn-outline-primary">Marquer lu</button>
            </form>
            @endunless
        </div>
        @empty
        <div class="empty-state py-5">
            <i class="bi bi-bell-slash"></i>
            <h6>Aucune notification</h6>
            <p class="mb-0">Vous serez notifié lors du traitement de vos demandes.</p>
        </div>
        @endforelse
    </div>
    @if($notifications->hasPages())
    <div class="card-body border-top">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
