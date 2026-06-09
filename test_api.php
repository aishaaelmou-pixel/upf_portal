<?php
/**
 * ═══════════════════════════════════════════════════════════════════
 *  UPF Portal — Test complet des API REST (équivalent Python)
 *  Université Privée de Fès — TW2 Projet de Fin de Module
 *  Exécution : php test_api.php
 * ═══════════════════════════════════════════════════════════════════
 */

$BASE_URL = 'http://127.0.0.1:8000/api';

$CREDENTIALS = [
    ['email' => 'etudiant1@upf.ma',  'password' => 'password', 'role' => 'Étudiant'],
    ['email' => 'mkzadri@upf.ma',    'password' => 'password', 'role' => 'Professeur'],
    ['email' => 'admin@upf.ma',      'password' => 'password', 'role' => 'Administrateur'],
];

// ── Couleurs terminal ───────────────────────────────────────
define('GREEN',  "\033[92m");
define('RED',    "\033[91m");
define('YELLOW', "\033[93m");
define('BLUE',   "\033[94m");
define('CYAN',   "\033[96m");
define('BOLD',   "\033[1m");
define('RESET',  "\033[0m");

function sep(string $c = '═', int $w = 65): void {
    echo BLUE . str_repeat($c, $w) . RESET . PHP_EOL;
}
function title(string $t): void {
    sep(); echo BOLD . CYAN . "  $t" . RESET . PHP_EOL; sep();
}
function ok(string $m): void  { echo "  " . GREEN . "✅ $m" . RESET . PHP_EOL; }
function err(string $m): void { echo "  " . RED   . "❌ $m" . RESET . PHP_EOL; }
function info(string $m): void{ echo "  " . YELLOW . "ℹ  $m" . RESET . PHP_EOL; }
function row(string $l, string $v): void {
    printf("     %-20s: %s\n", $l, $v);
}

// ── HTTP helper ─────────────────────────────────────────────
$results = [];

function api(string $method, string $endpoint, ?string $token = null, ?array $body = null): array {
    global $BASE_URL;
    $url = $BASE_URL . $endpoint;

    $headers = ["Content-Type: application/json", "Accept: application/json"];
    if ($token) $headers[] = "Authorization: Bearer $token";

    $ctx = stream_context_create([
        'http' => [
            'method'        => $method,
            'header'        => implode("\r\n", $headers),
            'content'       => $body ? json_encode($body) : null,
            'ignore_errors' => true,
            'timeout'       => 10,
        ]
    ]);

    $start = microtime(true);
    $raw   = @file_get_contents($url, false, $ctx);
    $ms    = round((microtime(true) - $start) * 1000, 1);

    $status = 0;
    if (isset($http_response_header)) {
        preg_match('/HTTP\/\d\.\d (\d+)/', $http_response_header[0], $m);
        $status = (int) ($m[1] ?? 0);
    }

    $data = $raw ? json_decode($raw, true) : [];
    return ['status' => $status, 'body' => $data ?? [], 'ms' => $ms];
}

function test(string $name, string $method, string $endpoint,
              ?string $token = null, ?array $body = null, int $expect = 200): array {
    global $results;

    $r      = api($method, $endpoint, $token, $body);
    $passed = $r['status'] === $expect;
    $icon   = $passed ? '🟢' : '🔴';

    $sc = $passed ? GREEN : RED;
    echo PHP_EOL;
    echo "  $icon " . BOLD . $name . RESET . PHP_EOL;
    printf("     %-20s: %s%s %s%s\n", 'Méthode', YELLOW, $method, $endpoint, RESET);
    printf("     %-20s: %s%d%s\n",    'Status HTTP', $sc, $r['status'], RESET);
    printf("     %-20s: %s ms\n",     'Durée', $r['ms']);

    $results[] = ['name' => $name, 'method' => $method, 'endpoint' => $endpoint,
                  'status' => $r['status'], 'passed' => $passed, 'ms' => $r['ms']];
    return $r;
}

// ══════════════════════════════════════════════════════════════
// TESTS
// ══════════════════════════════════════════════════════════════

echo PHP_EOL;
$tokens = [];

// ── 1. LOGIN ─────────────────────────────────────────────────
title("TEST 1 — Authentification  POST /api/login");

foreach ($CREDENTIALS as $cred) {
    $r = test("Login {$cred['role']}", 'POST', '/login',
              body: ['email' => $cred['email'], 'password' => $cred['password']]);
    if ($r['status'] === 200) {
        $token = $r['body']['token'] ?? $r['body']['access_token'] ?? '';
        $tokens[$cred['role']] = $token;
        $name = $r['body']['user']['name'] ?? '—';
        $role = $r['body']['user']['role'] ?? '—';
        row('Nom',            $name);
        row('Rôle',           $role);
        row('Token (tronqué)', substr($token, 0, 40) . '...');
        ok("Token obtenu pour {$cred['role']}");
    } else {
        err("Connexion échouée — " . ($r['body']['message'] ?? 'Erreur inconnue'));
    }
}

