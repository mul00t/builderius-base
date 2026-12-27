=== Builderius Base ===
Contributors: mul00t
Tags: one-column, translation-ready
Requires at least: 6.1
Tested up to: 7.2
Stable tag: 1.1.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A minimal carrier theme for Builderius: WordPress foundations and a plain fallback template, no design of its own.

== Description ==

Builderius Base is a minimal, classic WordPress theme built to be used with the [Builderius](https://builderius.io/) page builder.

It provides only the WordPress foundations: title tag, post thumbnails, automatic feed links, HTML5 markup, responsive embeds, wide alignment, a fallback header and footer with a skip link, and a plain fallback template for pages that no Builderius template matches. It does not ship a design, fonts, or a site header and footer — those live in Builderius (Global CSS, templates, components). Block-library stylesheets are dequeued so the front end is rendered by Builderius.

Because the theme carries no design, the same theme can be reused across every Builderius site while the design stays in Builderius.

== Features ==

* No theme design, fonts, or site markup; only a fallback template.
* Fallback template with post classes, featured image, tags, pagination and page links.
* Accessible skip link and `.screen-reader-text` utility class.
* Block-library stylesheets dequeued on the front end.

== Installation ==

1. In WordPress go to Design > Themes > Add Theme and search for "Builderius Base".
2. Activate the theme.
3. Install and activate the Builderius plugin and build your design there.

The fallback template is only used when no Builderius template matches a request.

== Frequently Asked Questions ==

= Do I need Builderius to use this theme? =

The theme works as a plain fallback theme, but its purpose is to carry Builderius designs. Without Builderius the fallback template renders post and page content in a single column.

= Why does the theme have no design? =

The design is meant to live in Builderius: Global CSS, header, footer, templates and components. Keeping it there means one theme can serve many sites.

= Does the theme support comments? =

Comments are not part of the theme's template; comment support is left to a plugin or a child theme.

== Copyright ==

Builderius Base, Copyright (C) 2026 Omar Abd Alrahman

This theme, like WordPress, is licensed under the GPL.
It is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
See the GNU General Public License for more details: https://www.gnu.org/licenses/gpl-2.0.html

== Resources ==

* Screenshot graphic: created for this theme by Omar Abd Alrahman, GPLv2 or later.

== Changelog ==

= 1.1.0 =
* New: classic header.php, footer.php and fallback template with post classes, featured image, tags, pagination and page links.
* New: skip link, screen-reader-text and core alignment/caption classes in style.css.
* New: text domain loading, responsive-embeds, align-wide and custom-logo support.
* Tweak: Theme tags, Theme URI and readme format for the WordPress.org directory.

= 1.0.2 =
* Theme screenshot and release script.

= 1.0.1 =
* Update path test (no functional change).

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.1.0 =
* First public version.
