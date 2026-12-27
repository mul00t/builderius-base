=== Builderius Base ===
Contributors: mul00t
Tags: builderius, page-builder, blank, minimal, builder
Requires at least: 6.1
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Minimal carrier theme for Builderius projects. All design lives in Builderius.

== Description ==

Builderius Base is a minimal, classic WordPress theme built to be used with the
[Builderius](https://builderius.io/) page builder.

It provides only the WordPress foundations: `title-tag`, post thumbnails,
automatic feed links, HTML5 markup support and a plain fallback template.
It does **not** ship any CSS, fonts, header or footer markup, and it disables
WordPress' block-library stylesheets so the front end is rendered purely by
Builderius (Global CSS, templates, components).

Because the theme carries no design, you can reuse the same theme across every
Builderius site and keep the design in Builderius where you edit it.

== Features ==

* No theme CSS and no block-library CSS on the front end.
* Plain fallback template so a page still renders if no Builderius template matches.
* Automatic updates from GitHub releases via the WordPress 6.1+ `Update URI` header.
  Releases tagged `v1.2.3` with a `builderius-base.zip` asset show up under
  Design > Themes as a normal one-click update.

== Installation ==

1. Download the latest `builderius-base.zip` from the
   [GitHub releases](https://github.com/mul00t/builderius-base/releases).
2. In WordPress go to Design > Themes > Add Theme > Upload Theme and upload the ZIP.
3. Activate the theme. Configure your design in Builderius.

Or clone the repository into `wp-content/themes/builderius-base`.

== Updates ==

After activation, WordPress checks GitHub for a newer release twice a day.
When a new release exists, Design > Themes shows "Update available" and the
update installs the release ZIP with one click.

== Frequently Asked Questions ==

= Do I need Builderius to use this theme? =

No, but it is only useful with Builderius. Without a page builder the fallback
template renders the post content with minimal inline styling.

= Why does the theme have no CSS? =

The design is meant to live in Builderius' global CSS and templates.

== Changelog ==

= 1.0.2 =
* Theme-Screenshot und Release-Skript

= 1.0.1 =
* First release that exercises the update path (no functional change).

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.2 =
* Theme-Screenshot und Release-Skript

= 1.0.1 =
* Update test.

= 1.0.0 =
* Initial release.
