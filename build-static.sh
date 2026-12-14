#!/usr/bin/env bash
#
# Build a static snapshot of the site into ./dist for demo hosting
# (Netlify Drop, Cloudflare Pages, GitHub Pages, Surge, etc.) — no PHP needed.
#
# The lead form has no backend on a static host, so its action is rewritten
# to open WhatsApp instead. For a fully working form, deploy the PHP version
# to normal PHP hosting, or wire up Netlify Forms / Formspree.
#
# Usage:  ./build-static.sh
#
set -euo pipefail
cd "$(dirname "$0")"

DIST=dist

command -v php >/dev/null || { echo "php not found"; exit 1; }

echo "› building CSS"
npx --yes tailwindcss -i ./src/input.css -o ./assets/css/tailwind.css --minify

echo "› rendering index.php → $DIST/index.html"
rm -rf "$DIST"
mkdir -p "$DIST"
php -d error_reporting=0 index.php > "$DIST/index.html"

echo "› rendering reviews-slider preview → $DIST/reviews-preview.html"
REQUEST_URI='/?reviews=demo' php -d error_reporting=0 -r '$_GET["reviews"]="demo"; require "index.php";' > "$DIST/reviews-preview.html"

echo "› rendering termite service pages"
for slug in \
  pre-construction-anti-termite-treatment-jodhpur \
  termite-piping-system-jodhpur \
  post-construction-termite-treatment-jodhpur \
  furniture-chaukhat-termite-treatment-jodhpur
do
  mkdir -p "$DIST/$slug"
  php -d error_reporting=0 "$slug/index.php" > "$DIST/$slug/index.html"
done

echo "› copying assets"
cp -r assets "$DIST/"
cp robots.txt sitemap.xml site.webmanifest "$DIST/" 2>/dev/null || true

echo "› rewriting form action for static host (→ WhatsApp fallback)"
php -r '
  $f = "'"$DIST"'/index.html";
  $s = file_get_contents($f);
  $s = str_replace("action=\"/api/lead.php\"", "action=\"https://wa.me/919530347603\" data-static-demo=\"1\"", $s);
  file_put_contents($f, $s);
'

echo
echo "✓ done → $DIST/"
echo "  Deploy: drag the '$DIST' folder onto https://app.netlify.com/drop"
