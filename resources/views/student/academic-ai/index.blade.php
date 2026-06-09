@extends('layouts.app')
@section('page-title', 'IA Académique')
@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a><i class="bi bi-chevron-right"></i><span class="current">IA Académique</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection

@push('styles')
<style>
    .academic-ai-hero {
        background: linear-gradient(135deg, #203a70 0%, #2b4c8c 58%, #256d85 100%);
        color: #fff;
        border-radius: 8px;
        padding: 1.6rem 1.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        flex-wrap: wrap;
        box-shadow: 0 18px 44px rgba(32,58,112,0.22);
        position: relative;
        overflow: hidden;
    }

    .academic-ai-hero::after {
        content: "";
        position: absolute;
        right: -3rem;
        top: -4rem;
        width: 14rem;
        height: 14rem;
        border-radius: 50%;
        background: rgba(255,255,255,0.09);
    }

    .academic-ai-hero > * { position: relative; z-index: 1; }
    .academic-ai-hero h2 { font-size: 1.65rem; font-weight: 850; margin: 0 0 .35rem; letter-spacing: 0; }
    .academic-ai-hero p { margin: 0; color: rgba(255,255,255,.82); max-width: 760px; }

    .academic-ai-profile {
        min-width: 220px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 8px;
        padding: 1rem;
    }

    .academic-ai-profile strong { display:block; font-size: .95rem; }
    .academic-ai-profile span { display:block; color: rgba(255,255,255,.74); font-size: .78rem; margin-top: .25rem; }

    .ai-tool-card,
    .ai-workspace,
    .ai-context-panel {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        box-shadow: var(--shadow-xs);
    }

    .ai-tool-card {
        padding: 1rem;
        height: 100%;
        cursor: pointer;
        transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
    }

    .ai-tool-card:hover,
    .ai-tool-card.active {
        transform: translateY(-2px);
        border-color: rgba(43,76,140,.35);
        box-shadow: var(--shadow-sm);
    }

    .ai-tool-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(43,76,140,.1);
        color: var(--upf-primary);
        font-size: 1.2rem;
        margin-bottom: .75rem;
    }

    .ai-tool-card[data-mode="summary"] .ai-tool-icon { background: rgba(15,118,110,.12); color: #0f766e; }
    .ai-tool-card[data-mode="revision"] .ai-tool-icon { background: rgba(183,121,31,.14); color: #b7791f; }
    .ai-tool-card[data-mode="orientation"] .ai-tool-icon { background: rgba(37,109,133,.13); color: #256d85; }

    .ai-tool-card h6 { color: var(--upf-text); font-weight: 850; margin-bottom: .35rem; }
    .ai-tool-card p { color: var(--upf-muted); font-size: .78rem; margin: 0; line-height: 1.5; }

    .ai-workspace-head,
    .ai-context-head {
        padding: 1rem 1.15rem;
        border-bottom: 1px solid var(--upf-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .ai-workspace-title {
        display: flex;
        align-items: center;
        gap: .6rem;
        color: var(--upf-text);
        font-weight: 850;
    }

    .ai-workspace-title i { color: var(--upf-primary); }
    .ai-workspace-body { padding: 1.15rem; }

    .ai-input-panel {
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        overflow: hidden;
        background: var(--upf-bg);
    }

    .ai-input-panel textarea {
        width: 100%;
        min-height: 132px;
        border: 0;
        outline: 0;
        resize: vertical;
        padding: 1rem;
        background: transparent;
        color: var(--upf-text);
    }

    .ai-input-actions {
        padding: .75rem;
        border-top: 1px solid var(--upf-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        flex-wrap: wrap;
        background: var(--upf-surface);
    }

    .ai-generate-btn {
        border: 0;
        border-radius: 8px;
        background: var(--upf-primary);
        color: #fff;
        padding: .58rem .95rem;
        font-weight: 850;
        display: inline-flex;
        align-items: center;
        gap: .45rem;
    }

    .ai-result-box {
        margin-top: 1rem;
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        background: var(--upf-surface);
        min-height: 220px;
        padding: 1rem;
        color: var(--upf-text);
        white-space: normal;
        line-height: 1.7;
    }

    .ai-answer {
        display: grid;
        gap: .9rem;
    }

    .ai-answer-intro {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
        padding: 1rem;
        border-radius: 8px;
        background: linear-gradient(135deg, rgba(43,76,140,.1), rgba(15,118,110,.08));
        border: 1px solid rgba(43,76,140,.16);
    }

    .ai-answer-avatar {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        background: var(--upf-primary);
        color: #fff;
    }

    .ai-answer-title {
        color: var(--upf-text);
        font-weight: 900;
        margin-bottom: .25rem;
    }

    .ai-answer-text {
        color: var(--upf-muted);
        font-size: .9rem;
        margin: 0;
    }

    .ai-answer-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .85rem;
    }

    .ai-answer-card {
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        background: var(--upf-surface);
        padding: .95rem;
        box-shadow: var(--shadow-xs);
    }

    .ai-answer-card h5 {
        font-size: .92rem;
        margin: 0 0 .55rem;
        color: var(--upf-text);
        font-weight: 900;
        display: flex;
        align-items: center;
        gap: .45rem;
    }

    .ai-answer-card h5 i { color: var(--upf-primary); }
    .ai-answer-card p { color: var(--upf-muted); margin: 0; font-size: .86rem; }

    .ai-answer-list {
        list-style: none;
        padding: 0;
        margin: .2rem 0 0;
        display: grid;
        gap: .45rem;
    }

    .ai-answer-list li {
        padding: .55rem .65rem;
        border-radius: 8px;
        background: var(--upf-bg);
        border: 1px solid var(--upf-border);
        color: var(--upf-text);
        font-size: .84rem;
    }

    .ai-answer-badges {
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
    }

    .ai-answer-badge {
        border-radius: 999px;
        padding: .35rem .58rem;
        font-size: .76rem;
        font-weight: 850;
        background: rgba(15,118,110,.11);
        color: #0f766e;
        border: 1px solid rgba(15,118,110,.18);
    }

    .ai-answer-chat {
        max-width: 94%;
        border-radius: 8px;
        background: var(--upf-bg);
        border: 1px solid var(--upf-border);
        padding: .85rem 1rem;
        color: var(--upf-text);
        font-size: .9rem;
    }

    .ai-result-box.loading {
        color: var(--upf-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .ai-context-panel { overflow: hidden; }
    .ai-context-body { padding: 1rem; }

    .ai-context-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .35rem .6rem;
        border-radius: 999px;
        background: var(--upf-bg);
        border: 1px solid var(--upf-border);
        color: var(--upf-muted);
        font-size: .72rem;
        font-weight: 800;
        margin: 0 .35rem .45rem 0;
    }

    .ai-module-item {
        display: flex;
        justify-content: space-between;
        gap: .75rem;
        padding: .75rem 0;
        border-bottom: 1px solid var(--upf-border);
    }

    .ai-module-item:last-child { border-bottom: 0; }
    .ai-module-item strong { color: var(--upf-text); }
    .ai-module-item small { color: var(--upf-muted); }

    [data-theme="dark"] .academic-ai-hero {
        background: linear-gradient(135deg, #0b1220 0%, #172554 56%, #134e4a 100%);
        box-shadow: 0 18px 44px rgba(0,0,0,.34);
    }

    [data-theme="dark"] .ai-tool-card,
    [data-theme="dark"] .ai-workspace,
    [data-theme="dark"] .ai-context-panel,
    [data-theme="dark"] .ai-result-box,
    [data-theme="dark"] .ai-input-actions {
        background: var(--upf-surface);
        border-color: var(--upf-border);
    }

    [data-theme="dark"] .ai-input-panel,
    [data-theme="dark"] .ai-context-pill {
        background: #111827;
        border-color: var(--upf-border);
    }

    [data-theme="dark"] .ai-answer-intro {
        background: linear-gradient(135deg, rgba(67,101,158,.18), rgba(15,118,110,.14));
        border-color: rgba(148,163,184,.18);
    }

    [data-theme="dark"] .ai-answer-card,
    [data-theme="dark"] .ai-answer-list li,
    [data-theme="dark"] .ai-answer-chat {
        background: #111827;
        border-color: var(--upf-border);
    }

    [data-theme="dark"] .ai-answer-badge {
        background: rgba(45,212,191,.12);
        color: #5eead4;
        border-color: rgba(45,212,191,.18);
    }

    @media (max-width: 768px) {
        .ai-answer-grid { grid-template-columns: 1fr; }
        .ai-answer-chat { max-width: 100%; }
    }
</style>
@endpush

@section('content')
@php
    $avgDisplay = $stats['average'] ? number_format($stats['average'], 2) . '/20' : 'Non disponible';
@endphp

<div class="academic-ai-hero mb-4">
    <div>
        <h2>IA Académique</h2>
        <p>Assistant intelligent pour votre filière, votre niveau, vos modules, vos notes, vos absences et votre orientation.</p>
    </div>
    <div class="academic-ai-profile">
        <strong>{{ $student->group->filiere->name ?? 'Filière' }}</strong>
        <span>{{ $student->group->level ?? 'Niveau' }} · Groupe {{ $student->group->name ?? '-' }} · Moyenne {{ $avgDisplay }}</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card active" data-mode="assistant">
            <div class="ai-tool-icon"><i class="bi bi-robot"></i></div>
            <h6>Assistant IA étudiant</h6>
            <p>Réponses personnalisées sur la plateforme, les modules, notes, absences et organisation.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="summary">
            <div class="ai-tool-icon"><i class="bi bi-journal-text"></i></div>
            <h6>Résumé des cours</h6>
            <p>Synthèse claire des supports, annonces, vidéos et quiz disponibles par module.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="summary_global">
            <div class="ai-tool-icon"><i class="bi bi-file-text"></i></div>
            <h6>Résumé global</h6>
            <p>Résumé complet du document ou du module en quelques paragraphes.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="summary_chapter">
            <div class="ai-tool-icon"><i class="bi bi-list-nested"></i></div>
            <h6>Résumé par chapitre</h6>
            <p>Découpage chapitre par chapitre pour comprendre la structure du cours.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="summary_section">
            <div class="ai-tool-icon"><i class="bi bi-text-left"></i></div>
            <h6>Résumé par section</h6>
            <p>Résumé ciblé des sous-parties pour réviser précisément.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="summary_ultra">
            <div class="ai-tool-icon"><i class="bi bi-lightning-charge"></i></div>
            <h6>Résumé ultra-court</h6>
            <p>Version express pour réviser rapidement avant un examen.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="revision">
            <div class="ai-tool-icon"><i class="bi bi-card-checklist"></i></div>
            <h6>Fiches de révision</h6>
            <p>Plan de révision, notions clés, questions probables et checklist d’examen.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="orientation">
            <div class="ai-tool-icon"><i class="bi bi-compass"></i></div>
            <h6>Aide à l'orientation</h6>
            <p>Conseils adaptés à votre filière, niveau, résultats et modules à renforcer.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="document_analysis">
            <div class="ai-tool-icon"><i class="bi bi-file-earmark-text"></i></div>
            <h6>Analyse des documents</h6>
            <p>Titre, chapitres, sous-parties, concepts, définitions, formules et exemples.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="flashcards">
            <div class="ai-tool-icon"><i class="bi bi-layers"></i></div>
            <h6>Flashcards</h6>
            <p>Cartes mémoire question/réponse à partir des supports disponibles.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="quiz">
            <div class="ai-tool-icon"><i class="bi bi-ui-checks-grid"></i></div>
            <h6>Quiz automatique</h6>
            <p>QCM, vrai/faux, questions ouvertes et exercices de compréhension.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="simplify">
            <div class="ai-tool-icon"><i class="bi bi-lightbulb"></i></div>
            <h6>Explication simplifiée</h6>
            <p>Reformulation débutant, intermédiaire ou avancée avec exemple concret.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="qa">
            <div class="ai-tool-icon"><i class="bi bi-chat-square-text"></i></div>
            <h6>Questions-réponses</h6>
            <p>Réponses basées sur les documents académiques et ressources du module.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="exam_prep">
            <div class="ai-tool-icon"><i class="bi bi-mortarboard"></i></div>
            <h6>Préparation examens</h6>
            <p>Chapitres importants, questions potentielles, exercices et points faibles.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="gaps">
            <div class="ai-tool-icon"><i class="bi bi-activity"></i></div>
            <h6>Détection des lacunes</h6>
            <p>Analyse des notes, absences et évaluations pour identifier les priorités.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="planning">
            <div class="ai-tool-icon"><i class="bi bi-calendar2-week"></i></div>
            <h6>Planning intelligent</h6>
            <p>Programme de révision priorisé selon votre niveau et vos matières.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="advice">
            <div class="ai-tool-icon"><i class="bi bi-bullseye"></i></div>
            <h6>Conseils personnalisés</h6>
            <p>Recommandations, priorités et objectifs hebdomadaires adaptés.</p>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="ai-tool-card" data-mode="revision_document">
            <div class="ai-tool-icon"><i class="bi bi-file-earmark-richtext"></i></div>
            <h6>Documents de révision</h6>
            <p>Fiches de synthèse, carte mentale textuelle et préparation examen.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="ai-workspace">
            <div class="ai-workspace-head">
                <div class="ai-workspace-title"><i class="bi bi-stars"></i> Générateur académique</div>
                <div class="d-flex flex-wrap gap-2">
                    <select class="form-select form-select-sm" id="aiModuleSelect" style="max-width: 240px;">
                        <option value="">Tous les modules</option>
                        @foreach($modules as $module)
                            <option value="{{ $module->id }}">{{ $module->name }} · S{{ $module->semester }}</option>
                        @endforeach
                    </select>
                    <select class="form-select form-select-sm" id="aiMaterialSelect" style="max-width: 260px;">
                        <option value="">Tous les supports</option>
                        @foreach($modules as $module)
                            @foreach($module->materials as $material)
                                <option value="{{ $material->id }}" data-module="{{ $module->id }}">{{ $material->title }} · {{ $module->code }}</option>
                            @endforeach
                        @endforeach
                    </select>
                    <select class="form-select form-select-sm" id="aiDifficultySelect" style="max-width: 160px;">
                        <option value="debutant">Débutant</option>
                        <option value="intermediaire" selected>Intermédiaire</option>
                        <option value="avance">Avancé</option>
                    </select>
                </div>
            </div>
            <div class="ai-workspace-body">
                <div class="ai-input-panel">
                    <textarea id="aiQuestionInput" placeholder="Exemple : résume ce module, prépare une fiche de révision, conseille-moi pour mon orientation, explique mes points faibles..."></textarea>
                    <div class="ai-input-actions">
                        <span class="small text-muted" id="aiModeLabel">Mode actif : Assistant IA étudiant</span>
                        <button class="ai-generate-btn" id="aiGenerateBtn">
                            <i class="bi bi-magic"></i> Générer
                        </button>
                    </div>
                </div>
                <div class="ai-result-box" id="aiResultBox">Choisissez un outil, sélectionnez un module si nécessaire, puis posez votre question.</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="ai-context-panel h-100">
            <div class="ai-context-head">
                <div class="ai-workspace-title"><i class="bi bi-person-lines-fill"></i> Contexte utilisé</div>
            </div>
            <div class="ai-context-body">
                <span class="ai-context-pill"><i class="bi bi-mortarboard"></i> {{ $student->group->filiere->name ?? 'Filière' }}</span>
                <span class="ai-context-pill"><i class="bi bi-people"></i> {{ $student->group->name ?? 'Groupe' }}</span>
                <span class="ai-context-pill"><i class="bi bi-bar-chart"></i> {{ $avgDisplay }}</span>
                <span class="ai-context-pill"><i class="bi bi-check2-circle"></i> {{ $stats['validated'] }} validés</span>
                <span class="ai-context-pill"><i class="bi bi-calendar-x"></i> {{ $stats['absences'] }} absences</span>

                <div class="mt-3">
                    @foreach($modules->take(8) as $module)
                        <div class="ai-module-item">
                            <div>
                                <strong>{{ $module->name }}</strong><br>
                                <small>{{ $module->code }} · Semestre {{ $module->semester }}</small>
                            </div>
                            <small>{{ $module->materials->count() }} doc.</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modeLabels = {
        assistant: 'Assistant IA étudiant',
        document_analysis: 'Analyse des documents',
        summary: 'Résumé des cours',
        summary_global: 'Résumé global',
        summary_chapter: 'Résumé par chapitre',
        summary_section: 'Résumé par section',
        summary_ultra: 'Résumé ultra-court',
        revision: 'Génération de fiches de révision',
        flashcards: 'Création de flashcards',
        quiz: 'Génération de quiz',
        simplify: 'Explication simplifiée',
        qa: 'Questions-réponses sur les cours',
        exam_prep: 'Préparation aux examens',
        gaps: 'Détection des lacunes',
        advice: 'Conseils personnalisés',
        planning: 'Planification intelligente',
        revision_document: 'Documents de révision',
        orientation: "Aide à l'orientation"
    };

    const modePlaceholders = {
        assistant: 'Posez une question liée à votre filière, niveau, module, note, absence ou plateforme...',
        document_analysis: 'Exemple : analyse ce support et extrais les chapitres, définitions, formules et exemples...',
        summary: 'Exemple : fais-moi un résumé structuré du cours avec les points importants...',
        revision: 'Exemple : prépare une fiche de révision complète pour le prochain contrôle...',
        flashcards: 'Exemple : crée 15 flashcards sur les notions importantes du document...',
        quiz: 'Exemple : génère un quiz de difficulté adaptée avec corrections...',
        simplify: 'Exemple : explique ce concept comme si je débutais, avec un exemple concret...',
        qa: 'Exemple : quelle est la différence entre ces deux notions du cours ?',
        exam_prep: 'Exemple : prépare-moi pour l’examen de ce module avec questions probables...',
        gaps: 'Exemple : détecte mes lacunes et donne les priorités de travail...',
        advice: 'Exemple : donne-moi des conseils de révision pour cette semaine...',
        planning: 'Exemple : crée un planning de révision sur 7 jours...',
        revision_document: 'Exemple : génère un document complet de préparation à l’examen...',
        orientation: 'Exemple : conseille-moi selon ma filière, mes notes et mes modules à risque...'
    };

    let activeMode = 'assistant';
    const cards = document.querySelectorAll('.ai-tool-card');
    const label = document.getElementById('aiModeLabel');
    const resultBox = document.getElementById('aiResultBox');
    const generateBtn = document.getElementById('aiGenerateBtn');
    const questionInput = document.getElementById('aiQuestionInput');
    const moduleSelect = document.getElementById('aiModuleSelect');
    const materialSelect = document.getElementById('aiMaterialSelect');
    const difficultySelect = document.getElementById('aiDifficultySelect');

    cards.forEach(card => {
        card.addEventListener('click', () => {
            activeMode = card.dataset.mode;
            cards.forEach(item => item.classList.toggle('active', item === card));
            label.textContent = `Mode actif : ${modeLabels[activeMode]}`;
            questionInput.placeholder = modePlaceholders[activeMode] || modePlaceholders.assistant;
        });
    });

    moduleSelect?.addEventListener('change', () => {
        const moduleId = moduleSelect.value;
        [...materialSelect.options].forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }
            option.hidden = moduleId && option.dataset.module !== moduleId;
        });

        if (materialSelect.selectedOptions[0]?.hidden) {
            materialSelect.value = '';
        }
    });

    function escapeHtml(value) {
        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function cleanAiLine(line) {
        return line
            .replace(/\*\*/g, '')
            .replace(/^\s*[-*+]\s+/, '')
            .replace(/^\s*\d+[.)]\s+/, '')
            .trim();
    }

    function iconForTitle(title) {
        const value = title.toLowerCase();
        if (value.includes('section') || value.includes('chapitre')) return 'bi-diagram-3';
        if (value.includes('concept') || value.includes('notion')) return 'bi-gem';
        if (value.includes('question') || value.includes('quiz')) return 'bi-question-circle';
        if (value.includes('plan') || value.includes('action') || value.includes('méthode')) return 'bi-list-check';
        if (value.includes('carte')) return 'bi-share';
        if (value.includes('résumé')) return 'bi-journal-text';
        return 'bi-stars';
    }

    function parseAcademicAnswer(text) {
        const lines = String(text || '').split(/\r?\n/).map(line => line.trim()).filter(Boolean);
        const sections = [];
        let current = { title: 'Réponse', items: [] };

        const pushCurrent = () => {
            if (current.items.length) {
                sections.push(current);
            }
        };

        lines.forEach(line => {
            const heading = line.match(/^\*\*(.+?)\*\*:?$/);
            const simpleHeading = line.match(/^(Introduction|Sections?.*|Concepts?.*|Questions?.*|Plan.*|Mini carte.*|Résumé.*|Méthode.*)$/i);

            if (heading || simpleHeading) {
                pushCurrent();
                current = { title: cleanAiLine((heading?.[1] || simpleHeading?.[1] || line).replace(/:$/, '')), items: [] };
                return;
            }

            current.items.push(cleanAiLine(line));
        });

        pushCurrent();
        return sections.length ? sections : [{ title: 'Réponse', items: [String(text || '')] }];
    }

    function renderAcademicAnswer(text) {
        const sections = parseAcademicAnswer(text);
        const first = sections[0];
        const rest = sections.slice(1);
        const introText = first?.items?.join(' ') || 'Voici une réponse structurée pour vous aider.';

        const cards = rest.map(section => {
            const title = escapeHtml(section.title);
            const icon = iconForTitle(section.title);
            const isConcepts = section.title.toLowerCase().includes('concept') || section.title.toLowerCase().includes('notion');

            if (isConcepts) {
                const badges = section.items.flatMap(item => item.split(/,\s*/)).filter(Boolean).map(item =>
                    `<span class="ai-answer-badge">${escapeHtml(item)}</span>`
                ).join('');

                return `<div class="ai-answer-card"><h5><i class="bi ${icon}"></i>${title}</h5><div class="ai-answer-badges">${badges}</div></div>`;
            }

            const items = section.items.map(item => `<li>${escapeHtml(item)}</li>`).join('');
            return `<div class="ai-answer-card"><h5><i class="bi ${icon}"></i>${title}</h5><ul class="ai-answer-list">${items}</ul></div>`;
        }).join('');

        return `
            <div class="ai-answer">
                <div class="ai-answer-intro">
                    <div class="ai-answer-avatar"><i class="bi bi-robot"></i></div>
                    <div>
                        <div class="ai-answer-title">${escapeHtml(first?.title || 'Réponse IA')}</div>
                        <p class="ai-answer-text">${escapeHtml(introText)}</p>
                    </div>
                </div>
                ${cards ? `<div class="ai-answer-grid">${cards}</div>` : `<div class="ai-answer-chat">${escapeHtml(text)}</div>`}
            </div>
        `;
    }

    async function generateAcademicAi() {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        resultBox.classList.add('loading');
        resultBox.textContent = 'IA Académique analyse votre filière, niveau, modules et données étudiant...';
        generateBtn.disabled = true;

        try {
            const response = await fetch(@json(route('student.academic-ai.generate')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    mode: activeMode,
                    module_id: moduleSelect.value || null,
                    material_id: materialSelect.value || null,
                    difficulty: difficultySelect.value || 'intermediaire',
                    question: questionInput.value
                })
            });

            const data = await response.json();
            resultBox.classList.remove('loading');
            resultBox.innerHTML = renderAcademicAnswer(data.answer || 'Réponse indisponible. Réessayez dans quelques instants.');
        } catch (error) {
            resultBox.classList.remove('loading');
            resultBox.innerHTML = renderAcademicAnswer('IA Académique est indisponible pour le moment. Réessayez ou vérifiez la connexion serveur.');
        } finally {
            generateBtn.disabled = false;
        }
    }

    generateBtn?.addEventListener('click', generateAcademicAi);
});
</script>
@endpush
