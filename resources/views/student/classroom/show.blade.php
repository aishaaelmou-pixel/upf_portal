@extends('layouts.app')
@section('page-title', $module->name)
@section('breadcrumb')
    <a href="{{ route('student.dashboard') }}">Accueil</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('student.classroom.index') }}">Espace cours</a>
    <i class="bi bi-chevron-right"></i>
    <span class="current">{{ $module->code }}</span>
@endsection
@section('sidebar')@include('partials.sidebar-student')@endsection

@push('styles')
<style>
    .course-hero {
        background: linear-gradient(135deg, #203a70 0%, #2b4c8c 60%, #0f766e 100%);
        color: #fff;
        border-radius: 8px;
        padding: 1.55rem 1.65rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1.25rem;
        flex-wrap: wrap;
        box-shadow: 0 18px 44px rgba(32,58,112,.22);
    }

    .course-hero h2 {
        margin: .45rem 0 .35rem;
        font-size: 1.55rem;
        font-weight: 900;
        letter-spacing: 0;
    }

    .course-hero p {
        margin: 0;
        color: rgba(255,255,255,.82);
        max-width: 720px;
    }

    .course-chip {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        border-radius: 999px;
        padding: .35rem .65rem;
        background: rgba(255,255,255,.14);
        border: 1px solid rgba(255,255,255,.18);
        color: #fff;
        font-size: .76rem;
        font-weight: 850;
    }

    .course-stat-row {
        display: flex;
        flex-wrap: wrap;
        gap: .55rem;
    }

    .course-stat-card {
        min-width: 118px;
        padding: .78rem .9rem;
        border-radius: 8px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
    }

    .course-stat-card strong {
        display: block;
        font-size: 1.25rem;
        line-height: 1;
    }

    .course-stat-card span {
        display: block;
        margin-top: .25rem;
        color: rgba(255,255,255,.75);
        font-size: .72rem;
        font-weight: 800;
    }

    .course-tabs {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        padding: .45rem;
        box-shadow: var(--shadow-xs);
        gap: .35rem;
    }

    .course-tabs .nav-link {
        border-radius: 8px;
        color: var(--upf-muted);
        font-weight: 850;
        font-size: .84rem;
        padding: .55rem .78rem;
        border: 0;
    }

    .course-tabs .nav-link.active {
        background: var(--upf-primary);
        color: #fff;
        box-shadow: 0 8px 18px rgba(43,76,140,.18);
    }

    .course-panel,
    .course-side-card,
    .course-item-card {
        background: var(--upf-surface);
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        box-shadow: var(--shadow-xs);
    }

    .course-panel-head {
        padding: 1rem 1.1rem;
        border-bottom: 1px solid var(--upf-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .course-panel-title {
        margin: 0;
        color: var(--upf-text);
        font-size: .98rem;
        font-weight: 900;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .course-panel-title i { color: var(--upf-primary); }
    .course-panel-body { padding: 1.1rem; }

    .announcement-card,
    .comment-card {
        padding: 1rem;
        border: 1px solid var(--upf-border);
        background: var(--upf-bg);
        border-radius: 8px;
    }

    .announcement-card + .announcement-card,
    .comment-card + .comment-card { margin-top: .85rem; }

    .announcement-card h6,
    .comment-card strong {
        color: var(--upf-text);
        font-weight: 900;
    }

    .announcement-card p,
    .comment-card p {
        color: var(--upf-muted);
        margin-bottom: .65rem;
    }

    .reaction-btn {
        border-radius: 999px;
        border: 1px solid var(--upf-border);
        background: var(--upf-surface);
        color: var(--upf-text);
        padding: .2rem .48rem;
        font-size: .76rem;
        font-weight: 800;
    }

    .reaction-btn.active {
        background: rgba(43,76,140,.12);
        color: var(--upf-primary);
        border-color: rgba(43,76,140,.25);
    }

    .resource-card {
        height: 100%;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: .85rem;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .resource-card:hover {
        transform: translateY(-3px);
        border-color: rgba(43,76,140,.35);
        box-shadow: var(--shadow-sm);
    }

    .resource-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(43,76,140,.1);
        color: var(--upf-primary);
        font-size: 1.15rem;
    }

    .resource-card h6 {
        color: var(--upf-text);
        font-weight: 900;
        margin: 0;
    }

    .resource-card p,
    .resource-card small {
        color: var(--upf-muted);
    }

    .course-info-list {
        display: grid;
        gap: .75rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .course-info-list li {
        display: flex;
        gap: .65rem;
        align-items: flex-start;
        color: var(--upf-muted);
        font-size: .86rem;
    }

    .course-info-list i {
        color: var(--upf-primary);
        margin-top: .1rem;
    }

    .empty-course-state {
        padding: 3rem 1rem;
        text-align: center;
        color: var(--upf-muted);
    }

    .empty-course-state i {
        display: block;
        color: var(--upf-primary);
        font-size: 2rem;
        margin-bottom: .65rem;
    }

    .quiz-option {
        display: flex;
        align-items: center;
        gap: .6rem;
        border: 1px solid var(--upf-border);
        border-radius: 8px;
        padding: .7rem .8rem;
        background: var(--upf-surface);
        color: var(--upf-text);
        cursor: pointer;
    }

    .quiz-option:hover {
        border-color: rgba(43,76,140,.35);
        background: var(--upf-bg);
    }

    .video-link-card {
        min-height: 210px;
        border-radius: 8px;
        border: 1px solid var(--upf-border);
        background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1.5rem;
    }

    .video-link-card i {
        font-size: 2.6rem;
        color: #ef4444;
        display: block;
        margin-bottom: .75rem;
    }

    .video-thumb {
        width: 100%;
        min-height: 210px;
        border-radius: 8px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--upf-border);
    }

    .video-thumb::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(15,23,42,.32);
    }

    .video-thumb i {
        position: absolute;
        z-index: 1;
        inset: 0;
        margin: auto;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ef4444;
        color: #fff;
        font-size: 1.6rem;
    }

    [data-theme="dark"] .course-hero {
        background: linear-gradient(135deg, #0b1220 0%, #172554 58%, #134e4a 100%);
        box-shadow: 0 18px 44px rgba(0,0,0,.34);
    }

    [data-theme="dark"] .announcement-card,
    [data-theme="dark"] .comment-card,
    [data-theme="dark"] .quiz-option {
        background: #111827;
        border-color: var(--upf-border);
    }
</style>
@endpush

@section('content')
@php
    $teacher = $module->professors->first()?->user?->name ?? 'En attente d\'affectation';
    $announcementCount = $module->announcements->count();
    $materialCount = $module->materials->count();
    $videoCount = $module->videoLessons->count();
    $quizCount = $module->quizzes->count();
@endphp

<div class="course-hero mb-4">
    <div>
        <div class="d-flex flex-wrap gap-2">
            <span class="course-chip"><i class="bi bi-bookmark"></i>{{ $module->code }}</span>
            <span class="course-chip"><i class="bi bi-calendar3"></i>Semestre {{ $module->semester }}</span>
            <span class="course-chip"><i class="bi bi-award"></i>{{ $module->credits }} crédits</span>
        </div>
        <h2>{{ $module->name }}</h2>
        <p>Un espace centralisé pour suivre les annonces, récupérer les supports, regarder les vidéos, assister aux lives et passer les quiz.</p>
    </div>
    <div class="course-stat-row">
        <div class="course-stat-card"><strong>{{ $materialCount }}</strong><span>Supports</span></div>
        <div class="course-stat-card"><strong>{{ $announcementCount }}</strong><span>Annonces</span></div>
        <div class="course-stat-card"><strong>{{ $videoCount }}</strong><span>Vidéos</span></div>
        <div class="course-stat-card"><strong>{{ $quizCount }}</strong><span>Quiz</span></div>
    </div>
</div>

<ul class="nav nav-pills course-tabs mb-4" id="studentClassroomTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="announcements-tab" data-bs-toggle="tab" data-bs-target="#announcements" type="button" role="tab"><i class="bi bi-megaphone me-1"></i> Annonces</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="materials-tab" data-bs-toggle="tab" data-bs-target="#materials" type="button" role="tab"><i class="bi bi-folder2-open me-1"></i> Supports</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="videos-tab" data-bs-toggle="tab" data-bs-target="#videos" type="button" role="tab"><i class="bi bi-play-btn me-1"></i> Vidéos</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="live-tab" data-bs-toggle="tab" data-bs-target="#live" type="button" role="tab"><i class="bi bi-broadcast me-1"></i> Live</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="quizzes-tab" data-bs-toggle="tab" data-bs-target="#quizzes" type="button" role="tab"><i class="bi bi-ui-checks me-1"></i> Quiz</button>
    </li>
</ul>

<div class="tab-content" id="studentClassroomTabsContent">
    <div class="tab-pane fade show active" id="announcements" role="tabpanel">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="course-panel mb-4">
                    <div class="course-panel-head">
                        <h5 class="course-panel-title"><i class="bi bi-megaphone"></i>Annonces récentes</h5>
                        <span class="badge bg-primary-subtle text-primary">{{ $announcementCount }} annonce(s)</span>
                    </div>
                    <div class="course-panel-body">
                        @forelse($module->announcements as $announcement)
                            <div class="announcement-card">
                                <h6 class="mb-1">{{ $announcement->title }}</h6>
                                <p>{{ $announcement->content }}</p>
                                <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $announcement->professor->user->name ?? 'Enseignant' }}
                                        · {{ $announcement->created_at->format('d/m/Y à H:i') }}
                                    </small>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(['👍', '❤', '👏', '💡'] as $emoji)
                                            @php
                                                $count = $announcement->reactions->where('emoji', $emoji)->count();
                                                $hasReacted = $announcement->reactions->where('emoji', $emoji)->where('user_id', auth()->id())->isNotEmpty();
                                            @endphp
                                            <form action="{{ route('student.classroom.reaction', ['type' => 'announcement', 'id' => $announcement->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="emoji" value="{{ $emoji }}">
                                                <button type="submit" class="reaction-btn {{ $hasReacted ? 'active' : '' }}">{{ $emoji }} {{ $count }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-course-state">
                                <i class="bi bi-megaphone"></i>
                                Aucune annonce disponible pour ce module.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="course-panel">
                    <div class="course-panel-head">
                        <h5 class="course-panel-title"><i class="bi bi-chat-dots"></i>Discussion du cours</h5>
                    </div>
                    <div class="course-panel-body">
                        <div class="overflow-y-auto mb-4 pe-1" style="max-height: 420px;">
                            @forelse($module->comments->whereNull('parent_id') as $comment)
                                <div class="comment-card">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <strong>{{ $comment->user->name }}</strong>
                                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p>{{ $comment->content }}</p>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(['👍', '❤', '👏', '💡'] as $emoji)
                                            @php
                                                $count = $comment->reactions->where('emoji', $emoji)->count();
                                                $hasReacted = $comment->reactions->where('emoji', $emoji)->where('user_id', auth()->id())->isNotEmpty();
                                            @endphp
                                            <form action="{{ route('student.classroom.reaction', ['type' => 'comment', 'id' => $comment->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="emoji" value="{{ $emoji }}">
                                                <button type="submit" class="reaction-btn {{ $hasReacted ? 'active' : '' }}">{{ $emoji }} {{ $count }}</button>
                                            </form>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <div class="empty-course-state py-4">
                                    <i class="bi bi-chat-square-text"></i>
                                    Aucun message pour le moment.
                                </div>
                            @endforelse
                        </div>

                        <form action="{{ route('student.classroom.comment', $module) }}" method="POST">
                            @csrf
                            <textarea name="content" class="form-control mb-2" rows="3" placeholder="Écrire un message à la classe..." required></textarea>
                            <button type="submit" class="btn btn-upf"><i class="bi bi-send me-1"></i> Envoyer</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="course-side-card sticky-top" style="top: 80px;">
                    <div class="course-panel-head">
                        <h5 class="course-panel-title"><i class="bi bi-info-circle"></i>Fiche du cours</h5>
                    </div>
                    <div class="course-panel-body">
                        <ul class="course-info-list">
                            <li><i class="bi bi-tag"></i><span>Code<br><strong class="text-body">{{ $module->code }}</strong></span></li>
                            <li><i class="bi bi-person-badge"></i><span>Enseignant<br><strong class="text-body">{{ $teacher }}</strong></span></li>
                            <li><i class="bi bi-calendar-event"></i><span>Semestre<br><strong class="text-body">Semestre {{ $module->semester }}</strong></span></li>
                            <li><i class="bi bi-award"></i><span>Crédits<br><strong class="text-body">{{ $module->credits }} crédits ECTS</strong></span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="materials" role="tabpanel">
        <div class="course-panel">
            <div class="course-panel-head">
                <h5 class="course-panel-title"><i class="bi bi-folder2-open"></i>Documents et ressources</h5>
                <span class="badge bg-primary-subtle text-primary">{{ $materialCount }} support(s)</span>
            </div>
            <div class="course-panel-body">
                <div class="row g-3">
                    @forelse($module->materials as $material)
                        <div class="col-md-6 col-xl-4">
                            <div class="course-item-card resource-card">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="resource-icon"><i class="bi bi-file-earmark-text"></i></div>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ strtoupper($material->type) }}</span>
                                </div>
                                <h6>{{ $material->title }}</h6>
                                <small>Support pédagogique du module {{ $module->code }}</small>
                                <a href="{{ route('student.material.download', $material) }}" class="btn btn-upf btn-sm mt-auto" target="_blank">
                                    <i class="bi bi-download me-1"></i>Télécharger
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-course-state">
                            <i class="bi bi-folder"></i>
                            Aucun support de cours n'a été partagé pour l'instant.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="videos" role="tabpanel">
        <div class="course-panel">
            <div class="course-panel-head">
                <h5 class="course-panel-title"><i class="bi bi-play-btn"></i>Leçons vidéo</h5>
                <span class="badge bg-primary-subtle text-primary">{{ $videoCount }} vidéo(s)</span>
            </div>
            <div class="course-panel-body">
                <div class="row g-4">
                    @forelse($module->videoLessons as $video)
                        <div class="col-md-6">
                            <div class="course-item-card resource-card">
                                <div>
                                    <h6>{{ $video->title }}</h6>
                                    <p class="small mb-3">{{ $video->description }}</p>
                                </div>
                                <div class="ratio ratio-16x9 rounded overflow-hidden">
                                    @if($video->video_path && filter_var($video->video_path, FILTER_VALIDATE_URL) && str_contains($video->video_path, '/embed/') && !str_contains($video->video_path, 'listType=search'))
                                        <iframe src="{{ $video->video_path }}" title="{{ $video->title }}" allowfullscreen class="border-0"></iframe>
                                    @elseif($video->video_path && !filter_var($video->video_path, FILTER_VALIDATE_URL))
                                        <video controls>
                                            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                                            Votre navigateur ne supporte pas la lecture vidéo.
                                        </video>
                                    @elseif($video->thumbnail_url ?? null)
                                        <a href="{{ $video->external_url }}" target="_blank" class="video-thumb" style="background-image:url('{{ $video->thumbnail_url }}')">
                                            <i class="bi bi-play-fill"></i>
                                        </a>
                                    @else
                                        <a href="{{ $video->external_url ?? '#' }}" target="_blank" class="video-link-card text-decoration-none">
                                            <span>
                                                <i class="bi bi-youtube"></i>
                                                <strong>Ouvrir les vrais cours du module</strong><br>
                                                <small>La vidéo est disponible directement sur YouTube.</small>
                                            </span>
                                        </a>
                                    @endif
                                </div>
                                @if($video->external_url ?? null)
                                    <a href="{{ $video->external_url ?? $video->video_path }}" target="_blank" class="btn btn-outline-primary btn-sm mt-2">
                                        <i class="bi bi-youtube me-1"></i>Ouvrir le vrai cours sur YouTube
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="empty-course-state">
                            <i class="bi bi-camera-video"></i>
                            Aucune vidéo de cours n'est actuellement publiée.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="live" role="tabpanel">
        <div class="course-panel">
            <div class="course-panel-head">
                <h5 class="course-panel-title"><i class="bi bi-broadcast"></i>Sessions live</h5>
            </div>
            <div class="course-panel-body">
                <div class="row g-4">
                    @forelse($module->liveStreams as $stream)
                        <div class="col-lg-8 mx-auto">
                            <div class="course-item-card resource-card">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <h6>{{ $stream->title }}</h6>
                                        <p class="small mb-0">{{ $stream->description }}</p>
                                    </div>
                                    @if($stream->is_live)
                                        <span class="badge bg-danger"><i class="bi bi-record-fill me-1"></i>EN DIRECT</span>
                                    @else
                                        <span class="badge bg-secondary">Terminé</span>
                                    @endif
                                </div>
                                <div class="ratio ratio-16x9 rounded overflow-hidden">
                                    <iframe src="{{ $stream->stream_url }}" title="Stream interactif" allowfullscreen class="border-0"></iframe>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-course-state">
                            <i class="bi bi-broadcast"></i>
                            Aucun streaming en direct ou planifié pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="quizzes" role="tabpanel">
        <div class="course-panel">
            <div class="course-panel-head">
                <h5 class="course-panel-title"><i class="bi bi-ui-checks"></i>Évaluations et quiz</h5>
                <span class="badge bg-primary-subtle text-primary">{{ $quizCount }} quiz actif(s)</span>
            </div>
            <div class="course-panel-body">
                <div class="row g-3">
                    @forelse($module->quizzes as $quiz)
                        @php $submission = $quiz->submissions->first(); @endphp
                        <div class="col-md-6 col-xl-4">
                            <div class="course-item-card resource-card">
                                <div class="resource-icon"><i class="bi bi-ui-checks"></i></div>
                                <h6>{{ $quiz->title }}</h6>
                                <small><i class="bi bi-clock me-1"></i>Durée : {{ $quiz->duration_minutes }} minutes</small>
                                @if($submission)
                                    <div class="alert alert-success mb-0 mt-auto">
                                        <i class="bi bi-check-circle me-1"></i>Complété · Score {{ number_format($submission->score, 1) }}/20
                                    </div>
                                @else
                                    <button class="btn btn-upf btn-sm mt-auto" data-bs-toggle="modal" data-bs-target="#quizModal-{{ $quiz->id }}">
                                        <i class="bi bi-play-circle me-1"></i>Commencer
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if(!$submission)
                            <div class="modal fade" id="quizModal-{{ $quiz->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-ui-checks me-1"></i>{{ $quiz->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('student.classroom.quiz.submit', $quiz) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="alert alert-info py-2">Répondez avec attention. Après soumission, les réponses ne pourront plus être modifiées.</div>
                                                @foreach($quiz->questions as $qIdx => $question)
                                                    <div class="course-item-card p-3 mb-3">
                                                        <h6 class="fw-bold text-body mb-3">Question {{ $qIdx + 1 }} : {{ $question->question_text }}</h6>
                                                        <div class="d-grid gap-2">
                                                            @foreach($question->answers as $answer)
                                                                <label class="quiz-option">
                                                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" required>
                                                                    <span>{{ $answer->answer_text }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-upf btn-sm">Soumettre</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="empty-course-state">
                            <i class="bi bi-journal-x"></i>
                            Aucun quiz actif pour ce module.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
