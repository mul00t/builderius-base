# Builderius Base — wordpress.org-Einreichung

## Stand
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

## Vor der Einreichung (manuell, durch Omar)
1. **WordPress.org-Konto** anlegen oder einloggen: https://login.wordpress.org/register/
   (Der Name `mul00t` ist auf wordpress.org noch frei/nicht registriert.)
2. Auf https://wordpress.org/themes/upload/ einloggen.
3. `dist/builderius-base.zip` hochladen.
   - Theme-Name: `Builderius Base`
   - Contributors (readme.txt): `muloot` — **muss** dem wp.org-Benutzernamen entsprechen;
     ggf. vor Upload anpassen.
4. Review abwarten (Theme Queue; kann Tage bis Wochen dauern).
5. Nach Freigabe: `readme.txt` `Contributors` + ggf. `Theme URI`/`Author URI` auf den
   wp.org-Slug zeigen lassen, Version gepflegt hochladen.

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

## Offene Punkte / spätere Updates
- `Contributors` in `readme.txt` mit wp.org-Benutzername abgleichen.
- Optional: Theme-URI auf wp.org-Profil umstellen.
- Screenshot: 1200×900, 4:3, 8-Bit-RGB, kein Werbetext/URL.
