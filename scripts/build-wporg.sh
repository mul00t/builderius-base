#!/usr/bin/env bash
# Baut das ZIP für die Einreichung bei wordpress.org.
#
#   scripts/build-wporg.sh 1.1.0
#
# Unterschied zum GitHub-Release:
#   - style.css ohne "Update URI" (Theme Check verbietet den Header für Themes
#     im wordpress.org-Verzeichnis; Updates kommen dort von wordpress.org)
#   - functions.php ohne require inc/updater.php
#   - ohne inc/, scripts/, .git/, .gitignore
# Ergebnis: dist/builderius-base.zip (ein Unterordner builderius-base/)
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
VERSION="${1:-}"
if [ -n "$VERSION" ]; then
  sed -i "s/^Version: .*/Version: ${VERSION}/" "$ROOT/style.css"
  sed -i "s/^Stable tag: .*/Stable tag: ${VERSION}/" "$ROOT/readme.txt"
fi

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
DEST="$TMP/builderius-base"

mkdir -p "$DEST"
for f in style.css readme.txt index.php header.php footer.php functions.php LICENSE screenshot.png; do
  cp "$ROOT/$f" "$DEST/$f"
done

# Update-URI-Header entfernen (nicht für wordpress.org)
sed -i '/^Update URI:/d' "$DEST/style.css"

# Updater-require (samt Kommentar) entfernen
python3 - "$DEST/functions.php" <<'PY'
import re, sys
p = sys.argv[1]
s = open(p).read()
s = re.sub(r"\n// GitHub updates[^\n]*\n(//[^\n]*\n)*require_once get_template_directory\(\) \. '/inc/updater\.php';\n", "\n", s)
open(p, 'w').write(s)
PY

mkdir -p "$ROOT/dist"
rm -f "$ROOT/dist/builderius-base.zip"
(cd "$TMP" && zip -q -r "$ROOT/dist/builderius-base.zip" builderius-base)

echo "WP.org-ZIP: $ROOT/dist/builderius-base.zip"
unzip -l "$ROOT/dist/builderius-base.zip"
