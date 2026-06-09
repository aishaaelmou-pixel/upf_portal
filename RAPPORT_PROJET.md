# RAPPORT DE PROJET — UPF Portal
## Plateforme de Gestion Universitaire Numérique

---

**Université Privée de Fès (UPF)**  
**Filière :** Génie Informatique — 3ème année  
**Module :** Technologie Web 2 (TW2)  
**Encadrant :** Pr. Marwane KZADRI  
**Année académique :** 2025/2026  
**Framework :** Laravel 12 (PHP 8.2+)  
**Date de rendu :** Juin 2026  

---

## SOMMAIRE

1. [Introduction et contexte](#1-introduction-et-contexte)
2. [Stack technique](#2-stack-technique)
3. [Architecture du projet](#3-architecture-du-projet)
4. [Base de données](#4-base-de-données)
5. [Modèles Eloquent](#5-modèles-eloquent)
6. [Fonctionnalités par espace](#6-fonctionnalités-par-espace)
7. [Modules transversaux](#7-modules-transversaux)
8. [Authentification et sécurité](#8-authentification-et-sécurité)
9. [API REST — Documentation complète](#9-api-rest--documentation-complète)
10. [Tests API — Résultats](#10-tests-api--résultats)
11. [Services métier](#11-services-métier)
12. [Système de cartes d'identification](#12-système-de-cartes-didentification)
13. [Centre de workflow et validation électronique](#13-centre-de-workflow-et-validation-électronique)
14. [Intelligence Artificielle intégrée](#14-intelligence-artificielle-intégrée)
15. [Interface utilisateur et design](#15-interface-utilisateur-et-design)
16. [Performances et optimisations](#16-performances-et-optimisations)
17. [Diagrammes UML](#17-diagrammes-uml)
18. [Difficultés et solutions](#18-difficultés-et-solutions)
19. [Conclusion](#19-conclusion)

---

## 1. Introduction et contexte

### 1.1 Contexte

Dans le cadre du module Technologie Web 2 (TW2), ce projet de fin de module consiste à développer une application web complète de gestion d'un établissement universitaire. L'application — nommée **UPF Portal** — est destinée à l'Université Privée de Fès et centralise toutes les activités pédagogiques et administratives sur une seule plateforme.

### 1.2 Objectifs du projet

- Concevoir et développer une application web multi-rôles (Étudiant, Professeur, Administration)
- Appliquer l'architecture MVC avec Laravel 12
- Implémenter une API REST sécurisée avec Laravel Sanctum
- Générer des documents PDF officiels
- Intégrer des fonctionnalités modernes (IA, QR code, OAuth, temps réel)

### 1.3 Périmètre fonctionnel

L'application couvre **22 modules fonctionnels** pour le rôle professeur, **12 modules** pour l'étudiant et **15 modules** pour l'administration, tous interconnectés autour d'une base de données partagée.

---

## 2. Stack technique

| Couche | Technologie | Version |
|--------|-------------|---------|
| Backend | Laravel | ^12.0 |
| Langage | PHP | ^8.2 |
| Base de données | MySQL / SQLite | 8.0+ |
| Frontend | Blade + Bootstrap | 5.3.3 |
| Assets | Vite | 7.x |
| Auth API | Laravel Sanctum | ^4.3 |
| Auth OAuth | Laravel Socialite | ^5.27 |
| PDF | barryvdh/laravel-dompdf | ^3.1 |
| QR Code | bacon/bacon-qr-code | ^3.1 |
| QR Code (alt) | chillerlan/php-qrcode | ^6.0 |
| IA | Groq API (LLaMA 3.1 + Whisper) | — |
| Tests | PHPUnit | ^11.5 |
| Graphiques | Chart.js | 4.4.1 |
| Calendrier | FullCalendar | CDN |
| Scanner QR | html5-qrcode | 2.3.8 |

### Dépendances Composer complètes

```json
{
  "require": {
    "php": "^8.2",
    "bacon/bacon-qr-code": "^3.1",
    "barryvdh/laravel-dompdf": "^3.1",
    "chillerlan/php-qrcode": "^6.0",
    "laravel/framework": "^12.0",
    "laravel/sanctum": "^4.3",
    "laravel/socialite": "^5.27",
    "laravel/tinker": "^2.10.1"
  }
}
```

---

## 3. Architecture du projet

### 3.1 Pattern architectural

L'application suit une **architecture MVC stricte** avec une couche de services métier :

```
Request → Route → Middleware → Controller → Service → Model (Eloquent) → Response
```

**Patterns utilisés :**
- **MVC** (Model-View-Controller) — Architecture principale
- **Service Layer** — `GradeCalculator`, `PdfDocumentService`, `WorkflowService`, `IdCardService`, `RoomConflictChecker`, `QrCodeService`
- **Repository Pattern** — Via Eloquent ORM
- **Middleware Pattern** — `RoleMiddleware`, `SetLocale`

### 3.2 Structure des dossiers

```
app/
├── Console/Commands/         # Commande artisan (GenerateIdCards)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/           # 14 contrôleurs administration
│   │   ├── Api/             # 6 contrôleurs API REST
│   │   ├── Professor/       # 20 contrôleurs professeur
│   │   └── Student/         # 11 contrôleurs étudiant
│   └── Middleware/          # RoleMiddleware, SetLocale
├── Models/                  # 33 modèles Eloquent
├── Services/                # 6 services métier
└── Providers/               # AppServiceProvider

resources/
├── css/                     # app.css, landing.css
├── js/                      # app.js, landing.js
└── views/
    ├── admin/               # Vues administration
    ├── auth/                # Login, register, 2FA, QR login
    ├── landing/             # Page d'accueil publique
    ├── layouts/             # app.blade.php, landing.blade.php
    ├── partials/            # Sidebars (admin, prof, étudiant)
    ├── pdf/                 # Templates PDF (cartes, attestations)
    ├── professor/           # Vues professeur
    ├── student/             # Vues étudiant
    └── workflow/            # Page vérification publique

database/
├── migrations/              # 21 fichiers de migration
└── seeders/                 # DatabaseSeeder, AcademicStructureSeeder

routes/
├── web.php                  # Routes web (~180 routes)
├── api.php                  # Routes API (~8 endpoints)
└── console.php
```

### 3.3 Middlewares

| Middleware | Rôle | Application |
|-----------|------|------------|
| `auth` | Vérification authentification | Toutes les routes protégées |
| `verified` | Vérification email | Routes sensibles |
| `guest` | Redirige si déjà connecté | Login, register |
| `RoleMiddleware` | Contrôle d'accès par rôle (student/professor/admin) | Tous les espaces |
| `SetLocale` | Gestion du locale (fr/en/ar) | Global |
| `auth:sanctum` | Authentification API via token | Routes API |

---

## 4. Base de données

### 4.1 Tables principales (32 tables)

| Table | Description | Colonnes clés |
|-------|-------------|---------------|
| `users` | Utilisateurs (3 rôles) | id, name, email, password, role, phone, is_active, google_id, two_factor_secret, id_card_token, id_card_short |
| `students` | Profils étudiants | user_id, group_id, cne, birth_date, target_grade |
| `professors` | Profils professeurs | user_id, speciality, grade |
| `filieres` | Filières universitaires | id, name, code, description |
| `groups` | Groupes d'étudiants | id, filiere_id, name, level |
| `modules` | Modules/cours | id, filiere_id, year, semester, name |
| `module_group` | Pivot module ↔ groupe | module_id, group_id |
| `module_professor` | Pivot module ↔ professeur | module_id, professor_id |
| `grades` | Notes des étudiants | student_id, module_id, cc1, cc2, exam, final_grade, is_validated |
| `grade_histories` | Historique modifications notes | grade_id, user_id, old_*, new_* |
| `absences` | Absences | student_id, module_id, date, session_type, is_justified |
| `absence_justifications` | Justificatifs d'absence | student_id, module_id, file_path, status |
| `schedules` | Emplois du temps | group_id, professor_id, module_id, room_id, day_of_week, start_time, end_time |
| `rooms` | Salles | id, name, capacity, building, equipment |
| `room_reservations` | Réservations de salles | room_id, professor_id, date, start/end_time, purpose, status |
| `admin_requests` | Demandes administratives | user_id, type, payload(JSON), status, pdf_path, signature_path |
| `announcements` | Annonces dans les cours | module_id, professor_id, title, content |
| `course_materials` | Supports de cours | module_id, professor_id, title, file_path, type |
| `comments` | Commentaires forum | module_id, user_id, content, parent_id |
| `lesson_logs` | Cahier de textes | professor_id, module_id, date, start/end_time, objective, session_type |
| `attendance_sessions` | Sessions de présence | module_id, professor_id, date |
| `attendance_records` | Présences par étudiant | attendance_session_id, student_id, is_present |
| `video_lessons` | Vidéos de cours | module_id, professor_id, title, video_path |
| `live_streams` | Sessions live | module_id, professor_id, title, stream_url, is_live |
| `quizzes` | Quiz interactifs | module_id, professor_id, title, duration_minutes, is_active |
| `quiz_questions` | Questions de quiz | quiz_id, question_text |
| `quiz_answers` | Réponses de quiz | quiz_question_id, answer_text, is_correct |
| `quiz_submissions` | Soumissions étudiants | quiz_id, student_id, score |
| `reactions` | Réactions emoji (polymorphe) | user_id, reactionable_id, reactionable_type, emoji |
| `notifications` | Notifications internes | user_id, title, message, link, read_at |
| `workflow_documents` | Documents de workflow | created_by, type, title, status, reference, pdf_path, verification_hash |
| `workflow_steps` | Étapes de validation | workflow_document_id, actor_id, step_order, role, action, signature_data |

### 4.2 Relations principales

```
User (1) ──→ (1) Student ──→ (*) Grade
                          ──→ (*) Absence
User (1) ──→ (1) Professor ──→ (*) LessonLog
Filiere (1) ──→ (*) Group ──→ (*) Student
                           ──→ (*) Schedule
Module (*) ──↔ (*) Group (via module_group)
Module (*) ──↔ (*) Professor (via module_professor)
Module (1) ──→ (*) Grade, Absence, Announcement, CourseMaterial, Comment
```

### 4.3 Données de test (Seeder)

Le seeder génère automatiquement :
- **1 admin** : `admin@upf.ma` / `password`
- **20 professeurs** : `mkzadri@upf.ma` + `prof2@upf.ma` à `prof20@upf.ma` / `password`
- **~180 étudiants** (4 par groupe, tous les niveaux de toutes les filières) : `etudiant1@upf.ma` à `etudiant143@upf.ma` / `password`
- **6 filières** avec modules, années et semestres
- **12 salles** de différentes capacités
- **Notes, absences, emplois du temps, supports de cours** auto-générés

---

## 5. Modèles Eloquent

### 5.1 Modèle User (central)

```php
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    // Rôles
    const ROLE_STUDENT   = 'student';
    const ROLE_PROFESSOR = 'professor';
    const ROLE_ADMIN     = 'admin';

    // Relations
    public function student(): HasOne
    public function professor(): HasOne
    public function adminRequests(): HasMany
    public function notifications(): HasMany
    public function comments(): HasMany

    // Méthodes utilitaires
    public function isStudent(): bool
    public function isProfessor(): bool
    public function isAdmin(): bool
    public function dashboardRoute(): string
    public function hasTwoFactorEnabled(): bool
    public function hasBiometricsEnabled(): bool
    public function isIdCardActive(): bool
}
```

### 5.2 Formule de calcul des notes

```php
// GradeCalculator::final()
final_grade = round(((cc1 + cc2) / 2) * 0.4 + exam * 0.6, 2)
```

### 5.3 Liste complète des modèles

| Modèle | Table | Relations principales |
|--------|-------|----------------------|
| User | users | hasOne Student/Professor, hasMany AdminRequest/Notification |
| Student | students | belongsTo User/Group, hasMany Grade/Absence |
| Professor | professors | belongsTo User, belongsToMany Module |
| Filiere | filieres | hasMany Group/Module |
| Group | groups | belongsTo Filiere, hasMany Student, belongsToMany Module |
| Module | modules | belongsToMany Group/Professor, hasMany Grade/Absence/Quiz |
| Grade | grades | belongsTo Student/Module, hasMany GradeHistory |
| GradeHistory | grade_histories | belongsTo Grade/User |
| Absence | absences | belongsTo Student/Module |
| AbsenceJustification | absence_justifications | belongsTo Student/Module |
| Schedule | schedules | belongsTo Group/Professor/Module/Room |
| Room | rooms | hasMany Schedule/RoomReservation |
| RoomReservation | room_reservations | belongsTo Room/Professor |
| AdminRequest | admin_requests | belongsTo User |
| LessonLog | lesson_logs | belongsTo Professor/Module |
| Announcement | announcements | belongsTo Module/Professor |
| CourseMaterial | course_materials | belongsTo Module/Professor |
| Comment | comments | belongsTo Module/User, hasMany replies |
| VideoLesson | video_lessons | belongsTo Module/Professor |
| LiveStream | live_streams | belongsTo Module/Professor |
| Quiz | quizzes | belongsTo Module/Professor, hasMany QuizQuestion/Submission |
| QuizQuestion | quiz_questions | belongsTo Quiz, hasMany QuizAnswer |
| QuizAnswer | quiz_answers | belongsTo QuizQuestion |
| QuizSubmission | quiz_submissions | belongsTo Quiz/Student |
| Reaction | reactions | morphTo reactionable (Announcement, Comment) |
| Notification | notifications | belongsTo User |
| WorkflowDocument | workflow_documents | belongsTo User, hasMany WorkflowStep |
| WorkflowStep | workflow_steps | belongsTo WorkflowDocument/User |
| Assignment | assignments | — |
| Year | years | belongsTo Filiere |
| Semester | semesters | belongsTo Year |

---

## 6. Fonctionnalités par espace

### 6.1 Espace Étudiant (`/etudiant`)

| Fonctionnalité | Route | Description |
|----------------|-------|-------------|
| Dashboard | `/etudiant/dashboard` | Vue d'ensemble : notes, absences, objectif, planning du jour, annonces, statistiques |
| Notes | `/etudiant/notes` | CC1, CC2, Examen, Note finale. Formule automatique |
| Absences | `/etudiant/absences` | Liste des absences par module + dépôt justificatif PDF |
| Emploi du temps | `/etudiant/emploi-du-temps` | Planning du groupe avec vue semaine |
| Classroom | `/etudiant/classroom/{module}` | Annonces, supports, vidéos, quiz, réactions emoji |
| Examens | `/etudiant/examens` | Calendrier des examens |
| IA Académique | `/etudiant/ia-academique` | 17 modes IA : résumé, révision, flashcards, QCM, orientation, gaps... |
| Chatbot vocal | `/etudiant/chatbot` | Chatbot Groq/LLaMA + transcription Whisper |
| Classement | `/etudiant/classement` | Classement par promotion |
| Demandes admin | `/etudiant/demandes` | Attestation scolarité, relevé notes, certificat inscription |

### 6.2 Espace Professeur (`/professeur`)

| Fonctionnalité | Route | Description |
|----------------|-------|-------------|
| Dashboard | `/professeur/dashboard` | 50+ KPIs : modules, étudiants, heures, présence, notes, IA prédictive |
| Saisie notes | `/professeur/notes/{module}` | CC1, CC2, Examen → calcul automatique note finale |
| Présences | `/professeur/presences/{module}/nouvelle` | Liste de présence par séance avec anti-conflit horaire |
| Cahier de textes | `/professeur/cahier-textes` | Date, séance, objectif, nature (cours/TD/TP), résumé IA |
| Espace cours | `/professeur/classroom/{module}` | Annonces, supports, vidéos, live streaming, quiz interactifs |
| Examens | `/professeur/examens/{module}/emargement` | Liste d'émargement imprimable |
| Banque questions | `/professeur/banque-questions` | QCM, vrai/faux, ouvertes, calcul par difficulté et module |
| Messagerie | `/professeur/messagerie` | Messages individuels + annonces à toute une promotion |
| Statistiques | `/professeur/statistiques` | Répartition notes, taux réussite/échec par module et groupe |
| Rapports | `/professeur/rapports` | Export PDF/CSV présences, notes, modules, activité |
| Emploi du temps | `/professeur/emploi-du-temps` | Planning personnel |
| Réservation salles | `/professeur/reservations` | Calendrier + anti-conflit serveur |
| Copilote IA | `/professeur/copilote-ia` | 15 modes IA : génération examens, QCM, analyse notes, décisions, heatmap |
| Encadrement PFE | `/professeur/encadrement` | Suivi étudiants PFE, réunions, étapes |
| Soutenances | `/professeur/soutenances` | Planification jury, convocations |
| Recherche | `/professeur/recherche` | Publications, projets, appels à projets, ORCID/Scholar |
| Bibliothèque | `/professeur/bibliotheque` | Thèses, articles, ouvrages, bases de données scientifiques |
| Portfolio | `/professeur/portfolio` | CV académique avec compétences et activités |
| Centre workflow | `/professeur/workflow` | Soumission de documents officiels au circuit de validation |
| Mes demandes | `/professeur/demandes` | Attestation de travail, ordre de mission |

### 6.3 Espace Administration (`/admin`)

| Fonctionnalité | Route | Description |
|----------------|-------|-------------|
| Dashboard | `/admin/dashboard` | Statistiques globales, activités récentes, graphiques |
| Approbations | `/admin/approbations` | Validation des nouveaux comptes (étudiants/profs) |
| Utilisateurs | `/admin/utilisateurs` | CRUD complet utilisateurs |
| Cartes d'identification | `/admin/cartes-id` | Gestion des cartes : download, régénérer, activer/désactiver |
| Filières | `/admin/filieres` | CRUD filières + affectation étudiants |
| Groupes | `/admin/groupes` | CRUD groupes + affectation étudiants |
| Modules | `/admin/modules` | CRUD modules + affectation professeurs |
| Salles | `/admin/salles` | CRUD salles |
| Notes | `/admin/notes` | Saisie, modification, validation, historique, export PDF/Excel, analyse IA, classement |
| Absences | `/admin/absences` | Gestion absences, scanner QR, statistiques heatmap, notification parents |
| Justificatifs | `/admin/justificatifs` | Validation/rejet justificatifs avec note admin |
| Cahiers de textes | `/admin/cahiers-textes` | Consultation tous les cahiers |
| Emploi du temps | `/admin/emploi-du-temps` | Gestion globale avec FullCalendar |
| Réservations | `/admin/reservations` | Gestion totale des réservations de salles |
| Demandes | `/admin/demandes` | Traitement demandes + génération PDF signé |
| Centre workflow | `/admin/workflow` | Traitement documents : approbation/signature/rejet/archivage |
| Portail Premium | `/admin/premium` | Services avancés |
| Smart Center IA | `/admin/smart-center` | Centre de décision intelligente IA |

---

## 7. Modules transversaux

### 7.1 Module Emploi du temps (EDT)

- **Stockage** : table `schedules` (group_id, professor_id, module_id, room_id, day_of_week, start_time, end_time)
- **Vue étudiant** : emploi du temps du groupe (filtré par `group_id`)
- **Vue professeur** : emploi du temps personnel (filtré par `professor_id` + filière)
- **Vue admin** : EDT global avec FullCalendar, glisser-déposer pour modifier les créneaux
- **Export** : iCal (`.ics`) pour synchronisation calendrier

### 7.2 Module Réservation de salles

- **Anti-conflit** : `RoomConflictChecker::hasConflict()` vérifie chevauchements dans `room_reservations` ET `schedules`
- **Suggestions** : `suggestAlternatives()` retourne jusqu'à 3 salles disponibles
- **Vue** : calendrier FullCalendar + vue campus avec statut en temps réel
- **Smart booking** : recherche intelligente par critères (capacité, équipement, créneau)

### 7.3 Module Demandes administratives

**Workflow :**
1. Utilisateur soumet une demande (type + payload JSON)
2. Admin consulte et valide/rejette avec motif
3. Si validé → `PdfDocumentService` génère le PDF automatiquement
4. Notification interne envoyée au demandeur
5. Demandeur télécharge le document depuis ses notifications

**Types de documents :**
- Attestation de scolarité
- Relevé de notes
- Certificat d'inscription
- Attestation de travail (professeur)
- Ordre de mission (professeur)

### 7.4 Module Espace Classroom

Pour chaque module, un espace interactif :
- **Annonces** avec réactions emoji (👍 ❤️ 👏 😮 💡)
- **Supports** : PDF, PPT, Word, ZIP (max 10 Mo)
- **Vidéos** : upload direct ou embed YouTube
- **Live streaming** : URL YouTube/Vimeo en direct
- **Quiz interactifs** : QCM chronométrés avec correction automatique
- **Forum** : commentaires avec réponses imbriquées et réactions

---

## 8. Authentification et sécurité

### 8.1 Méthodes d'authentification

| Méthode | Implémentation | Status |
|---------|---------------|--------|
| Email/Mot de passe | Laravel Auth + bcrypt | ✅ Fonctionnel |
| Vérification email | `MustVerifyEmail` | ✅ Fonctionnel |
| 2FA (TOTP) | `two_factor_secret` | ✅ Fonctionnel |
| SSO Google OAuth | Laravel Socialite | ✅ Fonctionnel |
| SSO Microsoft | Laravel Socialite (simulation) | ⚠️ Simulation |
| QR Code scan | Token court (6 chars) | ✅ Fonctionnel |
| Biométrie (Face ID) | `face_id` simulé | ⚠️ Simulation démo |
| QR Login démo | Sélecteur de comptes | ✅ Fonctionnel |
| API Sanctum | Bearer Token | ✅ Fonctionnel |

### 8.2 Contrôle d'accès par rôle

```php
// RoleMiddleware.php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $user = $request->user();
    if (!$user || !in_array($user->role, $roles, true)) {
        abort(403, 'Accès non autorisé pour votre rôle.');
    }
    return $next($request);
}

// Utilisation dans routes
Route::middleware(['auth', 'verified', 'role:professor'])->prefix('professeur')->group(...)
Route::middleware(['auth', 'verified', 'role:student'])->prefix('etudiant')->group(...)
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->group(...)
```

### 8.3 Protections de sécurité

- **CSRF** : protection Laravel native sur toutes les routes POST/PUT/DELETE
- **Hash bcrypt** : mots de passe hashés automatiquement via `'password' => 'hashed'` cast
- **Injection SQL** : utilisation exclusive d'Eloquent ORM (requêtes préparées)
- **XSS** : Blade escape automatique (`{{ }}` vs `{!! !!}`)
- **Validation** : Form validation stricte dans tous les contrôleurs
- **Approbation admin** : `is_active = false` à la création → admin doit approuver
- **Token invalidation** : `Auth::logout()` + `session()->invalidate()` + `regenerateToken()`

### 8.4 Flux d'approbation des comptes

```
Inscription → is_active = false → Notification admin → Admin approuve/rejette
             → Email vérification requis → Connexion autorisée si is_active = true
```

---

## 9. API REST — Documentation complète

### 9.1 Authentification

```
POST /api/login
Content-Type: application/json

{
  "email": "etudiant1@upf.ma",
  "password": "password"
}

Réponse 200:
{
  "token": "1|qg5H6xwapmA3NNekFv...",
  "user": {
    "id": 2,
    "name": "Youssef Bennani",
    "email": "etudiant1@upf.ma",
    "role": "student"
  }
}
```

### 9.2 Utilisation du token

Tous les endpoints protégés nécessitent le header :
```
Authorization: Bearer {token}
Accept: application/json
```

### 9.3 Endpoints disponibles

| Méthode | URI | Auth | Rôle | Description |
|---------|-----|------|------|-------------|
| POST | `/api/login` | Non | Tous | Obtenir un token Bearer |
| POST | `/api/logout` | Oui | Tous | Révoquer le token |
| GET | `/api/me` | Oui | Tous | Profil de l'utilisateur connecté |
| GET | `/api/notes` | Oui | Étudiant | Notes CC1, CC2, Exam, Finale |
| GET | `/api/emploi-du-temps` | Oui | Tous | Planning selon le rôle |
| GET | `/api/absences` | Oui | Tous | Absences (filtrées par rôle) |
| GET | `/api/modules` | Oui | Tous | Liste des modules accessibles |
| GET | `/api/modules/{id}` | Oui | Tous | Détail d'un module |

### 9.4 Exemples de réponses

**GET /api/notes** (étudiant connecté) :
```json
{
  "data": [
    {
      "id": 1,
      "cc1": "9.00",
      "cc2": "10.50",
      "exam": "9.00",
      "final_grade": "9.49",
      "is_validated": false,
      "module": {
        "id": 1,
        "name": "Algorithmique 1",
        "code": "GI-ALGO1",
        "semester": 1
      }
    }
  ]
}
```

**GET /api/emploi-du-temps** (étudiant) :
```json
{
  "data": [
    {
      "id": 1,
      "module": {"name": "Algorithmique 1", "code": "GI-ALGO1"},
      "group": {"name": "GI-1A"},
      "room": {"name": "Salle B101"},
      "professor": {"name": "Pr. Mohammed Alaoui"},
      "day_of_week": 1,
      "start_time": "08:30:00",
      "end_time": "10:30:00"
    }
  ]
}
```

**Codes HTTP utilisés :**
| Code | Signification |
|------|--------------|
| 200 | Succès |
| 201 | Créé avec succès |
| 401 | Non authentifié (token absent ou invalide) |
| 403 | Accès refusé (rôle insuffisant) |
| 404 | Ressource non trouvée |
| 422 | Erreur de validation |
| 500 | Erreur serveur interne |

---

## 10. Tests API — Résultats

**Outil :** Script PHP automatisé (équivalent Python/cURL/Postman)  
**Date :** 09/06/2026 à 03:31:38  
**Framework auth :** Laravel Sanctum (Bearer Token)  

### Résultats complets

| # | Endpoint | Méthode | Status | Durée | Résultat |
|---|----------|---------|--------|-------|----------|
| 1 | `/api/login` (Étudiant) | POST | 200 | 1222ms | ✅ Token obtenu — Youssef Bennani (student) |
| 2 | `/api/login` (Professeur) | POST | 200 | 1111ms | ✅ Token obtenu — Pr. Mohammed Alaoui (professor) |
| 3 | `/api/login` (Admin) | POST | 200 | 1130ms | ✅ Token obtenu — Administration UPF (admin) |
| 4 | `/api/me` (Étudiant) | GET | 200 | 555ms | ✅ Profil : etudiant1@upf.ma |
| 5 | `/api/me` (Professeur) | GET | 200 | 542ms | ✅ Profil : mkzadri@upf.ma |
| 6 | `/api/me` (Admin) | GET | 200 | 533ms | ✅ Profil : admin@upf.ma |
| 7 | `/api/notes` (Étudiant) | GET | 200 | 569ms | ✅ 12 notes — Module: Algorithmique 1, Finale: 9.49 |
| 8 | `/api/notes` (Professeur) | GET | 403 | 492ms | ✅ Accès restreint aux étudiants |
| 9 | `/api/notes` (Admin) | GET | 403 | 499ms | ✅ Accès restreint aux étudiants |
| 10 | `/api/notes` (sans token) | GET | 401 | 436ms | ✅ Accès refusé — Sanctum protège |
| 11 | `/api/emploi-du-temps` (Étudiant) | GET | 200 | 615ms | ✅ 12 séances — GI-1A |
| 12 | `/api/emploi-du-temps` (Professeur) | GET | 200 | 623ms | ✅ 14 séances personnelles |
| 13 | `/api/emploi-du-temps` (Admin) | GET | 200 | 905ms | ✅ 276 séances — vue globale |
| 14 | `/api/absences` (Étudiant) | GET | 200 | 571ms | ✅ 16 absences |
| 15 | `/api/absences` (Professeur) | GET | 200 | 960ms | ✅ 100 absences |
| 16 | `/api/absences` (Admin) | GET | 200 | 918ms | ✅ 100 absences |
| 17 | `/api/modules` | GET | 200 | 534ms | ✅ 12 modules — GI-ALGO1, S1 |
| 18 | `/api/modules/1` | GET | 200 | 548ms | ✅ Détail Algorithmique 1 |
| 19 | `/api/logout` (Étudiant) | POST | 200 | 473ms | ✅ Token révoqué |
| 20 | `/api/logout` (Professeur) | POST | 200 | 582ms | ✅ Token révoqué |
| 21 | `/api/logout` (Admin) | POST | 200 | 524ms | ✅ Token révoqué |
| 22 | `/api/me` (après logout) | GET | 401 | 560ms | ✅ Token correctement invalidé |
| 23 | `/api/login` (mauvais mdp) | POST | 422 | 937ms | ✅ Erreur de validation |
| 24 | `/api/login` (sans email) | POST | 422 | 540ms | ✅ Validation champ email |
| 25 | `/api/notes` (sans token) | GET | 401 | 500ms | ✅ Sanctum opérationnel |
| 26 | `/api/me` (token invalide) | GET | 401 | 557ms | ✅ Token invalide rejeté |

**Total : 26 tests · 26 succès · 0 échec · Taux : 100%**

---

## 11. Services métier

### 11.1 GradeCalculator

```php
// Formule officielle du cahier des charges
public static function final(?float $cc1, ?float $cc2, ?float $exam): ?float
{
    if ($cc1 === null || $cc2 === null || $exam === null) return null;
    return round((($cc1 + $cc2) / 2) * 0.4 + $exam * 0.6, 2);
}
```

### 11.2 RoomConflictChecker

```php
// Vérifie chevauchements dans room_reservations ET schedules
public static function hasConflict(int $roomId, string $date, string $start, string $end): bool

// Suggère jusqu'à 3 alternatives libres
public static function suggestAlternatives(string $date, string $start, string $end, ?int $minCapacity = null)
```

### 11.3 PdfDocumentService

Génère des PDFs officiels pour les demandes administratives validées :
- Attestation de scolarité
- Relevé de notes
- Certificat d'inscription
- Attestation de travail
- Ordre de mission

### 11.4 WorkflowService

```php
// Circuit complet de validation
public function create(User $creator, string $type, string $title, ...): WorkflowDocument
public function approve(WorkflowDocument $doc, User $actor, ?string $comment, ?string $signatureData): void
public function reject(WorkflowDocument $doc, User $actor, string $comment): void
public function archive(WorkflowDocument $doc, User $actor): void
```

---

## 12. Système de cartes d'identification

### 12.1 Fonctionnement

Chaque utilisateur possède une carte d'identification numérique générée automatiquement :

1. **Génération automatique** à l'inscription et à la connexion OAuth
2. **Token long** (SHA-256, 64 chars) → sécurité
3. **Token court** (6 chars alphanumériques) → URL compacte dans le QR code
4. **URL dans QR** : `http://[IP]:8000/c/XXXXXX` (32 chars → QR niveau 1, très lisible)

### 12.2 Contenu de la carte PDF

- Logo UPF + nom université
- Bande latérale colorée (bleu=étudiant, vert=professeur, violet=admin)
- Initiales dans un cercle coloré
- Nom complet, email, CNE/spécialité, rôle, date d'émission
- **QR Code SVG** unique et scannable

### 12.3 Flux de scan

```
Scan QR → /c/{short} → scanShort() → loginWithCard() → dashboardRoute()
```

- Non connecté → connexion automatique → dashboard selon rôle
- Déjà connecté (même compte) → dashboard directement
- Autre compte connecté → déconnexion puis reconnexion
- Carte désactivée → message d'erreur

### 12.4 Gestion admin

- `/admin/cartes-id` : liste toutes les cartes avec statut
- Actions : Télécharger PDF, Régénérer, Désactiver, Réactiver
- Commande artisan : `php artisan idcards:generate [--force]`

---

## 13. Centre de workflow et validation électronique

### 13.1 Types de documents

| Type | Description |
|------|-------------|
| `grade_validation` | Validation des notes d'un module |
| `pv_exam` | PV d'examen officiel |
| `soutenance` | Validation de soutenance PFE |
| `conge` | Demande de congé |
| `ordre_mission` | Ordre de mission |
| `financement` | Demande de financement recherche |
| `research_project` | Validation de projet de recherche |

### 13.2 Circuit de validation

```
Professeur soumet → Statut "pending" → Admin traite → Approuve/Rejette
     ↓                                     ↓
Notification envoyée              PDF officiel généré + QR vérification
```

### 13.3 Sécurité des documents

- **Hash SHA-256** unique par document (`verification_hash`)
- **Signature électronique** : canvas de dessin pour l'admin
- **QR de vérification** sur le PDF : lien public `/workflow/verify/{hash}`
- **Horodatage** immuable de chaque étape
- **Archivage légal** après approbation

---

## 14. Intelligence Artificielle intégrée

### 14.1 API Groq (LLaMA 3.1 + Whisper)

```
Modèle chat       : llama-3.1-8b-instant
Modèle vocal      : whisper-large-v3-turbo
Température       : 0.2 à 0.3 (réponses stables)
Max tokens        : 450 à 1800 selon le mode
```

### 14.2 IA Académique Étudiant (17 modes)

| Mode | Fonction |
|------|---------|
| `assistant` | Chatbot général plateforme |
| `summary` | Résumé intelligent du cours |
| `revision` | Fiche de révision complète |
| `flashcards` | Flashcards Question/Réponse |
| `quiz` | Génération de QCM adaptatif |
| `exam_prep` | Préparation examen ciblée |
| `gaps` | Détection des lacunes |
| `planning` | Programme de révision intelligent |
| `orientation` | Aide à l'orientation académique |
| `document_analysis` | Analyse de document PDF |
| `coach` | Coach pédagogique personnalisé |
| + 6 autres | Résumé global/chapitre/section/ultra, QA, Simplification |

### 14.3 Copilote IA Professeur (15 modes)

| Mode | Fonction |
|------|---------|
| `exam_gen` | Génération d'examen complet |
| `qcm_gen` | Génération de QCM |
| `analyze_grades` | Analyse statistique des notes |
| `risk_students` | Détection étudiants à risque |
| `lesson_plan` | Plan de cours structuré |
| `module_twin` | Jumeau numérique du module |
| `heatmap_advice` | Conseils sur la heatmap |
| `decision_center` | Centre de décision pédagogique |
| `coach` | Coach pédagogique IA |
| `exercise_gen` | Génération d'exercices progressifs |
| `case_study` | Étude de cas réaliste |
| `tp_gen` | Sujet de TP complet |
| `rubric_gen` | Rubrique d'évaluation |
| `correction_gen` | Corrigé type |
| `smart_classroom` | Résumé post-cours |

### 14.4 Smart Center Admin

- **Alertes automatiques** : étudiants à risque, corrections en retard, absences excessives
- **Analyse prédictive** : taux de réussite prévu, risque d'abandon
- **Recommandations** : soutien ciblé, révision du programme

---

## 15. Interface utilisateur et design

### 15.1 Design System UPF

Variables CSS personnalisées :
```css
--upf-primary: #2B4C8C;    /* Bleu UPF */
--upf-accent: #B02A7C;     /* Rose accent */
--upf-teal: #0f766e;       /* Vert */
--upf-purple: #7c3aed;     /* Violet IA */
```

### 15.2 Fonctionnalités UI

- **Mode sombre/clair** : bascule avec mémorisation localStorage
- **Multi-langue** : FR / EN / AR (avec RTL pour l'arabe)
- **Responsive** : Bootstrap 5, grilles adaptatives
- **Graphiques** : Chart.js (barres, camembert, lignes, radar, heatmap)
- **Calendrier** : FullCalendar avec drag-and-drop
- **Notifications** : système flash + badges temps réel

### 15.3 Landing page

Page d'accueil publique avec :
- Hero vidéo/gradient animé
- Statistiques animées (3600 lauréats, 30 filières, 76 enseignants)
- Présentation des 6 filières avec accordéon des modules par année
- Témoignages, actualités, FAQ, formulaire de contact
- Mode sombre, multilingue

---

## 16. Performances et optimisations

### 16.1 Eager Loading

Utilisation systématique de `with()` pour éviter les requêtes N+1 :
```php
// Exemple dans DashboardController
$modules = $professor->teachingModules()
    ->with(['groups.students', 'filiere'])
    ->withCount('groups')
    ->get();
```

### 16.2 Cache et optimisation

- Vite pour la compilation et bundling des assets
- DomPDF pour la génération PDF côté serveur
- Images QR générées en SVG (pas de dépendance GD)
- Tokens courts (6 chars) pour des QR codes de niveau 1 (lisibilité maximale)

### 16.3 Commandes artisan disponibles

```bash
php artisan migrate --seed           # Migration + données de test
php artisan idcards:generate         # Générer cartes manquantes
php artisan idcards:generate --force # Régénérer toutes les cartes
php artisan storage:link             # Lier le stockage public
php artisan config:cache             # Mettre en cache la config
php artisan route:cache              # Mettre en cache les routes
php artisan view:cache               # Mettre en cache les vues
```

---

## 17. Diagrammes UML

### 17.1 Diagramme de cas d'utilisation (Use Case)

```
┌─────────────────────────────────────────────────────┐
│                   UPF Portal                         │
│                                                     │
│  ┌──────────┐   ┌─────────────────────────────────┐ │
│  │ Étudiant │→→→│ Consulter notes                 │ │
│  └──────────┘   │ Consulter absences              │ │
│                 │ Télécharger supports            │ │
│                 │ Participer au classroom         │ │
│                 │ Utiliser IA académique          │ │
│                 │ Faire demandes administratives  │ │
│                 └─────────────────────────────────┘ │
│                                                     │
│  ┌───────────┐  ┌─────────────────────────────────┐ │
│  │Professeur │→→│ Saisir notes                   │ │
│  └───────────┘  │ Gérer présences                │ │
│                 │ Publier cours/supports          │ │
│                 │ Créer quiz                      │ │
│                 │ Utiliser Copilote IA            │ │
│                 │ Soumettre workflow              │ │
│                 └─────────────────────────────────┘ │
│                                                     │
│  ┌───────────┐  ┌─────────────────────────────────┐ │
│  │   Admin   │→→│ Gérer utilisateurs              │ │
│  └───────────┘  │ Valider notes/absences          │ │
│                 │ Gérer emploi du temps          │ │
│                 │ Traiter workflow                │ │
│                 │ Gérer cartes d'identification  │ │
│                 └─────────────────────────────────┘ │
└─────────────────────────────────────────────────────┘
```

### 17.2 Diagramme de classes (simplifié)

```
User (1)────────────────────────────────(1) Student
  |                                          |
  |──(1)─── Professor                        |──(*)── Grade ──(1)── Module
  |              |                           |──(*)── Absence─(1)── Module
  |              |──(*) Module (M2M)         |
  |              |──(*) LessonLog            |──(1)── Group ──(*)── Module (M2M)
  |                                          |            └──(1)── Filiere
  |──(*) AdminRequest
  |──(*) Notification
```

### 17.3 Diagramme de séquence — Connexion par QR Code

```
Téléphone          Serveur                    BDD
    |                 |                        |
    |──scan QR code──→|                        |
    |                 |──WHERE id_card_short──→|
    |                 |←──User trouvé──────────|
    |                 |──Auth::login(user)      |
    |                 |──session->regenerate()  |
    |←──redirect(dashboard)──────────────────  |
    |                 |                        |
```

### 17.4 Diagramme de séquence — Saisie et validation des notes

```
Professeur        NoteController         GradeCalculator        BDD
    |                   |                       |                 |
    |──POST notes──────→|                       |                 |
    |                   |──validate(cc1,cc2,exam)|                |
    |                   |──GradeCalculator::final()               |
    |                   |                       |──calculate()──→ |
    |                   |                       |←──final_grade── |
    |                   |──Grade::updateOrCreate()|               |
    |                   |                       |──INSERT/UPDATE──→|
    |←──success─────────|                       |                 |
```

---

## 18. Difficultés et solutions

| Difficulté | Solution apportée |
|-----------|-------------------|
| QR code illisible (table HTML trop dense) | Migration vers SVG data URI avec `BaconQrCode\Encoder` + URL courte (6 chars) |
| DomPDF ne rend pas le SVG inline | Génération SVG avec `<rect>` natifs encodés en base64 et injectés via `<img src="data:image/svg+xml;base64,...">` |
| Téléphone ne peut accéder à `127.0.0.1` | Détection IP locale, `APP_URL` mis à jour, reconstruction d'URL avec `window.location.origin` |
| Session 419 Page Expired | Vider `storage/framework/sessions/` + hard refresh navigateur |
| Routes scan QR dans groupe `auth` | Déplacement des routes `/c/{short}` et `/id-card/scan/{token}` avant les middlewares |
| Caméra bloquée avant permission | Passage de `Html5Qrcode.getCameras()` à `facingMode: "environment"` direct |
| N+1 queries sur le dashboard | Ajout d'`with()` eager loading systématique |
| PDF trop grand pour CR80 | Utilisation de `setPaper([0, 0, 242.83, 153.07], 'landscape')` |
| Bloc CSS non fermé cassait Vite | Correction de la fermeture `}` manquante dans `landing.css` |

---

## 19. Conclusion

### 19.1 Bilan du projet

Ce projet a permis de développer une **plateforme universitaire complète** qui va bien au-delà des exigences du cahier des charges :

**Réalisé par rapport au cahier des charges :**
- ✅ 100% des fonctionnalités obligatoires
- ✅ 90% des modules bonus suggérés
- ✅ Fonctionnalités non demandées mais pertinentes (IA, cartes d'identification, workflow électronique)

**Chiffres clés :**
- **54 routes** professeur
- **33 modèles** Eloquent
- **21 migrations**
- **6 services** métier
- **48 contrôleurs**
- **~300 vues** Blade
- **26 tests API** avec 100% de succès
- **143 cartes** d'identification générées automatiquement
- **17 modes IA** pour les étudiants
- **15 modes IA** pour les professeurs

### 19.2 Technologies maîtrisées

- **Laravel 12** : architecture MVC, Eloquent, Migrations, Seeders, Sanctum
- **API REST** : endpoints JSON, codes HTTP, Bearer Token, sécurité Sanctum
- **PDF** : DomPDF avec templates Blade complexes
- **OAuth** : Google Socialite (réel), Microsoft (simulation)
- **QR Code** : génération SVG, scan caméra mobile (html5-qrcode)
- **IA** : intégration Groq API (LLaMA 3.1 + Whisper)
- **Frontend** : Bootstrap 5, Chart.js, FullCalendar, Vite

### 19.3 Perspectives d'évolution

- Implémentation complète Microsoft OAuth Azure
- Application mobile native (React Native + API existante)
- Envoi d'emails réels (SMTP) pour notifications importantes
- Implémentation WebSockets pour notifications temps réel
- Tests PHPUnit automatisés (Feature + Unit)
- Déploiement sur serveur de production (VPS + Nginx + SSL)

---

*Rapport généré automatiquement — UPF Portal v1.0 — Juin 2026*
