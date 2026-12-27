# Builderius Base — wordpress.org-Einreichung

## Stand
- **Eingereicht 27.12.2026** durch Omar (`muloot`): Ticket
  https://themes.trac.wordpress.org/ticket/308073 — Automated Theme Scanning: **Pass**,
  Review ausstehend. Erst nach Approval erscheint `builderius-base` im Theme-Verzeichnis.
- Version im Repo: **1.1.0** (Tag `v1.1.0`, GitHub-Release mit `builderius-base.zip`).
- Einreichungs-ZIP: `dist/builderius-base.zip` (aus `scripts/build-wporg.sh`).
  Inhalt: `style.css`, `readme.txt`, `index.php`, `header.php`, `footer.php`,
  `functions.php`, `LICENSE`, `screenshot.png` — 9 Dateien, 9 Einträge + Ordner.
- Unterschied zum GitHub-Release: **ohne** `Update URI`-Header und **ohne**
  `inc/updater.php` (Theme Check: Update URI ist nur für Themes außerhalb des
  Verzeichnisses erlaubt; Updates kommen bei wordpress.org von wordpress.org).
- Theme Check (Plugin 20260901, WP 7.2) auf dem Einreichungs-ZIP:
  **0 REQUIRED, 0 WARNING** — 14 RECOMMENDED, 1 INFO (Textdomain `builderius-base`).
  Die 14 Empfehlungen sind bewusst offen (Kommentare, Block-Patterns,
  Editor-Style, Widgets, Nav-Menüs — das Theme ist ein Carrier-Theme).

## Vor der Einreichung (erledigt 27.12.2026)
1. WordPress.org-Konto `muloot` (Omar Abd Alrahman, abdalrahman.dev) ist eingeloggt;
   `Contributors` in `readme.txt` auf `muloot` geändert (Commit `1c897bb`).
2. Auf https://wordpress.org/themes/upload/ eingeloggt hochgeladen.
3. Theme-Name: `Builderius Base`; 9 Dateien, 29 KB.

## Was das Theme mitbringt
- `title-tag`, `post-thumbnails`, `automatic-feed-links`, `html5`,
  `responsive-embeds`, `align-wide`, `custom-logo`, Textdomain `builderius-base`.
- Klassisches `header.php` / `footer.php` mit Skip-Link (`#main-content`).
- Fallback-`index.php`: `post_class`, Featured Image, Tags, Pagination,
  `wp_link_pages`, `the_content()`.
- `.screen-reader-text`, `.skip-link:focus`, Alignment-/Caption-/Sticky-Klassen in `style.css`.
- Block-Library-CSS wird dequeued (`should_load_separate_core_block_assets`,
  `should_load_block_assets_on_demand` false; `wp-block-library`, `global-styles`,
  `classic-theme-styles` dequeued).

## Nach der Einreichung
1. Review-Ticket 308073 und E-Mail auf `omar@…` beobachten (Reviewer-Feedback).
2. Bei Auflagen: Fix + Version in `style.css`/`readme.txt` erhöhen, ZIP neu bauen und
   erneut auf https://wordpress.org/themes/upload/ hochladen (Theme-Update).
3. Nach Freigabe: `Theme URI` ggf. auf https://wordpress.org/themes/builderius-base/ setzen,
   `Author URI` bleibt https://abdalrahman.dev.
4. Für Updates künftig: wp.org-Login und Theme-Update-Upload. Löscht nicht: Theme-
   Entwicklung bleibt im GitHub-Repo.
