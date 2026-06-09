<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$student = App\Models\Student::first();
$modules = $student->group->modules;

foreach($modules->take(5) as $m) {
    App\Models\Absence::create([
        'student_id' => $student->id,
        'module_id' => $m->id,
        'date' => now()->subDays(rand(1,30)),
        'session_type' => 'cours',
        'is_justified' => rand(0,1)
    ]);
    App\Models\Absence::create([
        'student_id' => $student->id,
        'module_id' => $m->id,
        'date' => now()->subDays(rand(1,30)),
        'session_type' => 'td',
        'is_justified' => 0
    ]);
}
echo "Absences created.\n";
