#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
═══════════════════════════════════════════════════════════════════
  UPF Portal — Test complet des API REST
  Université Privée de Fès — TW2 Projet de Fin de Module
  
  Auteur   : Test automatisé Python
  Base URL : http://127.0.0.1:8000/api
  Auth     : Laravel Sanctum (Bearer Token)
═══════════════════════════════════════════════════════════════════
"""

import json
import sys
import time
import urllib.request
import urllib.error
from datetime import datetime

# ── Configuration ──────────────────────────────────────────────
BASE_URL = "http://127.0.0.1:8000/api"
CREDENTIALS = [
    {"email": "etudiant1@upf.ma",  "password": "password", "role": "Étudiant"},
    {"email": "mkzadri@upf.ma",    "password": "password", "role": "Professeur"},
    {"email": "admin@upf.ma",      "password": "password", "role": "Administrateur"},
]

# ── Helpers ────────────────────────────────────────────────────
class Colors:
    GREEN  = "\033[92m"
    RED    = "\033[91m"
    YELLOW = "\033[93m"
    BLUE   = "\033[94m"
    CYAN   = "\033[96m"
    BOLD   = "\033[1m"
    END    = "\033[0m"

def print_separator(char="═", width=65):
    print(Colors.BLUE + char * width + Colors.END)

def print_title(title):
    print_separator()
    print(f"{Colors.BOLD}{Colors.CYAN}  {title}{Colors.END}")
    print_separator()

def print_success(msg):
    print(f"  {Colors.GREEN}✅ {msg}{Colors.END}")

def print_error(msg):
    print(f"  {Colors.RED}❌ {msg}{Colors.END}")

def print_info(msg):
    print(f"  {Colors.YELLOW}ℹ  {msg}{Colors.END}")

def print_result(label, value):
    print(f"     {Colors.BOLD}{label:20}{Colors.END}: {value}")

def api_request(method, endpoint, token=None, body=None):
    """Effectue une requête HTTP vers l'API."""
    url = BASE_URL + endpoint
    headers = {
        "Content-Type": "application/json",
        "Accept": "application/json",
    }
    if token:
        headers["Authorization"] = f"Bearer {token}"

    data = json.dumps(body).encode("utf-8") if body else None

    try:
        req = urllib.request.Request(url, data=data, headers=headers, method=method)
        start = time.time()
        with urllib.request.urlopen(req, timeout=10) as resp:
            duration = round((time.time() - start) * 1000, 1)
            raw = resp.read().decode("utf-8")
            return {
                "status": resp.status,
                "body": json.loads(raw) if raw else {},
                "duration_ms": duration,
                "error": None,
            }
    except urllib.error.HTTPError as e:
        duration = round((time.time() - start) * 1000, 1)
        raw = e.read().decode("utf-8")
        try:
            body = json.loads(raw)
        except Exception:
            body = {"raw": raw}
        return {"status": e.code, "body": body, "duration_ms": duration, "error": str(e)}
    except Exception as e:
        return {"status": 0, "body": {}, "duration_ms": 0, "error": str(e)}

def status_emoji(code):
    if 200 <= code < 300: return f"{Colors.GREEN}{code} OK{Colors.END}"
    if 401 == code: return f"{Colors.RED}{code} Unauthorized{Colors.END}"
    if 403 == code: return f"{Colors.RED}{code} Forbidden{Colors.END}"
    if 404 == code: return f"{Colors.YELLOW}{code} Not Found{Colors.END}"
    if 422 == code: return f"{Colors.YELLOW}{code} Validation Error{Colors.END}"
    return f"{Colors.RED}{code}{Colors.END}"

# ══════════════════════════════════════════════════════════════
# TESTS
# ══════════════════════════════════════════════════════════════

results_summary = []

def run_test(name, method, endpoint, token=None, body=None, expected_status=200):
    """Exécute un test et affiche le résultat."""
    r = api_request(method, endpoint, token, body)
    passed = r["status"] == expected_status

    status_str = status_emoji(r["status"])
    print(f"\n  {'🟢' if passed else '🔴'} {Colors.BOLD}{name}{Colors.END}")
    print(f"     {'Méthode':<20}: {Colors.YELLOW}{method}{Colors.END} {endpoint}")
    print(f"     {'Status HTTP':<20}: {status_str}")
    print(f"     {'Durée':<20}: {r['duration_ms']} ms")

    if r["error"]:
        print(f"     {'Erreur':<20}: {Colors.RED}{r['error']}{Colors.END}")

    results_summary.append({
        "name": name,
        "method": method,
        "endpoint": endpoint,
        "status": r["status"],
        "passed": passed,
        "duration_ms": r["duration_ms"],
    })

    return r

# ─────────────────────────────────────────────────────────────
# 1. LOGIN
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 1 — Authentification (POST /api/login)")

