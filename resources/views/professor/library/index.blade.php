@extends('layouts.app')
@section('page-title', 'Bibliothèque numérique')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Bibliothèque</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.lib-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:1rem; }
.lib-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; padding:1.1rem; display:flex; flex-direction:column; gap:.6rem; transition:border-color .2s; }
.lib-card:hover { border-color:#1d4ed8; }
.lib-title { font-weight:900; color:var(--upf-text); font-size:.9rem; line-height:1.35; }
.lib-meta { font-size:.76rem; color:var(--upf-muted); }
.lib-actions { display:flex; gap:.5rem; margin-top:auto; }
.chip { display:inline-flex; align-items:center; padding:.22rem .55rem; border-radius:999px; font-size:.7rem; font-weight:900; }
.banner { background:linear-gradient(135deg,rgba(13,32,68,.95),rgba(26,89,126,.92)); border-radius:10px; padding:1.3rem 1.5rem; color:#fff; margin-bottom:1rem; }
.banner h2 { font-size:1.3rem; font-weight:900; margin:0 0 .25rem; }
.banner p  { margin:0; color:rgba(255,255,255,.8); font-size:.88rem; }
.filter-bar { display:flex; gap:.5rem; flex-wrap:wrap; background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; padding:.8rem 1rem; margin-bottom:1rem; }
.filter-bar input { flex:1; min-width:200px; }
.cat-btn { padding:.35rem .75rem; border-radius:999px; border:1px solid var(--upf-border); background:transparent; color:var(--upf-muted); font-size:.78rem; font-weight:800; cursor:pointer; transition:all .15s; }
.cat-btn.active, .cat-btn:hover { background:rgba(29,78,216,.1); border-color:#1d4ed8; color:#1d4ed8; }
.fav-btn { border:none; background:transparent; cursor:pointer; font-size:1.1rem; padding:0; }
.db-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:.7rem; margin-top:.5rem; }
.db-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:1rem; text-align:center; text-decoration:none; color:var(--upf-text); transition:all .2s; }
.db-card:hover { border-color:#1d4ed8; background:rgba(29,78,216,.05); color:#1d4ed8; transform:translateY(-2px); }
.db-card i { font-size:1.6rem; display:block; margin-bottom:.4rem; }
.db-card div { font-size:.8rem; font-weight:800; }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<div class="banner">
    <h2><i class="bi bi-book-fill me-2"></i>Bibliothèque numérique</h2>
    <p>Accédez aux thèses, articles, ouvrages, revues et bases de données scientifiques.</p>
</div>

{{-- Filtres --}}
<form method="GET" action="{{ route('professor.library.index') }}" class="filter-bar">
    <input type="text" name="q" class="form-control form-control-sm" placeholder="🔍 Rechercher titre, auteur..." value="{{ $query }}">
    @foreach(['all'=>'Tout','these'=>'Thèses','article'=>'Articles','ouvrage'=>'Ouvrages','revue'=>'Revues','bdd'=>'Bases de données'] as $k => $l)
    <button type="submit" name="category" value="{{ $k }}" class="cat-btn {{ $category === $k ? 'active' : '' }}">{{ $l }}</button>
    @endforeach
</form>

{{-- Bases de données rapides --}}
@if($category === 'all' || $category === 'bdd')
<div style="background:var(--upf-surface);border:1px solid var(--upf-border);border-radius:10px;padding:1rem;margin-bottom:1rem;">
    <div style="font-weight:900;font-size:.88rem;color:var(--upf-text);margin-bottom:.7rem;"><i class="bi bi-server text-primary me-2"></i>Accès rapide — Bases de données</div>
    <div class="db-grid">
        <a href="https://scholar.google.com" target="_blank" class="db-card"><i class="bi bi-google"></i><div>Google Scholar</div></a>
        <a href="https://ieeexplore.ieee.org" target="_blank" class="db-card"><i class="bi bi-lightning-fill text-warning"></i><div>IEEE Xplore</div></a>
        <a href="https://www.scopus.com" target="_blank" class="db-card"><i class="bi bi-search text-info"></i><div>Scopus</div></a>
        <a href="https://dl.acm.org" target="_blank" class="db-card"><i class="bi bi-cpu text-success"></i><div>ACM Digital Library</div></a>
        <a href="https://arxiv.org" target="_blank" class="db-card"><i class="bi bi-journal-text text-danger"></i><div>arXiv</div></a>
        <a href="https://www.researchgate.net" target="_blank" class="db-card"><i class="bi bi-share text-primary"></i><div>ResearchGate</div></a>
        <a href="https://orcid.org" target="_blank" class="db-card"><i class="bi bi-person-badge text-warning"></i><div>ORCID</div></a>
        <a href="https://pubmed.ncbi.nlm.nih.gov" target="_blank" class="db-card"><i class="bi bi-heart-pulse text-danger"></i><div>PubMed</div></a>
    </div>
</div>
@endif

{{-- Résultats --}}
@if($favorites)
<div style="margin-bottom:.5rem;font-size:.8rem;font-weight:800;color:var(--upf-muted);"><i class="bi bi-star-fill text-warning me-1"></i>{{ count($favorites) }} favori(s) marqué(s)</div>
@endif

@if(count($resources))
<div class="lib-grid">
    @foreach($resources as $r)
    @php $isFav = in_array($r['id'], $favorites); @endphp
    <div class="lib-card">
        <div class="d-flex justify-content-between align-items-start gap-1">
            <div class="lib-title">{{ $r['title'] }}</div>
            <form method="POST" action="{{ route('professor.library.favorite') }}" style="flex-shrink:0;">
                @csrf
                <input type="hidden" name="resource_id" value="{{ $r['id'] }}">
                <button type="submit" class="fav-btn" title="{{ $isFav ? 'Retirer des favoris' : 'Ajouter aux favoris' }}">
                    <i class="bi {{ $isFav ? 'bi-star-fill text-warning' : 'bi-star text-muted' }}"></i>
                </button>
            </form>
        </div>
        <div class="lib-meta"><i class="bi bi-people me-1"></i>{{ $r['authors'] }}</div>
        <div class="lib-meta"><i class="bi bi-building me-1"></i>{{ $r['source'] }} · {{ $r['year'] }}</div>
        <div class="d-flex gap-1 align-items-center">
            @php $catColors=['these'=>'bg-primary text-white','article'=>'bg-info text-dark','ouvrage'=>'bg-success text-white','revue'=>'bg-warning text-dark','bdd'=>'bg-secondary text-white']; @endphp
            <span class="chip {{ $catColors[$r['cat']] ?? 'bg-secondary text-white' }}">{{ ucfirst($r['cat']) }}</span>
            <span class="chip bg-light border" style="color:var(--upf-text);">{{ $r['type'] }}</span>
        </div>
        <div class="lib-actions">
            <a href="{{ $r['link'] }}" target="_blank" class="btn btn-upf btn-sm flex-fill">
                <i class="bi bi-box-arrow-up-right me-1"></i>Accéder
            </a>
        </div>
    </div>
    @endforeach
</div>
@else
<div style="background:var(--upf-surface);border:2px dashed var(--upf-border);border-radius:10px;padding:2.5rem;text-align:center;color:var(--upf-muted);">
    <i class="bi bi-search fs-2 d-block mb-2"></i>
    Aucune ressource trouvée pour "{{ $query }}".<br>
    <a href="{{ route('professor.library.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Réinitialiser la recherche</a>
</div>
@endif
@endsection
