#!/usr/bin/env bash
# Arma release.tar.gz con la app ya compilada: app/, public/ e install.sh.
set -euo pipefail

test -f public/build/manifest.json || { echo "ERROR: falta compilar el frontend."; exit 1; }
test -f vendor/autoload.php || { echo "ERROR: falta instalar Composer."; exit 1; }

rm -rf release release.tar.gz
mkdir -p release/app release/public

cp -R app bootstrap config database resources routes vendor artisan composer.json composer.lock release/app/
rm -f release/app/database/*.sqlite

# storage y hot son de cada computadora.
tar -C public --exclude=./storage --exclude=./hot --exclude=./fonts-manifest.dev.json -cf - . | tar -C release/public -xf -

cp .github/scripts/install.sh release/
tar -C release -czf release.tar.gz .
rm -rf release

ls -lh release.tar.gz
