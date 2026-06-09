<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\Reaction;
use App\Models\Announcement;
use App\Models\VideoLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    public function index()
    {
        $modules = Auth::user()->student->group->modules()
            ->with(['filiere', 'professors.user', 'materials', 'announcements', 'quizzes'])
            ->orderBy('semester')
            ->orderBy('name')
            ->get();

        return view('student.classroom.index', compact('modules'));
    }

    public function show(Module $module)
    {
        $this->authorizeModule($module);

        $module->load([
            'announcements.professor.user',
            'announcements.reactions.user',
            'materials',
            'comments.user',
            'comments.replies.user',
            'comments.reactions.user',
            'videoLessons',
            'liveStreams',
            'quizzes' => function ($query) {
                $query->where('is_active', true)->with('questions.answers');
            },
            'quizzes.submissions' => function ($query) {
                $query->where('student_id', Auth::user()->student->id);
            }
        ]);

        $module->setRelation('videoLessons', $this->realCourseVideosFor($module));

        return view('student.classroom.show', compact('module'));
    }

    public function comment(Request $request, Module $module)
    {
        $this->authorizeModule($module);

        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        Comment::create([
            'module_id' => $module->id,
            'user_id' => Auth::id(),
            'content' => $data['content'],
            'parent_id' => $data['parent_id'] ?? null,
        ]);

        return back()->with('success', 'Commentaire publié.');
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $student = Auth::user()->student;

        // Check if already submitted
        if (QuizSubmission::where('quiz_id', $quiz->id)->where('student_id', $student->id)->exists()) {
            return back()->with('error', 'Vous avez déjà soumis ce quiz.');
        }

        $answers = $request->input('answers', []);
        $totalQuestions = $quiz->questions()->count();
        if ($totalQuestions === 0) {
            return back()->with('error', 'Ce quiz ne contient aucune question.');
        }

        $correctCount = 0;
        foreach ($quiz->questions as $question) {
            $submittedAnswerId = $answers[$question->id] ?? null;
            if ($submittedAnswerId) {
                $correctAnswer = $question->answers()->where('is_correct', true)->first();
                if ($correctAnswer && $correctAnswer->id == $submittedAnswerId) {
                    $correctCount++;
                }
            }
        }

        $score = ($correctCount / $totalQuestions) * 20; // Grade out of 20

        QuizSubmission::create([
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => $score,
        ]);

        return back()->with('success', "Quiz soumis avec succès ! Votre score : {$score}/20");
    }

    public function toggleReaction(Request $request, $type, $id)
    {
        $request->validate(['emoji' => ['required', 'string']]);
        
        $reactionableType = $type === 'comment' ? Comment::class : Announcement::class;
        
        $existing = Reaction::where([
            'user_id' => Auth::id(),
            'reactionable_id' => $id,
            'reactionable_type' => $reactionableType,
            'emoji' => $request->emoji
        ])->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Réaction retirée.');
        }

        Reaction::create([
            'user_id' => Auth::id(),
            'reactionable_id' => $id,
            'reactionable_type' => $reactionableType,
            'emoji' => $request->emoji
        ]);

        return back()->with('success', 'Réaction ajoutée.');
    }

    private function authorizeModule(Module $module): void
    {
        $groupId = Auth::user()->student->group_id;
        if (! $module->groups()->where('groups.id', $groupId)->exists()) {
            abort(403);
        }
    }

    private function realCourseVideosFor(Module $module)
    {
        $professorId = $module->professors->first()?->id;
        $course = $this->videoFor($module->name, false);
        $practice = $this->videoFor($module->name, true);

        return collect([
            new VideoLesson([
                'module_id' => $module->id,
                'professor_id' => $professorId,
                'title' => 'Cours vidéo - ' . $module->name,
                'description' => $course['description'],
                'video_path' => $course['embed_url'],
                'external_url' => $course['external_url'],
                'thumbnail_url' => $course['thumbnail_url'],
            ]),
            new VideoLesson([
                'module_id' => $module->id,
                'professor_id' => $professorId,
                'title' => 'TD vidéo / Exercices - ' . $module->name,
                'description' => $practice['description'],
                'video_path' => $practice['embed_url'],
                'external_url' => $practice['external_url'],
                'thumbnail_url' => $practice['thumbnail_url'],
            ]),
        ]);
    }

    private function videoFor(string $moduleName, bool $practice): array
    {
        $name = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($moduleName));

        $videos = [
            'algorithmique' => [
                'course' => ['id' => 'kk6YbA5I-Iw', 'title' => "Cours d'algorithmique en français"],
                'practice' => ['id' => 'bsOd3KxdRpM', 'title' => "Exercices corrigés d'algorithmique"],
            ],
        ];

        $key = str_contains($name, 'algorithm') ? 'algorithmique' : null;
        $selected = $key ? $videos[$key][$practice ? 'practice' : 'course'] : null;

        if ($selected) {
            return [
                'description' => $selected['title'] . ' adapté au module ' . $moduleName . '.',
                'embed_url' => 'https://www.youtube.com/embed/' . $selected['id'],
                'external_url' => 'https://www.youtube.com/watch?v=' . $selected['id'],
                'thumbnail_url' => 'https://img.youtube.com/vi/' . $selected['id'] . '/hqdefault.jpg',
            ];
        }

        $query = ($practice ? 'TD exercices corriges ' : 'cours complet ') . $moduleName . ' francais universite';

        return [
            'description' => ($practice ? 'Recherche directe des exercices corrigés' : 'Recherche directe du vrai cours') . ' pour le module ' . $moduleName . '.',
            'embed_url' => null,
            'external_url' => 'https://www.youtube.com/results?search_query=' . rawurlencode($query),
            'thumbnail_url' => null,
        ];
    }
}