// ── 2. ME ────────────────────────────────────────────────────
title("TEST 2 — Profil utilisateur  GET /api/me");

foreach ($tokens as $role => $token) {
    $r = test("Profil $role", 'GET', '/me', $token);
    if ($r['status'] === 200) {
        row('Nom',   $r['body']['name']  ?? '—');
        row('Email', $r['body']['email'] ?? '—');
        row('Rôle',  $r['body']['role']  ?? '—');
    }
}

// ── 3. NOTES ─────────────────────────────────────────────────
title("TEST 3 — Consultation des notes  GET /api/notes");

// Notes : réservé aux étudiants (403 pour prof/admin = comportement correct)
$r = test("Notes — Étudiant",      'GET', '/notes', $tokens['Étudiant'] ?? '', expect: 200);
if ($r['status'] === 200) {
    $notes = is_array($r['body']) && isset($r['body'][0])
           ? $r['body']
           : ($r['body']['data'] ?? $r['body']['notes'] ?? []);
    $count = count((array)$notes);
    row('Enregistrements', (string)$count);
    if ($count > 0) {
        $first = (array)$notes[0];
        $mod   = is_array($first['module'] ?? null)
               ? ($first['module']['name'] ?? '—')
               : (string)($first['module_id'] ?? '—');
        row('Ex. module',    $mod);
        row('Note finale',   (string)($first['final_grade'] ?? '—'));
    }
}

$r = test("Notes — Professeur (réservé étudiant → 403)", 'GET', '/notes',
          $tokens['Professeur'] ?? '', expect: 403);
if ($r['passed']) ok("Accès correctement restreint aux étudiants");

$r = test("Notes — Admin (réservé étudiant → 403)", 'GET', '/notes',
          $tokens['Administrateur'] ?? '', expect: 403);
if ($r['passed']) ok("Accès correctement restreint aux étudiants");

$r = test("Notes sans token (doit→401)", 'GET', '/notes', expect: 401);
if ($r['passed']) ok("Accès correctement refusé sans token");

// ── 4. EDT ───────────────────────────────────────────────────
title("TEST 4 — Emploi du temps  GET /api/emploi-du-temps");

foreach ($tokens as $role => $token) {
    $r = test("EDT — $role", 'GET', '/emploi-du-temps', $token);
    if ($r['status'] === 200) {
        $scheds = is_array($r['body']) && isset($r['body'][0])
                ? $r['body']
                : ($r['body']['data'] ?? $r['body']['schedules'] ?? []);
        $count = count((array)$scheds);
        row('Séances trouvées', (string)$count);
        if ($count > 0) {
            $f = (array)$scheds[0];
            $mn = is_array($f['module'] ?? null) ? ($f['module']['name'] ?? '—') : '—';
            row('Exemple module', $mn);
            row('Jour',           (string)($f['day_of_week']  ?? '—'));
            row('Heure début',    (string)($f['start_time']   ?? '—'));
        }
    }
}

// ── 5. ABSENCES ──────────────────────────────────────────────
title("TEST 5 — Absences  GET /api/absences");

foreach ($tokens as $role => $token) {
    $r = test("Absences — $role", 'GET', '/absences', $token);
    if ($r['status'] === 200) {
        $abs = is_array($r['body']) && isset($r['body'][0])
             ? $r['body']
             : ($r['body']['data'] ?? $r['body']['absences'] ?? []);
        row('Absences trouvées', (string)count((array)$abs));
    }
}

// ── 6. MODULES ───────────────────────────────────────────────
title("TEST 6 — Liste des modules  GET /api/modules");

$moduleId = null;
$sToken   = $tokens['Étudiant'] ?? '';

$r = test("Liste modules", 'GET', '/modules', $sToken);
if ($r['status'] === 200) {
    $mods = is_array($r['body']) && isset($r['body'][0])
          ? $r['body']
          : ($r['body']['data'] ?? $r['body']['modules'] ?? []);
    $count = count((array)$mods);
    row('Modules trouvés', (string)$count);
    if ($count > 0) {
        $f = (array)$mods[0];
        $moduleId = $f['id'] ?? null;
        row('Exemple',   $f['name']     ?? '—');
        row('Code',      $f['code']     ?? '—');
        row('Semestre',  (string)($f['semester'] ?? '—'));
    }
}

// ── 7. MODULE DÉTAIL ─────────────────────────────────────────
title("TEST 7 — Détail d'un module  GET /api/modules/{id}");

if ($moduleId) {
    $r = test("Détail module ID=$moduleId", 'GET', "/modules/$moduleId", $sToken);
    if ($r['status'] === 200) {
        row('Nom',      $r['body']['name']     ?? '—');
        row('Code',     $r['body']['code']     ?? '—');
        row('Année',    (string)($r['body']['year']     ?? '—'));
        row('Semestre', (string)($r['body']['semester'] ?? '—'));
    }
} else {
    info("Aucun module disponible pour tester le détail");
}

// ── 8. LOGOUT ────────────────────────────────────────────────
title("TEST 8 — Déconnexion  POST /api/logout");

