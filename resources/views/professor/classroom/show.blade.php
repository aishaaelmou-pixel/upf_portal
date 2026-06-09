@extends('layouts.app')
@section('page-title', $module->name)
@section('sidebar')@include('partials.sidebar-professor')@endsection
@section('content')

<div class="mb-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('professor.classroom.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Retour aux modules</a>
    <span class="badge bg-primary fs-6">{{ $module->code }} — Espace Enseignant</span>
</div>

<!-- Tabs for Classroom sections -->
<ul class="nav nav-pills mb-4 gap-2" id="classroomTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="announcements-tab" data-bs-toggle="tab" data-bs-target="#announcements" type="button" role="tab"><i class="bi bi-megaphone-fill me-1"></i> Annonces & Forum</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="materials-tab" data-bs-toggle="tab" data-bs-target="#materials" type="button" role="tab"><i class="bi bi-folder-fill me-1"></i> Supports</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="videos-tab" data-bs-toggle="tab" data-bs-target="#videos" type="button" role="tab"><i class="bi bi-play-btn-fill me-1"></i> Vidéos de Cours</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="live-tab" data-bs-toggle="tab" data-bs-target="#live" type="button" role="tab"><i class="bi bi-broadcast me-1"></i> Live Streaming</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="quizzes-tab" data-bs-toggle="tab" data-bs-target="#quizzes" type="button" role="tab"><i class="bi bi-journal-check me-1"></i> Quiz Interactifs</button>
    </li>
</ul>

