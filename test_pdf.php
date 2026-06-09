<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$materials = App\Models\CourseMaterial::with('module.filiere', 'professor.user')->get();
echo "Total materials: " . $materials->count() . PHP_EOL;
echo str_repeat('-', 60) . PHP_EOL;

foreach ($materials as $m) {
    try {
        $pdf = Barryvdh\DomPDF\Facade\Pdf::loadView('student.pdf.material', ['material' => $m]);
        $size = strlen($pdf->output());
        echo "OK  | " . str_pad($m->title, 40) . " | " . number_format($size) . " bytes" . PHP_EOL;
    } catch (\Throwable $e) {
        echo "ERR | " . str_pad($m->title, 40) . " | " . $e->getMessage() . PHP_EOL;
    }
}
echo str_repeat('-', 60) . PHP_EOL;
echo "Done!" . PHP_EOL;
