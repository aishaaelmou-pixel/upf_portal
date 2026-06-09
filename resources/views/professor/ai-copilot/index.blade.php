@extends('layouts.app')
@section('page-title', 'Copilote IA')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <span class="current">Copilote IA</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
/* ── Layout ─────────────────────────────────────────────────── */
.copilot-shell { display:grid; grid-template-columns:260px minmax(0,1fr); gap:1rem; align-items:start; }
.panel { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:10px; overflow:hidden; }
.panel-head { display:flex; align-items:center; gap:.55rem; padding:.85rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; font-size:.9rem; color:var(--upf-text); }
.panel-body { padding:1rem; }

/* ── Hero banner ──────────────────────────────────────────── */
.copilot-hero {
    background: linear-gradient(135deg, #0d2044 0%, #1a3a6e 50%, #0f3460 100%);
    border-radius:10px; padding:1.4rem 1.6rem; color:#fff; margin-bottom:1rem;
    display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;
    position:relative; overflow:hidden;
}
.copilot-hero::before {
    content:''; position:absolute; top:-40px; right:-40px; width:220px; height:220px;
    background:radial-gradient(circle, rgba(124,58,237,.3), transparent 70%); border-radius:50%;
}
.copilot-hero h2 { font-size:1.4rem; font-weight:900; margin:0 0 .25rem; }
.copilot-hero p  { margin:0; color:rgba(255,255,255,.8); font-size:.88rem; }

/* ── Mode buttons ─────────────────────────────────────────── */
.mode-btn {
    display:flex; align-items:center; gap:.55rem; width:100%; padding:.6rem .75rem;
    background:transparent; border:1px solid var(--upf-border); border-radius:7px;
    color:var(--upf-text); font-size:.82rem; font-weight:800; cursor:pointer;
    transition:all .18s; text-align:left; margin-bottom:.4rem;
}
.mode-btn:hover  { background:rgba(124,58,237,.08); border-color:#7c3aed; color:#7c3aed; }
.mode-btn.active { background:rgba(124,58,237,.14); border-color:#7c3aed; color:#7c3aed; }
.mode-btn i { font-size:1rem; flex-shrink:0; }
.mode-section-label { font-size:.7rem; font-weight:900; color:var(--upf-muted); text-transform:uppercase; letter-spacing:.08em; padding:.5rem .1rem .2rem; }

/* ── Chat area ─────────────────────────────────────────────── */
.chat-area { min-height:420px; max-height:540px; overflow-y:auto; padding:1rem; display:flex; flex-direction:column; gap:.85rem; }
.chat-msg { display:flex; gap:.7rem; align-items:flex-start; }
.chat-msg.user { flex-direction:row-reverse; }
.chat-avatar { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.8rem; color:#fff; flex-shrink:0; }
.chat-avatar.ai  { background:linear-gradient(135deg,#7c3aed,#1d4ed8); }
.chat-avatar.usr { background:linear-gradient(135deg,#0f766e,#1d4ed8); }
.chat-bubble {
    max-width:88%; padding:.75rem 1rem; border-radius:10px;
    font-size:.85rem; line-height:1.55; color:var(--upf-text);
    background:rgba(124,58,237,.09); border:1px solid rgba(124,58,237,.18);
}
.chat-msg.user .chat-bubble { background:rgba(29,78,216,.1); border-color:rgba(29,78,216,.2); }
.chat-bubble h6, .chat-bubble strong { font-weight:900; display:block; margin-bottom:.2rem; }
.chat-bubble ul  { padding-left:1.1rem; margin:.3rem 0 0; }
.chat-bubble li  { margin-bottom:.2rem; }
.chat-bubble p   { margin:.2rem 0; }
.typing-dot { display:inline-flex; gap:4px; align-items:center; }
.typing-dot span { width:7px; height:7px; border-radius:50%; background:#7c3aed; animation:bounce .9s infinite; }
.typing-dot span:nth-child(2) { animation-delay:.15s; }
.typing-dot span:nth-child(3) { animation-delay:.30s; }
@keyframes bounce { 0%,80%,100%{transform:scale(0.6)} 40%{transform:scale(1)} }

/* ── Input bar ─────────────────────────────────────────────── */
.input-bar { display:flex; gap:.5rem; padding:.85rem 1rem; border-top:1px solid var(--upf-border); align-items:flex-end; }
.input-bar textarea { flex:1; resize:none; min-height:42px; max-height:100px; border-radius:8px; padding:.55rem .8rem; font-size:.87rem; background:var(--upf-surface); color:var(--upf-text); border:1px solid var(--upf-border); }
.input-bar textarea:focus { outline:none; border-color:#7c3aed; box-shadow:0 0 0 3px rgba(124,58,237,.12); }
.send-btn { width:42px; height:42px; border-radius:8px; background:linear-gradient(135deg,#7c3aed,#1d4ed8); border:0; color:#fff; display:flex; align-items:center; justify-content:center; cursor:pointer; flex-shrink:0; }
.send-btn:disabled { opacity:.5; cursor:not-allowed; }

/* ── Suggestions rapides ────────────────────────────────────── */
.suggestions { display:flex; flex-wrap:wrap; gap:.4rem; padding:.7rem 1rem; border-bottom:1px solid var(--upf-border); }
.sugg-btn { font-size:.75rem; font-weight:800; padding:.28rem .65rem; border-radius:999px; border:1px solid rgba(124,58,237,.3); background:rgba(124,58,237,.07); color:#7c3aed; cursor:pointer; transition:all .15s; }
.sugg-btn:hover { background:rgba(124,58,237,.15); }

/* ── Heatmap ─────────────────────────────────────────────────── */
.heatmap-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:.7rem; }
.heatmap-card { border-radius:8px; padding:.8rem; border:1px solid; }
.heatmap-card.green  { background:rgba(16,185,129,.1);  border-color:rgba(16,185,129,.25); }
.heatmap-card.orange { background:rgba(245,158,11,.1);  border-color:rgba(245,158,11,.25); }
.heatmap-card.red    { background:rgba(239,68,68,.1);   border-color:rgba(239,68,68,.25);  }
.heatmap-name { font-weight:900; font-size:.88rem; color:var(--upf-text); }
.heatmap-meta { font-size:.74rem; color:var(--upf-muted); margin-top:.15rem; }
.heatmap-bar  { height:5px; border-radius:999px; margin-top:.5rem; background:rgba(100,116,139,.2); }
.heatmap-bar-fill { height:5px; border-radius:999px; }
.heatmap-card.green  .heatmap-bar-fill { background:#10b981; }
.heatmap-card.orange .heatmap-bar-fill { background:#f59e0b; }
.heatmap-card.red    .heatmap-bar-fill { background:#ef4444; }

/* ── KPI row ────────────────────────────────────────────────── */
.ai-kpi-row { display:grid; grid-template-columns:repeat(4,1fr); gap:.75rem; margin-bottom:1rem; }
.ai-kpi { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; padding:.85rem; text-align:center; }
.ai-kpi-val { font-size:1.5rem; font-weight:950; color:var(--upf-text); line-height:1; }
.ai-kpi-lbl { font-size:.74rem; color:var(--upf-muted); font-weight:800; margin-top:.25rem; }

/* ── Tabs ──────────────────────────────────────────────────── */
.ai-tabs { display:flex; gap:.4rem; padding:.75rem 1rem; border-bottom:1px solid var(--upf-border); flex-wrap:wrap; }
.ai-tab { font-size:.78rem; font-weight:800; padding:.32rem .7rem; border-radius:6px; border:1px solid var(--upf-border); background:transparent; color:var(--upf-muted); cursor:pointer; transition:all .15s; }
.ai-tab.active, .ai-tab:hover { background:rgba(124,58,237,.1); border-color:#7c3aed; color:#7c3aed; }

/* ── Markdown-like render ───────────────────────────────────── */
.ai-response { font-size:.86rem; line-height:1.6; color:var(--upf-text); white-space:pre-wrap; }

/* ── Responsive ─────────────────────────────────────────────── */
@media(max-width:1000px){ .copilot-shell{grid-template-columns:1fr;} }
@media(max-width:600px){ .ai-kpi-row{grid-template-columns:1fr 1fr;} }
</style>
@endpush

@section('content')
@php
$firstName = explode(' ', auth()->user()->name)[0];
@endphp

{{-- Hero --}}
<div class="copilot-hero">
    <div>
        <h2><i class="bi bi-stars me-2"></i>Copilote IA — {{ $firstName }}</h2>
        <p>Assistant pédagogique intelligent · Learning Analytics · Génération de contenu · Centre de décision</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <div style="text-align:center;padding:.5rem .9rem;background:rgba(255,255,255,.1);border-radius:8px;border:1px solid rgba(255,255,255,.2);">
            <div style="font-size:1.1rem;font-weight:900;">{{ $students->count() }}</div>
            <div style="font-size:.7rem;opacity:.8;">Étudiants</div>
        </div>
        <div style="text-align:center;padding:.5rem .9rem;background:rgba(255,255,255,.1);border-radius:8px;border:1px solid rgba(255,255,255,.2);">
            <div style="font-size:1.1rem;font-weight:900;">{{ $modules->count() }}</div>
            <div style="font-size:.7rem;opacity:.8;">Modules</div>
        </div>
        <div style="text-align:center;padding:.5rem .9rem;background:rgba(239,68,68,.3);border-radius:8px;border:1px solid rgba(239,68,68,.4);">
            <div style="font-size:1.1rem;font-weight:900;">{{ $riskCount }}</div>
            <div style="font-size:.7rem;opacity:.8;">À risque</div>
        </div>
    </div>
</div>

{{-- KPIs --}}
<div class="ai-kpi-row">
    <div class="ai-kpi"><div class="ai-kpi-val">{{ $avgGrade ? number_format($avgGrade,2,',','') : '—' }}</div><div class="ai-kpi-lbl">Moyenne /20</div></div>
    <div class="ai-kpi"><div class="ai-kpi-val" style="color:#047857;">{{ $totalGraded > 0 ? round($successRate/$totalGraded*100,1) : 0 }}%</div><div class="ai-kpi-lbl">Taux de réussite</div></div>
    <div class="ai-kpi"><div class="ai-kpi-val" style="color:#ef4444;">{{ $riskCount }}</div><div class="ai-kpi-lbl">🔴 Risque élevé</div></div>
    <div class="ai-kpi"><div class="ai-kpi-val" style="color:#f59e0b;">{{ $orangeCount }}</div><div class="ai-kpi-lbl">🟠 Attention</div></div>
</div>

<div class="copilot-shell">

    {{-- ── Sidebar modes ─────────────────────────────────────────── --}}
    <div>
        {{-- Filtres module/groupe --}}
        <div class="panel mb-3">
            <div class="panel-head"><i class="bi bi-funnel-fill text-primary"></i> Contexte</div>
            <div class="panel-body">
                <div class="mb-2">
                    <label class="form-label" style="font-size:.78rem;font-weight:800;">Module</label>
                    <select id="moduleSelect" class="form-select form-select-sm">
                        <option value="">Tous les modules</option>
                        @foreach($modules as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" style="font-size:.78rem;font-weight:800;">Groupe</label>
                    <select id="groupSelect" class="form-select form-select-sm">
                        <option value="">Tous les groupes</option>
                        @foreach($groups as $g)
                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Modes --}}
        <div class="panel">
            <div class="panel-head"><i class="bi bi-grid-fill" style="color:#7c3aed;"></i> Modes IA</div>
            <div class="panel-body" style="padding:.6rem .7rem;">

                <div class="mode-section-label">💬 Assistant</div>
                <button class="mode-btn active" data-mode="chat"><i class="bi bi-chat-dots-fill" style="color:#7c3aed;"></i> Commandes naturelles</button>
                <button class="mode-btn" data-mode="decision_center"><i class="bi bi-lightning-fill" style="color:#f59e0b;"></i> Centre de décision</button>
                <button class="mode-btn" data-mode="coach"><i class="bi bi-person-hearts" style="color:#ec4899;"></i> Coach pédagogique</button>

                <div class="mode-section-label">📊 Analytics</div>
                <button class="mode-btn" data-mode="analyze_grades"><i class="bi bi-bar-chart-fill" style="color:#1d4ed8;"></i> Analyser les notes</button>
                <button class="mode-btn" data-mode="risk_students"><i class="bi bi-exclamation-triangle-fill" style="color:#ef4444;"></i> Étudiants à risque</button>
                <button class="mode-btn" data-mode="heatmap_advice"><i class="bi bi-grid-3x3-gap-fill" style="color:#0891b2;"></i> Conseils heatmap</button>
                <button class="mode-btn" data-mode="module_twin"><i class="bi bi-cpu-fill" style="color:#7c3aed;"></i> Jumeau numérique</button>

                <div class="mode-section-label">📝 Contenu</div>
                <button class="mode-btn" data-mode="exam_gen"><i class="bi bi-file-earmark-ruled-fill" style="color:#047857;"></i> Générer un examen</button>
                <button class="mode-btn" data-mode="qcm_gen"><i class="bi bi-check2-square" style="color:#047857;"></i> Générer un QCM</button>
                <button class="mode-btn" data-mode="exercise_gen"><i class="bi bi-pencil-fill" style="color:#1d4ed8;"></i> Exercices</button>
                <button class="mode-btn" data-mode="case_study"><i class="bi bi-briefcase-fill" style="color:#92400e;"></i> Étude de cas</button>
                <button class="mode-btn" data-mode="tp_gen"><i class="bi bi-tools" style="color:#374151;"></i> Sujet de TP</button>
                <button class="mode-btn" data-mode="rubric_gen"><i class="bi bi-table" style="color:#0891b2;"></i> Rubrique d'évaluation</button>
                <button class="mode-btn" data-mode="correction_gen"><i class="bi bi-patch-check-fill" style="color:#047857;"></i> Corrigé type</button>

                <div class="mode-section-label">🎓 Pédagogie</div>
                <button class="mode-btn" data-mode="lesson_plan"><i class="bi bi-journal-richtext" style="color:#1d4ed8;"></i> Plan de cours</button>
                <button class="mode-btn" data-mode="smart_classroom"><i class="bi bi-camera-video-fill" style="color:#7c3aed;"></i> Smart Classroom</button>
            </div>
        </div>
    </div>

    {{-- ── Zone principale ───────────────────────────────────────── --}}
    <div>

        {{-- Tabs --}}
        <div class="panel mb-3">
            <div class="ai-tabs">
                <button class="ai-tab active" data-tab="chat-tab">🤖 Copilote IA</button>
                <button class="ai-tab" data-tab="heatmap-tab">🌡️ Heatmap étudiants</button>
                <button class="ai-tab" data-tab="analytics-tab">📊 Learning Analytics</button>
            </div>

            {{-- TAB 1 : Chat IA --}}
            <div id="chat-tab" class="tab-content-panel">
                {{-- Suggestions rapides --}}
                <div class="suggestions">
                    <span style="font-size:.74rem;color:var(--upf-muted);font-weight:800;align-self:center;">Suggestions :</span>
                    <button class="sugg-btn" data-sugg="Crée un examen de 20 questions pour mon module principal">📝 Créer un examen</button>
                    <button class="sugg-btn" data-sugg="Analyse les notes de tous mes groupes et identifie les problèmes">📊 Analyser notes</button>
                    <button class="sugg-btn" data-sugg="Quels étudiants risquent d'échouer ce semestre ?">⚠️ Risque d'échec</button>
                    <button class="sugg-btn" data-sugg="Génère un plan de cours complet pour mon module">📚 Plan de cours</button>
                    <button class="sugg-btn" data-sugg="Génère 10 QCM sur mon module principal">❓ Créer QCM</button>
                    <button class="sugg-btn" data-sugg="Quelles décisions dois-je prendre cette semaine ?">⚡ Décisions IA</button>
                    <button class="sugg-btn" data-sugg="Génère des exercices progressifs pour mes étudiants en difficulté">💪 Exercices</button>
                    <button class="sugg-btn" data-sugg="Analyse le jumeau numérique de mon module principal">🧬 Jumeau numérique</button>
                </div>

                {{-- Messages --}}
                <div class="chat-area" id="chatArea">
                    <div class="chat-msg">
                        <div class="chat-avatar ai"><i class="bi bi-stars"></i></div>
                        <div class="chat-bubble">
                            <strong>Copilote IA UPF — Bonjour {{ $firstName }} 👋</strong>
                            Je suis votre assistant pédagogique intelligent. Je peux vous aider à :<br><br>
                            • <strong>Analyser</strong> les performances de vos étudiants<br>
                            • <strong>Générer</strong> des examens, QCM, exercices, TP, corrigés<br>
                            • <strong>Identifier</strong> les étudiants à risque<br>
                            • <strong>Créer</strong> des plans de cours et études de cas<br>
                            • <strong>Prendre</strong> des décisions pédagogiques éclairées<br><br>
                            Utilisez les boutons à gauche ou tapez directement votre demande. 🚀
                        </div>
                    </div>
                </div>

                {{-- Input --}}
                <div class="input-bar">
                    <textarea id="chatInput" placeholder="Tapez votre commande... Ex: Génère un examen de base de données pour GI2A" rows="1"></textarea>
                    <button class="send-btn" id="sendBtn" title="Envoyer">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
                <div style="padding:.4rem 1rem;font-size:.72rem;color:var(--upf-muted);">
                    Mode actuel : <strong id="modeLabel">Commandes naturelles</strong> · Modèle : LLaMA 3.1
                </div>
            </div>

            {{-- TAB 2 : Heatmap --}}
            <div id="heatmap-tab" class="tab-content-panel" style="display:none;">
                <div style="padding:1rem;">
                    <div style="display:flex;gap:.6rem;align-items:center;margin-bottom:1rem;flex-wrap:wrap;">
                        <span style="font-size:.82rem;font-weight:800;color:var(--upf-text);">Légende :</span>
                        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.78rem;font-weight:800;"><span style="width:12px;height:12px;background:#10b981;border-radius:3px;display:inline-block;"></span> 🟢 Excellent (moy ≥ 12 et présence ≥ 80%)</span>
                        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.78rem;font-weight:800;"><span style="width:12px;height:12px;background:#f59e0b;border-radius:3px;display:inline-block;"></span> 🟠 Attention (moy 8-12 ou présence 60-80%)</span>
                        <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.78rem;font-weight:800;"><span style="width:12px;height:12px;background:#ef4444;border-radius:3px;display:inline-block;"></span> 🔴 Risque élevé (moy &lt; 8 ou présence &lt; 60%)</span>
                    </div>

                    {{-- Tri par niveau --}}
                    @php
                        $byLevel = ['red' => [], 'orange' => [], 'green' => []];
                        foreach($studentProfiles as $sp) { $byLevel[$sp['level']][] = $sp; }
                    @endphp

                    @if(count($byLevel['red']))
                    <h6 class="fw-bold mb-2" style="color:#ef4444;"><i class="bi bi-exclamation-circle-fill me-1"></i>🔴 Risque élevé — {{ count($byLevel['red']) }} étudiant(s)</h6>
                    <div class="heatmap-grid mb-3">
                        @foreach($byLevel['red'] as $sp)
                        <div class="heatmap-card red">
                            <div class="heatmap-name">{{ $sp['name'] }}</div>
                            <div class="heatmap-meta">{{ $sp['group'] }} · Moy: <strong>{{ $sp['average'] !== null ? number_format($sp['average'],2,',','') : '—' }}/20</strong></div>
                            <div class="heatmap-meta">Présence: {{ $sp['presence'] }}% · Absences: {{ $sp['absences'] }}</div>
                            <div class="heatmap-bar"><div class="heatmap-bar-fill" style="width:{{ $sp['presence'] }}%;"></div></div>
                            @if($sp['success_prob'])<div class="heatmap-meta mt-1">Prob. réussite: <strong>{{ $sp['success_prob'] }}%</strong></div>@endif
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if(count($byLevel['orange']))
                    <h6 class="fw-bold mb-2" style="color:#f59e0b;"><i class="bi bi-exclamation-triangle-fill me-1"></i>🟠 Attention — {{ count($byLevel['orange']) }} étudiant(s)</h6>
                    <div class="heatmap-grid mb-3">
                        @foreach($byLevel['orange'] as $sp)
                        <div class="heatmap-card orange">
                            <div class="heatmap-name">{{ $sp['name'] }}</div>
                            <div class="heatmap-meta">{{ $sp['group'] }} · Moy: <strong>{{ $sp['average'] !== null ? number_format($sp['average'],2,',','') : '—' }}/20</strong></div>
                            <div class="heatmap-meta">Présence: {{ $sp['presence'] }}% · Engagement: {{ $sp['engagement'] }}%</div>
                            <div class="heatmap-bar"><div class="heatmap-bar-fill" style="width:{{ $sp['presence'] }}%;"></div></div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if(count($byLevel['green']))
                    <h6 class="fw-bold mb-2" style="color:#10b981;"><i class="bi bi-check-circle-fill me-1"></i>🟢 Excellent — {{ count($byLevel['green']) }} étudiant(s)</h6>
                    <div class="heatmap-grid">
                        @foreach($byLevel['green'] as $sp)
                        <div class="heatmap-card green">
                            <div class="heatmap-name">{{ $sp['name'] }}</div>
                            <div class="heatmap-meta">{{ $sp['group'] }} · Moy: <strong>{{ $sp['average'] !== null ? number_format($sp['average'],2,',','') : '—' }}/20</strong></div>
                            <div class="heatmap-meta">Présence: {{ $sp['presence'] }}% · Engagement: {{ $sp['engagement'] }}%</div>
                            <div class="heatmap-bar"><div class="heatmap-bar-fill" style="width:{{ min(100,$sp['presence']) }}%;"></div></div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if($studentProfiles->isEmpty())
                    <div class="text-center py-5 text-muted"><i class="bi bi-people fs-2 d-block mb-2"></i>Aucun étudiant détecté.</div>
                    @endif

                    {{-- Bouton analyse IA de la heatmap --}}
                    <div class="mt-3 text-center">
                        <button class="btn btn-sm" style="background:linear-gradient(135deg,#7c3aed,#1d4ed8);color:#fff;font-weight:800;"
                            onclick="triggerMode('heatmap_advice','Analyse la heatmap et donne des conseils pour chaque groupe de couleur')">
                            <i class="bi bi-stars me-1"></i> Demander à l'IA des conseils sur la heatmap
                        </button>
                    </div>
                </div>
            </div>

            {{-- TAB 3 : Learning Analytics --}}
            <div id="analytics-tab" class="tab-content-panel" style="display:none;">
                <div style="padding:1rem;">
                    <div class="row g-3 mb-3">
                        {{-- Probabilités de réussite --}}
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-2"><i class="bi bi-graph-up-arrow text-primary me-1"></i>Probabilité de réussite</h6>
                            @foreach($studentProfiles->sortBy('success_prob')->take(10) as $sp)
                            @if($sp['success_prob'] !== null)
                            <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.4rem;">
                                <span style="font-size:.78rem;font-weight:800;color:var(--upf-text);width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sp['name'] }}</span>
                                <div style="flex:1;height:6px;background:rgba(100,116,139,.2);border-radius:999px;">
                                    <div style="width:{{ $sp['success_prob'] }}%;height:6px;border-radius:999px;background:{{ $sp['success_prob'] < 40 ? '#ef4444' : ($sp['success_prob'] < 65 ? '#f59e0b' : '#10b981') }};"></div>
                                </div>
                                <span style="font-size:.76rem;font-weight:900;color:{{ $sp['success_prob'] < 40 ? '#ef4444' : ($sp['success_prob'] < 65 ? '#f59e0b' : '#10b981') }};width:36px;text-align:right;">{{ $sp['success_prob'] }}%</span>
                            </div>
                            @endif
                            @endforeach
                        </div>
                        {{-- Taux d'engagement --}}
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-2"><i class="bi bi-lightning-fill text-warning me-1"></i>Taux d'engagement</h6>
                            @foreach($studentProfiles->sortByDesc('engagement')->take(10) as $sp)
                            <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.4rem;">
                                <span style="font-size:.78rem;font-weight:800;color:var(--upf-text);width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sp['name'] }}</span>
                                <div style="flex:1;height:6px;background:rgba(100,116,139,.2);border-radius:999px;">
                                    <div style="width:{{ $sp['engagement'] }}%;height:6px;border-radius:999px;background:#7c3aed;"></div>
                                </div>
                                <span style="font-size:.76rem;font-weight:900;color:#7c3aed;width:36px;text-align:right;">{{ $sp['engagement'] }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Graphique par module --}}
                    <h6 class="fw-bold mb-2"><i class="bi bi-bar-chart-fill text-primary me-1"></i>Performance par module</h6>
                    <div style="position:relative;height:200px;"><canvas id="analyticsChart"></canvas></div>

                    <div class="mt-3 text-center">
                        <button class="btn btn-sm" style="background:linear-gradient(135deg,#7c3aed,#1d4ed8);color:#fff;font-weight:800;"
                            onclick="triggerMode('analyze_grades','Donne une analyse approfondie des performances de tous mes groupes')">
                            <i class="bi bi-stars me-1"></i> Analyse IA complète
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// ── State ───────────────────────────────────────────────────────
let currentMode = 'chat';
const CSRF      = document.querySelector('meta[name="csrf-token"]').content;
const chatArea  = document.getElementById('chatArea');

// ── Mode labels ─────────────────────────────────────────────────
const modeLabels = {
    chat:'Commandes naturelles', exam_gen:'Générateur d\'examen', qcm_gen:'Générateur de QCM',
    analyze_grades:'Analyse des notes', risk_students:'Étudiants à risque', lesson_plan:'Plan de cours',
    exercise_gen:'Exercices', case_study:'Étude de cas', tp_gen:'Sujet de TP',
    rubric_gen:'Rubrique d\'évaluation', correction_gen:'Corrigé type', coach:'Coach pédagogique',
    heatmap_advice:'Conseils heatmap', module_twin:'Jumeau numérique',
    smart_classroom:'Smart Classroom', decision_center:'Centre de décision'
};

// ── Mode buttons ─────────────────────────────────────────────────
document.querySelectorAll('.mode-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentMode = btn.dataset.mode;
        document.getElementById('modeLabel').textContent = modeLabels[currentMode] || currentMode;
        // Switch to chat tab
        showTab('chat-tab');
        document.getElementById('chatInput').placeholder = 'Mode : ' + (modeLabels[currentMode] || currentMode) + ' — précisez votre demande...';
        document.getElementById('chatInput').focus();
    });
});

// ── Tabs ──────────────────────────────────────────────────────────
document.querySelectorAll('.ai-tab').forEach(tab => {
    tab.addEventListener('click', () => showTab(tab.dataset.tab));
});
function showTab(id) {
    document.querySelectorAll('.tab-content-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.ai-tab').forEach(t => t.classList.remove('active'));
    document.getElementById(id).style.display = 'block';
    document.querySelectorAll('.ai-tab').forEach(t => { if (t.dataset.tab === id) t.classList.add('active'); });
}

// ── Suggestions ───────────────────────────────────────────────────
document.querySelectorAll('.sugg-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('chatInput').value = btn.dataset.sugg;
        sendMessage();
    });
});

// ── Send message ──────────────────────────────────────────────────
document.getElementById('sendBtn').addEventListener('click', sendMessage);
document.getElementById('chatInput').addEventListener('keydown', e => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
});

function sendMessage() {
    const input = document.getElementById('chatInput');
    const msg   = input.value.trim();
    if (!msg) return;

    appendMsg('user', msg);
    input.value = '';
    showTyping();

    const moduleId = document.getElementById('moduleSelect').value;
    const groupId  = document.getElementById('groupSelect').value;

    fetch('{{ route("professor.ai-copilot.generate") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ mode: currentMode, message: msg, module_id: moduleId || null, group_id: groupId || null })
    })
    .then(r => r.json())
    .then(data => {
        removeTyping();
        appendMsg('ai', data.answer || 'Aucune réponse reçue.');
    })
    .catch(() => {
        removeTyping();
        appendMsg('ai', 'Erreur réseau. Vérifiez votre connexion et réessayez.');
    });
}

function triggerMode(mode, msg) {
    currentMode = mode;
    document.querySelectorAll('.mode-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.mode === mode);
    });
    document.getElementById('modeLabel').textContent = modeLabels[mode] || mode;
    document.getElementById('chatInput').value = msg;
    showTab('chat-tab');
    sendMessage();
}

function appendMsg(role, text) {
    const div = document.createElement('div');
    div.className = 'chat-msg' + (role === 'user' ? ' user' : '');
    div.innerHTML = `
        <div class="chat-avatar ${role === 'ai' ? 'ai' : 'usr'}">
            <i class="bi ${role === 'ai' ? 'bi-stars' : 'bi-person-fill'}"></i>
        </div>
        <div class="chat-bubble ai-response">${formatResponse(text)}</div>`;
    chatArea.appendChild(div);
    chatArea.scrollTop = chatArea.scrollHeight;
}

function showTyping() {
    const div = document.createElement('div');
    div.className = 'chat-msg'; div.id = 'typing';
    div.innerHTML = '<div class="chat-avatar ai"><i class="bi bi-stars"></i></div><div class="chat-bubble"><div class="typing-dot"><span></span><span></span><span></span></div></div>';
    chatArea.appendChild(div);
    chatArea.scrollTop = chatArea.scrollHeight;
}
function removeTyping() { const t = document.getElementById('typing'); if(t) t.remove(); }

function formatResponse(text) {
    return text
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/^### (.+)$/gm, '<h6 class="fw-bold mt-2 mb-1">$1</h6>')
        .replace(/^## (.+)$/gm,  '<h6 class="fw-bold mt-2 mb-1">$1</h6>')
        .replace(/^# (.+)$/gm,   '<strong>$1</strong>')
        .replace(/^- (.+)$/gm,   '<li>$1</li>')
        .replace(/(<li>.*<\/li>\n?)+/g, s => '<ul>' + s + '</ul>')
        .replace(/\n/g, '<br>');
}

// ── Analytics chart ───────────────────────────────────────────────
const chartEl = document.getElementById('analyticsChart');
if (chartEl) {
    const modules = @json($modules->map(fn($m) => $m->code));
    const avgs    = @json($grades->groupBy('module_id')->map(fn($g) => round($g->filter(fn($r)=>$r->final_grade!==null)->avg('final_grade') ?? 0, 2))->values());
    new Chart(chartEl, {
        type: 'bar',
        data: {
            labels: modules,
            datasets: [{ label:'Moyenne /20', data: avgs, backgroundColor:'rgba(124,58,237,.7)', borderRadius:5 }]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            scales: { y:{beginAtZero:true,max:20}, x:{grid:{display:false}} },
            plugins: { legend:{display:false} }
        }
    });
}
</script>
@endpush
