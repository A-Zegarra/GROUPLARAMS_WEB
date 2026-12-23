#!/usr/bin/env bash
# =============================================================================
#  Script que se ejecuta EN EL SERVIDOR durante cada despliegue.
#  Lo envía GitHub Actions por SSH; no hace falta copiarlo a mano.
#
#  Uso:  bash remote.sh <check|pre|post>
#    check  Solo revisa el servidor (no cambia nada).
#    pre    Respaldo de base de datos y código, y modo mantenimiento.
#    post   Migraciones, caché y sale de mantenimiento.
#
#  NUNCA toca: .env, storage/ (fotos que sube el cliente) ni la base de datos
#  (salvo agregar tablas/columnas nuevas con las migraciones).
# =============================================================================
set -uo pipefail

STEP="${1:-check}"
APP_DIR="$HOME/${APP_DIR:-laravel_app}"
PUBLIC_DIR="$HOME/${PUBLIC_DIR:-public_html}"
BACKUP_DIR="$HOME/respaldos_web"
KEEP=10

# PHP de consola: se busca una versión 8.3 o superior.
PHP_BIN=""
for candidate in "${PHP_BIN_OVERRIDE:-}" php /opt/cpanel/ea-php84/root/usr/bin/php /opt/cpanel/ea-php83/root/usr/bin/php /usr/local/bin/php; do
    [ -n "$candidate" ] || continue
    if command -v "$candidate" >/dev/null 2>&1 && "$candidate" -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);' 2>/dev/null; then
        PHP_BIN="$candidate"
        break
    fi
done

say() { printf '\n\033[1;34m▶ %s\033[0m\n' "$*"; }
artisan() { (cd "$APP_DIR" && "$PHP_BIN" artisan "$@"); }

env_value() {
    grep -E "^$1=" "$APP_DIR/.env" 2>/dev/null | tail -n1 | cut -d= -f2- | tr -d '\r' | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//"
}

case "$STEP" in

check)
    say "Revisión del servidor (no se modifica nada)"
    echo "Usuario:            $(whoami)"
    echo "Carpeta de la app:  $APP_DIR  $( [ -f "$APP_DIR/artisan" ] && echo '✔ (artisan encontrado)' || echo '✘ NO ENCONTRADA')"
    echo "Carpeta pública:    $PUBLIC_DIR  $( [ -f "$PUBLIC_DIR/index.php" ] && echo '✔' || echo '✘ sin index.php')"
    echo "Archivo .env:       $( [ -f "$APP_DIR/.env" ] && echo '✔ existe (no se toca)' || echo '✘ NO EXISTE')"
    echo "PHP de consola:     ${PHP_BIN:-✘ no se encontró PHP 8.3+} $( [ -n "$PHP_BIN" ] && "$PHP_BIN" -r 'echo PHP_VERSION;')"
    echo "rsync:              $(command -v rsync || echo "✘ no disponible (necesario para subir archivos)")"
    echo "mysqldump:          $(command -v mysqldump || echo 'no disponible (se omitirá el respaldo de BD)')"
    echo "Conexión BD:        $(env_value DB_CONNECTION) / base: $(env_value DB_DATABASE)"
    if [ -L "$PUBLIC_DIR/storage" ]; then
        echo "Enlace de fotos:    ✔ $PUBLIC_DIR/storage -> $(readlink "$PUBLIC_DIR/storage")"
    elif [ -d "$PUBLIC_DIR/storage" ]; then
        echo "Enlace de fotos:    ⚠ $PUBLIC_DIR/storage es una carpeta normal (se dejará como está)"
    else
        echo "Enlace de fotos:    ✘ no existe (se creará en el despliegue)"
    fi
    echo "Fotos del cliente:  $(find "$APP_DIR/storage/app/public" -type f 2>/dev/null | wc -l) archivos en storage/app/public"
    echo "Fotos en public:    $(find "$PUBLIC_DIR/storage" -type f 2>/dev/null | wc -l) archivos en $(basename "$PUBLIC_DIR")/storage"
    if [ -n "$PHP_BIN" ] && [ -f "$APP_DIR/artisan" ]; then
        echo "Disco 'public' guarda en: $(cd "$APP_DIR" && "$PHP_BIN" artisan tinker --execute="echo config('filesystems.disks.public.root');" 2>/dev/null | tail -n1)"
    fi
    (cd "$APP_DIR/storage/app/public" 2>/dev/null && find . -type f | sort) > /tmp/.fotos_app
    (cd "$PUBLIC_DIR/storage" 2>/dev/null && find . -type f | sort) > /tmp/.fotos_pub
    echo "Solo en storage/app/public:  $(comm -23 /tmp/.fotos_app /tmp/.fotos_pub | wc -l) archivos"
    echo "Solo en public_html/storage: $(comm -13 /tmp/.fotos_app /tmp/.fotos_pub | wc -l) archivos"
    rm -f /tmp/.fotos_app /tmp/.fotos_pub
    echo "index.php público apunta a: $(grep -o "__DIR__\.'[^']*vendor/autoload.php'" "$PUBLIC_DIR/index.php" 2>/dev/null || echo '?')"
    if [ -n "$PHP_BIN" ] && [ -f "$APP_DIR/artisan" ]; then
        say "Migraciones pendientes"
        artisan migrate:status 2>/dev/null | grep -i -E "pending|pendiente" || echo "Ninguna pendiente o no se pudo consultar."
    fi
    ;;

