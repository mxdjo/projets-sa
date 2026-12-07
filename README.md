# Projet Satsang — catalogue des projets Satsang (équipe Projets-SA)

Catalogue public (pagnes, sacs, nappes de table, verres, tasses, chaînes, bracelets, parapluies…)
avec commande par WhatsApp, et back office :

- **administrateur** : tableau de bord (chiffres, numéro WhatsApp de la responsable, création et
  gestion des comptes) et gestion de tous les articles ;
- **contributeur** : ajoute et modifie ses propres articles (photo, nom, catégorie, prix, quantité disponible).

Pile : Laravel 13, PostgreSQL, Blade, Vite (CSS sans framework), Pest.

## Installation locale

```bash
cd projets-sa
composer install && npm install
cp .env.example .env && php artisan key:generate   # puis renseigner DB_*
php artisan migrate --seed       # crée les tables et les 6 pagnes de la maquette (exemples)
php artisan storage:link         # photos publiques
php artisan sa:creer-admin       # premier administrateur (les autres comptes se créent au tableau de bord)
npm run build
php artisan serve --port=9001    # 9000 est utilisé par patrimoine
```

- Catalogue : `/` · Back office : `/admin`
- Tests : `php artisan test` (base `projets_sa_test`)

Déploiement : [deploy/GUIDE-DEPLOIEMENT.md](deploy/GUIDE-DEPLOIEMENT.md).
