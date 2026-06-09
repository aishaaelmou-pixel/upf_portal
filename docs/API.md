# Documentation API REST — UPF Portal

Base URL : `http://127.0.0.1:8000/api`

Authentification : **Laravel Sanctum** (Bearer token)

## Authentification

### POST /api/login

**Corps JSON :**
```json
{
  "email": "etudiant1@upf.ma",
  "password": "password"
}
```

**Réponse 200 :**
```json
{
  "token": "1|xxxxxxxx",
  "user": {
    "id": 2,
    "name": "Ahmed Alami 1",
    "email": "etudiant1@upf.ma",
    "role": "student"
  }
}
```

**Erreur 422 :** identifiants invalides

### POST /api/logout

**Headers :** `Authorization: Bearer {token}`

**Réponse 200 :**
```json
{ "message": "Déconnexion réussie" }
```

### GET /api/me

**Headers :** `Authorization: Bearer {token}`

Retourne l'utilisateur connecté.

---

## Notes

### GET /api/notes

**Rôle requis :** étudiant

**Réponse 200 :**
```json
{
  "data": [
    {
      "id": 1,
      "student_id": 1,
      "module_id": 1,
      "cc1": "12.00",
      "cc2": "14.00",
      "exam": "15.00",
      "final_grade": "14.40",
      "module": { "id": 1, "name": "Technologie Web 2", "code": "TW2" }
    }
  ]
}
```

**Réponse 403 :** si l'utilisateur n'est pas étudiant

---

## Emploi du temps

### GET /api/emploi-du-temps

Retourne l'EDT selon le rôle :
- **Étudiant** : créneaux du groupe
- **Professeur** : séances assurées
- **Admin** : tous les créneaux

**Réponse 200 :**
```json
{
  "data": [
    {
      "id": 1,
      "day_of_week": 1,
      "start_time": "08:30:00",
      "end_time": "10:30:00",
      "module": { "name": "Technologie Web 2" },
      "room": { "name": "Amphi A" }
    }
  ]
}
```

---

## Absences

### GET /api/absences

- **Étudiant** : ses absences avec module
- **Professeur / Admin** : liste (100 dernières)

---

## Modules / Cours

### GET /api/modules

Liste filtrée par rôle (groupe étudiant, modules professeur, ou tous pour admin).

### GET /api/modules/{id}

Détail avec filière, groupes, professeurs, supports et annonces.

---

## Exemples cURL (tests rapport)

```bash
# Login
TOKEN=$(curl -s -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"etudiant1@upf.ma","password":"password"}' | jq -r .token)

# Notes
curl -s http://127.0.0.1:8000/api/notes \
  -H "Authorization: Bearer $TOKEN" | jq

# Emploi du temps
curl -s http://127.0.0.1:8000/api/emploi-du-temps \
  -H "Authorization: Bearer $TOKEN" | jq

# Modules
curl -s http://127.0.0.1:8000/api/modules \
  -H "Authorization: Bearer $TOKEN" | jq
```

## Codes HTTP

| Code | Usage |
|------|--------|
| 200 | Succès GET |
| 201 | Création (non utilisé sur endpoints lecture) |
| 401 | Token absent ou invalide |
| 403 | Rôle non autorisé |
| 422 | Validation échouée |
| 404 | Ressource introuvable |
