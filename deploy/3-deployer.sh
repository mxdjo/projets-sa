#!/usr/bin/env bash
# Première installation et mises à jour du catalogue Projets-SA.
#   sudo -u eck bash /var/www/projets-sa/deploy/3-deployer.sh [url-du-depot-git] [branche]
# Lancé depuis n'importe où ; l'application est dans /var/www/projets-sa.
set -euo pipefail
umask 0002

APP=/var/www/projets-sa
DEPOT="${1:-}"
BRANCHE="${2:-main}"

if [[ ! -d "$APP/.git" ]]; then
  [[ -n "$DEPOT" ]] || { echo "Première installation : indiquez l'URL du dépôt git."; exit 1; }
  git clone --branch "$BRANCHE" "$DEPOT" "$APP"
  cp "$APP/deploy/env.production.exemple" "$APP/.env"
  echo "Complétez $APP/.env (DB_PASSWORD, APP_URL) puis relancez ce script."
  exit 0
fi

cd "$APP"

# Maintenance seulement si l'application est déjà installée (vendor/ et assets présents).
if [[ -f vendor/autoload.php && -f public/build/manifest.json && ! -f storage/framework/down ]]; then
  php artisan down --retry=30 || true
fi

git fetch --quiet origin "$BRANCHE"
git reset --hard "origin/$BRANCHE"

composer install --no-dev --optimize-autoloader --no-interaction
# La clé se génère après composer : artisan a besoin de vendor/.
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force
npm ci --no-audit --no-fund
npm run build
rm -rf node_modules

php artisan migrate --force
[[ -L public/storage ]] || php artisan storage:link

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Droits d'écriture pour PHP-FPM (groupe nginx) et contexte SELinux.
chgrp -R nginx storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true
find storage bootstrap/cache -type d -user "$(id -un)" -exec chmod g+s {} + 2>/dev/null || true
chgrp nginx .env && chmod 640 .env
sudo /usr/sbin/restorecon -R /var/www/projets-sa/storage /var/www/projets-sa/bootstrap/cache

php artisan up
sudo /usr/bin/systemctl reload php-fpm

echo "Déploiement terminé ($(git rev-parse --short HEAD))."
