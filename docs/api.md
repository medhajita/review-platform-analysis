# Documentation API — ReviewScope

> Version 1.0 — 19 avril 2026

---

## Base URL

```
http://localhost:8000/api
```

## Authentification

L'API utilise **Laravel Sanctum** (tokens Bearer).

Toutes les routes protégées nécessitent l'en-tête :

```http
Authorization: Bearer <token>
Content-Type: application/json
Accept: application/json
```

---

## 1. Authentification

### POST /register

Créer un nouveau compte utilisateur.

**Body**

```json
{
  "name": "string (required, max 255)",
  "email": "string (required, email, unique)",
  "password": "string (required, min 8)",
  "password_confirmation": "string (required, must match password)"
}
```

**Réponse 201 Created**

```json
{
  "token": "1|abc123def456..."
}
```

**Erreurs possibles**

| Code | Description |
|------|-------------|
| 422  | Validation échouée (email déjà pris, mot de passe trop court, etc.) |

**Exemple de requête**

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Alice Dupont",
    "email": "alice@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

---

### POST /login

Authentifier un utilisateur et retourner un token Sanctum.

**Body**

```json
{
  "email": "string (required, email)",
  "password": "string (required)"
}
```

**Réponse 200 OK**

```json
{
  "token": "2|xyz789..."
}
```

**Erreurs possibles**

| Code | Description |
|------|-------------|
| 422  | Identifiants incorrects |

**Exemple de requête**

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "alice@example.com",
    "password": "password123"
  }'