pre)
    [ -n "$PHP_BIN" ] || { echo "✘ No se encontró PHP 8.3+ en el servidor."; exit 1; }
    [ -f "$APP_DIR/.env" ] || { echo "✘ Falta $APP_DIR/.env. Se cancela para no dejar la web sin configuración."; exit 1; }
    mkdir -p "$BACKUP_DIR"
    STAMP="$(date +%Y%m%d-%H%M%S)"

    say "Respaldo de la base de datos"
    if [ "$(env_value DB_CONNECTION)" = "mysql" ] && command -v mysqldump >/dev/null 2>&1; then
        MYSQL_PWD="$(env_value DB_PASSWORD)" mysqldump --single-transaction --quick --no-tablespaces \
            -h "$(env_value DB_HOST)" -P "$(env_value DB_PORT)" -u "$(env_value DB_USERNAME)" "$(env_value DB_DATABASE)" \
            | gzip > "$BACKUP_DIR/bd-$STAMP.sql.gz" \
            && echo "✔ $BACKUP_DIR/bd-$STAMP.sql.gz" \
            || { echo "✘ Falló el respaldo de la base de datos. Se cancela el despliegue."; rm -f "$BACKUP_DIR/bd-$STAMP.sql.gz"; exit 1; }
    else
        echo "⚠ Respaldo de BD omitido (no es MySQL o no hay mysqldump)."
    fi

    say "Respaldo del código actual"
    tar czf "$BACKUP_DIR/codigo-$STAMP.tgz" -C "$HOME" \
        --exclude="$(basename "$APP_DIR")/vendor" --exclude="$(basename "$APP_DIR")/storage" --exclude="$(basename "$APP_DIR")/node_modules" \
        "$(basename "$APP_DIR")" "$(basename "$PUBLIC_DIR")/index.php" "$(basename "$PUBLIC_DIR")/.htaccess" "$(basename "$PUBLIC_DIR")/build" 2>/dev/null
    echo "✔ $BACKUP_DIR/codigo-$STAMP.tgz"

    # Conservar solo los últimos respaldos.
    ls -1t "$BACKUP_DIR"/bd-*.sql.gz 2>/dev/null | tail -n +$((KEEP + 1)) | xargs -r rm -f
    ls -1t "$BACKUP_DIR"/codigo-*.tgz 2>/dev/null | tail -n +$((KEEP + 1)) | xargs -r rm -f

    say "Modo mantenimiento"
    artisan down --retry=15 --refresh=15 || true
    ;;

post)
    [ -n "$PHP_BIN" ] || { echo "✘ No se encontró PHP 8.3+ en el servidor."; exit 1; }
    # Pase lo que pase, la web vuelve a estar en línea al terminar.
    trap 'say "Saliendo de mantenimiento"; artisan up || true' EXIT

    say "Carpetas de trabajo"
    mkdir -p "$APP_DIR"/storage/app/public "$APP_DIR"/storage/framework/{cache/data,sessions,views} "$APP_DIR"/storage/logs "$APP_DIR"/bootstrap/cache
    rm -f "$APP_DIR"/bootstrap/cache/*.php

    if [ ! -e "$PUBLIC_DIR/storage" ]; then
        ln -s "$APP_DIR/storage/app/public" "$PUBLIC_DIR/storage" && echo "✔ Enlace de fotos creado"
    fi

    say "Migraciones (solo agregan tablas o columnas nuevas)"
    artisan migrate --force || { echo "✘ Falló la migración. Revisa el error arriba; el respaldo está en $BACKUP_DIR."; exit 1; }

    say "Optimización"
    artisan optimize:clear
    artisan cache:clear
    artisan optimize

    echo
    echo "✔ Despliegue terminado: $(date '+%d/%m/%Y %H:%M')"
    ;;

*)
    echo "Uso: bash remote.sh <check|pre|post>"
    exit 1
    ;;
esac
