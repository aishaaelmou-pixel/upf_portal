@extends('layouts.app')
@section('title', 'Cartes d\'identification')
@section('page-title', 'Cartes d\'identification')
@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Administration</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">Cartes d'identification</span>
@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection
@section('header-actions')
    <form method="POST" action="{{ route('admin.id-cards.regenerate-all') }}" onsubmit="return confirm('Régénérer toutes les cartes ? Cette opération peut prendre du temps.')">
        @csrf
        <button type="submit" class="btn btn-upf btn-sm">
            <i class="bi bi-arrow-repeat me-1"></i> Régénérer toutes
        </button>
    </form>
@endsection
@section('content')

<style>
.kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; margin-bottom: 24px; }
.kpi-card {
    background: var(--upf-surface-alt, #fff);
    border: 1px solid var(--upf-border, #e2e8f0);
    border-radius: 12px;
    padding: 16px;
    position: relative;
    overflow: hidden;
}
.kpi-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--kpi-color);
}
.kpi-icon {
    width: 36px; height: 36px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    background: var(--kpi-bg);
    color: var(--kpi-color);
    margin-bottom: 10px;
}
.kpi-val { font-size: 1.5rem; font-weight: 700; color: var(--upf-text, #1e293b); line-height: 1; }
.kpi-lbl { font-size: .72rem; color: var(--upf-text-muted, #64748b); margin-top: 2px; }

.card-preview {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
}
.card-preview.active   { background: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; }
.card-preview.inactive { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
.card-preview.none     { background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; }

.role-pill {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 999px;
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
}
.role-student   { background: #eff6ff; color: #1d4ed8; }
.role-professor { background: #f0fdf4; color: #0f766e; }
.role-admin     { background: #f5f3ff; color: #7c3aed; }

.action-btn {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: .72rem;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    transition: opacity .15s;
}
.action-btn:hover { opacity: .8; }
.action-download  { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
.action-regen     { background: #f0fdf4; color: #0f766e; border-color: #bbf7d0; }
.action-deactivate{ background: #fef9c3; color: #92400e; border-color: #fde68a; }
.action-activate  { background: #dcfce7; color: #166534; border-color: #bbf7d0; }

[data-theme="dark"] .kpi-card { background: #1e293b; border-color: #334155; }
[data-theme="dark"] .kpi-val  { color: #f1f5f9; }
</style>

{{-- ===== KPIs ===== --}}
<div class="kpi-grid">
    @foreach([
        ['Total utilisateurs', $stats['total'],        '#2B4C8C', 'rgba(43,76,140,.1)',  'bi-people-fill'],
        ['Avec carte',         $stats['with_card'],    '#0f766e', 'rgba(15,118,110,.1)', 'bi-person-badge-fill'],
        ['Sans carte',         $stats['without_card'], '#dc2626', 'rgba(220,38,38,.1)',  'bi-person-x-fill'],
        ['Étudiants',          $stats['students'],     '#1d4ed8', 'rgba(29,78,216,.1)',  'bi-mortarboard-fill'],
        ['Professeurs',        $stats['professors'],   '#0f766e', 'rgba(15,118,110,.1)', 'bi-person-workspace'],
        ['Admins',             $stats['admins'],       '#7c3aed', 'rgba(124,58,237,.1)', 'bi-shield-fill'],
    ] as $k)
    <div class="kpi-card" style="--kpi-color:{{ $k[2] }};--kpi-bg:{{ $k[3] }}">
        <div class="kpi-icon"><i class="bi {{ $k[4] }}"></i></div>
        <div class="kpi-val">{{ $k[1] }}</div>
        <div class="kpi-lbl">{{ $k[0] }}</div>
    </div>
    @endforeach
</div>

{{-- ===== FILTERS ===== --}}
<div class="card-app mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.id-cards.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Rôle</label>
                <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all"      {{ $role === 'all'       ? 'selected' : '' }}>Tous les rôles</option>
                    <option value="student"  {{ $role === 'student'   ? 'selected' : '' }}>Étudiants</option>
                    <option value="professor"{{ $role === 'professor' ? 'selected' : '' }}>Professeurs</option>
                    <option value="admin"    {{ $role === 'admin'     ? 'selected' : '' }}>Admins</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Recherche</label>
                <input type="text" name="q" value="{{ $search }}" placeholder="Nom ou email..." class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-upf btn-sm w-100">
                    <i class="bi bi-search me-1"></i> Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== TABLE ===== --}}
<div class="card-app">
    <div class="card-head d-flex justify-content-between align-items-center">
        <span><i class="bi bi-person-badge-fill text-primary me-1"></i> Gestion des cartes</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $users->total() }} utilisateur(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-app mb-0">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Rôle</th>
                    <th>Statut carte</th>
                    <th>Token</th>
                    <th>Créé le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.75rem;color:#fff;
                                background:{{ $user->role === 'admin' ? '#7c3aed' : ($user->role === 'professor' ? '#0f766e' : '#1d4ed8') }}">
                                {{ collect(explode(' ', $user->name))->map(fn($w)=>mb_substr($w,0,1))->take(2)->join('') }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:.85rem">{{ $user->name }}</div>
                                <div class="text-muted" style="font-size:.72rem">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="role-pill role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td>
                        @if(!$user->id_card_token)
                            <span class="card-preview none"><i class="bi bi-dash-circle"></i> Aucune</span>
                        @elseif($user->id_card_active ?? true)
                            <span class="card-preview active"><i class="bi bi-check-circle-fill"></i> Active</span>
                        @else
                            <span class="card-preview inactive"><i class="bi bi-x-circle-fill"></i> Désactivée</span>
                        @endif
                    </td>
                    <td>
                        @if($user->id_card_token)
                            <code style="font-size:.7rem;color:#64748b">{{ substr($user->id_card_token, 0, 16) }}…</code>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-size:.78rem;color:#64748b">{{ $user->created_at->format('d/m/Y') }}</span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end flex-wrap gap-1">
                            {{-- Télécharger --}}
                            <a href="{{ route('admin.id-cards.download', $user) }}"
                               class="action-btn action-download" title="Télécharger PDF">
                                <i class="bi bi-download"></i> PDF
                            </a>

                            {{-- Régénérer --}}
                            <form method="POST" action="{{ route('admin.id-cards.regenerate', $user) }}" style="display:inline">
                                @csrf
                                <button type="submit" class="action-btn action-regen" title="Régénérer">
                                    <i class="bi bi-arrow-clockwise"></i> Régén.
                                </button>
                            </form>

                            {{-- Désactiver / Réactiver --}}
                            @if($user->id_card_token)
                                @if($user->id_card_active ?? true)
                                    <form method="POST" action="{{ route('admin.id-cards.deactivate', $user) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="action-btn action-deactivate" title="Désactiver la carte">
                                            <i class="bi bi-slash-circle"></i> Désact.
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.id-cards.activate', $user) }}" style="display:inline">
                                        @csrf
                                        <button type="submit" class="action-btn action-activate" title="Réactiver la carte">
                                            <i class="bi bi-check-circle"></i> Activer
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-person-badge fs-2 d-block mb-2 opacity-25"></i>
                        Aucun utilisateur trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="card-body border-top">
        {{ $users->appends(request()->query())->links() }}
    </div>
    @endif
</div>

@if(session('success'))
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:1100">
    <div class="toast show align-items-center text-white bg-success border-0" role="alert" style="border-radius:12px;">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endif

@endsection