tokens = {}
for cred in CREDENTIALS:
    r = run_test(
        f"Login {cred['role']}",
        "POST", "/login",
        body={"email": cred["email"], "password": cred["password"]},
        expected_status=200
    )
    if r["status"] == 200:
        token = r["body"].get("token") or r["body"].get("access_token", "")
        tokens[cred["role"]] = token
        name  = r["body"].get("user", {}).get("name", "—")
        role  = r["body"].get("user", {}).get("role", "—")
        print_result("Nom", name)
        print_result("Rôle", role)
        print_result("Token (tronqué)", token[:40] + "..." if token else "ABSENT")
        print_success(f"Token obtenu pour {cred['role']}")
    else:
        print_error(f"Connexion échouée pour {cred['role']}")
        print_result("Réponse", str(r["body"])[:120])

# ─────────────────────────────────────────────────────────────
# 2. ME — Profil utilisateur connecté
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 2 — Profil utilisateur (GET /api/me)")

for role, token in tokens.items():
    r = run_test(f"Profil {role}", "GET", "/me", token=token)
    if r["status"] == 200:
        u = r["body"]
        print_result("Nom",   u.get("name", "—"))
        print_result("Email", u.get("email", "—"))
        print_result("Rôle",  u.get("role", "—"))

# ─────────────────────────────────────────────────────────────
# 3. NOTES — Consultation des notes
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 3 — Consultation des notes (GET /api/notes)")

for role, token in tokens.items():
    r = run_test(f"Notes — {role}", "GET", "/notes", token=token)
    if r["status"] == 200:
        data = r["body"]
        notes = data if isinstance(data, list) else data.get("data", data.get("notes", []))
        count = len(notes) if isinstance(notes, list) else "N/A"
        print_result("Enregistrements", str(count))
        if isinstance(notes, list) and len(notes) > 0:
            first = notes[0]
            print_result("Exemple module", first.get("module", {}).get("name", "—") if isinstance(first.get("module"), dict) else str(first.get("module_id", "—")))
            print_result("Note finale",   str(first.get("final_grade", "—")))

# Test sans token
r = run_test("Notes sans token (doit refuser)", "GET", "/notes", expected_status=401)
if r["status"] == 401:
    print_success("Accès correctement refusé sans token")

# ─────────────────────────────────────────────────────────────
# 4. EMPLOI DU TEMPS
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 4 — Emploi du temps (GET /api/emploi-du-temps)")

for role, token in tokens.items():
    r = run_test(f"EDT — {role}", "GET", "/emploi-du-temps", token=token)
    if r["status"] == 200:
        data = r["body"]
        schedules = data if isinstance(data, list) else data.get("data", data.get("schedules", []))
        count = len(schedules) if isinstance(schedules, list) else "N/A"
        print_result("Séances trouvées", str(count))
        if isinstance(schedules, list) and len(schedules) > 0:
            first = schedules[0]
            mod  = first.get("module", {}).get("name", "—") if isinstance(first.get("module"), dict) else "—"
            day  = first.get("day_of_week", "—")
            hour = first.get("start_time", "—")
            print_result("Exemple module", mod)
            print_result("Jour",           str(day))
            print_result("Heure début",    str(hour))

# ─────────────────────────────────────────────────────────────
# 5. ABSENCES
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 5 — Absences (GET /api/absences)")

for role, token in tokens.items():
    r = run_test(f"Absences — {role}", "GET", "/absences", token=token)
    if r["status"] == 200:
        data = r["body"]
        absences = data if isinstance(data, list) else data.get("data", data.get("absences", []))
        count = len(absences) if isinstance(absences, list) else "N/A"
        print_result("Absences trouvées", str(count))

# ─────────────────────────────────────────────────────────────
# 6. MODULES
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 6 — Liste des modules (GET /api/modules)")

module_id = None
student_token = tokens.get("Étudiant", "")

r = run_test("Liste modules", "GET", "/modules", token=student_token)
if r["status"] == 200:
    data = r["body"]
    mods = data if isinstance(data, list) else data.get("data", data.get("modules", []))
    count = len(mods) if isinstance(mods, list) else "N/A"
    print_result("Modules trouvés", str(count))
    if isinstance(mods, list) and len(mods) > 0:
        first = mods[0]
        module_id = first.get("id")
        print_result("Exemple",    first.get("name", "—"))
        print_result("Code",       first.get("code", "—"))
        print_result("Semestre",   str(first.get("semester", "—")))

# ─────────────────────────────────────────────────────────────
# 7. MODULE DÉTAIL
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 7 — Détail d'un module (GET /api/modules/{id})")

if module_id:
    r = run_test(f"Détail module ID={module_id}", "GET", f"/modules/{module_id}", token=student_token)
    if r["status"] == 200:
        m = r["body"]
        print_result("Nom",      m.get("name", "—"))
        print_result("Code",     m.get("code", "—"))
        print_result("Année",    str(m.get("year", "—")))
        print_result("Semestre", str(m.get("semester", "—")))
else:
    print_info("Aucun module disponible pour tester le détail")

# ─────────────────────────────────────────────────────────────
# 8. LOGOUT
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 8 — Déconnexion (POST /api/logout)")

