#!/usr/bin/env bash
set -euo pipefail

echo "==> Menghentikan container lama (jika ada)..."
docker compose down --remove-orphans || true

echo "==> Mengambil kode terbaru dari branch main..."
git fetch origin main
git reset --hard origin/main

if [ ! -f .env ]; then
  echo "==> Membuat .env dari .env.production.example..."
  cp .env.production.example .env

  DB_PASS=$(openssl rand -hex 16)
  DB_ROOT_PASS=$(openssl rand -hex 16)
  sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=${DB_PASS}/" .env
  sed -i "s/^DB_ROOT_PASSWORD=.*/DB_ROOT_PASSWORD=${DB_ROOT_PASS}/" .env
fi

echo "==> Build & jalankan container Docker..."
docker compose up -d --build

if grep -q '^APP_KEY=$' .env; then
  echo "==> Generate APP_KEY..."
  docker compose exec -T app php artisan key:generate --force
fi

echo "==> Menjalankan migrasi & seeder database..."
docker compose exec -T app php artisan migrate --force --seed

echo "==> Optimasi cache Laravel..."
docker compose exec -T app php artisan optimize

echo "==> Selesai! Pastikan Caddyfile VPS mengarah ke mbauniform.duckdns.org -> mbauniform-app:80"
