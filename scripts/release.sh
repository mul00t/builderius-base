#!/usr/bin/env bash
# Builderius Base — ein Release bauen und veröffentlichen.
#
#   scripts/release.sh 1.0.2 "Kurze Beschreibung"
#
# Schritte: Version in style.css + readme.txt setzen, ZIP ohne .git und scripts/
# bauen, committen, taggen, pushen, GitHub-Release mit builderius-base.zip anlegen.
# WordPress liest die neueste Release über den Update-URI-Header (inc/updater.php).
set -euo pipefail

REPO="mul00t/builderius-base"
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
VERSION="${1:?Version fehlt, z. B. 1.0.2}"
NOTES="${2:-Version ${VERSION}}"

cd "$ROOT"

# 1. Version setzen
sed -i "s/^Version: .*/Version: ${VERSION}/" style.css
sed -i "s/^Stable tag: .*/Stable tag: ${VERSION}/" readme.txt

# 2. Changelog + Upgrade Notice ergänzen (falls noch nicht vorhanden)
if ! grep -q "^= ${VERSION} =" readme.txt; then
  python3 - "$VERSION" "$NOTES" <<'PY'
import sys
version, notes = sys.argv[1], sys.argv[2]
p = "readme.txt"
s = open(p).read()
s = s.replace("== Changelog ==\n\n", f"== Changelog ==\n\n= {version} =\n* {notes}\n\n", 1)
s = s.replace("== Upgrade Notice ==\n\n", f"== Upgrade Notice ==\n\n= {version} =\n* {notes}\n\n", 1)
open(p, "w").write(s)
PY
fi

# 3. ZIP bauen: ein Unterordner builderius-base/, ohne .git und scripts/
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT
cp -r "$ROOT" "$TMP/builderius-base"
rm -rf "$TMP/builderius-base/.git" "$TMP/builderius-base/.gitignore" "$TMP/builderius-base/scripts" "$TMP/builderius-base/dist"
(cd "$TMP" && zip -q -r "$TMP/builderius-base.zip" builderius-base)

# 4. Commit, Tag, Push, Release
git add -A
git commit -m "${VERSION}: ${NOTES}" || true
git tag -a "v${VERSION}" -m "Builderius Base ${VERSION}"
git push origin master "v${VERSION}"
gh release create "v${VERSION}" "$TMP/builderius-base.zip" \
  --repo "$REPO" --title "Builderius Base ${VERSION}" --notes "${NOTES}"

echo "Release v${VERSION} veröffentlicht: https://github.com/${REPO}/releases/tag/v${VERSION}"