for role, token in tokens.items():
    r = run_test(f"Logout {role}", "POST", "/logout", token=token, expected_status=200)
    if r["status"] == 200:
        print_success(f"Token {role} révoqué")

# Vérifier que le token est bien invalidé
if tokens.get("Étudiant"):
    r = run_test("Accès après logout (doit refuser)", "GET", "/me",
                 token=tokens["Étudiant"], expected_status=401)
    if r["status"] == 401:
        print_success("Token correctement invalidé après logout")

# ─────────────────────────────────────────────────────────────
# 9. TESTS DE SÉCURITÉ
# ─────────────────────────────────────────────────────────────
print()
print_title("TEST 9 — Sécurité & Validation")

r = run_test("Login avec mauvais mot de passe", "POST", "/login",
             body={"email": "admin@upf.ma", "password": "mauvais_mdp"},
             expected_status=422)
if r["status"] == 422:
    print_success("Mauvaises credentials correctement rejetées")

r = run_test("Login sans email", "POST", "/login",
             body={"password": "password"},
             expected_status=422)
if r["status"] == 422:
    print_success("Validation champ email obligatoire OK")

r = run_test("Endpoint protégé sans token", "GET", "/notes", expected_status=401)
if r["status"] == 401:
    print_success("Protection Sanctum opérationnelle")

r = run_test("Token invalide", "GET", "/me",
             token="token_totalement_faux_xyz123",
             expected_status=401)
if r["status"] == 401:
    print_success("Token invalide correctement rejeté")

# ══════════════════════════════════════════════════════════════
# RAPPORT FINAL
# ══════════════════════════════════════════════════════════════
print()
print_separator("═")
print(f"{Colors.BOLD}{Colors.CYAN}  RAPPORT FINAL — UPF Portal API Tests{Colors.END}")
print(f"  Exécuté le : {datetime.now().strftime('%d/%m/%Y à %H:%M:%S')}")
print_separator("═")

total   = len(results_summary)
passed  = sum(1 for r in results_summary if r["passed"])
failed  = total - passed
avg_ms  = round(sum(r["duration_ms"] for r in results_summary) / total, 1) if total else 0

print(f"\n  {Colors.BOLD}Résultats :{Colors.END}")
print(f"  {'Total tests':<30}: {Colors.BOLD}{total}{Colors.END}")
print(f"  {'Succès':<30}: {Colors.GREEN}{Colors.BOLD}{passed}{Colors.END}")
print(f"  {'Échecs':<30}: {Colors.RED if failed > 0 else Colors.GREEN}{Colors.BOLD}{failed}{Colors.END}")
print(f"  {'Taux de succès':<30}: {Colors.GREEN if failed == 0 else Colors.YELLOW}{Colors.BOLD}{round(passed/total*100)}%{Colors.END}")
print(f"  {'Durée moyenne':<30}: {avg_ms} ms")

print(f"\n  {Colors.BOLD}Détail par endpoint :{Colors.END}")
print(f"  {'#':<3} {'Endpoint':<35} {'Méthode':<8} {'Status':<8} {'Durée':<10} {'Résultat'}")
print(f"  {'─'*3} {'─'*35} {'─'*8} {'─'*8} {'─'*10} {'─'*8}")

for i, r in enumerate(results_summary, 1):
    icon   = "✅" if r["passed"] else "❌"
    status = f"{r['status']}"
    ep     = r["endpoint"][:33]
    ms     = f"{r['duration_ms']} ms"
    print(f"  {i:<3} {ep:<35} {r['method']:<8} {status:<8} {ms:<10} {icon}")

print()
print_separator("═")
print(f"  {Colors.BOLD}Endpoints documentés :{Colors.END}")
endpoints = [
    ("POST", "/api/login",             "Authentification — obtenir un token Bearer"),
    ("POST", "/api/logout",            "Déconnexion — révoquer le token"),
    ("GET",  "/api/me",                "Profil de l'utilisateur connecté"),
    ("GET",  "/api/notes",             "Notes de l'étudiant (CC1, CC2, Exam, Finale)"),
    ("GET",  "/api/emploi-du-temps",   "Emploi du temps selon le rôle"),
    ("GET",  "/api/absences",          "Absences de l'utilisateur connecté"),
    ("GET",  "/api/modules",           "Liste des modules accessibles"),
    ("GET",  "/api/modules/{id}",      "Détail d'un module par ID"),
]
for method, ep, desc in endpoints:
    color = Colors.GREEN if method == "GET" else Colors.YELLOW
    print(f"  {color}{method:<6}{Colors.END} {ep:<30} — {desc}")

print_separator("═")
print(f"\n  {Colors.BOLD}Framework :{Colors.END} Laravel 12 (PHP 8.2+)")
print(f"  {Colors.BOLD}Auth API   :{Colors.END} Laravel Sanctum (Bearer Token)")
print(f"  {Colors.BOLD}Format     :{Colors.END} JSON")
print(f"  {Colors.BOLD}Base URL   :{Colors.END} {BASE_URL}")
print()

# Exit code
sys.exit(0 if failed == 0 else 1)
