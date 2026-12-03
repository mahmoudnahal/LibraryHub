#!/bin/sh
set -e
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

i=0
until php artisan migrate --force; do
  i=$((i+1))
  if [ "$i" -ge 30 ]; then
    echo "Database is not reachable, giving up."
    exit 1
  fi
  echo "Waiting for the database ($i/30)..."
  sleep 3
done

php artisan db:seed --force
exec php artisan serve --host=0.0.0.0 --port=8000