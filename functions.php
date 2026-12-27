<?php
/**
 * Builderius Base — minimales Träger-Theme für Builderius-Projekte.
 *
 * Das Design (Global CSS, Header, Footer, Templates, Komponenten) liegt komplett
 * in Builderius. Dieses Theme liefert nur die WordPress-Grundlagen und einen
 * schlichten Fallback, falls einmal kein Builderius-Template greift.
 *
 * @package builderius-base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	}
);

/**
 * WordPress' Block-CSS wird nicht gebraucht — das Design kommt aus Builderius.
 *
 * - kein Aufteilen in Einzel-Block-Stylesheets
 * - keine verzögerte Ausgabe (Platzhalter-Styles) im Seitenkopf
 */
add_filter( 'should_load_separate_core_block_assets', '__return_false' );
add_filter( 'should_load_block_assets_on_demand', '__return_false' );

add_filter(
	'wp_enqueue_scripts',
	function () {
		global $wp_styles;
		if ( $wp_styles && is_array( $wp_styles->queue ) ) {
			foreach ( $wp_styles->queue as $handle ) {
				if (
					0 === strpos( $handle, 'wp-block-' ) ||
					0 === strpos( $handle, 'wp-global-styles' )
				) {
					wp_dequeue_style( $handle );
				}
			}
		}
		foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
	},
	999
);

// GitHub updates via the Update URI header.
require_once get_template_directory() . '/inc/updater.php';
