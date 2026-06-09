<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$filiereStats = App\Models\Filiere::with('groups.students')->get()->map(function ($fil) {
    return ['name' => $fil->name, 'avg' => 12, 'count' => 5];
});

echo "fNames: " . $filiereStats->pluck('name')->toJson() . "\n";
echo "fAvgs: " . $filiereStats->pluck('avg')->toJson() . "\n";
