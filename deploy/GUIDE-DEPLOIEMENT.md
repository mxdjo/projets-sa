# Déploiement du catalogue Projets-SA

Le catalogue s'installe sur le **même serveur AlmaLinux 10 que la Gestion du patrimoine**. Nginx, PHP-FPM,
PostgreSQL et l'utilisateur de déploiement `eck` doivent déjà être en place
(installés par `deploy/1-installer-serveur.sh` du dépôt patrimoine).

L'application est clonée dans `/var/www/projets-sa` et Nginx sert `/var/www/projets-sa/public`.

## 1. Préparer le serveur (une fois)

```bash
git clone <url-du-depot> /tmp/projets-sa
sudo bash /tmp/projets-sa/deploy/1-preparer-serveur.sh
sudo bash /tmp/projets-sa/deploy/2-base-de-donnees.sh
```

Le premier script crée `/var/www/projets-sa` (propriétaire `eck`, groupe `nginx`), donne les droits
sudo limités, règle SELinux et installe `/etc/nginx/conf.d/projets-sa.conf`.
Le second crée le rôle et la base PostgreSQL `projets_sa`.

## 2. Installer l'application

```bash
sudo -u eck bash /tmp/projets-sa/deploy/3-deployer.sh <url-du-depot> main
sudo -u eck nano /var/www/projets-sa/.env          # DB_PASSWORD, APP_URL
sudo -u eck bash /var/www/projets-sa/deploy/3-deployer.sh
cd /var/www/projets-sa
sudo -u nginx php artisan db:seed --force          # facultatif : les 6 pagnes de la maquette + numéro par défaut
sudo -u nginx php artisan sa:creer-admin           # premier administrateur
rm -rf /tmp/projets-sa
```

Ensuite, dans le **tableau de bord** (`/admin`) : saisir le numéro WhatsApp de la responsable et créer
les comptes des contributeurs.

## 3. Nom de domaine et HTTPS

1. Remplacez `catalogue.exemple.ci` dans `/etc/nginx/conf.d/projets-sa.conf`.
2. `sudo nginx -t && sudo systemctl reload nginx`
3. `sudo certbot --nginx -d <domaine>`

## Mises à jour

```bash
sudo -u eck bash /var/www/projets-sa/deploy/3-deployer.sh
```

## Sauvegardes

Pas encore automatisées pour ce projet. À sauvegarder : la base `projets_sa`
(`pg_dump`) et les photos dans `storage/app/public/articles`.
