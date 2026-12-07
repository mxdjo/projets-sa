#!/usr/bin/env bash
# Préparation du serveur pour le catalogue Projets-SA (une fois, en root).
# Prérequis : le serveur a déjà été installé pour patrimoine (Nginx, PHP-FPM,
# PostgreSQL, utilisateur de déploiement « eck ») avec patrimoine/deploy/1-installer-serveur.sh.
#   git clone <url-du-depot> /tmp/projets-sa && sudo bash /tmp/projets-sa/deploy/1-preparer-serveur.sh
set -euo pipefail
[[ $EUID -eq 0 ]] || { echo "À lancer en root (sudo)."; exit 1; }
id eck >/dev/null 2>&1 || { echo "Utilisateur eck absent : installez d'abord le serveur (patrimoine)."; exit 1; }

APP=/var/www/projets-sa

echo "==> Dossier $APP"
mkdir -p "$APP"
chown eck:nginx "$APP"

echo "==> Droits sudo limités pour le déploiement"
cat > /etc/sudoers.d/projets-sa <<SUDO
eck ALL=(root) NOPASSWD: /usr/sbin/restorecon -R $APP/storage $APP/bootstrap/cache, /usr/bin/systemctl reload php-fpm
SUDO
chmod 440 /etc/sudoers.d/projets-sa
visudo -cf /etc/sudoers.d/projets-sa

echo "==> SELinux : storage et bootstrap/cache en écriture pour PHP-FPM"
for d in storage bootstrap/cache; do
  semanage fcontext -a -t httpd_sys_rw_content_t "$APP/$d(/.*)?" 2>/dev/null \
    || semanage fcontext -m -t httpd_sys_rw_content_t "$APP/$d(/.*)?"
done

echo "==> Nginx"
cp "$(dirname "$0")/nginx/projets-sa.conf" /etc/nginx/conf.d/projets-sa.conf
nginx -t && systemctl reload nginx

echo
echo "Serveur prêt pour Projets-SA. Étapes suivantes :"
echo "  1. sudo bash /tmp/projets-sa/deploy/2-base-de-donnees.sh"
echo "  2. sudo -u eck bash /tmp/projets-sa/deploy/3-deployer.sh <url-du-depot-git>"
echo "  3. Nom de domaine dans /etc/nginx/conf.d/projets-sa.conf puis : sudo certbot --nginx -d <domaine>"
