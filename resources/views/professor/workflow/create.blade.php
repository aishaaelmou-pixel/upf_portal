@extends('layouts.app')
@section('page-title', 'Nouveau document')
@section('breadcrumb')<a href="{{ route('professor.dashboard') }}">Dashboard</a> <span class="sep">/</span> <a href="{{ route('professor.workflow.index') }}">Workflow</a> <span class="sep">/</span> <span class="current">Nouveau</span>@endsection
@section('sidebar')@include('partials.sidebar-professor')@endsection

@push('styles')
<style>
.create-grid { display:grid; grid-template-columns:minmax(0,1fr) 340px; gap:1.2rem; align-items:start; }
.wf-card { background:var(--upf-surface); border:1px solid var(--upf-border); border-radius:8px; overflow:hidden; }
.wf-head { display:flex; align-items:center; gap:.6rem; padding:.9rem 1rem; border-bottom:1px solid var(--upf-border); font-weight:900; color:var(--upf-text); }
.wf-body { padding:1.2rem; }
.type-selector { display:grid; grid-template-columns:repeat(2,1fr); gap:.6rem; }
.type-opt { display:flex; align-items:center; gap:.65rem; padding:.75rem .9rem; border:2px solid var(--upf-border); border-radius:8px; cursor:pointer; font-size:.85rem; font-weight:800; color:var(--upf-text); transition:all .2s; }
.type-opt:hover, .type-opt.selected { border-color:#1d4ed8; background:rgba(37,99,235,.07); color:#1d4ed8; }
.type-opt i { font-size:1.1rem; }
.circuit-step { display:flex; align-items:flex-start; gap:.75rem; padding:.6rem 0; }
.circuit-step:not(:last-child) { border-bottom:1px solid var(--upf-border); }
.step-num { width:26px; height:26px; border-radius:50%; background:rgba(37,99,235,.12); color:#1d4ed8; display:flex; align-items:center; justify-content:center; font-size:.75rem; font-weight:900; flex-shrink:0; }
.step-label { font-size:.83rem; font-weight:800; color:var(--upf-text); }
.step-role { font-size:.74rem; color:var(--upf-muted); margin-top:.1rem; }
.payload-field { display:none; }
.payload-field.active { display:block; }
@media(max-width:900px){ .create-grid { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
<form method="POST" action="{{ route('professor.workflow.store') }}" id="workflowForm">
@csrf
<div class="create-grid">

    {{-- Formulaire principal --}}
    <div class="wf-card">
        <div class="wf-head"><i class="bi bi-diagram-2-fill text-primary"></i> Nouveau document de workflow</div>
        <div class="wf-body">

            {{-- Sélection du type --}}
            <div class="mb-4">
                <label class="form-label fw-bold mb-2">Type de document <span class="text-danger">*</span></label>
                <div class="type-selector">
                    @foreach(\App\Models\WorkflowDocument::TYPES as $key => $info)
                    <label class="type-opt {{ ($type ?? '') === $key ? 'selected' : '' }}">
                        <input type="radio" name="type" value="{{ $key }}" class="d-none type-radio"
                            {{ ($type ?? '') === $key ? 'checked' : '' }} required>
                        <i class="bi {{ $info['icon'] }} text-{{ $info['color'] }}"></i>
                        <span>{{ $info['label'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Titre --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Titre du document <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" required id="docTitle"
                    placeholder="Ex: Validation des notes — Module Algorithmique S1 2025/2026">
            </div>

            {{-- Description --}}
            <div class="mb-3">
                <label class="form-label fw-bold">Description / Justification</label>
                <textarea name="description" class="form-control" rows="3"
                    placeholder="Détaillez l'objet, le contexte ou toute information utile à la validation..."></textarea>
            </div>

            {{-- Champs dynamiques selon le type --}}

            {{-- Notes --}}
            <div class="payload-field" id="field-grade_validation">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-patch-check-fill text-primary me-2"></i>Informations sur les notes</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Module concerné</label><input type="text" name="payload[module_name]" class="form-control" placeholder="Ex: Algorithmique"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Groupe / Promotion</label><input type="text" name="payload[group]" class="form-control" placeholder="Ex: GI-2A"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Nombre d'étudiants</label><input type="number" name="payload[students_count]" class="form-control" min="1"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Moyenne de promotion</label><input type="number" step="0.01" name="payload[average]" class="form-control" min="0" max="20"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Taux de réussite (%)</label><input type="number" name="payload[success_rate]" class="form-control" min="0" max="100"></div>
                </div>
            </div>

            {{-- PV Examen --}}
            <div class="payload-field" id="field-pv_exam">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-check text-info me-2"></i>Informations sur l'examen</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Module / Matière</label><input type="text" name="payload[module_name]" class="form-control" placeholder="Ex: Base de données"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Date de l'examen</label><input type="date" name="payload[exam_date]" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Salle</label><input type="text" name="payload[room]" class="form-control" placeholder="Ex: Amphi A"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Nombre de candidats</label><input type="number" name="payload[candidates]" class="form-control" min="0"></div>
                    <div class="col-12"><label class="form-label fw-bold">Observations</label><textarea name="payload[observations]" class="form-control" rows="2" placeholder="Incidents, absences..."></textarea></div>
                </div>
            </div>

            {{-- Soutenance --}}
            <div class="payload-field" id="field-soutenance">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-mortarboard-fill text-success me-2"></i>Informations sur la soutenance</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Étudiant(s)</label><input type="text" name="payload[student_name]" class="form-control" placeholder="Nom et prénom"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Titre du PFE/Mémoire</label><input type="text" name="payload[pfe_title]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Date proposée</label><input type="date" name="payload[defense_date]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Heure</label><input type="time" name="payload[defense_time]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Salle</label><input type="text" name="payload[room]" class="form-control"></div>
                    <div class="col-12"><label class="form-label fw-bold">Membres du jury</label><textarea name="payload[jury]" class="form-control" rows="2" placeholder="Un membre par ligne"></textarea></div>
                </div>
            </div>

            {{-- Congé --}}
            <div class="payload-field" id="field-conge">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-calendar-x-fill text-warning me-2"></i>Détails du congé</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Type de congé</label><select name="payload[leave_type]" class="form-select"><option>Congé annuel</option><option>Congé maladie</option><option>Congé maternité / paternité</option><option>Congé exceptionnel</option><option>Congé sans solde</option></select></div>
                    <div class="col-md-3"><label class="form-label fw-bold">Du</label><input type="date" name="payload[start_date]" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label fw-bold">Au</label><input type="date" name="payload[end_date]" class="form-control"></div>
                    <div class="col-12"><label class="form-label fw-bold">Motif / Justification</label><textarea name="payload[reason]" class="form-control" rows="2"></textarea></div>
                </div>
            </div>

            {{-- Ordre de mission --}}
            <div class="payload-field" id="field-ordre_mission">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-secondary me-2"></i>Détails de la mission</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Destination</label><input type="text" name="payload[destination]" class="form-control" placeholder="Ex: Rabat, Paris..."></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Objet de la mission</label><input type="text" name="payload[mission_object]" class="form-control" placeholder="Ex: Conférence internationale"></div>
                    <div class="col-md-3"><label class="form-label fw-bold">Départ</label><input type="date" name="payload[departure_date]" class="form-control"></div>
                    <div class="col-md-3"><label class="form-label fw-bold">Retour</label><input type="date" name="payload[return_date]" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Moyen de transport</label><input type="text" name="payload[transport]" class="form-control" placeholder="Ex: Avion, Train, Voiture de service"></div>
                    <div class="col-12"><label class="form-label fw-bold">Budget estimé (MAD)</label><input type="number" name="payload[budget]" class="form-control" min="0" placeholder="0.00"></div>
                </div>
            </div>

            {{-- Financement --}}
            <div class="payload-field" id="field-financement">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-cash-coin text-danger me-2"></i>Détails du financement</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Organisme financeur</label><input type="text" name="payload[funder]" class="form-control" placeholder="Ex: CNRST, PHC Toubkal..."></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Montant demandé (MAD)</label><input type="number" name="payload[amount]" class="form-control" min="0"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Durée du projet</label><input type="text" name="payload[duration]" class="form-control" placeholder="Ex: 24 mois"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Équipe de recherche</label><input type="text" name="payload[team]" class="form-control" placeholder="Noms des membres"></div>
                    <div class="col-12"><label class="form-label fw-bold">Résumé du projet</label><textarea name="payload[summary]" class="form-control" rows="3"></textarea></div>
                </div>
            </div>

            {{-- Projet de recherche --}}
            <div class="payload-field" id="field-research_project">
                <hr><h6 class="fw-bold mb-3"><i class="bi bi-journal-richtext text-dark me-2"></i>Détails du projet de recherche</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-bold">Titre du projet</label><input type="text" name="payload[project_title]" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Laboratoire / Unité</label><input type="text" name="payload[lab]" class="form-control" placeholder="Ex: LRIT, LARIT..."></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Date de démarrage</label><input type="date" name="payload[start_date]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Date de fin</label><input type="date" name="payload[end_date]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Membres</label><input type="number" name="payload[members]" class="form-control" min="1" value="1"></div>
                    <div class="col-12"><label class="form-label fw-bold">Objectifs du projet</label><textarea name="payload[objectives]" class="form-control" rows="3"></textarea></div>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-upf"><i class="bi bi-send-fill me-1"></i> Soumettre au circuit de validation</button>
                <a href="{{ route('professor.workflow.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </div>
    </div>

    {{-- Panneau latéral : circuit de validation --}}
    <div>
        <div class="wf-card mb-3" id="circuitPanel">
            <div class="wf-head"><i class="bi bi-arrow-right-square-fill text-primary"></i> Circuit de validation</div>
            <div style="padding:1rem;" id="circuitSteps">
                <div class="text-center py-3 text-muted" style="font-size:.85rem;">
                    <i class="bi bi-info-circle d-block mb-2 fs-4"></i>
                    Sélectionnez un type de document pour voir le circuit.
                </div>
            </div>
        </div>

        <div class="wf-card">
            <div class="wf-head"><i class="bi bi-shield-check-fill text-success"></i> Garanties légales</div>
            <div style="padding:1rem;">
                @foreach(['Signature électronique unique par valideur', 'Hash SHA-256 de vérification', 'QR code d\'authenticité sur le PDF', 'Horodatage immuable de chaque action', 'Archivage automatique après approbation', 'Notifications en temps réel à chaque étape'] as $item)
                <div style="display:flex;align-items:center;gap:.6rem;padding:.4rem 0;border-bottom:1px solid var(--upf-border);font-size:.82rem;font-weight:700;color:var(--upf-text);">
                    <i class="bi bi-check-circle-fill text-success" style="font-size:.85rem;flex-shrink:0;"></i>{{ $item }}
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
</form>
@endsection

@push('scripts')
<script>
const circuits = @json(\App\Models\WorkflowDocument::CIRCUITS);
const types    = @json(\App\Models\WorkflowDocument::TYPES);
const roleLabels = { professor: 'Professeur', admin: 'Administration', direction: 'Direction' };

function updateCircuit(type) {
    const panel = document.getElementById('circuitSteps');
    const steps = circuits[type] || [];
    if (!steps.length) {
        panel.innerHTML = '<div class="text-center py-3 text-muted" style="font-size:.85rem;"><i class="bi bi-info-circle d-block mb-2 fs-4"></i>Circuit non défini.</div>';
        return;
    }
    panel.innerHTML = steps.map((s, i) => `
        <div style="display:flex;align-items:flex-start;gap:.75rem;padding:.65rem 0;border-bottom:${i < steps.length-1 ? '1px solid var(--upf-border)' : '0'};">
            <div style="width:26px;height:26px;border-radius:50%;background:rgba(37,99,235,.12);color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:900;flex-shrink:0;">${s.order}</div>
            <div>
                <div style="font-size:.83rem;font-weight:800;color:var(--upf-text);">${s.label}</div>
                <div style="font-size:.74rem;color:var(--upf-muted);">${roleLabels[s.role] || s.role}</div>
            </div>
        </div>
    `).join('');
}

function updateTitle(type) {
    const info = types[type];
    if (!info) return;
    const titleInput = document.getElementById('docTitle');
    if (!titleInput.value) {
        titleInput.placeholder = 'Ex: ' + info.label + ' — ' + new Date().getFullYear();
    }
}

function showPayloadField(type) {
    document.querySelectorAll('.payload-field').forEach(el => el.classList.remove('active'));
    const field = document.getElementById('field-' + type);
    if (field) field.classList.add('active');
}

document.querySelectorAll('.type-opt').forEach(opt => {
    opt.addEventListener('click', () => {
        document.querySelectorAll('.type-opt').forEach(o => o.classList.remove('selected'));
        opt.classList.add('selected');
        const radio = opt.querySelector('.type-radio');
        if (radio) {
            radio.checked = true;
            const type = radio.value;
            updateCircuit(type);
            updateTitle(type);
            showPayloadField(type);
        }
    });
});

// Init if type pre-selected
const checked = document.querySelector('.type-radio:checked');
if (checked) {
    updateCircuit(checked.value);
    updateTitle(checked.value);
    showPayloadField(checked.value);
}
</script>
@endpush
