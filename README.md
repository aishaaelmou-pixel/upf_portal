# UPF Portal — Application de gestion universitaire

**Projet de Fin de Module — Technologie Web 2**  
Université Privée de Fès — Génie Informatique 3ème année  
Encadrant : Pr. Marwane KZADRI — Année 2025/2026

Application web complète de gestion pédagogique et administrative avec trois espaces (Étudiant, Professeur, Administration), API REST (Laravel Sanctum) et génération de documents PDF.

## Stack technique

- **Backend** : Laravel 12 (PHP 8.2+)
- **Base de données** : MySQL (SQLite possible en développement)
- **Front-end** : Blade + Bootstrap 5
- **API** : REST JSON + Laravel Sanctum
- **PDF** : DomPDF (barryvdh/laravel-dompdf)

## Fonctionnalités principales

| Module | Étudiant | Professeur | Administration |
|--------|----------|------------|----------------|
| Notes (CC1, CC2, Examen, Finale) | Consultation | Saisie + calcul auto | Gestion complète |
| Absences & justificatifs | Consultation + dépôt PDF | Liste de présence | Validation |
| Emploi du temps | Groupe | Personnel | Édition globale |
| Réservation salles | — | Réservation + anti-conflit | Gestion totale |
| Espace Classroom | Commentaires | Annonces + supports | — |
| Demandes administratives | 3 types | Attestation travail + ordre mission | Validation + PDF |
| Cahier de textes | — | Saisie | Consultation |
| API REST | ✓ | ✓ | ✓ |

**Formule note finale** : `(CC1 + CC2) / 2 × 0,4 + Examen × 0,6`

## Installation

### Prérequis

- PHP 8.2+
- Composer
- MySQL 8+ (ou SQLite pour tests locaux)
- Node.js 18+ (assets front)

### Étapes

```bash
# 1. Cloner / extraire le projet
cd PFM_PHP

# 2. Dépendances PHP
composer install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Base de données — éditer .env :
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_DATABASE=upf_portal
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Migrations + données de test (≥5 enregistrements par table)
php artisan migrate --seed

# 6. Lien storage (fichiers uploadés / PDF)
php artisan storage:link

# 7. Assets front
npm install
npm run build

# 8. Lancer le serveur
php artisan serve
```

Accès : http://127.0.0.1:8000 (page d'accueil publique) → **Connexion** pour le portail

## Page d'accueil (Landing Page)

La route `/` affiche une landing page complète :

- Navbar glassmorphism + logo UPF
- Hero avec **vidéo de fond** (si fournie) ou animation gradient
- Présentation, statistiques animées, témoignages, actualités
- FAQ accordéon, formulaire contact, footer complet
- **Mode sombre** (bouton lune/soleil, mémorisé)
- **Multilingue** FR / EN / AR (boutons dans la navbar)

### Ajouter votre logo et vidéo UPF

| Fichier | Emplacement |
|---------|-------------|
| Logo PNG (recommandé) | `public/images/upf-logo.png` |
| Logo SVG (défaut inclus) | `public/images/upf-logo.svg` |
| Vidéo campus | `public/videos/upf-campus.mp4` |
| Vidéo WebM (optionnel) | `public/videos/upf-campus.webm` |

**Oui, envoyez-nous / copiez vos fichiers officiels UPF** — remplacez simplement ces fichiers, sans modifier le code.

### Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Administration | admin@upf.ma | password |
| Professeur | mkzadri@upf.ma | password |
| Étudiant | etudiant1@upf.ma | password |

## API REST

Documentation complète : [docs/API.md](docs/API.md)

Authentification :

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"etudiant1@upf.ma","password":"password"}'
```

Endpoints protégés (header `Authorization: Bearer {token}`) :

- `GET /api/notes` — Notes de l'étudiant connecté
- `GET /api/emploi-du-temps` — EDT selon le rôle
- `GET /api/absences` — Absences
- `GET /api/modules` — Modules / cours
- `GET /api/modules/{id}` — Détail module

## Export SQL

```bash
# MySQL
mysqldump -u root -p upf_portal > database/upf_portal_export.sql

# Ou après migration SQLite
php artisan db:seed
```

## Structure MVC

```
app/
├── Http/Controllers/   # Web + API
├── Http/Middleware/    # RoleMiddleware
├── Models/             # Eloquent ORM
└── Services/           # Calcul notes, conflits salles, PDF
database/migrations/    # Schéma BDD
database/seeders/       # Données de test
resources/views/      # Blade (layouts, espaces, PDF)
routes/web.php          # Routes web par rôle
routes/api.php          # API REST
```

## Livrables (cahier des charges)

- [x] Code source Laravel MVC
- [x] Migrations + seeders
- [x] README installation
- [x] Documentation API
- [x] Authentification + rôles + CSRF
- [x] Génération PDF après validation demandes

## Auteur

Projet individuel — TW2 UPF 2025/2026
