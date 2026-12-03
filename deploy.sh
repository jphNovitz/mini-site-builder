#!/usr/bin/env bash
# Déploiement de cartes (macartedigitale.be) sur le VPS-2
set -euo pipefail
cd "$(dirname "$0")"

echo "==> Récupération du code"
git pull --ff-only

echo "==> Build de l'image"
docker compose build

echo "==> Redémarrage (migrate tourne avant app et scheduler)"
docker compose up -d --force-recreate

echo "==> État"
docker compose ps -a

echo "==> Nettoyage des anciennes images"
docker image prune -f
