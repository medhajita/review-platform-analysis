# Rapport de Projet — ReviewScope

> Plateforme d'analyse d'avis clients avec IA
>
> Date : 19 avril 2026

---

## Table des matières

1. [Présentation du projet](#1-présentation-du-projet)
2. [Architecture](#2-architecture)
3. [Technologies utilisées](#3-technologies-utilisées)
4. [Modèle de données](#4-modèle-de-données)
5. [Gestion utilisateur](#5-gestion-utilisateur)
6. [Gestion des avis (CRUD)](#6-gestion-des-avis-crud)
7. [Méthode IA](#7-méthode-ia)
8. [Tableau de bord et statistiques](#8-tableau-de-bord-et-statistiques)
9. [Administration](#9-administration)
10. [Documentation API](#10-documentation-api)
11. [Tests API](#11-tests-api)
12. [Frontend séparé](#12-frontend-séparé)
13. [Screenshots](#13-screenshots)
14. [Conclusion](#14-conclusion)

---

## 1. Présentation du projet

**ReviewScope** est une plateforme web d'analyse d'avis clients composée de :

- **Backend** : API REST développée avec Laravel 12 (PHP 8.2)
- **Frontend** : Application monopage séparée développée avec Vue 3 et Vite
- **IA** : Service d'analyse de sentiment utilisant Hugging Face avec fallback local rule-based

### Objectifs fonctionnels

L'objectif est de permettre à une entreprise de :

1. **Stocker** les avis de ses utilisateurs via une API REST
2. **Analyser automatiquement** chaque avis (sentiment, thèmes, score)
3. **Consulter** des statistiques consolidées dans un tableau de bord
4. **Administrer** l'ensemble via un panneau d'administration dédié

### Structure du projet

```
review-analysis-platform/
├── backend/          ← API Laravel 12
│   ├── app/
│   │   ├── Http/Controllers/    ← 5 contrôleurs
│   │   ├── Http/Requests/       ← 2 form requests
│   │   ├── Models/              ← User, Review
│   │   ├── Policies/            ← ReviewPolicy
│   │   └── Services/            ← AnalysisService
│   ├── database/
│   │   ├── factories/           ← UserFactory, ReviewFactory
│   │   ├── migrations/          ← 7 migrations
│   │   └── seeders/             ← DatabaseSeeder, ReviewSeeder
│   ├── routes/api.php           ← Définition des routes API
│   └── tests/Feature/ApiTest.php ← 15 tests automatisés
├── frontend/         ← Application Vue 3
│   └── src/
│       ├── views/               ← 8 vues
│       ├── components/          ← 5 composants
│       ├── composables/         ← 3 composables
│       ├── layouts/             ← DefaultLayout
│       ├── router/              ← Configuration Vue Router
│       └── axios.js             ← Client HTTP configuré
└── docs/             ← Documentation et screenshots
    ├── api.md
    ├── rapport-projet.md
    └── screenshots/
```

---

## 2. Architecture

### Vue d'ensemble

```
┌────────────────────────┐         ┌──────────────────────────────────┐
│   Frontend Vue 3       │         │    Backend Laravel 12 (API)      │
│   (localhost:5173)      │───────▶│    (localhost:8000)               │
│                        │  HTTP   │                                  │
│  - Vue Router          │  JSON   │  ┌──────────────────────┐       │
│  - Axios (Bearer)      │◀───────│  │  Auth (Sanctum)      │       │
│  - Composables         │         │  ├──────────────────────┤       │
│  - Theme system        │         │  │  ReviewController    │       │
└────────────────────────┘         │  │  AnalysisController  │       │
                                   │  │  StatsController     │       │
                                   │  │  AdminController     │       │
                                   │  └──────────┬───────────┘       │
                                   │             │                    │
                                   │  ┌──────────▼───────────┐       │
                                   │  │  AnalysisService     │       │
                                   │  │  ┌─────────────────┐ │       │
                                   │  │  │ Hugging Face API │ │       │
                                   │  │  │ (Qwen 2.5-7B)   │ │       │
                                   │  │  └────────┬────────┘ │       │
                                   │  │           │ fallback  │       │
                                   │  │  ┌────────▼────────┐ │       │
                                   │  │  │ Rule-based local│ │       │
                                   │  │  └─────────────────┘ │       │
                                   │  └──────────────────────┘       │
                                   │             │                    │
                                   │  ┌──────────▼───────────┐       │
                                   │  │  SQLite Database     │       │
                                   │  │  (users, reviews)    │       │
                                   │  └──────────────────────┘       │
                                   └──────────────────────────────────┘
```

### Principes architecturaux

1. **Séparation frontend/backend** : Le frontend Vue 3 est totalement découplé du backend Laravel. La communication se fait exclusivement via l'API REST.

2. **Authentification par tokens** : Laravel Sanctum génère des tokens Bearer stockés côté client dans le `localStorage`.

3. **Couche service IA** : Le service d'analyse (`AnalysisService`) encapsule la logique IA avec un pattern de fallback automatique.

4. **Policies Laravel** : Les autorisations sont gérées par des policies qui s'assurent qu'un utilisateur ne peut accéder qu'à ses propres données.

5. **Séparation des responsabilités** : Chaque contrôleur a une responsabilité unique (Auth, Reviews, Analysis, Stats, Admin).

---

## 3. Technologies utilisées

### Backend

| Technologie      | Version | Rôle                                    |
|------------------|---------|-----------------------------------------|
| PHP              | 8.2     | Langage serveur                         |
| Laravel          | 12      | Framework PHP                           |
| Laravel Sanctum  | 4.0     | Authentification par tokens             |
| PHPUnit          | 11.5    | Tests automatisés                       |
| SQLite           | —       | Base de données (légère, portable)      |
| Faker            | 1.23    | Génération de données de test           |

### Frontend

| Technologie    | Version | Rôle                                     |
|----------------|---------|------------------------------------------|
| Vue.js         | 3.5     | Framework JavaScript réactif             |
| Vite           | 8.0     | Build tool et serveur de développement   |
| Vue Router     | 4.6     | Routage côté client                      |
| Axios          | 1.15    | Client HTTP                              |
| Fraunces       | —       | Police display (Google Fonts)            |
| Inter          | —       | Police principale (Google Fonts)         |

### Outils de développement

| Outil        | Rôle                              |
|--------------|-----------------------------------|
| Composer     | Gestionnaire de dépendances PHP   |
| npm          | Gestionnaire de paquets JS        |
| Git          | Versionnage                       |

---

## 4. Modèle de données

### Diagramme entité-relation

```
┌─────────────────────────────────────────┐
│                 USERS                   │
├─────────────────────────────────────────┤
│  id            BIGINT (PK)             │
│  name          VARCHAR(255)            │
│  email         VARCHAR(255) UNIQUE     │
│  password      VARCHAR(255)            │
│  role          VARCHAR(255) DEFAULT    │
│                'user'                   │
│  email_verified_at  TIMESTAMP NULL     │
│  remember_token     VARCHAR(100) NULL  │
│  created_at    TIMESTAMP               │
│  updated_at    TIMESTAMP               │
└────────────────┬────────────────────────┘
                 │
                 │  1 ──── N
                 │
┌────────────────▼────────────────────────┐
│                REVIEWS                  │
├─────────────────────────────────────────┤
│  id               BIGINT (PK)          │
│  user_id          BIGINT (FK → users)  │
│  title            VARCHAR(255)         │
│  content          TEXT                  │
│  rating           TINYINT UNSIGNED NULL │
│  sentiment        VARCHAR(255) NULL     │
│  sentiment_score  FLOAT NULL            │
│  score            SMALLINT UNSIGNED NULL│
│  topics           JSON NULL             │
│  analyzed_at      TIMESTAMP NULL        │
│  created_at       TIMESTAMP             │
│  updated_at       TIMESTAMP             │
└─────────────────────────────────────────┘
```

### Description des champs

#### Table `users`

| Champ | Type | Description |
|-------|------|-------------|
| `id` | BIGINT | Identifiant auto-incrémenté |
| `name` | VARCHAR | Nom complet de l'utilisateur |
| `email` | VARCHAR | Email unique, utilisé pour la connexion |
| `password` | VARCHAR | Mot de passe hashé (bcrypt) |
| `role` | VARCHAR | Rôle : `user` ou `admin` |

#### Table `reviews`

| Champ | Type | Description |
|-------|------|-------------|
| `id` | BIGINT | Identifiant auto-incrémenté |
| `user_id` | BIGINT | Clé étrangère vers `users` (cascade on delete) |
| `title` | VARCHAR | Titre court de l'avis |
| `content` | TEXT | Contenu textuel complet de l'avis |
| `rating` | TINYINT | Note de 1 à 5 (optionnelle) |
| `sentiment` | VARCHAR | Sentiment détecté : `positive`, `neutral`, `negative` |
| `sentiment_score` | FLOAT | Score de sentiment [-1.0, 1.0] |
| `score` | SMALLINT | Score de satisfaction [0, 100] |
| `topics` | JSON | Tableau de thèmes détectés (max 5) |
| `analyzed_at` | TIMESTAMP | Date/heure de l'analyse IA |

### Migrations

Le projet comporte 7 migrations :

1. `create_users_table` — Table des utilisateurs (Laravel par défaut)
2. `create_cache_table` — Table de cache
3. `create_jobs_table` — Table des jobs
4. `create_personal_access_tokens_table` — Tokens Sanctum
5. `create_reviews_table` — Table des avis (avec sentiment, topics, analyzed_at)
6. `add_role_to_users_table` — Ajout du champ `role` aux utilisateurs
7. `add_score_to_reviews_table` — Ajout du champ `score` aux avis

### Seeders

Le projet inclut des seeders pour initialiser les données de démonstration :

- **DatabaseSeeder** : Crée 1 admin (`admin@example.com`), 1 utilisateur test (`test@example.com`), et 3 utilisateurs nommés (Med, Oumayma Mektane, Israe El Hilali)
- **ReviewSeeder** : Génère 8 avis analysés + 2 avis en attente par utilisateur

---

## 5. Gestion utilisateur

### Fonctionnalités implémentées

| Fonctionnalité | Endpoint | Description |
|----------------|----------|-------------|
| Inscription | `POST /api/register` | Création de compte avec validation |
| Connexion | `POST /api/login` | Authentification et retour du token |
| Déconnexion | `POST /api/logout` | Révocation du token actif |
| Profil | `GET /api/user` | Informations de l'utilisateur courant |

### Rôles

| Rôle | Permissions |
|------|-------------|
| `user` | Accède uniquement à ses propres avis et statistiques |
| `admin` | Accède à tous les avis, toutes les statistiques, et au panneau d'administration |

### Sécurité

- Les mots de passe sont hashés avec **bcrypt**
- Les tokens Sanctum ont une portée limitée
- Un intercepteur Axios redirige automatiquement vers la page de login en cas de réponse 401
- Les **ReviewPolicy** empêchent un utilisateur d'accéder aux avis d'un autre utilisateur

---

## 6. Gestion des avis (CRUD)

Le backend expose un CRUD complet pour les avis :

| Action | Méthode | Endpoint | Description |
|--------|---------|----------|-------------|
| Lister | GET | `/api/reviews` | Liste paginée (10 par page) |
| Créer | POST | `/api/reviews` | Création + analyse IA automatique |
| Lire | GET | `/api/reviews/{id}` | Détail d'un avis |
| Modifier | PUT/PATCH | `/api/reviews/{id}` | Mise à jour complète ou partielle |
| Supprimer | DELETE | `/api/reviews/{id}` | Suppression |

### Fonctionnement

1. Lorsqu'un utilisateur crée un avis via `POST /api/reviews`, celui-ci est automatiquement lié à son compte
2. L'analyse IA se déclenche automatiquement après la création
3. Les **ReviewPolicy** empêchent l'accès aux avis d'un autre utilisateur
4. Un admin peut consulter l'ensemble des avis
5. La validation est gérée via des **Form Requests** dédiés (`StoreReviewRequest`, `UpdateReviewRequest`)

---

## 7. Méthode IA

### Objectif

Le service IA (`AnalysisService`) analyse le contenu textuel d'un avis et retourne :

| Donnée | Type | Description |
|--------|------|-------------|
| `sentiment` | string | `positive`, `neutral`, ou `negative` |
| `sentiment_score` | float | Score entre -1.0 et 1.0 |
| `score` | integer | Score de satisfaction sur 100 |
| `topics` | array | Jusqu'à 5 thèmes extraits |

### Stratégie à deux niveaux

Le service d'analyse suit une architecture de fallback :

#### Niveau 1 : Analyse via API Hugging Face

- Le texte est envoyé au routeur Hugging Face (`router.huggingface.co`)
- Le modèle utilisé est **Qwen/Qwen2.5-7B-Instruct**
- Un prompt structuré demande un retour JSON strict :

```
Analyze the following customer review. Return ONLY a valid JSON object with these exact keys:
- "sentiment": one of "positive", "neutral", or "negative"
- "sentiment_score": float between -1.0 and 1.0
- "topics": array of up to 5 short topic strings

Review:
{contenu de l'avis}

Respond with JSON only, no explanation.
```

- La réponse est parsée et nettoyée (suppression des blocs Markdown, validation des types)
- Le `score` est calculé : `score = ((sentiment_score + 1) / 2) × 100`

#### Niveau 2 : Analyse rule-based locale (fallback)

Si l'API externe est indisponible ou échoue, le backend utilise un moteur local :

**Détection de sentiment par mots-clés :**

| Type | Mots-clés (extrait) |
|------|---------------------|
| Positif | excellent, great, amazing, perfect, love, awesome, good, fast, bon, super, parfait |
| Négatif | bad, terrible, awful, broken, damaged, late, slow, disappoint, worst, mauvais, horrible |

**Calcul du score :**

```
sentimentScore = (positiveHits - negativeHits) / (positiveHits + negativeHits)
```

- Si `sentimentScore >= 0.2` → positive
- Si `sentimentScore <= -0.2` → negative
- Sinon → neutral

**Détection de thèmes :** basée sur un dictionnaire de mots-clés par catégorie :

| Thème | Mots-clés |
|-------|-----------|
| delivery | delivery, shipping, arrive, package, livraison, colis |
| price | price, cost, cheap, expensive, prix, cher, promo |
| quality | quality, build, durable, fragile, qualité, solide |
| support | support, help, service, customer service, sav, assistance |
| performance | performance, speed, slow, bug, crash, rapide, lent |
| design | design, look, color, style, beau, moche, esthétique |

### Déclenchement de l'analyse

- **Automatique** : à la création d'un avis (`POST /api/reviews`)
- **Manuel** : via l'endpoint `POST /api/analyze` (texte libre ou réanalyse d'un avis existant)

### Robustesse

- Si l'analyse IA échoue lors de la création, l'avis est tout de même enregistré
- Le fallback rule-based fonctionne sans aucune dépendance externe
- Les erreurs sont loguées mais ne bloquent pas l'utilisateur

---

## 8. Tableau de bord et statistiques

### Endpoint `GET /api/stats`

Les statistiques calculées incluent :

| Statistique | Description |
|-------------|-------------|
| `total` | Nombre total d'avis |
| `analyzed` | Nombre d'avis analysés |
| `avg_rating` | Moyenne des notes utilisateur |
| `avg_score` | Moyenne des scores IA |
| `avg_sentiment_score` | Moyenne des scores de sentiment |
| `sentiments` | Répartition par sentiment (positive/neutral/negative) |
| `sentiment_percent` | Pourcentages de chaque sentiment |
| `top_topics` | Top 3 des thèmes les plus fréquents |
| `recent_reviews` | 5 avis les plus récents |

### Frontend Dashboard

Le frontend affiche ces informations dans une page Dashboard dédiée avec :

- Une carte principale affichant le nombre total d'avis
- 3 widgets de statistiques (avg rating, avg AI score, avg sentiment)
- La répartition des sentiments via des StatWidget colorés
- Les thèmes populaires sous forme de chips
- Les 5 derniers avis avec actions (analyser, éditer, supprimer)

---

## 9. Administration

### Panneau admin

Une page admin est accessible uniquement aux utilisateurs avec le rôle `admin`. Elle affiche :

- Un **résumé global** : nombre total d'utilisateurs, admins, utilisateurs réguliers, et nombre de reviews
- Une **liste de tous les utilisateurs** avec pour chacun :
  - Informations de profil (nom, email, rôle)
  - Nombre d'avis total et analysés
  - Répartition des sentiments (positive, neutral, negative)
  - Score moyen et note moyenne
  - Date du dernier avis
- Un **moteur de recherche** pour filtrer les utilisateurs par nom, email ou rôle

### Protection

- Le backend protège la route via `abort_unless(auth()->user()?->isAdmin(), 403)`
- Le frontend vérifie le rôle avant la navigation via un guard Vue Router

---

## 10. Documentation API

La documentation complète des endpoints est disponible dans :

- [api.md](./api.md)

Elle couvre :

- Tous les endpoints (13 routes)
- Les formats de requête et réponse
- Les codes d'erreur
- Des exemples de requêtes cURL
- Le récapitulatif des routes avec les niveaux d'authentification

---

## 11. Tests API

### Description des tests

Le fichier `tests/Feature/ApiTest.php` contient **15 tests automatisés** couvrant l'ensemble des fonctionnalités :

#### Tests d'authentification

| Test | Description |
|------|-------------|
| `test_register_returns_token` | Vérifie que l'inscription retourne un token |
| `test_login_returns_token` | Vérifie que la connexion retourne un token |
| `test_login_rejects_wrong_password` | Vérifie le rejet d'un mot de passe incorrect |

#### Tests des avis (CRUD)

| Test | Description |
|------|-------------|
| `test_reviews_index_requires_auth` | Vérifie que la liste nécessite une authentification |
| `test_reviews_index_returns_paginated_list` | Vérifie la pagination des avis |
| `test_store_review_without_analysis` | Vérifie la création d'un avis (mock du service IA) |
| `test_show_review_belongs_to_user` | Vérifie l'accès à un avis propre |
| `test_show_review_forbidden_for_other_user` | Vérifie l'interdiction d'accès aux avis d'autrui |
| `test_delete_review` | Vérifie la suppression d'un avis |

#### Tests des statistiques

| Test | Description |
|------|-------------|
| `test_stats_requires_auth` | Vérifie que les stats nécessitent une authentification |
| `test_stats_returns_expected_keys` | Vérifie la structure de la réponse stats |

#### Tests de l'analyse IA

| Test | Description |
|------|-------------|
| `test_analyze_updates_review` | Vérifie que l'analyse met à jour l'avis (mock) |
| `test_analyze_forbidden_for_other_user` | Vérifie l'interdiction d'analyser un avis d'autrui |

#### Tests d'administration

| Test | Description |
|------|-------------|
| `test_admin_can_view_users_stats` | Vérifie l'accès admin aux stats utilisateurs |
| `test_regular_user_cannot_view_admin_users_stats` | Vérifie l'interdiction d'accès pour un user normal |

### Résultats d'exécution

```
 PASS  Tests\Feature\ApiTest
  ✓ register returns token                          0.32s
  ✓ login returns token                             0.04s
  ✓ login rejects wrong password                    0.02s
  ✓ reviews index requires auth                     0.02s
  ✓ reviews index returns paginated list            0.02s
  ✓ store review without analysis                   0.05s
  ✓ show review belongs to user                     0.02s
  ✓ show review forbidden for other user            0.02s
  ✓ delete review                                   0.02s
  ✓ stats requires auth                             0.01s
  ✓ stats returns expected keys                     0.02s
  ✓ analyze updates review                          0.03s
  ✓ analyze forbidden for other user                0.02s
  ✓ admin can view users stats                      0.02s
  ✓ regular user cannot view admin users stats      0.02s

  Tests:    15 passed (67 assertions)
  Duration: 0.82s
```

### Commande d'exécution

```powershell
cd backend
php artisan test --filter=ApiTest
```

> Vérification locale effectuée le **19/04/2026** :
> **15 tests passés**, **67 assertions validées**.

---

## 12. Frontend séparé

### Architecture frontend

Le frontend est développé dans le dossier `frontend/` et consomme exclusivement les endpoints du backend via Axios.

#### Vues (8 pages)

| Vue | Route | Description |
|-----|-------|-------------|
| `Home.vue` | `/` | Page d'accueil publique avec présentation du produit |
| `Register.vue` | `/register` | Formulaire d'inscription |
| `Login.vue` | `/login` | Formulaire de connexion |
| `Dashboard.vue` | `/dashboard` | Tableau de bord avec statistiques et reviews récentes |
| `Reviews.vue` | `/reviews` | Liste complète des avis avec recherche et filtrage |
| `Submit.vue` | `/submit` | Formulaire de soumission d'un nouvel avis |
| `Results.vue` | `/results/:id` | Résultat de l'analyse IA d'un avis |
| `AdminUsers.vue` | `/admin` | Panneau d'administration (admin only) |

#### Composants réutilisables (5)

| Composant | Rôle |
|-----------|------|
| `LoginForm.vue` | Formulaire de login utilisé dans la vue Login |
| `ReviewCreate.vue` | Formulaire de création d'avis avec étoiles de notation |
| `ReviewList.vue` | Liste d'avis avec édition inline, suppression, et analyse |
| `StatWidget.vue` | Widget de statistique coloré (positive/negative/neutral/info) |
| `HelloWorld.vue` | Composant par défaut Vite (non utilisé) |

#### Composables (3)

| Composable | Rôle |
|------------|------|
| `useAuth.js` | Gestion de l'authentification (login, register, logout, fetchUser) |
| `useReviews.js` | CRUD des avis (fetch, pagination, submit, update, delete) |
| `useTheme.js` | Thème clair/sombre avec persistance dans le localStorage |

#### Layout

- `DefaultLayout.vue` : Barre de navigation responsive, toggle thème, menu conditionnel selon le rôle

#### Intercepteurs Axios

- Injection automatique du token Bearer dans chaque requête
- Redirection vers `/` en cas de réponse 401

#### Route guards

- `requiresAuth` : Redirige vers `/login` si non connecté
- `guest` : Redirige vers `/dashboard` si déjà connecté
- `adminOnly` : Vérifie le rôle admin via l'API

---

## 13. Screenshots

Les captures d'écran suivantes illustrent les principales interfaces de l'application :

### 01 — Page d'accueil

![Page d'accueil de ReviewScope](./screenshots/01_home.png)

La page d'accueil présente le produit avec un hero section, une prévisualisation d'analyse, et les fonctionnalités clés.

---

### 02 — Inscription

![Formulaire d'inscription](./screenshots/02_register.png)

Le formulaire d'inscription avec validation côté client et côté serveur.

---

### 03 — Connexion

![Formulaire de connexion](./screenshots/03_login.png)

Le formulaire de connexion avec gestion des erreurs d'authentification.

---

### 04 — Dashboard

![Tableau de bord](./screenshots/04_dashboard.png)

Le tableau de bord affiche les statistiques consolidées, les widgets de scores, et les avis récents.

---

### 05 — Formulaire de nouvel avis

![Formulaire de nouvel avis](./screenshots/05_new_review.png)

Le formulaire de création d'un nouvel avis avec système de notation par étoiles.

---

### 06 — Soumission d'un avis

![Confirmation de soumission](./screenshots/06_submit.png)

La page de confirmation après soumission d'un avis.

---

### 07 — Résultat d'analyse IA

![Résultat d'analyse](./screenshots/07_results.png)

La page de résultat affiche le sentiment détecté, le score de satisfaction, les thèmes extraits, et les métadonnées de l'analyse.

---

### 08 — Liste des avis

![Liste des avis](./screenshots/08_reviews.png)

La page de gestion complète des avis avec recherche instantanée, édition inline et actions CRUD.

---

### 09 — Dashboard admin

![Dashboard administrateur](./screenshots/09_dashboard_admin.png)

Le tableau de bord administrateur avec vue globale sur toutes les données de la plateforme.

---

### 10 — Panneau d'administration

![Administration des utilisateurs](./screenshots/10_admin.png)

Le panneau admin affiche la liste des utilisateurs avec leurs statistiques individuelles, rôles, et activité.

---

## 14. Conclusion

Le projet **ReviewScope** couvre l'ensemble des attentes du cahier des charges :

| Livrable | Statut |
|----------|--------|
| API REST Laravel complète | ✅ 13 endpoints documentés |
| Documentation API | ✅ Complète avec exemples |
| Frontend séparé consommant les endpoints | ✅ 8 vues, 5 composants, 3 composables |
| Authentification | ✅ Sanctum tokens + rôles |
| CRUD des avis | ✅ Complet avec policies |
| Analyse IA | ✅ Hugging Face + fallback rule-based |
| Tableau de bord | ✅ Statistiques consolidées |
| Administration | ✅ Panneau dédié |
| Tests automatisés | ✅ 15 tests, 67 assertions |
| Screenshots | ✅ 10 captures d'écran |

Le projet constitue une base exploitable, avec une architecture claire et extensible, prête pour un déploiement en production.