<div class="tab-content" id="classroomTabsContent">

    <!-- 1. ANNOUNCEMENTS & FORUM -->
    <div class="tab-pane fade show active" id="announcements" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card card-premium mb-4">
                    <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Publier une annonce</div>
                    <div class="card-body">
                        <form action="{{ route('professor.classroom.announcement', $module) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Titre</label>
                                <input type="text" name="title" class="form-control" required placeholder="Saisissez le titre de l'annonce...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contenu</label>
                                <textarea name="content" class="form-control" rows="4" required placeholder="Rédigez votre annonce ici..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-upf btn-sm w-100">Publier l'annonce</button>
                        </form>
                    </div>
                </div>

                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-megaphone-fill me-1"></i> Annonces publiées</div>
                    <div class="card-body">
                        @forelse($module->announcements as $a)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-bold mb-0 text-primary">{{ $a->title }}</h6>
                                <small class="text-muted">{{ $a->created_at->format('d/m/Y') }}</small>
                            </div>
                            <p class="mb-2 text-secondary">{{ $a->content }}</p>

                            <!-- Reactions Container -->
                            <div class="d-flex align-items-center gap-2">
                                @foreach(['👍', '❤️', '👏', '😮', '💡'] as $emoji)
                                    @php
                                        $count = $a->reactions->where('emoji', $emoji)->count();
                                        $hasReacted = $a->reactions->where('emoji', $emoji)->where('user_id', auth()->id())->isNotEmpty();
                                    @endphp
                                    <form action="{{ route('professor.classroom.reaction', ['type' => 'announcement', 'id' => $a->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="emoji" value="{{ $emoji }}">
                                        <button type="submit" class="btn btn-sm py-0 px-2 rounded-pill {{ $hasReacted ? 'btn-primary' : 'btn-outline-light text-dark border' }}">
                                            {{ $emoji }} <span class="small fw-bold">{{ $count }}</span>
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Aucune annonce pour le moment.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-premium h-100">
                    <div class="card-header"><i class="bi bi-chat-dots-fill me-1"></i> Forum & Discussions</div>
                    <div class="card-body d-flex flex-column" style="max-height: 600px;">
                        <div class="flex-grow-1 overflow-y-auto mb-3 pe-2">
                            @forelse($module->comments->whereNull('parent_id') as $comment)
                            <div class="mb-3 p-3 bg-light rounded shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark">{{ $comment->user->name }}</strong>
                                    <span class="badge bg-secondary badge-sm">{{ $comment->user->role }}</span>
                                </div>
                                <p class="mb-2 small text-secondary">{{ $comment->content }}</p>

                                <!-- Reactions for Comment -->
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    @foreach(['👍', '❤️', '👏', '💡'] as $emoji)
                                        @php
                                            $count = $comment->reactions->where('emoji', $emoji)->count();
                                            $hasReacted = $comment->reactions->where('emoji', $emoji)->where('user_id', auth()->id())->isNotEmpty();
                                        @endphp
                                        <form action="{{ route('professor.classroom.reaction', ['type' => 'comment', 'id' => $comment->id]) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="emoji" value="{{ $emoji }}">
                                            <button type="submit" class="btn btn-sm py-0 px-1 rounded {{ $hasReacted ? 'btn-info text-white' : 'btn-light border text-dark' }}" style="font-size: 0.75rem;">
                                                {{ $emoji }} {{ $count }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-chat-square-text fs-2 mb-2 d-block"></i>
                                Aucun message sur le forum.
                            </div>
                            @endforelse
                        </div>
                        <form action="{{ route('professor.classroom.comment', $module) }}" method="POST" class="mt-auto">
                            @csrf
                            <textarea name="content" class="form-control form-control-sm mb-2" rows="3" required placeholder="Écrire une réponse ou un nouveau message..."></textarea>
                            <button type="submit" class="btn btn-upf btn-sm w-100"><i class="bi bi-send me-1"></i> Envoyer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MATERIALS -->
    <div class="tab-pane fade" id="materials" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-file-earmark-arrow-up me-1"></i> Déposer un support</div>
                    <div class="card-body">
                        <form action="{{ route('professor.classroom.material', $module) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Titre du support</label>
                                <input type="text" name="title" class="form-control" required placeholder="Ex: TD1 - Algorithmique">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select" required>
                                    <option value="cours">Cours Magistral (CM)</option>
                                    <option value="td">Travaux Dirigés (TD)</option>
                                    <option value="tp">Travaux Pratiques (TP)</option>
                                    <option value="document">Autre Document</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fichier</label>
                                <input type="file" name="file" class="form-control" required>
                                <div class="form-text">Formats acceptés : PDF, PPT, Word, ZIP. Max 10Mo.</div>
                            </div>
                            <button type="submit" class="btn btn-upf btn-sm w-100">Déposer le support</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-files me-1"></i> Supports de cours disponibles</div>
                    <ul class="list-group list-group-flush">
                        @forelse($module->materials as $m)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <span class="badge bg-secondary me-2">{{ strtoupper($m->type) }}</span>
                                <strong class="text-dark">{{ $m->title }}</strong>
                            </div>
                            <a href="{{ route('material.download', $m) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i> Télécharger</a>
                        </li>
                        @empty
                        <li class="list-group-item text-center py-5 text-muted">
                            Aucun document disponible.
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. VIDEOS -->
    <div class="tab-pane fade" id="videos" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-upload me-1"></i> Publier une vidéo de cours</div>
                    <div class="card-body">
                        <form action="{{ route('professor.classroom.video', $module) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Titre de la vidéo</label>
                                <input type="text" name="title" class="form-control" required placeholder="Ex: Chapitre 1 - Introduction générale">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description (facultatif)</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Description de la vidéo..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Fichier Vidéo (MP4, AVI, MOV)</label>
                                <input type="file" name="video" class="form-control" required accept="video/*">
                                <div class="form-text">Taille maximale : 50 Mo.</div>
                            </div>
                            <button type="submit" class="btn btn-upf btn-sm w-100">Envoyer et publier</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-play-circle me-1"></i> Vidéothèque du cours</div>
                    <div class="card-body">
                        <div class="row g-3">
                            @forelse($module->videoLessons as $video)
                            <div class="col-12 border rounded p-3 bg-light">
                                <h6 class="fw-bold mb-1 text-primary">{{ $video->title }}</h6>
                                <p class="text-secondary small mb-2">{{ $video->description }}</p>
                                <div class="ratio ratio-16x9 mb-2">
                                    @if(filter_var($video->video_path, FILTER_VALIDATE_URL) || str_contains($video->video_path, 'youtube.com') || str_contains($video->video_path, 'youtu.be') || str_contains($video->video_path, 'embed'))
                                        <iframe src="{{ $video->video_path }}" title="{{ $video->title }}" allowfullscreen class="rounded border border-0"></iframe>
                                    @else
                                        <video controls>
                                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                                            Votre navigateur ne prend pas en charge la balise vidéo.
                                        </video>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5 text-muted w-100">
                                <i class="bi bi-camera-video fs-2 mb-2 d-block"></i>
                                Aucune vidéo publiée pour le moment.
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. LIVE STREAMING -->
    <div class="tab-pane fade" id="live" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-broadcast-pin me-1"></i> Lancer / Planifier un Live</div>
                    <div class="card-body">
                        <form action="{{ route('professor.classroom.live', $module) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Titre de la session Live</label>
                                <input type="text" name="title" class="form-control" required placeholder="Ex: Session Q&R et révision générale">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description (facultatif)</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Sujets abordés, prérequis..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">URL d'intégration Live (YouTube/Vimeo)</label>
                                <input type="url" name="stream_url" class="form-control" required placeholder="https://www.youtube.com/embed/...">
                                <div class="form-text text-danger">⚠️ Utilisez l'URL "embed" de YouTube pour un affichage direct optimal.</div>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="is_live" value="1" id="isLiveCheck" checked>
                                <label class="form-check-label" for="isLiveCheck">Activer le Live immédiatement</label>
                            </div>
                            <button type="submit" class="btn btn-upf btn-sm w-100"><i class="bi bi-broadcast me-1"></i> Créer la session Live</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-play-btn me-1"></i> Sessions de Streaming</div>
                    <div class="card-body">
                        @forelse($module->liveStreams as $stream)
                        <div class="border rounded p-3 mb-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0 text-primary">{{ $stream->title }}</h6>
                                @if($stream->is_live)
                                    <span class="badge bg-danger animate-pulse"><i class="bi bi-record-fill me-1"></i> EN DIRECT</span>
                                @else
                                    <span class="badge bg-secondary">Terminé</span>
                                @endif
                            </div>
                            <p class="text-secondary small mb-2">{{ $stream->description }}</p>
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $stream->stream_url }}" title="Live Stream" allowfullscreen class="rounded border"></iframe>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-broadcast fs-2 mb-2 d-block"></i>
                            Aucun flux de streaming en cours ou planifié.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. QUIZZES -->
    <div class="tab-pane fade" id="quizzes" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-plus-square me-1"></i> Créer un nouveau Quiz</div>
                    <div class="card-body">
                        <form action="{{ route('professor.classroom.quiz', $module) }}" method="POST" id="quizForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Titre du Quiz</label>
                                <input type="text" name="title" class="form-control" required placeholder="Ex: Quiz de mi-parcours - Algorithmique">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Durée (minutes)</label>
                                <input type="number" name="duration_minutes" class="form-control" required min="1" max="120" value="15">
                            </div>

                            <h6 class="fw-bold border-bottom pb-2 mb-3 mt-4 text-secondary">Questions & Réponses</h6>
                            
                            <div id="questionsContainer">
                                <!-- Dynamic Question Card -->
                                <div class="card bg-light p-3 mb-3 border question-card" data-q-idx="0">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-dark">Question 1</span>
                                    </div>
                                    <div class="mb-2">
                                        <input type="text" name="questions[0][text]" class="form-control form-control-sm" required placeholder="Intitulé de la question...">
                                    </div>
                                    <div class="answers-container">
                                        <div class="input-group input-group-sm mb-1">
                                            <span class="input-group-text"><input type="radio" name="questions[0][correct_index]" value="0" checked></span>
                                            <input type="text" name="questions[0][answers][0][text]" class="form-control" required placeholder="Option 1 (Vraie)">
                                        </div>
                                        <div class="input-group input-group-sm mb-1">
                                            <span class="input-group-text"><input type="radio" name="questions[0][correct_index]" value="1"></span>
                                            <input type="text" name="questions[0][answers][1][text]" class="form-control" required placeholder="Option 2 (Fausse)">
                                        </div>
                                        <div class="input-group input-group-sm mb-1">
                                            <span class="input-group-text"><input type="radio" name="questions[0][correct_index]" value="2"></span>
                                            <input type="text" name="questions[0][answers][2][text]" class="form-control" placeholder="Option 3 (Optionnel)">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-outline-secondary btn-sm mb-3 w-100" id="addQuestionBtn"><i class="bi bi-plus-circle me-1"></i> Ajouter une Question</button>
                            <button type="submit" class="btn btn-upf btn-sm w-100">Créer et activer le Quiz</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-premium">
                    <div class="card-header"><i class="bi bi-journal-text me-1"></i> Résultats & Statistiques des Quiz</div>
                    <div class="card-body">
                        @forelse($module->quizzes as $quiz)
                        <div class="border rounded p-3 mb-3 bg-light shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                                <h6 class="fw-bold mb-0 text-primary">{{ $quiz->title }}</h6>
                                <span class="badge bg-secondary">{{ $quiz->duration_minutes }} mins</span>
                            </div>
                            
                            <h6 class="small fw-bold mb-2 text-dark"><i class="bi bi-people me-1"></i> Soumissions des étudiants :</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped small mb-0">
                                    <thead>
                                        <tr>
                                            <th>Étudiant</th>
                                            <th>Score</th>
                                            <th>Date de soumission</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($quiz->submissions as $sub)
                                        <tr>
                                            <td>{{ $sub->student->user->name }}</td>
                                            <td><span class="badge {{ $sub->score >= 10 ? 'bg-success' : 'bg-danger' }}">{{ $sub->score }}/20</span></td>
                                            <td>{{ $sub->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Aucune soumission pour le moment.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-2 mb-2 d-block"></i>
                            Aucun quiz interactif pour l'instant.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let questionIdx = 1;
    const container = document.getElementById('questionsContainer');
    const addBtn = document.getElementById('addQuestionBtn');

    addBtn.addEventListener('click', function() {
        const card = document.createElement('div');
        card.className = 'card bg-light p-3 mb-3 border question-card';
        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark">Question ${questionIdx + 1}</span>
            </div>
            <div class="mb-2">
                <input type="text" name="questions[${questionIdx}][text]" class="form-control form-control-sm" required placeholder="Intitulé de la question...">
            </div>
            <div class="answers-container">
                <div class="input-group input-group-sm mb-1">
                    <span class="input-group-text"><input type="radio" name="questions[${questionIdx}][correct_index]" value="0" checked></span>
                    <input type="text" name="questions[${questionIdx}][answers][0][text]" class="form-control" required placeholder="Option 1 (Vraie)">
                </div>
                <div class="input-group input-group-sm mb-1">
                    <span class="input-group-text"><input type="radio" name="questions[${questionIdx}][correct_index]" value="1"></span>
                    <input type="text" name="questions[${questionIdx}][answers][1][text]" class="form-control" required placeholder="Option 2 (Fausse)">
                </div>
                <div class="input-group input-group-sm mb-1">
                    <span class="input-group-text"><input type="radio" name="questions[${questionIdx}][correct_index]" value="2"></span>
                    <input type="text" name="questions[${questionIdx}][answers][2][text]" class="form-control" placeholder="Option 3 (Optionnel)">
                </div>
            </div>
        `;
        container.appendChild(card);
        questionIdx++;
    });
});
</script>

<style>
.animate-pulse {
    animation: pulse-animation 2s infinite;
}
@keyframes pulse-animation {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>
@endsection