foreach ($tokens as $role => $token) {
    $r = test("Logout $role", 'POST', '/logout', $token);
    if ($r['status'] === 200) ok("Token $role révoqué");
}

// Vérifier invalidation token
if ($sToken) {
    $r = test("Accès après logout (doit→401)", 'GET', '/me', $sToken, expect: 401);
    if ($r['status'] === 401) ok("Token correctement invalidé après logout ✓");
}

// ── 9. SÉCURITÉ ──────────────────────────────────────────────
title("TEST 9 — Sécurité & Validation");

$r = test("Mauvais mot de passe",   'POST', '/login',
          body: ['email'=>'admin@upf.ma','password'=>'mauvais'], expect: 422);
if ($r['status'] === 422) ok("Mauvaises credentials correctement rejetées");

$r = test("Login sans email",       'POST', '/login',
          body: ['password'=>'password'], expect: 422);
if ($r['status'] === 422) ok("Validation champ email obligatoire OK");

$r = test("Endpoint sans token",    'GET', '/notes', expect: 401);
if ($r['status'] === 401) ok("Protection Sanctum opérationnelle");

$r = test("Token invalide",         'GET', '/me',
          token: 'token_totalement_faux_xyz', expect: 401);
if ($r['status'] === 401) ok("Token invalide correctement rejeté");

// ══════════════════════════════════════════════════════════════
// RAPPORT FINAL
// ══════════════════════════════════════════════════════════════
echo PHP_EOL;
sep();
echo BOLD . CYAN . "  RAPPORT FINAL — UPF Portal API Tests" . RESET . PHP_EOL;
echo "  Exécuté le : " . date('d/m/Y à H:i:s') . PHP_EOL;
sep();

$total  = count($results);
$passed = array_sum(array_column($results, 'passed'));
$failed = $total - $passed;
$avgMs  = $total > 0 ? round(array_sum(array_column($results, 'ms')) / $total, 1) : 0;
$rate   = $total > 0 ? round($passed / $total * 100) : 0;

echo PHP_EOL;
echo "  " . BOLD . "Résultats :" . RESET . PHP_EOL;
printf("  %-30s: %s\n", "Total tests",     BOLD . $total . RESET);
printf("  %-30s: %s\n", "Succès",          GREEN . BOLD . $passed . RESET);
printf("  %-30s: %s\n", "Échecs",          ($failed > 0 ? RED : GREEN) . BOLD . $failed . RESET);
printf("  %-30s: %s\n", "Taux de succès",  ($failed == 0 ? GREEN : YELLOW) . BOLD . "$rate%" . RESET);
printf("  %-30s: %s ms\n", "Durée moyenne", $avgMs);

echo PHP_EOL . "  " . BOLD . "Détail par endpoint :" . RESET . PHP_EOL;
printf("  %-3s %-35s %-8s %-8s %-10s %s\n", '#', 'Endpoint', 'Méthode', 'Status', 'Durée', 'Résultat');
echo "  " . str_repeat('─', 75) . PHP_EOL;

foreach ($results as $i => $r) {
    $icon = $r['passed'] ? '✅' : '❌';
    $ep   = substr($r['endpoint'], 0, 33);
    printf("  %-3d %-35s %-8s %-8d %-10s %s\n",
        $i + 1, $ep, $r['method'], $r['status'], $r['ms'] . ' ms', $icon);
}

echo PHP_EOL;
sep();
echo "  " . BOLD . "Endpoints documentés :" . RESET . PHP_EOL;
$eps = [
    ['POST', '/api/login',           'Authentification — obtenir un token Bearer'],
    ['POST', '/api/logout',          'Déconnexion — révoquer le token'],
    ['GET',  '/api/me',              'Profil de l\'utilisateur connecté'],
    ['GET',  '/api/notes',           'Notes (CC1, CC2, Exam, Finale)'],
    ['GET',  '/api/emploi-du-temps', 'Emploi du temps selon le rôle'],
    ['GET',  '/api/absences',        'Absences de l\'utilisateur'],
    ['GET',  '/api/modules',         'Liste des modules accessibles'],
    ['GET',  '/api/modules/{id}',    'Détail d\'un module par ID'],
];
foreach ($eps as [$m, $ep, $desc]) {
    $c = $m === 'GET' ? GREEN : YELLOW;
    printf("  %s%-7s%s %-32s — %s\n", $c, $m, RESET, $ep, $desc);
}

sep();
echo PHP_EOL . "  " . BOLD . "Framework :" . RESET . " Laravel 12 (PHP 8.2+)" . PHP_EOL;
echo "  " . BOLD . "Auth API   :" . RESET . " Laravel Sanctum (Bearer Token)" . PHP_EOL;
echo "  " . BOLD . "Format     :" . RESET . " JSON" . PHP_EOL;
echo "  " . BOLD . "Base URL   :" . RESET . " $BASE_URL" . PHP_EOL . PHP_EOL;

exit($failed > 0 ? 1 : 0);
