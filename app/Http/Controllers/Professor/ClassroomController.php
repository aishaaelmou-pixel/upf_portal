<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Comment;
use App\Models\CourseMaterial;
use App\Models\Module;
use App\Models\VideoLesson;
use App\Models\LiveStream;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use App\Models\Reaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    public function index()
    {
        $modules = Auth::user()->professor->teachingModules()->with('filiere')->get();

        return view('professor.classroom.index', compact('modules'));
    }

    public function show(Module $module)
    {
        $this->authorizeModule($module);
        $professorId = Auth::user()->professor->id;
        
        $module->load([
            'announcements' => fn ($query) => $query->where('professor_id', $professorId)->latest(),
            'announcements.reactions.user',
            'materials' => fn ($query) => $query->where('professor_id', $professorId)->latest(),
            'comments.user', 
            'comments.replies.user',
            'comments.reactions.user',
            'videoLessons' => fn ($query) => $query->where('professor_id', $professorId)->latest(),
            'liveStreams' => fn ($query) => $query->where('professor_id', $professorId)->latest(),
            'quizzes' => fn ($query) => $query->where('professor_id', $professorId)->latest(),
            'quizzes.questions.answers',
            'quizzes.submissions.student.user'
        ]);

        return view('professor.classroom.show', compact('module'));
    }

    public function storeAnnouncement(Request $request, Module $module)
    {
        $this->authorizeModule($module);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        Announcement::create([
            'module_id' => $module->id,
            'professor_id' => Auth::user()->professor->id,
            'title' => $data['title'],
            'content' => $data['content'],
        ]);

        return back()->with('success', 'Annonce publiée.');
    }

    public function storeMaterial(Request $request, Module $module)
    {
        $this->authorizeModule($module);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,ppt,pptx,doc,docx,zip', 'max:10240'],
            'type' => ['required', 'in:cours,td,tp,document'],
        ]);

        $path = $request->file('file')->store('materials', 'public');

        CourseMaterial::create([
            'module_id' => $module->id,
            'professor_id' => Auth::user()->professor->id,
            'title' => $data['title'],
            'file_path' => $path,
            'type' => $data['type'],
        ]);

        return back()->with('success', 'Support déposé.');
    }

    public function comment(Request $request, Module $module)
    {
        $this->authorizeModule($module);
        $data = $request->validate(['content' => ['required', 'string', 'max:2000']]);

        Comment::create([
            'module_id' => $module->id,
            'user_id' => Auth::id(),
            'content' => $data['content'],
        ]);

        return back()->with('success', 'Commentaire publié.');
    }

    public function storeVideo(Request $request, Module $module)
    {
        $this->authorizeModule($module);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => ['required', 'file', 'mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime', 'max:51200'], // max 50MB
        ]);

        $path = $request->file('video')->store('videos', 'public');

        VideoLesson::create([
            'module_id' => $module->id,
            'professor_id' => Auth::user()->professor->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'video_path' => $path,
        ]);

        return back()->with('success', 'Vidéo de cours ajoutée.');
    }

    public function storeLiveStream(Request $request, Module $module)
    {
        $this->authorizeModule($module);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'stream_url' => ['required', 'url'],
            'is_live' => ['nullable', 'boolean'],
        ]);

        LiveStream::create([
            'module_id' => $module->id,
            'professor_id' => Auth::user()->professor->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'stream_url' => $data['stream_url'],
            'is_live' => $request->has('is_live') ? $request->is_live : true,
            'started_at' => now(),
        ]);

        return back()->with('success', 'Flux de live streaming configuré.');
    }

    public function storeQuiz(Request $request, Module $module)
    {
        $this->authorizeModule($module);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:120'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.text' => ['required', 'string'],
            'questions.*.answers' => ['required', 'array', 'min:2'],
            'questions.*.answers.*.text' => ['required', 'string'],
            'questions.*.correct_index' => ['required', 'integer'],
        ]);

        $quiz = Quiz::create([
            'module_id' => $module->id,
            'professor_id' => Auth::user()->professor->id,
            'title' => $data['title'],
            'duration_minutes' => $data['duration_minutes'],
            'is_active' => true,
        ]);

        foreach ($data['questions'] as $qData) {
            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_text' => $qData['text'],
            ]);

            foreach ($qData['answers'] as $aIdx => $aData) {
                QuizAnswer::create([
                    'quiz_question_id' => $question->id,
                    'answer_text' => $aData['text'],
                    'is_correct' => $aIdx == $qData['correct_index'],
                ]);
            }
        }

        return back()->with('success', 'Quiz créé et activé.');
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
        if (! Auth::user()->professor->teachingModules()->where('modules.id', $module->id)->exists()) {
            abort(403);
        }
    }
}
