#!/bin/bash
#
# Build a distributable plugin zip.
#
#   bun run package
#
# Installs production dependencies, builds the webpack bundles, and archives
# only the files the plugin needs at runtime — never node_modules, tests or
# build configs.

set -e

cd "$(dirname "$0")"
cd ..

SLUG="radius-hotel-booking"

# Version from the plugin header, so the zip is named e.g. radius-hotel-booking.1.0.1.zip.
VERSION="$(sed -n 's/^[[:space:]]*\*[[:space:]]*Version:[[:space:]]*\([^[:space:]]*\).*/\1/p' "$SLUG.php" | head -n 1)"
if [ -z "$VERSION" ]; then
	echo "Could not read the Version: header from $SLUG.php" >&2
	exit 1
fi
ZIP="$SLUG.$VERSION.zip"

BLUE_BOLD='\033[1;34m'
GREEN_BOLD='\033[1;32m'
COLOR_RESET='\033[0m'

status () { echo -e "\n${BLUE_BOLD}$1${COLOR_RESET}\n"; }
success () { echo -e "\n${GREEN_BOLD}$1${COLOR_RESET}\n"; }

# Stage and zip inside dist/ (git-ignored) so the plugin root stays clean.
DIST="dist"

# Remove the last zip first: if a check below fails, no stale zip is left that
# looks like a fresh build and gets uploaded by mistake.
rm -rf "$DIST/$SLUG" "$DIST/$SLUG.zip" "$DIST/$ZIP"

status "Checking for WooCommerce dependencies…"
bash ./bin/check-woocommerce-free.sh

status "Installing dependencies…"
bun install --frozen-lockfile
composer install --no-dev --optimize-autoloader

status "Building assets…"
bun run build

status "Checking the public bundle size…"
bash ./bin/check-bundle-size.sh

# Source maps are dev-only.
find build -name "*.map" -type f -delete

status "Creating archive…"
mkdir -p "$DIST"
STAGE="$DIST/$SLUG"
mkdir "$STAGE"

# README.md is the developer guide (it names the client and the add-ons); the
# Plugin Directory reads readme.txt only.
cp "$SLUG.php" uninstall.php readme.txt LICENSE.txt composer.json "$STAGE/"
# Third-party notices (the Code Rex MIT notice for parts of the framework).
cp -r licenses "$STAGE/"

# Human-readable source of build/ (Plugin Directory guideline 4): the React
# source and everything needed to rebuild it with `bun install && bun run build`
# (or npm). readme.txt → "Source code and build" says so.
cp -r src "$STAGE/"
cp package.json bun.lock webpack.config.js tailwind.config.js tailwind.site.config.js postcss.config.js jsconfig.json "$STAGE/"
# postcss.config.js loads this plugin; the other bin/ scripts are dev tools.
mkdir -p "$STAGE/bin"
cp bin/postcss-theme-proof-colors.js "$STAGE/bin/"
cp -r includes languages views build templates vendor "$STAGE/"
[ -d assets ] && cp -r assets "$STAGE/"

# The WP-CLI "artisan" generators are development tools: they write PHP into
# the plugin folder and need resources/stubs, which is not shipped. The command
# registry skips classes that are missing, and composer.json keeps them out of
# the optimized classmap.
rm -rf "$STAGE/includes/Commands"

# No hidden files (.DS_Store, .gitkeep …): Plugin Check rejects them.
find "$STAGE" -name '.*' -not -name '.' -exec rm -rf {} + 2>/dev/null || true

# Languages: only the template (.pot). wordpress.org ships translations from
# translate.wordpress.org and rejects bundled .po/.mo/.l10n.php/.json. The
# client's French ships in the TATA add-on (languages/radius-hotel-booking/).
find "$STAGE/languages" -type f ! -name '*.pot' ! -name 'index.php' -delete 2>/dev/null || true

# Zip from inside dist/ so the archive root is "$SLUG/", as WordPress expects
# (the version is only in the zip's file name, never in the folder inside it).
( cd "$DIST" && zip -rq "$ZIP" "$SLUG/" )
rm -rf "$STAGE"

success "Built $DIST/$ZIP"
