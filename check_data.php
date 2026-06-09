<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Student;
use App\Models\Absence;

$student = Student::first();
$absences = Absence::where('student_id', $student->id)->with('module')->get();

// Reproduce the exact controller logic
$absencesByModule = $absences->groupBy('module_id')->map(function ($group) {
    return [
        'module' => optional($group->first()->module)->code ?? optional($group->first()->module)->name ?? 'N/A',
        'count' => $group->count(),
        'justified' => $group->where('is_justified', true)->count(),
        'unjustified' => $group->where('is_justified', false)->count(),
    ];
})->values()->toArray();

echo "absencesByModule JSON:\n";
echo json_encode($absencesByModule, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;

// Check raw is_justified values
echo "\nRaw is_justified values:\n";
foreach ($absences as $a) {
    echo "  id={$a->id} module_id={$a->module_id} is_justified=" . var_export($a->is_justified, true) . PHP_EOL;
}
