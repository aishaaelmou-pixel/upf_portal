<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Grade;
use App\Models\LessonLog;
use App\Models\Module;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;
        $modules   = $professor->teachingModules()->with('groups.students.user', 'filiere')->get();
        $groups    = $modules->flatMap->groups->unique('id')->values();

        return view('professor.reports.index', compact('modules', 'groups', 'professor'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'type'      => ['required', 'in:presence,notes,module,activity'],
            'module_id' => ['nullable', 'exists:modules,id'],
            'format'    => ['required', 'in:pdf,csv'],
        ]);

        $professor   = Auth::user()->professor;
        $modules     = $professor->teachingModules()->with('groups.students.user', 'filiere')->get();
        $moduleIds   = $modules->pluck('id');
        $groups      = $modules->flatMap->groups->unique('id')->values();
        $studentIds  = Student::whereIn('group_id', $groups->pluck('id'))->pluck('id');

        $selectedModule = null;
        if (!empty($data['module_id'])) {
            $selectedModule = Module::with('filiere', 'groups.students.user')->find($data['module_id']);
            $moduleIds  = collect([$data['module_id']]);
            $studentIds = $selectedModule ? Student::whereIn('group_id', $selectedModule->groups->pluck('id'))->pluck('id') : $studentIds;
        }

        // ── Collecter les données ───────────────────────────────────
        $grades = Grade::whereIn('module_id', $moduleIds)->whereIn('student_id', $studentIds)
            ->with('student.user', 'module')->get();

        $sessions = AttendanceSession::where('professor_id', $professor->id)
            ->whereIn('module_id', $moduleIds)->with('records.student.user', 'module')->get();

        $logs = LessonLog::where('professor_id', $professor->id)
            ->whereIn('module_id', $moduleIds)->with('module')->orderBy('date', 'desc')->get();

        $absences = Absence::whereIn('module_id', $moduleIds)->whereIn('student_id', $studentIds)
            ->with('student.user', 'module')->get();

        // ── CSV ─────────────────────────────────────────────────────
        if ($data['format'] === 'csv') {
            return $this->exportCsv($data['type'], $grades, $sessions, $logs, $absences, $professor);
        }

        // ── PDF ─────────────────────────────────────────────────────
        $pdf = Pdf::loadView('pdf.professor-report', [
            'type'       => $data['type'],
            'professor'  => $professor,
            'user'       => Auth::user(),
            'module'     => $selectedModule,
            'grades'     => $grades,
            'sessions'   => $sessions,
            'logs'       => $logs,
            'absences'   => $absences,
            'modules'    => $modules,
            'date'       => now()->format('d/m/Y'),
            'typeLabels' => ['presence' => 'Rapport de Présences', 'notes' => 'Rapport de Notes', 'module' => 'Rapport de Module', 'activity' => 'Rapport d\'Activité'],
        ])->setPaper('a4');

        return $pdf->download('rapport_' . $data['type'] . '_' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportCsv($type, $grades, $sessions, $logs, $absences, $professor)
    {
        $filename = 'rapport_' . $type . '_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($type, $grades, $sessions, $logs, $absences) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            if ($type === 'notes') {
                fputcsv($handle, ['Étudiant', 'Groupe', 'Module', 'CC1', 'CC2', 'Examen', 'Note Finale', 'Statut'], ';');
                foreach ($grades as $g) {
                    fputcsv($handle, [
                        $g->student->user->name,
                        $g->student->group->name ?? '—',
                        $g->module->name,
                        $g->cc1 ?? '',
                        $g->cc2 ?? '',
                        $g->exam ?? '',
                        $g->final_grade ?? '',
                        $g->is_validated ? 'Validée' : 'En attente',
                    ], ';');
                }
            } elseif ($type === 'presence') {
                fputcsv($handle, ['Date', 'Module', 'Présents', 'Absents', 'Total', 'Taux'], ';');
                foreach ($sessions as $s) {
                    $total   = $s->records->count();
                    $present = $s->records->where('is_present', true)->count();
                    fputcsv($handle, [
                        $s->date->format('d/m/Y'),
                        $s->module->name,
                        $present,
                        $total - $present,
                        $total,
                        $total > 0 ? round($present / $total * 100, 1) . '%' : '—',
                    ], ';');
                }
            } elseif ($type === 'activity') {
                fputcsv($handle, ['Date', 'Module', 'Type séance', 'Début', 'Fin', 'Objectif'], ';');
                foreach ($logs as $l) {
                    fputcsv($handle, [
                        $l->date->format('d/m/Y'),
                        $l->module->name,
                        ucfirst($l->session_type),
                        $l->start_time,
                        $l->end_time,
                        $l->objective,
                    ], ';');
                }
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
