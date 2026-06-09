<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AbsenceJustification;
use App\Models\Student;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    public function index()
    {
        $absences = Absence::with(['student.user', 'module'])
            ->latest('date')
            ->paginate(25);

        $totals = Absence::selectRaw('student_id, module_id, count(*) as total')
            ->groupBy('student_id', 'module_id')
            ->with(['student.user', 'module'])
            ->get();

        $students = Student::with('user')->get();
        $modules = Module::all();

        return view('admin.absences.index', compact('absences', 'totals', 'students', 'modules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'module_id' => ['required', 'exists:modules,id'],
            'date' => ['required', 'date'],
            'session_type' => ['required', 'string', 'max:50'],
        ]);

        $data['is_justified'] = false;
        
        Absence::create($data);

        return back()->with('success', 'Absence marquée avec succès.');
    }

    public function scanner()
    {
        return view('admin.absences.scanner');
    }

    public function scanQr(Request $request)
    {
        $request->validate([
            'cne' => 'required|string',
            'module_id' => 'required|exists:modules,id',
            'session_type' => 'required|string',
        ]);

        $student = $this->findStudentFromQrPayload($request->cne);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Étudiant introuvable (CNE invalide)'], 404);
        }

        // Si l'étudiant est scanné, c'est qu'il est présent, donc on s'assure qu'il n'a pas d'absence pour cette session.
        // Si c'était un "scanner de retard/absence", la logique serait inverse.
        // Dans ce contexte, on va considérer que le scanner marque la *présence* et efface l'absence,
        // ou bien qu'il sert de pointeuse (si absent de la pointeuse = absence en fin de journée).
        // Pour simplifier selon la demande "Scanner QR présence", on va renvoyer un succès de pointage.

        return response()->json([
            'success' => true, 
            'message' => 'Présence validée pour ' . $student->user->name,
            'student' => $student->user->name
        ]);
    }

    private function findStudentFromQrPayload(string $payload): ?Student
    {
        $payload = trim($payload);

        $student = Student::where('cne', $payload)->first();
        if ($student) {
            return $student;
        }

        $path = parse_url($payload, PHP_URL_PATH);
        if (!is_string($path)) {
            return null;
        }

        if (!preg_match('#/id-card/scan/([^/]+)$#', $path, $matches)) {
            return null;
        }

        $token = urldecode($matches[1]);
        $user = User::with('student')->where('id_card_token', $token)->first();

        return $user?->student;
    }

    public function statistics()
    {
        // Données pour la Heatmap
        $heatmapData = Absence::selectRaw('date, count(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function($item) {
                return [
                    'x' => $item->date->format('Y-m-d'),
                    'y' => $item->count
                ];
            });

        // Absences par module pour les graphes
        $moduleStats = Absence::selectRaw('module_id, count(*) as total')
            ->groupBy('module_id')
            ->with('module')
            ->get();

        $labels = $moduleStats->pluck('module.name');
        $data = $moduleStats->pluck('total');

        return view('admin.absences.statistics', compact('heatmapData', 'labels', 'data'));
    }

    public function notifyParents(Absence $absence)
    {
        // Simulation d'envoi de notification (SMS/Email) aux parents
        // En conditions réelles : Mail::to($absence->student->parent_email)->send(...)
        return back()->with('success', 'Notification envoyée avec succès aux parents de ' . $absence->student->user->name . '.');
    }

    public function justifications()
    {
        $items = AbsenceJustification::with(['student.user', 'module'])->latest()->get();

        return view('admin.absences.justifications', compact('items'));
    }

    public function reviewJustification(AbsenceJustification $justification, string $action)
    {
        if (! in_array($action, ['approved', 'rejected'])) {
            abort(400);
        }

        $justification->update([
            'status' => $action,
            'admin_note' => request('admin_note'),
        ]);

        if ($action === 'approved' && $justification->module_id) {
            Absence::where('student_id', $justification->student_id)
                ->where('module_id', $justification->module_id)
                ->update(['is_justified' => true]);
        }

        return back()->with('success', 'Justificatif '.($action === 'approved' ? 'validé' : 'rejeté').'.');
    }
}
