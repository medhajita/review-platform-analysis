# ReviewScope

> Plateforme d'analyse d'avis clients avec intelligence artificielle

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=flat&logo=laravel&logoColor=white)
![Vue](https://img.shields.io/badge/Vue-3-42b883?style=flat&logo=vue.js&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5-646CFF?style=flat&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-15%20passed%20%E2%9C%93-brightgreen?style=flat)

---

## Présentation

**ReviewScope** est une application web full-stack permettant de collecter, analyser et visualiser des avis clients. Chaque avis est automatiquement analysé par un modèle d'IA (Hugging Face — Qwen 2.5-7B) pour en extraire le sentiment, un score de satisfaction et les thèmes principaux.

### Fonctionnalités

- Authentification sécurisée avec Laravel Sanctum (tokens)
- Soumission et gestion CRUD des avis (avec notation par étoiles)
- Analyse IA automatique : sentiment, score, topics
- Tableau de bord avec statistiques consolidées
- Panneau d'administration (gestion utilisateurs + vue globale)
- Mode sombre / clair persistant
- API REST documentée (13 endpoints)

---

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Backend | Laravel 12 — PHP 8.2 |
| Authentification | Laravel Sanctum |
| Base de données | SQLite |
| Frontend | Vue 3 + Vite |
| HTTP client | Axios |
| IA | Hugging Face (Qwen 2.5-7B) + fallback rule-based |

---

## Structure du projet

```
review-analysis-platform/
├── backend/          ← API Laravel 12
│   ├── app/Http/Controllers/    ← 5 contrôleurs
│   ├── app/Models/              ← User, Review
│   ├── app/Policies/            ← ReviewPolicy
│   ├── app/Services/            ← AnalysisService
│   ├── database/seeders/        ← DatabaseSeeder, ReviewSeeder
│   └── routes/api.php
├── frontend/         ← Vue 3 + Vite
│   └── src/
│       ├── views/               ← 8 vues
│       ├── components/          ← 5 composants
│       └── composables/         ← useAuth, useReviews, useTheme
└── docs/
    ├── api.md                   ← Documentation API complète
    ├── rapport-projet.md        ← Rapport technique
    └── screenshots/             ← 10 captures d'écran
```

---

## Lancement rapide

### Prérequis

- PHP 8.2+ et Composer
- Node.js 18+ et npm

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

> API disponible sur `http://localhost:8000`

### Frontend

```bash
cd frontend
npm install
npm run dev
```

> Application disponible sur `http://localhost:5173`

### Tests

```bash
cd backend
php artisan test --filter=ApiTest
```

> 15 tests — 67 assertions — tous passés ✓

---

## Comptes de démonstration

| Nom | Email | Mot de passe | Rôle |
|-----|-------|--------------|------|
| Admin | `admin@example.com` | `password` | admin |
| Test User | `test@example.com` | `password` | user |
| Med | `med@example.com` | `password` | user |
| Oumayma Mektane | `oumayma.mektane@example.com` | `password` | user |
| Israe El Hilali | `israe.elhilali@example.com` | `password` | user |

---

## Screenshots

### Page d'accueil
![Home](docs/screenshots/01_home.png)

### Inscription
![Register](docs/screenshots/02_register.png)

### Connexion
![Login](docs/screenshots/03_login.png)

### Dashboard
![Dashboard](docs/screenshots/04_dashboard.png)

### Formulaire de nouvel avis
![New Review](docs/screenshots/05_new_review.png)

### Confirmation de soumission
![Submit](docs/screenshots/06_submit.png)

### Résultat d'analyse IA
![Results](docs/screenshots/07_results.png)

### Liste des avis
![Reviews](docs/screenshots/08_reviews.png)

### Dashboard Admin
![Dashboard Admin](docs/screenshots/09_dashboard_admin.png)

### Panneau d'administration
![Admin](docs/screenshots/10_admin.png)

---

## Livrables

| Livrable | Chemin |
|----------|--------|
| API REST Laravel complète | [`backend/`](./backend/) |
| Documentation API | [`docs/api.md`](./docs/api.md) |
| Frontend séparé Vue 3 | [`frontend/`](./frontend/) |
| Rapport de projet | [`docs/rapport-projet.md`](./docs/rapport-projet.md) |
| Screenshots | [`docs/screenshots/`](./docs/screenshots/) |