```

---

### POST /logout

Révoquer le token courant.

**Réponse 200 OK**

```json
{
  "message": "Logged out"
}
```

---

### GET /user

Retourner les informations de l'utilisateur authentifié.

**Réponse 200 OK**

```json
{
  "id": 1,
  "name": "Alice Dupont",
  "email": "alice@example.com",
  "role": "user",
  "created_at": "2026-04-19T10:00:00.000000Z",
  "updated_at": "2026-04-19T10:00:00.000000Z"
}
```

---

## 2. Gestion des avis (Reviews)

### GET /reviews

Retourne la liste paginée des avis de l'utilisateur authentifié. Un admin voit tous les avis.

**Paramètres de requête**

| Paramètre | Type | Description |
|-----------|------|-------------|
| page      | int  | Numéro de page (défaut: 1) |

**Réponse 200 OK**

```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "user_id": 2,
      "title": "Fast delivery",
      "content": "The package arrived quickly.",
      "rating": 5,
      "sentiment": "positive",
      "sentiment_score": 0.8,
      "score": 90,
      "topics": ["delivery"],
      "analyzed_at": "2026-04-19T10:10:00.000000Z",
      "created_at": "2026-04-19T10:09:00.000000Z",
      "updated_at": "2026-04-19T10:10:00.000000Z"
    }
  ],
  "last_page": 1,
  "per_page": 10,
  "total": 1
}
```

---

### POST /reviews

Créer un nouvel avis. L'analyse IA se déclenche **automatiquement** après la création.

**Body**

```json
{
  "title": "string (required, max 255)",
  "content": "string (required)",
  "rating": "integer (optional, 1-5)"
}
```

**Réponse 201 Created**

```json
{
  "id": 1,
  "user_id": 2,
  "title": "Great support",
  "content": "Customer support answered in five minutes.",
  "rating": 5,
  "sentiment": "positive",
  "sentiment_score": 0.9,
  "score": 95,
  "topics": ["support"],
  "analyzed_at": "2026-04-19T10:10:00.000000Z",
  "created_at": "2026-04-19T10:09:00.000000Z",
  "updated_at": "2026-04-19T10:10:00.000000Z"
}
```

> **Note :** Si l'analyse IA échoue, l'avis est créé malgré tout mais sans les champs `sentiment`, `score`, `topics` et `analyzed_at`.

---

### GET /reviews/{id}

Retourne un avis unique. L'utilisateur ne peut accéder qu'à ses propres avis (sauf admin).

**Réponse 200 OK**

```json
{
  "id": 1,
  "user_id": 2,
  "title": "Great support",
  "content": "Customer support answered in five minutes.",
  "rating": 5,
  "sentiment": "positive",
  "sentiment_score": 0.9,
  "score": 95,
  "topics": ["support"],
  "analyzed_at": "2026-04-19T10:10:00.000000Z",
  "created_at": "2026-04-19T10:09:00.000000Z",
  "updated_at": "2026-04-19T10:10:00.000000Z"
}
```

**Erreurs possibles**

| Code | Description |
|------|-------------|
| 403  | Accès interdit (avis d'un autre utilisateur) |
| 404  | Avis introuvable |

---

### PUT /reviews/{id}

Mettre à jour un avis (remplacement complet des champs envoyés).

**Body**

```json
{
  "title": "string (required, max 255)",
  "content": "string (required)",
  "rating": "integer (optional, 1-5)"
}
```

**Réponse 200 OK** — L'avis mis à jour.

---

### PATCH /reviews/{id}

Mettre à jour partiellement un avis.

**Body** — Un ou plusieurs champs :

```json
{
  "title": "Updated title"
}
```

**Réponse 200 OK** — L'avis mis à jour.

---

### DELETE /reviews/{id}

Supprimer un avis.

**Réponse 204 No Content** — Sans corps de réponse.

---

## 3. Analyse IA

### POST /analyze

Deux usages sont supportés :

#### Cas 1 : Analyser un texte libre

**Body**

```json
{
  "text": "The app is useful but a little slow."
}
```

**Réponse 200 OK**

```json
{
  "sentiment": "neutral",
  "sentiment_score": 0.1,
  "score": 55,
  "topics": ["performance"],
  "analyzed_at": "2026-04-19T10:20:00.000000Z"
}
```

#### Cas 2 : Réanalyser un avis existant

**Body**

```json
{
  "review_id": 1
}
```

**Réponse 200 OK**

```json
{
  "id": 1,
  "title": "Great support",
  "sentiment": "positive",
  "sentiment_score": 0.9,
  "score": 95,
  "topics": ["support"],
  "analyzed_at": "2026-04-19T10:20:00.000000Z"
}
```

**Erreurs possibles**

| Code | Description |
|------|-------------|
| 403  | Accès interdit (avis d'un autre utilisateur) |
| 404  | Avis introuvable |
| 422  | Paramètres invalides |

---

## 4. Statistiques

### GET /stats

Retourne les statistiques consolidées des avis de l'utilisateur authentifié (pour un admin : tous les avis).

**Réponse 200 OK**

```json
{
  "total": 42,
  "analyzed": 38,
  "avg_sentiment_score": 0.65,
  "avg_score": 72.5,
  "avg_rating": 3.8,
  "sentiments": {
    "positive": 20,
    "negative": 10,
    "neutral": 8
  },
  "sentiment_percent": {
    "positive": 47.6,
    "neutral": 19.0,
    "negative": 23.8
  },
  "top_topics": [
    { "topic": "delivery", "count": 12 },
    { "topic": "quality", "count": 9 },
    { "topic": "price", "count": 7 }
  ],
  "recent_reviews": [
    {
      "id": 1,
      "title": "Fast delivery",
      "sentiment": "positive",
      "sentiment_score": 0.8,
      "score": 90,
      "topics": ["delivery"],
      "created_at": "2026-04-19T10:09:00.000000Z"
    }
  ]
}
```

---

## 5. Administration

### GET /admin/users

Route réservée aux administrateurs. Retourne la liste des utilisateurs avec leurs statistiques individuelles.

**Réponse 200 OK**

```json
{
  "summary": {
    "total_users": 6,
    "admin_users": 1,
    "regular_users": 5,
    "total_reviews": 60,
    "analyzed_reviews": 48
  },
  "users": [
    {
      "id": 1,
      "name": "Admin",
      "email": "admin@example.com",
      "role": "admin",
      "created_at": "2026-04-19T10:00:00.000000Z",
      "stats": {
        "total_reviews": 10,
        "analyzed_reviews": 8,
        "positive_reviews": 4,
        "neutral_reviews": 2,
        "negative_reviews": 2,
        "avg_score": 77.5,
        "avg_rating": 4,
        "last_review_at": "2026-04-19T11:00:00.000000Z"
      }
    }
  ]
}
```

**Erreurs possibles**

| Code | Description |
|------|-------------|
| 403  | Accès interdit (utilisateur non admin) |

---

## 6. Récapitulatif des routes

| Méthode  | Endpoint              | Auth | Admin | Description                    |
|----------|-----------------------|------|-------|--------------------------------|
| POST     | `/register`           | ✗    | ✗     | Inscription                    |
| POST     | `/login`              | ✗    | ✗     | Connexion                      |
| POST     | `/logout`             | ✓    | ✗     | Déconnexion                    |
| GET      | `/user`               | ✓    | ✗     | Profil utilisateur             |
| GET      | `/reviews`            | ✓    | ✗     | Liste paginée des avis         |
| POST     | `/reviews`            | ✓    | ✗     | Créer un avis + analyse auto   |
| GET      | `/reviews/{id}`       | ✓    | ✗     | Détail d'un avis               |
| PUT      | `/reviews/{id}`       | ✓    | ✗     | Modifier un avis (complet)     |
| PATCH    | `/reviews/{id}`       | ✓    | ✗     | Modifier un avis (partiel)     |
| DELETE   | `/reviews/{id}`       | ✓    | ✗     | Supprimer un avis              |
| POST     | `/analyze`            | ✓    | ✗     | Analyse IA texte / avis        |
| GET      | `/stats`              | ✓    | ✗     | Statistiques consolidées       |
| GET      | `/admin/users`        | ✓    | ✓     | Liste utilisateurs + stats     |

---

## 7. Codes de retour HTTP

| Code | Signification            |
|------|--------------------------|
| 200  | Succès                   |
| 201  | Ressource créée          |
| 204  | Suppression sans contenu |
| 401  | Non authentifié          |
| 403  | Accès interdit           |
| 404  | Ressource introuvable    |
| 422  | Erreur de validation     |
| 500  | Erreur serveur interne   |

---

## 8. Format des erreurs de validation

```json
{
  "message": "The email field is required.",
  "errors": {
    "email": [
      "The email field is required."
    ]
  }
}
```

---

## 9. Modèle de données des champs d'analyse

| Champ            | Type     | Description                              |
|------------------|----------|------------------------------------------|
| sentiment        | string   | `positive`, `neutral`, ou `negative`     |
| sentiment_score  | float    | Score entre -1.0 (négatif) et 1.0 (positif) |
| score            | integer  | Score de satisfaction 0–100              |
| topics           | string[] | Jusqu'à 5 thèmes extraits               |
| analyzed_at      | datetime | Horodatage de l'analyse                  |
