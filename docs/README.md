# Documentation — ReviewScope

Ce dossier contient l'ensemble des livrables documentaires du projet.

## Livrables

| Document | Description |
|----------|-------------|
| [api.md](./api.md) | Documentation complète de l'API REST (13 endpoints, formats, exemples) |
| [rapport-projet.md](./rapport-projet.md) | Rapport global : architecture, modèle de données, méthode IA, tests, screenshots |
| [screenshots/](./screenshots/) | 9 captures d'écran de l'application en fonctionnement |

## Résumé du projet

**ReviewScope** est une plateforme d'analyse d'avis clients composée de :

- **Backend** : API REST Laravel 12 avec 13 endpoints documentés
- **Frontend** : Application Vue 3 / Vite avec 8 pages et 5 composants réutilisables
- **IA** : Service d'analyse de sentiment (Hugging Face + fallback rule-based local)
- **Tests** : 15 tests automatisés PHPUnit (67 assertions, tous passés)
- **Base de données** : SQLite avec 2 tables principales (users, reviews)

## Arborescence des livrables

```
docs/
├── README.md                 ← Ce fichier
├── api.md                    ← Documentation API complète
├── rapport-projet.md         ← Rapport de projet complet
└── screenshots/
    ├── README.md             ← Index des captures
    ├── 01_home.png
    ├── 02_register.png
    ├── 03_login.png
    ├── 04_dashboard.png
    ├── 05_submit.png
    ├── 06_results.png
    ├── 07_reviews.png
    ├── 08_dashboard_admin.png
    └── 09_admin.png
```
