@extends('layouts.app')
@section('page-title', '⭐ Portail Premium Admin')
@section('breadcrumb')<span class="current">Services Premium</span>@endsection
@section('sidebar')@include('partials.sidebar-admin')@endsection

@push('styles')
<style>
/* ======= PREMIUM HUB GLOBAL ======= */
.premium-hub { background: var(--upf-surface, #f8fafc); min-height: 100vh; }

/* Tab Navigation */
.premium-tabs-bar {
    display: flex; gap: 4px; overflow-x: auto;
    background: var(--upf-surface-alt, #ffffff);
    border-bottom: 2px solid var(--upf-border, #e2e8f0);
    padding: 8px 16px 0; position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}
.premium-tab {
    display: flex; align-items: center; gap: 6px;
    padding: 10px 16px; border-radius: 8px 8px 0 0;
    text-decoration: none; color: var(--upf-text-muted, #64748b);
    font-weight: 500; font-size: 0.85rem; white-space: nowrap;
    border: 1px solid transparent; border-bottom: none;
    transition: all .2s ease;
}
.premium-tab:hover { background: rgba(43,76,140,0.08); color: #2B4C8C; }
.premium-tab.active {
    background: linear-gradient(135deg, #2B4C8C, #1a3567);
    color: #fff; border-color: #2B4C8C;
    box-shadow: 0 -2px 8px rgba(43,76,140,0.25);
}
.premium-tab i { font-size: 1rem; }

/* Content area */
.premium-content { padding: 24px; }

/* Stat Cards */
.premium-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
.premium-stat {
    background: #fff; border-radius: 12px; padding: 20px;
    border: 1px solid #e2e8f0; position: relative; overflow: hidden;
    transition: transform .2s, box-shadow .2s;
}
.premium-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }
.premium-stat::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background: var(--stat-color, #2B4C8C); }
.premium-stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 12px; background: var(--stat-bg, rgba(43,76,140,0.1)); color: var(--stat-color, #2B4C8C); }
.premium-stat-value { font-size: 1.8rem; font-weight: 700; color: #1e293b; line-height: 1; }
.premium-stat-label { font-size: 0.78rem; color: #64748b; margin-top: 4px; }

/* Cards */
.premium-card {
    background: #fff; border-radius: 12px; padding: 20px;
    border: 1px solid #e2e8f0; margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    overflow: hidden;
}
.premium-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
.premium-card-title { font-size: 1rem; font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 8px; }

/* Tables */
.premium-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
.premium-table th { background: #f8fafc; padding: 10px 12px; text-align: left; font-weight: 600; color: #475569; font-size: 0.75rem; text-transform: uppercase; letter-spacing: .5px; border-bottom: 2px solid #e2e8f0; }
.premium-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
.premium-table tr:hover td { background: #f8fafc; }

/* Badges */
.badge-active { background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 20px; font-size: .75rem; font-weight: 600; }
.badge-archived { background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 20px; font-size: .75rem; font-weight: 600; }
.badge-risk { background: #fee2e2; color: #991b1b; padding: 2px 8px; border-radius: 20px; font-size: .75rem; font-weight: 600; }

/* Avatar */
.avatar-circle { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #2B4C8C, #4a6fa5); display: inline-flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: .85rem; }

/* Search bar */
.premium-search-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
.premium-search-bar input, .premium-search-bar select { border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 14px; font-size: .875rem; background: #fff; color: #334155; outline: none; transition: border-color .2s; }
.premium-search-bar input:focus, .premium-search-bar select:focus { border-color: #2B4C8C; box-shadow: 0 0 0 3px rgba(43,76,140,.1); }

/* AI Chatbot */
.ai-chat-container { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.ai-chat-header { background: linear-gradient(135deg, #2B4C8C, #1a3567); color: #fff; padding: 14px 20px; font-weight: 600; font-size: .9rem; display: flex; align-items: center; gap: 8px; }
.ai-chat-messages { height: 280px; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 12px; background: #f8fafc; }
.ai-message { display: flex; gap: 8px; max-width: 85%; }
.ai-message.bot { align-self: flex-start; }
.ai-message.user { align-self: flex-end; flex-direction: row-reverse; }
.ai-message-bubble { padding: 10px 14px; border-radius: 12px; font-size: .875rem; line-height: 1.5; }
.ai-message.bot .ai-message-bubble { background: #fff; border: 1px solid #e2e8f0; color: #334155; border-radius: 4px 12px 12px 12px; }
.ai-message.user .ai-message-bubble { background: linear-gradient(135deg, #2B4C8C, #4a6fa5); color: #fff; border-radius: 12px 4px 12px 12px; }
.ai-chat-input-area { display: flex; gap: 8px; padding: 12px; border-top: 1px solid #e2e8f0; background: #fff; }
.ai-chat-input-area input { flex: 1; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; font-size: .875rem; outline: none; }
.ai-chat-input-area input:focus { border-color: #2B4C8C; }
.ai-chat-input-area button { background: linear-gradient(135deg,#2B4C8C,#1a3567); color:#fff; border:none; border-radius:8px; padding:10px 18px; cursor:pointer; font-weight:600; transition:opacity .2s; }
.ai-chat-input-area button:hover { opacity:.85; }
.ai-suggestions { display: flex; flex-wrap: wrap; gap: 8px; padding: 10px 12px; background: #f8fafc; border-top: 1px solid #f1f5f9; }
.ai-suggestion { background: #fff; border: 1px solid #cbd5e1; color: #2B4C8C; padding: 6px 12px; border-radius: 20px; font-size: .78rem; cursor: pointer; transition: all .2s; }
.ai-suggestion:hover { background: #2B4C8C; color: #fff; }

/* Finance chart */
.chart-container { position: relative; width: 100%; height: 250px; overflow: hidden; }
.chart-container canvas { display: block; width: 100% !important; height: 100% !important; object-fit: contain; }

/* Alert/session flash */
.premium-alert { padding: 12px 18px; border-radius: 8px; margin-bottom: 16px; font-size: .875rem; }
.premium-alert.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.premium-alert.error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

/* Sections title */
.section-title { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }

/* Dark mode */
[data-theme="dark"] .premium-stat, [data-theme="dark"] .premium-card { background: #1e293b; border-color: #334155; }
[data-theme="dark"] .premium-tabs-bar { background: #0f172a; border-color: #334155; }
[data-theme="dark"] .premium-table th { background: #0f172a; color: #94a3b8; }
[data-theme="dark"] .premium-table td { color: #cbd5e1; border-color: #1e293b; }
[data-theme="dark"] .premium-stat-value { color: #f1f5f9; }

/* Responsive */
@media (max-width: 768px) {
    .premium-stats { grid-template-columns: 1fr 1fr; }
    .premium-content { padding: 12px; }
    .premium-tab span { display: none; }
}
</style>
@endpush

@section('content')
<div class="premium-hub">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="premium-alert success mx-4 mt-3"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="premium-alert error mx-4 mt-3"><i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}</div>
    @endif

    {{-- TAB NAVIGATION --}}
    <div class="premium-tabs-bar">
        @php
        $tabs = [
            'students'      => ['icon' => 'bi-mortarboard-fill',      'label' => 'Étudiants'],
            'professors'    => ['icon' => 'bi-person-workspace',       'label' => 'Professeurs'],
            'exams'         => ['icon' => 'bi-pencil-square',          'label' => 'Examens'],
            'finance'       => ['icon' => 'bi-cash-coin',              'label' => 'Finance'],
            'analytics'     => ['icon' => 'bi-graph-up-arrow',         'label' => 'Analytics'],
            'communication' => ['icon' => 'bi-megaphone-fill',         'label' => 'Communication'],
            'documents'     => ['icon' => 'bi-file-earmark-pdf-fill',  'label' => 'Documents'],
            'security'      => ['icon' => 'bi-shield-lock-fill',       'label' => 'Sécurité'],
        ];
        @endphp
        @foreach($tabs as $key => $meta)
            <a href="{{ route('admin.premium.index', ['tab' => $key]) }}"
               class="premium-tab {{ $tab === $key ? 'active' : '' }}">
                <i class="bi {{ $meta['icon'] }}"></i>
                <span>{{ $meta['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="premium-content">

    {{-- ============================== --}}
    {{-- TAB 1 : ÉTUDIANTS              --}}
    {{-- ============================== --}}
    @if($tab === 'students')
        <div class="section-title"><i class="bi bi-mortarboard-fill text-primary"></i> Gestion Avancée des Étudiants</div>

        {{-- Recherche & Filtres --}}
        <form method="GET" action="{{ route('admin.premium.index') }}" class="premium-search-bar">
            <input type="hidden" name="tab" value="students">
            <input type="text" name="search" value="{{ $search }}" placeholder="🔍 Nom, email, CNE..." style="min-width:220px;">
            <select name="filiere">
                <option value="">— Toutes les filières —</option>
                @foreach($filieres as $f)
                    <option value="{{ $f->id }}" {{ $filterFiliere == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                @endforeach
            </select>
            <select name="level">
                <option value="">— Tous niveaux —</option>
                @foreach(['L1','L2','L3','M1','M2'] as $lv)
                    <option value="{{ $lv }}" {{ $filterLevel === $lv ? 'selected' : '' }}>{{ $lv }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-4">Filtrer</button>
            <a href="{{ route('admin.premium.index', ['tab'=>'students']) }}" class="btn btn-outline-secondary btn-sm">Réinitialiser</a>
        </form>

        {{-- Stats rapides --}}
        <div class="premium-stats">
            <div class="premium-stat" style="--stat-color:#2B4C8C;--stat-bg:rgba(43,76,140,.1)">
                <div class="premium-stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="premium-stat-value">{{ $totalStudents }}</div>
                <div class="premium-stat-label">Total Étudiants</div>
            </div>
            <div class="premium-stat" style="--stat-color:#b45309;--stat-bg:rgba(180,83,9,.1)">
                <div class="premium-stat-icon"><i class="bi bi-archive-fill"></i></div>
                <div class="premium-stat-value">{{ count($archivedIds) }}</div>
                <div class="premium-stat-label">Archivés</div>
            </div>
            <div class="premium-stat" style="--stat-color:#dc2626;--stat-bg:rgba(220,38,38,.1)">
                <div class="premium-stat-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div class="premium-stat-value">{{ count($sanctions) }}</div>
                <div class="premium-stat-label">Sanctions</div>
            </div>
            <div class="premium-stat" style="--stat-color:#0f766e;--stat-bg:rgba(15,118,110,.1)">
                <div class="premium-stat-icon"><i class="bi bi-person-check-fill"></i></div>
                <div class="premium-stat-value">{{ $students->count() }}</div>
                <div class="premium-stat-label">Résultats</div>
            </div>
        </div>

        {{-- Table étudiants --}}
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-table"></i> Liste des Étudiants</div>
                <span class="text-muted small">{{ $students->count() }} résultats</span>
            </div>
            <div class="table-responsive">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>CNE</th>
                            <th>Filière</th>
                            <th>Groupe</th>
                            <th>Niveau</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        @php $isArchived = in_array($student->id, $archivedIds); @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle">{{ strtoupper(substr($student->user->name ?? 'E', 0, 2)) }}</div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.875rem">{{ $student->user->name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:.75rem">{{ $student->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><code style="font-size:.8rem">{{ $student->cne ?? '—' }}</code></td>
                            <td>{{ $student->group?->filiere?->name ?? '—' }}</td>
                            <td>{{ $student->group?->name ?? '—' }}</td>
                            <td>{{ $student->group?->level ?? '—' }}</td>
                            <td>
                                @if($isArchived)
                                    <span class="badge-archived"><i class="bi bi-archive-fill"></i> Archivé</span>
                                @else
                                    <span class="badge-active"><i class="bi bi-check-circle-fill"></i> Actif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    {{-- Changer groupe --}}
                                    <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalGroup{{ $student->id }}" title="Changer groupe"><i class="bi bi-arrow-left-right"></i></button>
                                    {{-- Changer filière --}}
                                    <button class="btn btn-xs btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalFiliere{{ $student->id }}" title="Changer filière"><i class="bi bi-diagram-3-fill"></i></button>
                                    {{-- Sanction --}}
                                    <button class="btn btn-xs btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalSanction{{ $student->id }}" title="Ajouter sanction"><i class="bi bi-flag-fill"></i></button>
                                    {{-- Archive/Réactivation --}}
                                    @if($isArchived)
                                    <form method="POST" action="{{ route('admin.premium.action') }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="reactivate_student">
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <button class="btn btn-xs btn-success" title="Réactiver"><i class="bi bi-arrow-counterclockwise"></i></button>
                                    </form>
                                    @else
                                    <form method="POST" action="{{ route('admin.premium.action') }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="action" value="archive_student">
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <button class="btn btn-xs btn-warning" title="Archiver"><i class="bi bi-archive-fill"></i></button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- Modal Changer Groupe --}}
                        <div class="modal fade" id="modalGroup{{ $student->id }}" tabindex="-1">
                            <div class="modal-dialog"><div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Changer le groupe — {{ $student->user->name ?? '' }}</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="POST" action="{{ route('admin.premium.action') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="change_group">
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <label class="form-label fw-semibold">Nouveau groupe</label>
                                        <select name="group_id" class="form-select" required>
                                            @foreach($groups as $grp)
                                                <option value="{{ $grp->id }}" {{ $student->group_id == $grp->id ? 'selected' : '' }}>{{ $grp->name }} ({{ $grp->filiere?->name ?? '?' }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Enregistrer</button></div>
                                </form>
                            </div></div>
                        </div>

                        {{-- Modal Changer Filière --}}
                        <div class="modal fade" id="modalFiliere{{ $student->id }}" tabindex="-1">
                            <div class="modal-dialog"><div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Changer la filière — {{ $student->user->name ?? '' }}</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="POST" action="{{ route('admin.premium.action') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="change_filiere">
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <label class="form-label fw-semibold">Nouvelle filière</label>
                                        <select name="filiere_id" class="form-select" required>
                                            @foreach($filieres as $f)
                                                <option value="{{ $f->id }}">{{ $f->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Enregistrer</button></div>
                                </form>
                            </div></div>
                        </div>

                        {{-- Modal Sanction --}}
                        <div class="modal fade" id="modalSanction{{ $student->id }}" tabindex="-1">
                            <div class="modal-dialog"><div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Ajouter sanction — {{ $student->user->name ?? '' }}</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="POST" action="{{ route('admin.premium.action') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="add_sanction">
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <label class="form-label fw-semibold">Description de la sanction</label>
                                        <textarea name="sanction_text" class="form-control" rows="3" required placeholder="Ex: Fraude à l'examen du 2024-01-15..."></textarea>
                                    </div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-warning">Enregistrer</button></div>
                                </form>
                            </div></div>
                        </div>

                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted"><i class="bi bi-inbox fs-3 d-block mb-2"></i>Aucun étudiant trouvé</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Sanctions log --}}
        @if(count($sanctions) > 0)
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-flag-fill text-warning"></i> Registre des Sanctions</div>
            </div>
            <table class="premium-table">
                <thead><tr><th>Étudiant ID</th><th>Sanction</th><th>Date</th></tr></thead>
                <tbody>
                    @foreach($sanctions as $s)
                    <tr>
                        <td>#{{ $s['student_id'] }}</td>
                        <td>{{ $s['text'] }}</td>
                        <td>{{ $s['date'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    {{-- ============================== --}}
    {{-- TAB 2 : PROFESSEURS            --}}
    {{-- ============================== --}}
    @elseif($tab === 'professors')
        <div class="section-title"><i class="bi bi-person-workspace text-primary"></i> Gestion Avancée des Professeurs</div>

        <div class="premium-stats">
            <div class="premium-stat" style="--stat-color:#2B4C8C;--stat-bg:rgba(43,76,140,.1)">
                <div class="premium-stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="premium-stat-value">{{ $totalProfessors }}</div>
                <div class="premium-stat-label">Total Professeurs</div>
            </div>
            <div class="premium-stat" style="--stat-color:#0f766e;--stat-bg:rgba(15,118,110,.1)">
                <div class="premium-stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="premium-stat-value">{{ $professors->sum('modules_count') }}</div>
                <div class="premium-stat-label">Modules Assignés</div>
            </div>
            <div class="premium-stat" style="--stat-color:#b45309;--stat-bg:rgba(180,83,9,.1)">
                <div class="premium-stat-icon"><i class="bi bi-clock-fill"></i></div>
                <div class="premium-stat-value">{{ $professors->avg('charge_horaire') ? round($professors->avg('charge_horaire'),1) : 0 }}h</div>
                <div class="premium-stat-label">Charge Moy./sem</div>
            </div>
            <div class="premium-stat" style="--stat-color:#dc2626;--stat-bg:rgba(220,38,38,.1)">
                <div class="premium-stat-icon"><i class="bi bi-star-fill"></i></div>
                <div class="premium-stat-value">4.2</div>
                <div class="premium-stat-label">Évaluation Moy.</div>
            </div>
        </div>

        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-table"></i> Liste des Professeurs</div>
            </div>
            <div class="table-responsive">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Professeur</th>
                            <th>Spécialité</th>
                            <th>Grade</th>
                            <th>Modules</th>
                            <th>Charge (h/sem)</th>
                            <th>Évaluation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($professors as $prof)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle" style="background:linear-gradient(135deg,#0f766e,#0d9488)">{{ strtoupper(substr($prof->user->name ?? 'P', 0, 2)) }}</div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.875rem">{{ $prof->user->name ?? '—' }}</div>
                                        <div class="text-muted" style="font-size:.75rem">{{ $prof->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $prof->speciality ?? '—' }}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $prof->grade ?? '—' }}</span></td>
                            <td><span class="fw-bold text-primary">{{ $prof->modules_count }}</span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="background:#e2e8f0;border-radius:4px;height:6px;width:80px;overflow:hidden">
                                        <div style="background:#2B4C8C;height:100%;width:{{ min(100, $prof->charge_horaire * 5) }}%"></div>
                                    </div>
                                    <span class="small text-muted">{{ $prof->charge_horaire }}h</span>
                                </div>
                            </td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= 4 ? '-fill' : '' }}" style="color:{{ $i <= 4 ? '#f59e0b' : '#cbd5e1' }};font-size:.8rem"></i>
                                @endfor
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucun professeur trouvé</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ============================== --}}
    {{-- TAB 3 : EXAMENS               --}}
    {{-- ============================== --}}
    @elseif($tab === 'exams')
        <div class="section-title"><i class="bi bi-pencil-square text-primary"></i> Gestion des Examens & Notes</div>

        <div class="premium-stats">
            <div class="premium-stat" style="--stat-color:#2B4C8C;--stat-bg:rgba(43,76,140,.1)">
                <div class="premium-stat-icon"><i class="bi bi-journal-text"></i></div>
                <div class="premium-stat-value">{{ $examModules->count() }}</div>
                <div class="premium-stat-label">Modules programmés</div>
            </div>
            <div class="premium-stat" style="--stat-color:#dc2626;--stat-bg:rgba(220,38,38,.1)">
                <div class="premium-stat-icon"><i class="bi bi-arrow-repeat"></i></div>
                <div class="premium-stat-value">{{ $examModules->sum('rattrapage_count') }}</div>
                <div class="premium-stat-label">Rattrapages</div>
            </div>
            <div class="premium-stat" style="--stat-color:#0f766e;--stat-bg:rgba(15,118,110,.1)">
                <div class="premium-stat-icon"><i class="bi bi-lock-fill"></i></div>
                <div class="premium-stat-value">{{ $examModules->where('grades_locked', true)->count() }}</div>
                <div class="premium-stat-label">Notes verrouillées</div>
            </div>
        </div>

        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-calendar3"></i> Planning des Examens</div>
            </div>
            <div class="table-responsive">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Module</th>
                            <th>Filière</th>
                            <th>Date Exam</th>
                            <th>Salle</th>
                            <th>Surveillant</th>
                            <th>Rattrapage</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($examModules as $mod)
                        <tr>
                            <td>
                                <div class="fw-semibold" style="font-size:.875rem">{{ $mod->name }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $mod->code ?? '' }} · S{{ $mod->semester }}</div>
                            </td>
                            <td>{{ $mod->filiere?->name ?? '—' }}</td>
                            <td><span class="badge bg-info bg-opacity-10 text-info">{{ $mod->exam_date }}</span></td>
                            <td>{{ $mod->exam_room }}</td>
                            <td>
                                @if($mod->proctors !== 'Non assigné')
                                    <span class="badge-active">{{ $mod->proctors }}</span>
                                @else
                                    <button class="btn btn-xs btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalProctor{{ $mod->id }}">Assigner</button>
                                @endif
                            </td>
                            <td>
                                @if($mod->rattrapage_count > 0)
                                    <span class="badge-risk">{{ $mod->rattrapage_count }} étudiant(s)</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if(!$mod->grades_locked)
                                <form method="POST" action="{{ route('admin.premium.action') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="action" value="lock_grades">
                                    <input type="hidden" name="module_id" value="{{ $mod->id }}">
                                    <button class="btn btn-xs btn-outline-success" title="Verrouiller les notes"><i class="bi bi-lock-fill"></i> Lock</button>
                                </form>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success small"><i class="bi bi-lock-fill"></i> Verrouillé</span>
                                @endif
                            </td>
                        </tr>

                        {{-- Modal Surveillant --}}
                        <div class="modal fade" id="modalProctor{{ $mod->id }}" tabindex="-1">
                            <div class="modal-dialog"><div class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Assigner surveillant — {{ $mod->name }}</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form method="POST" action="{{ route('admin.premium.action') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="action" value="assign_proctor">
                                        <input type="hidden" name="module_id" value="{{ $mod->id }}">
                                        <label class="form-label fw-semibold">Nom du surveillant</label>
                                        <input type="text" name="proctor_name" class="form-control" required placeholder="Prof. ...">
                                    </div>
                                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Assigner</button></div>
                                </form>
                            </div></div>
                        </div>

                        @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Aucun module trouvé</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    {{-- ============================== --}}
    {{-- TAB 4 : FINANCE               --}}
    {{-- ============================== --}}
    @elseif($tab === 'finance')
        <div class="section-title"><i class="bi bi-cash-coin text-primary"></i> Gestion Financière</div>

        <div class="premium-stats">
            <div class="premium-stat" style="--stat-color:#2B4C8C;--stat-bg:rgba(43,76,140,.1)">
                <div class="premium-stat-icon"><i class="bi bi-currency-dollar"></i></div>
                <div class="premium-stat-value">{{ number_format($financeStats['total_fees'] ?? 0, 0, ',', ' ') }}</div>
                <div class="premium-stat-label">Total Frais Scolarité (DZD)</div>
            </div>
            <div class="premium-stat" style="--stat-color:#0f766e;--stat-bg:rgba(15,118,110,.1)">
                <div class="premium-stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="premium-stat-value">{{ number_format($financeStats['paid_amount'] ?? 0, 0, ',', ' ') }}</div>
                <div class="premium-stat-label">Montant Payé</div>
            </div>
            <div class="premium-stat" style="--stat-color:#dc2626;--stat-bg:rgba(220,38,38,.1)">
                <div class="premium-stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                <div class="premium-stat-value">{{ number_format($financeStats['unpaid_amount'] ?? 0, 0, ',', ' ') }}</div>
                <div class="premium-stat-label">Impayés</div>
            </div>
            <div class="premium-stat" style="--stat-color:#b45309;--stat-bg:rgba(180,83,9,.1)">
                <div class="premium-stat-icon"><i class="bi bi-award-fill"></i></div>
                <div class="premium-stat-value">{{ $financeStats['scholarships_count'] ?? 0 }}</div>
                <div class="premium-stat-label">Bourses accordées</div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-5">
                <div class="premium-card" style="height:320px">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-pie-chart-fill"></i> Répartition Paiements</div>
                    </div>
                    <div class="chart-container" style="height:230px">
                        <canvas id="financeChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-award-fill text-warning"></i> Ajouter une Bourse</div>
                    </div>
                    <form method="POST" action="{{ route('admin.premium.action') }}" class="row g-2">
                        @csrf
                        <input type="hidden" name="action" value="add_scholarship">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Étudiant</label>
                            <select name="student_id" class="form-select form-select-sm" required>
                                <option value="">— Sélectionner —</option>
                                @foreach($students as $s)
                                    <option value="{{ $s->id }}">{{ $s->user->name ?? 'Étudiant '.$s->id }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Montant (DZD)</label>
                            <input type="number" name="amount" class="form-control form-control-sm" required placeholder="25000">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Type</label>
                            <select name="type" class="form-select form-select-sm">
                                <option>Mérite</option>
                                <option>Social</option>
                                <option>Excellence</option>
                                <option>Sportif</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-plus"></i></button>
                        </div>
                    </form>

                    @if(!empty($financeStats['scholarships']))
                    <div class="mt-3">
                        <table class="premium-table">
                            <thead><tr><th>Étudiant ID</th><th>Montant</th><th>Type</th><th>Date</th></tr></thead>
                            <tbody>
                                @foreach($financeStats['scholarships'] as $sch)
                                <tr>
                                    <td>#{{ $sch['student_id'] }}</td>
                                    <td class="fw-bold text-success">{{ number_format($sch['amount'],0,',',' ') }} DZD</td>
                                    <td><span class="badge bg-warning bg-opacity-20 text-warning">{{ $sch['type'] }}</span></td>
                                    <td class="text-muted">{{ $sch['date'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    {{-- ============================== --}}
    {{-- TAB 5 : ANALYTICS + IA        --}}
    {{-- ============================== --}}
    @elseif($tab === 'analytics')
        <div class="section-title"><i class="bi bi-graph-up-arrow text-primary"></i> Analytics & Intelligence Artificielle</div>

        <div class="premium-stats">
            <div class="premium-stat" style="--stat-color:#0f766e;--stat-bg:rgba(15,118,110,.1)">
                <div class="premium-stat-icon"><i class="bi bi-trophy-fill"></i></div>
                <div class="premium-stat-value">{{ $analyticsData['success_rate'] ?? 0 }}%</div>
                <div class="premium-stat-label">Taux de Réussite</div>
            </div>
            <div class="premium-stat" style="--stat-color:#dc2626;--stat-bg:rgba(220,38,38,.1)">
                <div class="premium-stat-icon"><i class="bi bi-x-octagon-fill"></i></div>
                <div class="premium-stat-value">{{ $analyticsData['failure_rate'] ?? 0 }}%</div>
                <div class="premium-stat-label">Taux d'Échec</div>
            </div>
            <div class="premium-stat" style="--stat-color:#b45309;--stat-bg:rgba(180,83,9,.1)">
                <div class="premium-stat-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div class="premium-stat-value">{{ $analyticsData['dropout_risk_count'] ?? 0 }}</div>
                <div class="premium-stat-label">Étudiants à Risque</div>
            </div>
            <div class="premium-stat" style="--stat-color:#2B4C8C;--stat-bg:rgba(43,76,140,.1)">
                <div class="premium-stat-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
                <div class="premium-stat-value">{{ $analyticsData['avg_grade'] ?? 0 }}/20</div>
                <div class="premium-stat-label">Moyenne Générale</div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-bar-chart-fill"></i> Performance par Filière</div>
                    </div>
                    <div class="chart-container" style="height: 250px">
                        <canvas id="filiereChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-graph-up"></i> Évolution Mensuelle</div>
                    </div>
                    <div class="chart-container" style="height: 250px">
                        <canvas id="evolutionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Étudiants à risque --}}
        @if(isset($analyticsData['students_at_risk']) && $analyticsData['students_at_risk']->count() > 0)
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-person-x-fill text-danger"></i> Étudiants à Risque d'Échec</div>
                <span class="badge bg-danger">{{ $analyticsData['students_at_risk']->count() }}</span>
            </div>
            <table class="premium-table">
                <thead><tr><th>Étudiant</th><th>Filière</th><th>Moyenne</th><th>Absences</th><th>Prédiction IA</th></tr></thead>
                <tbody>
                    @foreach($analyticsData['students_at_risk'] as $rs)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="background:linear-gradient(135deg,#dc2626,#ef4444)">{{ strtoupper(substr($rs->user->name ?? 'E', 0, 2)) }}</div>
                                <span class="fw-semibold" style="font-size:.875rem">{{ $rs->user->name ?? 'Étudiant '.$rs->id }}</span>
                            </div>
                        </td>
                        <td>{{ $rs->group?->filiere?->name ?? '—' }}</td>
                        <td><span class="badge-risk">{{ $rs->avg_grade ?? 0 }}/20</span></td>
                        <td>{{ $rs->absence_count ?? 0 }} abs.</td>
                        <td>
                            @php
                                $risk = ($rs->avg_grade ?? 0) < 5 ? '🔴 Très élevé' : (($rs->avg_grade ?? 0) < 8 ? '🟠 Élevé' : '🟡 Modéré');
                            @endphp
                            <span class="small fw-semibold">{{ $risk }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- AI Chatbot --}}
        <div class="ai-chat-container">
            <div class="ai-chat-header">
                <i class="bi bi-robot fs-5"></i>
                <div>
                    <div>Assistant IA — Analyse Académique</div>
                    <div style="font-size:.75rem;opacity:.8">Posez une question sur les données de l'université</div>
                </div>
            </div>
            <div class="ai-suggestions">
                <button class="ai-suggestion" onclick="sendAiQuestion(this.textContent)">Combien d'étudiants ont échoué ?</button>
                <button class="ai-suggestion" onclick="sendAiQuestion(this.textContent)">Quelle filière a le meilleur taux ?</button>
                <button class="ai-suggestion" onclick="sendAiQuestion(this.textContent)">Quels étudiants risquent l'abandon ?</button>
                <button class="ai-suggestion" onclick="sendAiQuestion(this.textContent)">Statistiques des absences ?</button>
            </div>
            <div class="ai-chat-messages" id="aiMessages">
                <div class="ai-message bot">
                    <div class="avatar-circle" style="width:28px;height:28px;font-size:.7rem;flex-shrink:0"><i class="bi bi-robot"></i></div>
                    <div class="ai-message-bubble">👋 Bonjour ! Je suis votre assistant IA académique. Posez-moi une question sur les étudiants, les notes, les absences ou les performances des filières !</div>
                </div>
            </div>
            <div class="ai-chat-input-area">
                <input type="text" id="aiInput" placeholder="Ex : Combien d'étudiants ont échoué ce semestre ?" onkeydown="if(event.key==='Enter')sendAiMessage()">
                <button onclick="sendAiMessage()"><i class="bi bi-send-fill"></i></button>
            </div>
        </div>

    {{-- ============================== --}}
    {{-- TAB 6 : COMMUNICATION         --}}
    {{-- ============================== --}}
    @elseif($tab === 'communication')
        <div class="section-title"><i class="bi bi-megaphone-fill text-primary"></i> Communication & Notifications</div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-broadcast"></i> Diffusion de Message</div>
                    </div>
                    <form method="POST" action="{{ route('admin.premium.action') }}">
                        @csrf
                        <input type="hidden" name="action" value="send_broadcast">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Destinataires</label>
                            <select name="target" class="form-select">
                                <option value="all">🌐 Tous les utilisateurs</option>
                                <option value="students">👨‍🎓 Étudiants uniquement</option>
                                <option value="professors">👨‍🏫 Professeurs uniquement</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Sujet</label>
                            <input type="text" name="subject" class="form-control" required placeholder="Sujet du message...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Message</label>
                            <textarea name="message" class="form-control" rows="4" required placeholder="Contenu du message..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send-fill me-2"></i>Envoyer</button>
                    </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-bell-fill text-warning"></i> Alertes Automatiques</div>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        @foreach(['Alerte absence excessive (>5)' => 'absence', "Alerte retard de paiement" => 'paiement', 'Alerte note insuffisante (<8)' => 'note', 'Alerte rattrapage programmé' => 'rattrapage'] as $label => $key)
                        <div class="d-flex align-items-center justify-content-between p-3 rounded" style="background:#f8fafc;border:1px solid #e2e8f0">
                            <div>
                                <div class="fw-semibold small">{{ $label }}</div>
                                <div class="text-muted" style="font-size:.75rem">Notification automatique activée</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" checked style="width:2.5em;height:1.25em;cursor:pointer">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Message Logs --}}
        @if(count($messageLogs) > 0)
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-clock-history"></i> Historique des Messages</div>
            </div>
            <table class="premium-table">
                <thead><tr><th>Date</th><th>Destinataires</th><th>Sujet</th><th>Envoyés</th></tr></thead>
                <tbody>
                    @foreach(array_reverse($messageLogs) as $log)
                    <tr>
                        <td class="text-muted small">{{ $log['date'] ?? '—' }}</td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $log['target'] ?? '—' }}</span></td>
                        <td>{{ $log['subject'] ?? '—' }}</td>
                        <td><strong>{{ $log['count'] ?? 0 }}</strong> utilisateurs</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Notifications récentes --}}
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-bell"></i> Notifications Récentes</div>
                <span class="text-muted small">{{ $recentNotifications->count() }} notifications</span>
            </div>
            @if($recentNotifications->count() > 0)
            <table class="premium-table">
                <thead><tr><th>Utilisateur</th><th>Titre</th><th>Message</th><th>Date</th><th>Lu</th></tr></thead>
                <tbody>
                    @foreach($recentNotifications->take(10) as $notif)
                    <tr>
                        <td>{{ $notif->user?->name ?? '—' }}</td>
                        <td class="fw-semibold">{{ $notif->title }}</td>
                        <td class="text-muted small">{{ Str::limit($notif->message, 50) }}</td>
                        <td class="text-muted small">{{ $notif->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($notif->read_at)
                                <span class="badge-active">Lu</span>
                            @else
                                <span class="badge bg-warning bg-opacity-20 text-warning small">Non lu</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
                <p class="text-muted text-center py-3">Aucune notification.</p>
            @endif
        </div>

    {{-- ============================== --}}
    {{-- TAB 7 : DOCUMENTS             --}}
    {{-- ============================== --}}
    @elseif($tab === 'documents')
        <div class="section-title"><i class="bi bi-file-earmark-pdf-fill text-primary"></i> Gestion des Documents</div>

        <div class="row g-3 mb-4">
            @php
            $docTypes = [
                ['type' => 'certificat_scolarite', 'icon' => 'bi-file-earmark-check-fill', 'label' => 'Certificat de Scolarité', 'color' => '#2B4C8C'],
                ['type' => 'attestation_reussite', 'icon' => 'bi-patch-check-fill', 'label' => 'Attestation de Réussite', 'color' => '#0f766e'],
                ['type' => 'releve_notes', 'icon' => 'bi-file-earmark-bar-graph-fill', 'label' => 'Relevé de Notes', 'color' => '#b45309'],
                ['type' => 'diplome_numerique', 'icon' => 'bi-award-fill', 'label' => 'Diplôme Numérique', 'color' => '#dc2626'],
            ];
            @endphp
            @foreach($docTypes as $dt)
            <div class="col-md-3 col-6">
                <div class="premium-card text-center p-4" style="cursor:pointer;border-color:{{ $dt['color'] }}22" onclick="document.getElementById('docForm_{{ $loop->index }}').submit()">
                    <i class="bi {{ $dt['icon'] }}" style="font-size:2.5rem;color:{{ $dt['color'] }}"></i>
                    <div class="fw-semibold mt-2" style="font-size:.9rem;color:{{ $dt['color'] }}">{{ $dt['label'] }}</div>
                    <div class="text-muted small mt-1">Générer pour un étudiant</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Génération avec sélection étudiant --}}
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-printer-fill"></i> Générer un Document</div>
            </div>
            <form method="POST" action="{{ route('admin.premium.action') }}" class="row g-2 align-items-end">
                @csrf
                <input type="hidden" name="action" value="generate_diploma">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Étudiant</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">— Sélectionner l'étudiant —</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->user->name ?? 'Étudiant '.$s->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Type de Document</label>
                    <select name="document_type" class="form-select" required>
                        <option value="certificat_scolarite">Certificat de Scolarité</option>
                        <option value="attestation_reussite">Attestation de Réussite</option>
                        <option value="releve_notes">Relevé de Notes</option>
                        <option value="diplome_numerique">Diplôme Numérique</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-file-earmark-arrow-down-fill me-2"></i>Générer le Document</button>
                </div>
            </form>
        </div>

        {{-- Signature électronique --}}
        <div class="premium-card" style="border-left: 4px solid #2B4C8C">
            <div class="premium-card-title mb-2"><i class="bi bi-pen-fill text-primary"></i> Signature Électronique</div>
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="text-muted small mb-1">Tous les documents générés sont signés électroniquement avec le cachet officiel de l'université. La signature numérique est conforme à la norme eIDAS et vérifiable en ligne.</p>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle-fill me-1"></i>Certificat SSL Actif</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary"><i class="bi bi-shield-check-fill me-1"></i>Norme eIDAS</span>
                        <span class="badge bg-info bg-opacity-10 text-info"><i class="bi bi-qr-code me-1"></i>QR Code vérifiable</span>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <i class="bi bi-patch-check-fill" style="font-size:4rem;color:#2B4C8C;opacity:.3"></i>
                </div>
            </div>
        </div>

        {{-- Documents approuvés --}}
        @if($approvedDocuments->count() > 0)
        <div class="premium-card">
            <div class="premium-card-header">
                <div class="premium-card-title"><i class="bi bi-folder-fill text-success"></i> Documents Approuvés</div>
                <span class="badge bg-success">{{ $approvedDocuments->count() }}</span>
            </div>
            <table class="premium-table">
                <thead><tr><th>Étudiant</th><th>Type</th><th>Date</th><th>Fichier</th></tr></thead>
                <tbody>
                    @foreach($approvedDocuments->take(15) as $doc)
                    <tr>
                        <td>{{ $doc->user?->name ?? '—' }}</td>
                        <td>{{ $doc->type ?? '—' }}</td>
                        <td class="text-muted small">{{ $doc->processed_at?->format('d/m/Y') }}</td>
                        <td>
                            @if($doc->pdf_path)
                                <a href="{{ asset('storage/'.$doc->pdf_path) }}" target="_blank" class="btn btn-xs btn-outline-primary"><i class="bi bi-download"></i> Télécharger</a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    {{-- ============================== --}}
    {{-- TAB 8 : SECURITE              --}}
    {{-- ============================== --}}
    @elseif($tab === 'security')
        <div class="section-title"><i class="bi bi-shield-lock-fill text-primary"></i> Sécurité & Contrôle d'Accès</div>

        <div class="premium-stats">
            <div class="premium-stat" style="--stat-color:#0f766e;--stat-bg:rgba(15,118,110,.1)">
                <div class="premium-stat-icon"><i class="bi bi-shield-check-fill"></i></div>
                <div class="premium-stat-value">{{ $users2fa->where('two_factor_enabled', true)->count() }}</div>
                <div class="premium-stat-label">2FA Activés</div>
            </div>
            <div class="premium-stat" style="--stat-color:#dc2626;--stat-bg:rgba(220,38,38,.1)">
                <div class="premium-stat-icon"><i class="bi bi-shield-x"></i></div>
                <div class="premium-stat-value">{{ $users2fa->where('two_factor_enabled', false)->count() }}</div>
                <div class="premium-stat-label">2FA Désactivés</div>
            </div>
            <div class="premium-stat" style="--stat-color:#2B4C8C;--stat-bg:rgba(43,76,140,.1)">
                <div class="premium-stat-icon"><i class="bi bi-list-check"></i></div>
                <div class="premium-stat-value">{{ count($activityLog) }}</div>
                <div class="premium-stat-label">Actions Récentes</div>
            </div>
        </div>

        <div class="row g-3">
            {{-- 2FA Management --}}
            <div class="col-md-6">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-phone-fill"></i> Gestion 2FA</div>
                    </div>
                    <div class="table-responsive">
                        <table class="premium-table">
                            <thead><tr><th>Utilisateur</th><th>Rôle</th><th>2FA</th><th>Action</th></tr></thead>
                            <tbody>
                                @forelse($users2fa->take(10) as $u)
                                <tr>
                                    <td>
                                        <div class="fw-semibold" style="font-size:.8rem">{{ $u->name }}</div>
                                        <div class="text-muted" style="font-size:.72rem">{{ $u->email }}</div>
                                    </td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary small">{{ $u->role }}</span></td>
                                    <td>
                                        @if($u->two_factor_enabled)
                                            <span class="badge-active"><i class="bi bi-shield-check-fill"></i> ON</span>
                                        @else
                                            <span class="badge-risk"><i class="bi bi-shield-x"></i> OFF</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.premium.action') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="action" value="toggle_2fa">
                                            <input type="hidden" name="user_id" value="{{ $u->id }}">
                                            <button class="btn btn-xs {{ $u->two_factor_enabled ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $u->two_factor_enabled ? 'Désactiver' : 'Activer' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Aucun utilisateur trouvé</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Activity Log --}}
            <div class="col-md-6">
                <div class="premium-card">
                    <div class="premium-card-header">
                        <div class="premium-card-title"><i class="bi bi-journal-text"></i> Journal d'Activité Admin</div>
                    </div>
                    @if(count($activityLog) > 0)
                    <div style="max-height:320px;overflow-y:auto">
                        <table class="premium-table">
                            <thead><tr><th>Date</th><th>Action</th><th>Détails</th><th>IP</th></tr></thead>
                            <tbody>
                                @foreach($activityLog as $log)
                                <tr>
                                    <td class="text-muted" style="font-size:.72rem;white-space:nowrap">{{ $log['date'] }} {{ $log['time'] }}</td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary small">{{ $log['action'] }}</span></td>
                                    <td style="font-size:.8rem">{{ $log['details'] }}</td>
                                    <td class="text-muted" style="font-size:.72rem">{{ $log['ip'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <p class="text-muted text-center py-3 small">Aucune activité enregistrée pour cette session.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Roles & Permissions Panel --}}
        <div class="premium-card" style="border-left:4px solid #2B4C8C">
            <div class="premium-card-title mb-3"><i class="bi bi-key-fill text-primary"></i> Rôles & Permissions</div>
            <div class="row g-3">
                @foreach(['admin' => ['color'=>'#dc2626','perms'=>['Dashboard complet','Gestion utilisateurs','Premium Hub','Toutes les routes']], 'professor' => ['color'=>'#0f766e','perms'=>['Tableau de bord prof','Saisie des notes','Gestion absences','Cahier de textes']], 'student' => ['color'=>'#b45309','perms'=>['Mon espace','Voir mes notes','Mes absences','Demandes admin']]] as $role => $info)
                <div class="col-md-4">
                    <div class="p-3 rounded" style="background:{{ $info['color'] }}10;border:1px solid {{ $info['color'] }}30">
                        <div class="fw-bold mb-2" style="color:{{ $info['color'] }}"><i class="bi bi-person-fill-gear me-1"></i>{{ ucfirst($role) }}</div>
                        @foreach($info['perms'] as $perm)
                            <div class="small text-muted mb-1"><i class="bi bi-check2-circle me-1 text-success"></i>{{ $perm }}</div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    @endif

    </div>{{-- .premium-content --}}
</div>{{-- .premium-hub --}}

{{-- Hidden doc forms --}}
@for($i = 0; $i < 4; $i++)
<form id="docForm_{{ $i }}" style="display:none"></form>
@endfor

@endsection

@push('scripts')
<script>
// =========== AI CHAT ===========
async function sendAiMessage() {
    const input = document.getElementById('aiInput');
    const q = input.value.trim();
    if (!q) return;
    sendAiQuestion(q);
    input.value = '';
}

async function sendAiQuestion(question) {
    const msgs = document.getElementById('aiMessages');
    if (!msgs) return;

    // User bubble
    msgs.innerHTML += `<div class="ai-message user"><div class="ai-message-bubble">${escapeHtml(question)}</div></div>`;

    // Typing indicator
    const typingId = 'typing_' + Date.now();
    msgs.innerHTML += `<div class="ai-message bot" id="${typingId}"><div class="avatar-circle" style="width:28px;height:28px;font-size:.7rem;flex-shrink:0"><i class="bi bi-robot"></i></div><div class="ai-message-bubble">...</div></div>`;
    msgs.scrollTop = msgs.scrollHeight;

    try {
        const res = await fetch('{{ route("admin.premium.ai-chat") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ question })
        });
        const data = await res.json();
        const typing = document.getElementById(typingId);
        if (typing) typing.querySelector('.ai-message-bubble').innerHTML = markdownToHtml(data.answer || 'Désolé, je n\'ai pas pu répondre.');
    } catch(e) {
        const typing = document.getElementById(typingId);
        if (typing) typing.querySelector('.ai-message-bubble').textContent = '⚠️ Erreur de connexion.';
    }
    msgs.scrollTop = msgs.scrollHeight;
}

function escapeHtml(s) { const d=document.createElement('div');d.textContent=s;return d.innerHTML; }
function markdownToHtml(s) { return s.replace(/\*\*(.+?)\*\*/g,'<strong>$1</strong>'); }

// =========== CHARTS ===========
@if($tab === 'finance' && !empty($financeStats))
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('financeChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Payé', 'Impayé'],
                datasets: [{
                    data: [{{ $financeStats['paid_percent'] ?? 72 }}, {{ 100 - ($financeStats['paid_percent'] ?? 72) }}],
                    backgroundColor: ['#0f766e', '#dc2626'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 16, font: { size: 12 } } }
                },
                cutout: '70%'
            }
        });
    }
});
@endif

@if($tab === 'analytics')
document.addEventListener('DOMContentLoaded', function() {
    // Filiere bar chart
    const fCtx = document.getElementById('filiereChart');
    if (fCtx) {
        @php
        $fNames = isset($analyticsData['filiere_stats']) ? $analyticsData['filiere_stats']->pluck('name')->toJson() : '[]';
        $fAvgs = isset($analyticsData['filiere_stats']) ? $analyticsData['filiere_stats']->pluck('avg')->toJson() : '[]';
        @endphp
        new Chart(fCtx, {
            type: 'bar',
            data: {
                labels: {!! $fNames !!},
                datasets: [{
                    label: 'Moyenne /20',
                    data: {!! $fAvgs !!},
                    backgroundColor: 'rgba(43,76,140,0.7)',
                    borderRadius: 6, borderSkipped: false
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { min: 0, max: 20, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } },
                plugins: { legend: { display: false } }
            }
        });
    }

    // Monthly evolution line chart (simulated)
    const eCtx = document.getElementById('evolutionChart');
    if (eCtx) {
        new Chart(eCtx, {
            type: 'line',
            data: {
                labels: ['Oct','Nov','Déc','Jan','Fév','Mar','Avr','Mai','Juin'],
                datasets: [{
                    label: 'Moyenne générale',
                    data: [11.2, 11.8, 12.1, 11.5, 12.4, 12.8, 13.1, 12.9, {{ $analyticsData['avg_grade'] ?? 12 }}],
                    borderColor: '#2B4C8C', backgroundColor: 'rgba(43,76,140,0.1)',
                    fill: true, tension: 0.4, pointRadius: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { min: 0, max: 20, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } },
                plugins: { legend: { display: false } }
            }
        });
    }
});
@endif
</script>
@endpush
