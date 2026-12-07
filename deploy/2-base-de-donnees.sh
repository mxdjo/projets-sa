#!/usr/bin/env bash
# Rôle et base PostgreSQL du catalogue Projets-SA (une fois, en root).
#   sudo bash deploy/2-base-de-donnees.sh
set -euo pipefail
[[ $EUID -eq 0 ]] || { echo "À lancer en root (sudo)."; exit 1; }

read -rsp "Mot de passe du rôle projets_sa : " MDP; echo
[[ ${#MDP} -ge 16 ]] || { echo "Utilisez au moins 16 caractères."; exit 1; }

sudo -u postgres psql -v ON_ERROR_STOP=1 -v mdp="$MDP" <<'SQL'
CREATE ROLE projets_sa LOGIN PASSWORD :'mdp';
CREATE DATABASE projets_sa OWNER projets_sa ENCODING 'UTF8' TEMPLATE template0;
\connect projets_sa
REVOKE ALL ON SCHEMA public FROM PUBLIC;
GRANT USAGE, CREATE ON SCHEMA public TO projets_sa;
SQL

echo "Base « projets_sa » créée. Reportez le mot de passe dans /var/www/projets-sa/.env (DB_PASSWORD)."
