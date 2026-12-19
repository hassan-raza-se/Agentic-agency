#!/usr/bin/env bash
# One-step rebuild of the Birunix website (birunix.com) on any machine with Docker.
#   cp .env.example .env   # edit it
#   ./setup.sh
set -euo pipefail
cd "$(dirname "$0")"

[ -f .env ] || { cp .env.example .env; echo "Created .env from .env.example (edit it to change ports/passwords)."; }
set -a; . ./.env; set +a

wp() { docker compose --profile tools run --rm -T cli "$@"; }

echo "==> Starting database and web server"
docker compose up -d db wordpress

echo "==> Waiting for WordPress files"
for i in $(seq 1 60); do
  wp core version >/dev/null 2>&1 && break
  sleep 3
done

if ! wp core is-installed >/dev/null 2>&1; then
  PASS="${ADMIN_PASSWORD:-}"
  [ -n "$PASS" ] || PASS="$(LC_ALL=C tr -dc 'A-Za-z0-9' </dev/urandom | head -c 20)"
  echo "==> Installing WordPress"
  wp core install --url="$SITE_URL" --title="$SITE_TITLE" \
    --admin_user="$ADMIN_USER" --admin_email="$ADMIN_EMAIL" --admin_password="$PASS" --skip-email
  GENERATED_PASS="$PASS"
fi

echo "==> Theme"
wp theme activate hello-elementor

echo "==> Plugins from WordPress.org"
grep -vE '^\s*(#|$)' data/plugins-wporg.txt | while read -r slug; do
  wp plugin is-installed "$slug" >/dev/null 2>&1 || wp plugin install "$slug" --quiet || echo "   ! could not install $slug"
done

echo "==> Bundled plugins (not on WordPress.org)"
for dir in wp-content/plugins/*/; do
  name="$(basename "$dir")"
  docker compose --profile tools run --rm -T --entrypoint sh cli -c \
    "rm -rf /var/www/html/wp-content/plugins/$name && cp -r /repo-plugins/$name /var/www/html/wp-content/plugins/$name"
done

echo "==> Activating plugins"
grep -vE '^\s*(#|$)' data/plugins-active.txt | while read -r slug; do
  wp plugin activate "$slug" --quiet 2>/dev/null || echo "   ! could not activate $slug"
done

echo "==> Importing pages, posts, Elementor templates, menus and media"
wp plugin install wordpress-importer --activate --quiet
# Media is served to the importer from ./media so it works even if birunix.com is offline.
sed "s#https://birunix.com/wp-content/uploads/#http://wordpress/import-media/#g" data/birunix-content.xml > data/.import.xml
docker compose --profile tools run --rm -T --entrypoint sh cli -c \
  "mkdir -p /var/www/html/wp-content/mu-plugins && cp /repo-data/allow-local-media.php /var/www/html/wp-content/mu-plugins/ \
   && cp /repo-data/.import.xml /tmp/import.xml && wp import /tmp/import.xml --authors=skip --quiet; \
   rm -f /var/www/html/wp-content/mu-plugins/allow-local-media.php" || true
rm -f data/.import.xml

echo "==> Pointing links at $SITE_URL"
wp search-replace 'https://birunix.com' "$SITE_URL" --all-tables --precise --quiet
wp search-replace 'https:\/\/birunix.com' "$(printf '%s' "$SITE_URL" | sed 's#/#\\/#g')" --all-tables --precise --quiet
wp search-replace 'http://wordpress/import-media/' "$SITE_URL/wp-content/uploads/" --all-tables --precise --quiet

echo "==> Site settings"
wp eval-file /repo-data/site-settings.php

echo "==> Rebuilding Elementor CSS"
wp elementor flush-css 2>/dev/null || true
wp rewrite structure '/%postname%/' --hard
wp cache flush || true

echo
echo "Done. Open $SITE_URL  (admin: $SITE_URL/wp-admin, user: $ADMIN_USER)"
[ -n "${GENERATED_PASS:-}" ] && echo "Admin password (shown once): $GENERATED_PASS"
