@extends('layouts.app')
@section('page-title', 'Recherche scientifique')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Recherche</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.res-grid { display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:1rem; }
.span-4 { grid-column:span 4; }
.span-6 { grid-column:span 6; }
.span-8 { grid-column:span 8; }
.span-12 { grid-column:span 12; }
.res-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.res-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); }
.res-body { padding:1rem; }
.res-item { padding:.75rem 0; border-bottom:1px solid var(--upf-border); }
.res-item:last-child { border-bottom:0; }
.res-title { font-weight:800; color:var(--upf-text); font-size:.9rem; }
.res-meta { font-size:.78rem; color:var(--upf-muted); margin-top:.2rem; }
.chip { display:inline-flex; align-items:center; padding:.28rem .55rem; border-radius:999px; font-size:.75rem; font-weight:900; }
.chip-s { background:rgba(16,185,129,.1); color:#047857; border:1px solid rgba(16,185,129,.2); }
.chip-w { background:rgba(245,158,11,.15); color:#92400e; border:1px solid rgba(245,158,11,.24); }
.chip-d { background:rgba(239,68,68,.1); color:#b91c1c; border:1px solid rgba(239,68,68,.2); }
.chip-b { background:rgba(37,99,235,.1); color:#1e40af; border:1px solid rgba(37,99,235,.16); }
.banner-res { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:8px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1.2rem; }
.banner-res h2 { font-size:1.35rem; font-weight:900; margin:0 0 .25rem; }
.banner-res p { margin:0; color:rgba(255,255,255,.8); }
.orcid-links { display:flex; flex-wrap:wrap; gap:.5rem; }
.orcid-links a { display:inline-flex; align-items:center; gap:.4rem; padding:.45rem .85rem; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.22); border-radius:8px; color:#fff; text-decoration:none; font-size:.82rem; font-weight:800; }
.add-proj-card { border:2px dashed var(--upf-border); border-radius:8px; padding:1.5rem; text-align:center; cursor:pointer; transition:all .2s; }
.add-proj-card:hover { border-color:#1d4ed8; background:rgba(37,99,235,.05); }
.add-proj-card:hover i { color:#1d4ed8 !important; }
/* Modal dark mode fix */
[data-theme="dark"] .modal-content { background:var(--upf-surface); color:var(--upf-text); border-color:var(--upf-border); }
[data-theme="dark"] .modal-header { border-color:var(--upf-border); }
[data-theme="dark"] .modal-footer { border-color:var(--upf-border); }
[data-theme="dark"] .modal-title { color:var(--upf-text); }
[data-theme="dark"] .form-label { color:var(--upf-text); }
[data-theme="dark"] .form-control, [data-theme="dark"] .form-select { background:#111827; color:var(--upf-text); border-color:var(--upf-border); }
[data-theme="dark"] .btn-close { filter:invert(1); }
@media(max-width:1000px){ .span-4,.span-6,.span-8 { grid-column:span 12; } }
</style>
@endpush

@section('content')

{{-- Flash messages --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="banner-res">
    <h2><i class="bi bi-journal-richtext me-2"></i>Recherche scientifique</h2>
    <p>Gérez vos publications, projets de recherche et appels à projets en un seul espace.</p>
    <div class="orcid-links mt-3">
        <a href="https://orcid.org" target="_blank"><i class="bi bi-box-arrow-up-right"></i> ORCID</a>
        <a href="https://scholar.google.com" target="_blank"><i class="bi bi-google"></i> Google Scholar</a>
        <a href="https://www.scopus.com" target="_blank"><i class="bi bi-search"></i> Scopus</a>
        <a href="https://www.researchgate.net" target="_blank"><i class="bi bi-share"></i> ResearchGate</a>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="res-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:var(--upf-text);">{{ count($publications) + count($newPublications ?? []) }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Publications</div></div></div>
    <div class="col-6 col-md-3"><div class="res-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:var(--upf-text);">{{ count($projects) + count($newProjects ?? []) }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Projets en cours</div></div></div>
    <div class="col-6 col-md-3"><div class="res-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:var(--upf-text);">{{ count($calls) }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Appels à projets</div></div></div>
    <div class="col-6 col-md-3"><div class="res-card text-center" style="padding:1rem;"><div style="font-size:1.7rem;font-weight:950;color:#047857;">{{ collect($publications)->where('status','Publié')->count() }}</div><div style="font-size:.78rem;color:var(--upf-muted);font-weight:800;">Articles publiés</div></div></div>
</div>

<div class="res-grid">

    {{-- Publications --}}
    <div class="res-card span-8">
        <div class="res-head">
            <i class="bi bi-file-richtext-fill text-primary"></i> Publications &amp; Articles
            <button class="btn btn-upf btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#modalPublication">
                <i class="bi bi-plus-circle me-1"></i> Ajouter une publication
            </button>
        </div>
        <div class="res-body">
            {{-- Publications existantes --}}
            @foreach($publications as $pub)
            <div class="res-item">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="res-title">{{ $pub['title'] }}</div>
                        <div class="res-meta"><i class="bi bi-journal me-1"></i>{{ $pub['journal'] }} · {{ $pub['year'] }}</div>
                        <div class="res-meta"><i class="bi bi-people me-1"></i>{{ $pub['authors'] }}</div>
                        @if($pub['doi'])<div class="res-meta"><i class="bi bi-link-45deg me-1"></i>DOI: {{ $pub['doi'] }}</div>@endif
                    </div>
                    <span class="chip {{ $pub['status'] === 'Publié' ? 'chip-s' : ($pub['status'] === 'Soumis' ? 'chip-w' : 'chip-b') }}" style="white-space:nowrap;">{{ $pub['status'] }}</span>
                </div>
            </div>
            @endforeach

            {{-- Publications ajoutées via session --}}
            @foreach(session('publications', []) as $pub)
            <div class="res-item" style="border-left:3px solid #1d4ed8;padding-left:.8rem;">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="res-title">{{ $pub['title'] }}</div>
                        <div class="res-meta"><i class="bi bi-journal me-1"></i>{{ $pub['journal'] }} · {{ $pub['year'] }}</div>
                        <div class="res-meta"><i class="bi bi-people me-1"></i>{{ $pub['authors'] }}</div>
                        @if(!empty($pub['doi']))<div class="res-meta"><i class="bi bi-link-45deg me-1"></i>DOI: {{ $pub['doi'] }}</div>@endif
                    </div>
                    <span class="chip {{ $pub['status'] === 'Publié' ? 'chip-s' : ($pub['status'] === 'Soumis' ? 'chip-w' : 'chip-b') }}" style="white-space:nowrap;">{{ $pub['status'] }}</span>
                </div>
            </div>
            @endforeach

            @if(empty($publications) && empty(session('publications', [])))
            <div class="text-center py-3 text-muted"><i class="bi bi-journal-x fs-2 d-block mb-2"></i>Aucune publication pour le moment.</div>
            @endif
        </div>
    </div>

    {{-- Appels à projets --}}
    <div class="res-card span-4">
        <div class="res-head"><i class="bi bi-megaphone-fill text-warning"></i> Appels à projets ouverts</div>
        <div class="res-body">
            @foreach($calls as $call)
            <div class="res-item">
                <div class="res-title">{{ $call['title'] }}</div>
                <div class="res-meta"><i class="bi bi-calendar-event me-1"></i>Clôture : <strong>{{ $call['deadline'] }}</strong></div>
                <div class="res-meta"><i class="bi bi-cash me-1"></i>Budget : {{ $call['budget'] }}</div>
                <div class="res-meta"><i class="bi bi-tag me-1"></i>{{ $call['domain'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Projets de recherche --}}
    <div class="res-card span-12">
        <div class="res-head">
            <i class="bi bi-diagram-3-fill text-primary"></i> Projets de recherche en cours
            <button class="btn btn-upf btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#modalProjet">
                <i class="bi bi-plus-circle me-1"></i> Ajouter un projet
            </button>
        </div>
        <div class="res-body">
            <div class="row g-3">
                {{-- Projets existants --}}
                @foreach($projects as $proj)
                <div class="col-md-6 col-lg-4">
                    <div style="background:rgba(37,99,235,.05);border:1px solid var(--upf-border);border-radius:8px;padding:1rem;">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <strong style="color:var(--upf-text);font-size:.9rem;">{{ $proj['title'] }}</strong>
                            <span class="chip {{ $proj['status'] === 'En cours' ? 'chip-s' : 'chip-w' }}" style="white-space:nowrap;">{{ $proj['status'] }}</span>
                        </div>
                        <div class="res-meta"><i class="bi bi-cash me-1"></i>{{ $proj['funding'] }}</div>
                        <div class="res-meta"><i class="bi bi-calendar3 me-1"></i>{{ $proj['start'] }} → {{ $proj['end'] }}</div>
                        <div class="res-meta"><i class="bi bi-people me-1"></i>{{ $proj['members'] }} membre(s)</div>
                    </div>
                </div>
                @endforeach

                {{-- Projets ajoutés via session --}}
                @foreach(session('projects', []) as $proj)
                <div class="col-md-6 col-lg-4">
                    <div style="background:rgba(16,185,129,.05);border:1px solid rgba(16,185,129,.25);border-radius:8px;padding:1rem;">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <strong style="color:var(--upf-text);font-size:.9rem;">{{ $proj['title'] }}</strong>
                            <span class="chip chip-s" style="white-space:nowrap;">{{ $proj['status'] }}</span>
                        </div>
                        <div class="res-meta"><i class="bi bi-cash me-1"></i>{{ $proj['funding'] }}</div>
                        <div class="res-meta"><i class="bi bi-calendar3 me-1"></i>{{ $proj['start'] }} → {{ $proj['end'] }}</div>
                        <div class="res-meta"><i class="bi bi-people me-1"></i>{{ $proj['members'] }} membre(s)</div>
                        @if(!empty($proj['description']))
                        <div class="res-meta mt-1"><i class="bi bi-text-left me-1"></i>{{ \Illuminate\Support\Str::limit($proj['description'], 80) }}</div>
                        @endif
                    </div>
                </div>
                @endforeach

                {{-- Carte "Ajouter" --}}
                <div class="col-md-6 col-lg-4">
                    <div class="add-proj-card" data-bs-toggle="modal" data-bs-target="#modalProjet">
                        <i class="bi bi-plus-circle fs-2 text-muted d-block mb-2"></i>
                        <div style="font-size:.88rem;color:var(--upf-muted);font-weight:800;">Ajouter un projet</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════════════════════════
     MODAL — AJOUTER UNE PUBLICATION
═══════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="modalPublication" tabindex="-1" aria-labelledby="modalPublicationLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('professor.research.publication.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPublicationLabel">
                        <i class="bi bi-file-richtext-fill text-primary me-2"></i>Ajouter une publication
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Titre de la publication <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="Ex: Méthodes d'IA appliquées à l'enseignement supérieur">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Revue / Journal / Conférence <span class="text-danger">*</span></label>
                            <input type="text" name="journal" class="form-control" required placeholder="Ex: IEEE Access, Revue Marocaine d'Informatique">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Année <span class="text-danger">*</span></label>
                            <input type="number" name="year" class="form-control" required min="1990" max="{{ date('Y') + 2 }}" value="{{ date('Y') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Auteurs <span class="text-danger">*</span></label>
                            <input type="text" name="authors" class="form-control" required placeholder="Ex: Pr. Kzadri M., Co-auteur A., Co-auteur B." value="{{ auth()->user()->name }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Statut <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="Publié">Publié</option>
                                <option value="Soumis">Soumis</option>
                                <option value="En rédaction" selected>En rédaction</option>
                                <option value="Accepté">Accepté</option>
                                <option value="Rejeté">Rejeté</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">DOI <span class="text-muted fw-normal">(optionnel)</span></label>
                            <input type="text" name="doi" class="form-control" placeholder="Ex: 10.0000/journal.2025.001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Lien URL <span class="text-muted fw-normal">(optionnel)</span></label>
                            <input type="url" name="url" class="form-control" placeholder="https://...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Résumé / Abstract <span class="text-muted fw-normal">(optionnel)</span></label>
                            <textarea name="abstract" class="form-control" rows="3" placeholder="Résumé court de la publication..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-upf"><i class="bi bi-check-circle me-1"></i> Enregistrer la publication</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     MODAL — AJOUTER UN PROJET
═══════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="modalProjet" tabindex="-1" aria-labelledby="modalProjetLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('professor.research.project.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalProjetLabel">
                        <i class="bi bi-diagram-3-fill text-primary me-2"></i>Ajouter un projet de recherche
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Titre du projet <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="Ex: Système de détection précoce du décrochage étudiant">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Source de financement <span class="text-danger">*</span></label>
                            <input type="text" name="funding" class="form-control" required placeholder="Ex: CNRST, UPF, PHC Toubkal, Auto-financé">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nombre de membres <span class="text-danger">*</span></label>
                            <input type="number" name="members" class="form-control" required min="1" max="50" value="1">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date de début <span class="text-danger">*</span></label>
                            <input type="date" name="start" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date de fin prévue <span class="text-danger">*</span></label>
                            <input type="date" name="end" class="form-control" required value="{{ date('Y-m-d', strtotime('+1 year')) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Statut <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="Démarrage">Démarrage</option>
                                <option value="En cours" selected>En cours</option>
                                <option value="Suspendu">Suspendu</option>
                                <option value="Terminé">Terminé</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Domaine <span class="text-muted fw-normal">(optionnel)</span></label>
                            <input type="text" name="domain" class="form-control" placeholder="Ex: Intelligence Artificielle, Génie Civil...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description du projet <span class="text-muted fw-normal">(optionnel)</span></label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Objectifs, méthodologie, résultats attendus..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-upf"><i class="bi bi-check-circle me-1"></i> Enregistrer le projet</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
