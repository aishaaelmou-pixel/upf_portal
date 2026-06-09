@extends('layouts.app')
@section('page-title', 'Messagerie')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Messagerie</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.msg-grid { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: 1rem; }
.msg-card { background: var(--upf-surface); border: 1px solid var(--upf-border); border-radius: 8px; overflow: hidden; }
.msg-head { display: flex; align-items: center; gap: .6rem; padding: .95rem 1rem; border-bottom: 1px solid var(--upf-border); font-weight: 900; color: var(--upf-text); }
.msg-body { padding: 1rem; }
.msg-item { padding: .75rem 0; border-bottom: 1px solid var(--upf-border); }
.msg-item:last-child { border-bottom: 0; }
.msg-item-title { font-weight: 800; color: var(--upf-text); font-size: .9rem; }
.msg-item-meta { font-size: .78rem; color: var(--upf-muted); margin-top: .15rem; }
.chip { display: inline-flex; align-items: center; padding: .28rem .55rem; border-radius: 999px; font-size: .75rem; font-weight: 900; }
.chip-blue { background: rgba(37,99,235,.1); color: #1e40af; border: 1px solid rgba(37,99,235,.16); }
.chip-green { background: rgba(16,185,129,.1); color: #047857; border: 1px solid rgba(16,185,129,.2); }
.chip-unread { background: rgba(239,68,68,.1); color: #b91c1c; border: 1px solid rgba(239,68,68,.2); }
@media(max-width:900px){ .msg-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="msg-grid">

    {{-- Envoyer un message individuel --}}
    <div class="msg-card">
        <div class="msg-head"><i class="bi bi-send-fill text-primary"></i> Envoyer un message individuel</div>
        <div class="msg-body">
            <form method="POST" action="{{ route('professor.messaging.send') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Destinataire (étudiant)</label>
                    <select name="recipient_id" class="form-select" required>
                        <option value="">— Choisir un étudiant —</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->student?->group?->name ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Objet</label>
                    <input type="text" name="title" class="form-control" required placeholder="Ex: Résultat du quiz">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Message</label>
                    <textarea name="message" class="form-control" rows="4" required placeholder="Votre message..."></textarea>
                </div>
                <button type="submit" class="btn btn-upf w-100"><i class="bi bi-send me-1"></i> Envoyer</button>
            </form>
        </div>
    </div>

    {{-- Envoyer une annonce à un module --}}
    <div class="msg-card">
        <div class="msg-head"><i class="bi bi-megaphone-fill text-warning"></i> Annonce à toute une promotion</div>
        <div class="msg-body">
            <form method="POST" action="{{ route('professor.messaging.broadcast') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Module / Promotion</label>
                    <select name="module_id" class="form-select" required>
                        <option value="">— Choisir un module —</option>
                        @foreach($students->pluck('student.group')->filter()->unique('id') as $group)
                            @foreach($group->modules ?? [] as $mod)
                                <option value="{{ $mod->id }}">{{ $mod->name }} ({{ $group->name }})</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Titre de l'annonce</label>
                    <input type="text" name="title" class="form-control" required placeholder="Ex: Report de l'examen">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Contenu</label>
                    <textarea name="message" class="form-control" rows="4" required placeholder="Votre annonce..."></textarea>
                </div>
                <button type="submit" class="btn btn-upf w-100"><i class="bi bi-broadcast me-1"></i> Envoyer à tous</button>
            </form>
        </div>
    </div>

    {{-- Boîte de réception (notifications reçues) --}}
    <div class="msg-card" style="grid-column: span 2;">
        <div class="msg-head">
            <i class="bi bi-inbox-fill text-success"></i> Boîte de réception
            <span class="chip chip-unread ms-auto">{{ $messages->where('read_at', null)->count() }} non lu(s)</span>
        </div>
        <div class="msg-body">
            @forelse($messages as $msg)
            <div class="msg-item">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="msg-item-title">
                            @if(!$msg->read_at)<span class="chip chip-unread me-2" style="font-size:.65rem;">Nouveau</span>@endif
                            {{ $msg->title }}
                        </div>
                        <div class="msg-item-meta">{{ $msg->message }}</div>
                        <div class="msg-item-meta mt-1"><i class="bi bi-clock me-1"></i>{{ $msg->created_at->diffForHumans() }}</div>
                    </div>
                    @if(!$msg->read_at)
                    <a href="{{ route('notifications.read', $msg->id) }}" class="btn btn-sm btn-outline-secondary" style="white-space:nowrap;">Marquer lu</a>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-4 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucun message reçu.</div>
            @endforelse
            <div class="mt-3">{{ $messages->links() }}</div>
        </div>
    </div>

</div>
@endsection
