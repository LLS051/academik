#!/usr/bin/env bash
# Se ejecuta en el servidor, dentro de DEPLOY_DIR/.release. Pone la versión
# nueva, migra y, si algo falla, vuelve a los archivos de la versión anterior.
# Nunca toca .env ni storage.
set -euo pipefail

RELEASE="$DEPLOY_DIR/.release"
PREVIOUS="$DEPLOY_DIR/.previous"
APP_ITEMS="app bootstrap config database resources routes vendor artisan composer.json composer.lock"
PUBLIC_ITEMS="build images index.php"

fail() { echo "ERROR: $1"; exit 1; }

# --- Comprobaciones, antes de cambiar nada
cd "$DEPLOY_DIR"
[ -f .env ] || fail "falta $DEPLOY_DIR/.env (créalo a mano la primera vez)."
grep -q '^DEMO_QUICK_ACCESS=' .env || fail "el .env de $DEPLOY_DIR no es de la academia (falta DEMO_QUICK_ACCESS). No se cambió nada."
grep -Eq '^APP_KEY="?base64:.+' .env || fail "falta APP_KEY en $DEPLOY_DIR/.env."
[ -d "$PUBLIC_DIR" ] || fail "no existe la carpeta pública $PUBLIC_DIR."
if [ -e "$PUBLIC_DIR/storage" ] && [ ! -L "$PUBLIC_DIR/storage" ]; then
  fail "$PUBLIC_DIR/storage existe y no es un enlace."
fi
if [ -f "$PUBLIC_DIR/index.php" ] && ! grep -qF "$DEPLOY_DIR/bootstrap/app.php" "$PUBLIC_DIR/index.php"; then
  fail "$PUBLIC_DIR ya tiene otro sitio (index.php). Muévelo o bórralo antes de desplegar."
fi
php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || fail "el servidor usa PHP $(php -r 'echo PHP_VERSION;') y se necesita 8.3 o superior."
for extension in gd intl mbstring pdo_mysql fileinfo; do
  php -r "exit(extension_loaded('$extension') ? 0 : 1);" || fail "falta la extensión $extension de PHP."
done

chmod 600 .env
mkdir -p storage/app/private storage/app/public storage/framework/cache/data \
  storage/framework/sessions storage/framework/views storage/logs

# index.php carga la app desde DEPLOY_DIR y usa su propia carpeta como pública.
sed -i "s#__DIR__\.'/\.\./#'$DEPLOY_DIR/#g" "$RELEASE/public/index.php"
sed -i "s#^\(\$app = require_once .*\)#\1\n\n\$app->usePublicPath(__DIR__);#" "$RELEASE/public/index.php"
grep -qF "$DEPLOY_DIR/bootstrap/app.php" "$RELEASE/public/index.php" || fail "no se pudo preparar index.php."
grep -qF 'usePublicPath(__DIR__)' "$RELEASE/public/index.php" || fail "no se pudo preparar index.php."

# --- Cambio de versión
rm -rf "$PREVIOUS"
mkdir -p "$PREVIOUS/app" "$PREVIOUS/public"
MOVED_APP=""
MOVED_PUBLIC=""

rollback() {
  trap - ERR
  echo "ERROR: el deploy falló. Se restauran los archivos anteriores."
  for item in $MOVED_APP; do
    rm -rf "${DEPLOY_DIR:?}/$item"
    if [ -e "$PREVIOUS/app/$item" ]; then mv "$PREVIOUS/app/$item" "$DEPLOY_DIR/$item"; fi
  done
  for item in $MOVED_PUBLIC; do
    rm -rf "${PUBLIC_DIR:?}/$item"
    if [ -e "$PREVIOUS/public/$item" ]; then mv "$PREVIOUS/public/$item" "$PUBLIC_DIR/$item"; fi
  done
  if [ -f "$DEPLOY_DIR/artisan" ]; then (cd "$DEPLOY_DIR" && php artisan up) || true; fi
  exit 1
}
trap rollback ERR

if [ -f artisan ]; then php artisan down --retry=15 || true; fi

for item in $APP_ITEMS; do
  MOVED_APP="$MOVED_APP $item"
  if [ -e "$DEPLOY_DIR/$item" ]; then mv "$DEPLOY_DIR/$item" "$PREVIOUS/app/$item"; fi
  mv "$RELEASE/app/$item" "$DEPLOY_DIR/$item"
done

for item in $PUBLIC_ITEMS; do
  MOVED_PUBLIC="$MOVED_PUBLIC $item"
  if [ -e "$PUBLIC_DIR/$item" ]; then mv "$PUBLIC_DIR/$item" "$PREVIOUS/public/$item"; fi
  mv "$RELEASE/public/$item" "$PUBLIC_DIR/$item"
done
cp -R "$RELEASE/public/." "$PUBLIC_DIR/"

ln -sfn "$DEPLOY_DIR/storage/app/public" "$PUBLIC_DIR/storage"

php artisan optimize:clear --except=cache
php artisan migrate --force

# Datos de muestra: solo la primera vez y solo donde la demo está activa.
if grep -Eq '^DEMO_QUICK_ACCESS="?true' .env && [ ! -f storage/app/.sample-data ]; then
  php artisan db:seed --force
  touch storage/app/.sample-data
fi

php artisan optimize
php artisan up

trap - ERR
rm -rf "$RELEASE"
echo "Deploy develop completo."
