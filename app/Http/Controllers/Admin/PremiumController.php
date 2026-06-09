<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Professor;
use App\Models\Filiere;
use App\Models\Group;
use App\Models\Module;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\User;
use App\Models\Notification;
use App\Models\AdminRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PremiumController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'students');
        $validTabs = ['students', 'professors', 'exams', 'finance', 'analytics', 'communication', 'documents', 'security'];
        if (!in_array($tab, $validTabs)) {
            $tab = 'students';
        }

        // Common data always loaded
        $filieres = Filiere::orderBy('name')->get();
        $groups = Group::with('filiere')->orderBy('name')->get();
        $modules = Module::with('filiere')->orderBy('name')->get();
        $totalStudents = Student::count();
        $totalProfessors = Professor::count();
        $totalModules = Module::count();
        $totalFilieres = Filiere::count();
        $archivedIds = session('archived_students', []);
        $sanctions = session('sanctions', []);

        // Tab-specific data
        $students = collect();
        $professors = collect();
        $examModules = collect();
        $financeStats = [];
        $analyticsData = [];
        $recentNotifications = collect();
        $messageLogs = [];
        $approvedDocuments = collect();
        $activityLog = [];
        $users2fa = collect();
        $search = $request->get('search', '');
        $filterFiliere = $request->get('filiere', '');
        $filterLevel = $request->get('level', '');

        switch ($tab) {
            case 'students':
                $query = Student::with(['user', 'group', 'group.filiere']);
                if ($search) {
                    $query->whereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    })->orWhere('cne', 'like', "%{$search}%");
                }
                if ($filterFiliere) {
                    $query->whereHas('group.filiere', function ($q) use ($filterFiliere) {
                        $q->where('id', $filterFiliere);
                    });
                }
                if ($filterLevel) {
                    $query->whereHas('group', function ($q) use ($filterLevel) {
                        $q->where('level', $filterLevel);
                    });
                }
                $students = $query->orderBy('id', 'desc')->get();
                break;

            case 'professors':
                $professors = Professor::with(['user'])->get()->map(function ($prof) {
                    $prof->modules_count = DB::table('module_professor')->where('professor_id', $prof->id)->count();
                    $prof->charge_horaire = $prof->modules_count * 3;
                    return $prof;
                });
                break;

            case 'exams':
                $examModules = Module::with(['filiere', 'grades'])->get()->map(function ($mod) {
                    $mod->exam_date = now()->addDays(rand(5, 30))->format('Y-m-d');
                    $mod->exam_room = 'Salle ' . rand(1, 20);
                    $mod->proctors = session("exam_proctor_{$mod->id}", 'Non assigné');
                    $rattrapage = Grade::where('module_id', $mod->id)->where('note', '<', 10)->count();
                    $mod->rattrapage_count = $rattrapage;
                    $mod->grades_locked = Grade::where('module_id', $mod->id)->where('validated', true)->count() > 0;
                    return $mod;
                });
                break;

            case 'finance':
                $totalFees = $totalStudents * 45000;
                $paidPercent = session('finance_paid_percent', 72);
                $paidAmount = (int)($totalFees * $paidPercent / 100);
                $unpaidAmount = $totalFees - $paidAmount;
                $scholarships = session('scholarships', []);
                $financeStats = [
                    'total_fees' => $totalFees,
                    'paid_amount' => $paidAmount,
                    'unpaid_amount' => $unpaidAmount,
                    'paid_percent' => $paidPercent,
                    'scholarships_count' => count($scholarships),
                    'scholarships_total' => array_sum(array_column($scholarships, 'amount')),
                    'scholarships' => $scholarships,
                ];
                break;

            case 'analytics':
                $allGrades = Grade::with(['student.user', 'student.group.filiere'])->get();
                $studentAvgs = $allGrades->groupBy('student_id')->map(fn($g) => $g->avg('note'));
                $successCount = $studentAvgs->filter(fn($avg) => $avg >= 10)->count();
                $failureCount = $studentAvgs->filter(fn($avg) => $avg < 10)->count();
                $atRiskStudentIds = $studentAvgs->filter(fn($avg) => $avg < 8)->keys();
                $atRiskStudents = Student::with(['user', 'group.filiere'])->whereIn('id', $atRiskStudentIds)->get()->map(function ($s) use ($studentAvgs) {
                    $s->avg_grade = round($studentAvgs[$s->id] ?? 0, 2);
                    $s->absence_count = Absence::where('student_id', $s->id)->count();
                    return $s;
                });
                $total = $studentAvgs->count() ?: 1;
                $filiereStats = Filiere::with('groups.students')->get()->map(function ($fil) use ($studentAvgs) {
                    $studentIds = $fil->groups->flatMap(fn($g) => $g->students->pluck('id'));
                    $avgG = $studentIds->count() ? round($studentAvgs->only($studentIds)->avg(), 2) : 0;
                    return ['name' => $fil->name, 'avg' => $avgG, 'count' => $studentIds->count()];
                });
                $moduleStats = Module::with('grades')->get()->map(function ($mod) {
                    $avg = $mod->grades->count() ? round($mod->grades->avg('note'), 2) : 0;
                    return ['name' => $mod->name, 'avg' => $avg, 'count' => $mod->grades->count()];
                })->sortByDesc('avg');
                $analyticsData = [
                    'success_rate' => $total > 0 ? round($successCount / $total * 100, 1) : 0,
                    'failure_rate' => $total > 0 ? round($failureCount / $total * 100, 1) : 0,
                    'dropout_risk_count' => $atRiskStudentIds->count(),
                    'avg_grade' => round($studentAvgs->avg(), 2),
                    'students_at_risk' => $atRiskStudents,
                    'filiere_stats' => $filiereStats,
                    'module_stats' => $moduleStats,
                ];
                break;

            case 'communication':
                $recentNotifications = Notification::with('user')
                    ->orderByDesc('created_at')
                    ->limit(20)
                    ->get();
                $messageLogs = session('message_logs', []);
                break;

            case 'documents':
                $approvedDocuments = AdminRequest::with('user')
                    ->where('status', 'approved')
                    ->whereNotNull('pdf_path')
                    ->orderByDesc('processed_at')
                    ->get();
                break;

            case 'security':
                $activityLog = session('admin_activity_log', []);
                $users2fa = User::whereIn('role', ['admin', 'professor'])->orderBy('name')->get();
                break;
        }

        return view('admin.premium.index', compact(
            'tab', 'filieres', 'groups', 'modules',
            'totalStudents', 'totalProfessors', 'totalModules', 'totalFilieres',
            'archivedIds', 'sanctions',
            'students', 'professors',
            'examModules', 'financeStats', 'analyticsData',
            'recentNotifications', 'messageLogs',
            'approvedDocuments', 'activityLog', 'users2fa',
            'search', 'filterFiliere', 'filterLevel'
        ));
    }

    public function action(Request $request)
    {
        $action = $request->input('action');

        switch ($action) {
            case 'archive_student':
                $id = (int)$request->input('student_id');
                $archived = session('archived_students', []);
                if (!in_array($id, $archived)) {
                    $archived[] = $id;
                }
                session(['archived_students' => $archived]);
                $this->logActivity('Archive étudiant', "Étudiant ID {$id} archivé");
                return redirect()->route('admin.premium.index', ['tab' => 'students'])->with('success', 'Étudiant archivé.');

            case 'reactivate_student':
                $id = (int)$request->input('student_id');
                $archived = session('archived_students', []);
                $archived = array_values(array_filter($archived, fn($v) => $v !== $id));
                session(['archived_students' => $archived]);
                $this->logActivity('Réactivation étudiant', "Étudiant ID {$id} réactivé");
                return redirect()->route('admin.premium.index', ['tab' => 'students'])->with('success', 'Étudiant réactivé.');

            case 'add_sanction':
                $sanctions = session('sanctions', []);
                $sanctions[] = [
                    'student_id' => $request->input('student_id'),
                    'text' => $request->input('sanction_text'),
                    'date' => now()->format('Y-m-d'),
                ];
                session(['sanctions' => $sanctions]);
                $this->logActivity('Sanction', "Sanction ajoutée pour étudiant ID {$request->input('student_id')}");
                return redirect()->route('admin.premium.index', ['tab' => 'students'])->with('success', 'Sanction ajoutée.');

            case 'change_group':
                $student = Student::findOrFail($request->input('student_id'));
                $student->update(['group_id' => $request->input('group_id')]);
                $this->logActivity('Changement groupe', "Étudiant {$student->user->name} → Groupe ID {$request->input('group_id')}");
                return redirect()->route('admin.premium.index', ['tab' => 'students'])->with('success', 'Groupe mis à jour.');

            case 'change_filiere':
                $student = Student::findOrFail($request->input('student_id'));
                $targetFiliere = $request->input('filiere_id');
                $newGroup = Group::where('filiere_id', $targetFiliere)->first();
                if ($newGroup) {
                    $student->update(['group_id' => $newGroup->id]);
                    $this->logActivity('Changement filière', "Étudiant ID {$student->id} → Filière ID {$targetFiliere}");
                }
                return redirect()->route('admin.premium.index', ['tab' => 'students'])->with('success', 'Filière mise à jour.');

            case 'assign_proctor':
                $moduleId = $request->input('module_id');
                session(["exam_proctor_{$moduleId}" => $request->input('proctor_name')]);
                $this->logActivity('Surveillance examen', "Surveillant assigné au module ID {$moduleId}");
                return redirect()->route('admin.premium.index', ['tab' => 'exams'])->with('success', 'Surveillant assigné.');

            case 'lock_grades':
                $moduleId = $request->input('module_id');
                Grade::where('module_id', $moduleId)->update(['validated' => true, 'validated_at' => now()]);
                $this->logActivity('Verrouillage notes', "Notes verrouillées pour module ID {$moduleId}");
                return redirect()->route('admin.premium.index', ['tab' => 'exams'])->with('success', 'Notes verrouillées.');

            case 'add_scholarship':
                $scholarships = session('scholarships', []);
                $scholarships[] = [
                    'student_id' => $request->input('student_id'),
                    'amount' => (float)$request->input('amount'),
                    'type' => $request->input('type', 'Mérite'),
                    'date' => now()->format('Y-m-d'),
                ];
                session(['scholarships' => $scholarships]);
                $this->logActivity('Bourse', "Bourse ajoutée pour étudiant ID {$request->input('student_id')}");
                return redirect()->route('admin.premium.index', ['tab' => 'finance'])->with('success', 'Bourse ajoutée.');

            case 'send_broadcast':
                $target = $request->input('target', 'all');
                $title = $request->input('subject', 'Message Admin');
                $message = $request->input('message', '');
                $query = User::query();
                if ($target === 'students') $query->where('role', 'student');
                elseif ($target === 'professors') $query->where('role', 'professor');
                $users = $query->get();
                foreach ($users as $user) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => $title,
                        'message' => $message,
                        'link' => null,
                    ]);
                }
                $logs = session('message_logs', []);
                $logs[] = ['target' => $target, 'subject' => $title, 'count' => $users->count(), 'date' => now()->format('Y-m-d H:i')];
                session(['message_logs' => $logs]);
                $this->logActivity('Diffusion', "Message envoyé à {$users->count()} utilisateurs ({$target})");
                return redirect()->route('admin.premium.index', ['tab' => 'communication'])->with('success', "Message envoyé à {$users->count()} utilisateurs.");

            case 'generate_diploma':
                $studentId = $request->input('student_id');
                $docType = $request->input('document_type', 'diploma');
                $student = Student::with('user', 'group.filiere')->findOrFail($studentId);
                
                $this->logActivity('Document généré', "Document '{$docType}' pour étudiant {$student->user->name}");
                
                $pdf = Pdf::loadView('admin.premium.pdf.diploma', [
                    'student' => $student,
                    'documentType' => $docType
                ]);
                
                return $pdf->download($docType . '_' . ($student->cne ?? $student->id) . '.pdf');

            case 'toggle_2fa':
                $user = User::findOrFail($request->input('user_id'));
                $user->update(['two_factor_enabled' => !$user->two_factor_enabled]);
                $status = $user->two_factor_enabled ? 'activé' : 'désactivé';
                $this->logActivity('2FA', "2FA {$status} pour {$user->name}");
                return redirect()->route('admin.premium.index', ['tab' => 'security'])->with('success', "2FA {$status} pour {$user->name}.");
        }

        return redirect()->route('admin.premium.index')->with('error', 'Action inconnue.');
    }

    public function aiChat(Request $request)
    {
        $question = strtolower($request->input('question', ''));

        $allGrades = Grade::all();
        $studentAvgs = $allGrades->groupBy('student_id')->map(fn($g) => $g->avg('note'));
        $totalStudents = Student::count();
        $totalProfessors = Professor::count();
        $avgGeneral = round($studentAvgs->avg(), 2);

        if (str_contains($question, 'échou') || str_contains($question, 'echec') || str_contains($question, 'echec')) {
            $failed = $studentAvgs->filter(fn($a) => $a < 10)->count();
            $answer = "📊 **Taux d'échec** : {$failed} étudiant(s) sur {$totalStudents} ont une moyenne inférieure à 10/20. Soit " . round($failed / max($totalStudents, 1) * 100, 1) . "% d'échec global.";
        } elseif (str_contains($question, 'meilleur') || str_contains($question, 'filière') || str_contains($question, 'filiere')) {
            $filiereStats = Filiere::with('groups.students')->get()->map(function ($fil) use ($studentAvgs) {
                $ids = $fil->groups->flatMap(fn($g) => $g->students->pluck('id'));
                return ['name' => $fil->name, 'avg' => $ids->count() ? $studentAvgs->only($ids)->avg() : 0];
            })->sortByDesc('avg')->first();
            $best = $filiereStats ? $filiereStats['name'] . ' (moy. ' . round($filiereStats['avg'], 2) . '/20)' : 'Aucune donnée';
            $answer = "🏆 **Meilleure filière** : {$best}";
        } elseif (str_contains($question, 'risque') || str_contains($question, 'abandon')) {
            $atRisk = $studentAvgs->filter(fn($a) => $a < 8)->count();
            $highAbsence = Absence::groupBy('student_id')->havingRaw('COUNT(*) > 10')->count();
            $answer = "⚠️ **Étudiants à risque** : {$atRisk} ont une moyenne < 8/20. {$highAbsence} ont plus de 10 absences. Total à surveiller : " . max($atRisk, $highAbsence) . " étudiants.";
        } elseif (str_contains($question, 'absence') || str_contains($question, 'présence') || str_contains($question, 'presence')) {
            $totalAbsences = Absence::count();
            $justified = Absence::where('justified', true)->count();
            $answer = "📅 **Absences** : {$totalAbsences} absences enregistrées dont {$justified} justifiées (" . round($justified / max($totalAbsences, 1) * 100, 1) . "%). Moyenne par étudiant : " . round($totalAbsences / max($totalStudents, 1), 1) . " absences.";
        } elseif (str_contains($question, 'note') || str_contains($question, 'moyenne')) {
            $answer = "📈 **Statistiques générales** : Moyenne générale de l'université : {$avgGeneral}/20. Total étudiants : {$totalStudents}. Total professeurs : {$totalProfessors}.";
        } else {
            $success = $studentAvgs->filter(fn($a) => $a >= 10)->count();
            $answer = "🎓 **Résumé global** : {$totalStudents} étudiants, {$totalProfessors} professeurs. Moyenne générale : {$avgGeneral}/20. Taux de réussite : " . round($success / max($totalStudents, 1) * 100, 1) . "%. Demandez-moi sur les absences, filières, risques d'abandon ou taux d'échec !";
        }

        return response()->json(['answer' => $answer]);
    }

    private function logActivity(string $action, string $details): void
    {
        $log = session('admin_activity_log', []);
        array_unshift($log, [
            'time' => now()->format('H:i:s'),
            'date' => now()->format('d/m/Y'),
            'action' => $action,
            'details' => $details,
            'ip' => request()->ip(),
        ]);
        session(['admin_activity_log' => array_slice($log, 0, 20)]);
    }
}
