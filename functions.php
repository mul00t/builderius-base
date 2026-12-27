<?php
/**
 * Builderius Base — minimal carrier theme for Builderius projects.
 *
 * All design (global CSS, header, footer, templates, components) lives in
 * Builderius. This theme only provides the WordPress foundations and a plain
 * fallback template for pages that no Builderius template matches.
 *
 * @package builderius-base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'builderius_base_setup' ) ) {
	/**
	 * Register theme support and load the text domain.
	 *
	 * @return void
	 */
	function builderius_base_setup() {
		load_theme_textdomain( 'builderius-base', get_template_directory() . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'custom-logo' );
	}
}
add_action( 'after_setup_theme', 'builderius_base_setup' );

if ( ! function_exists( 'builderius_base_scripts_styles' ) ) {
	/**
	 * Enqueue the fallback stylesheet.
	 *
	 * Builderius pages load their own global CSS; style.css only styles the
	 * fallback template and the WordPress utility classes.
	 *
	 * @return void
	 */
	function builderius_base_scripts_styles() {
		wp_enqueue_style(
			'builderius-base',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'builderius_base_scripts_styles' );

/**
 * WordPress' block-library CSS is not needed — the design comes from Builderius.
 *
 * - no separate block stylesheets
 * - no on-demand block styles
 */
add_filter( 'should_load_separate_core_block_assets', '__return_false' );
add_filter( 'should_load_block_assets_on_demand', '__return_false' );

if ( ! function_exists( 'builderius_base_dequeue_block_styles' ) ) {
	/**
	 * Dequeue block-library stylesheets that WordPress prints by default.
	 *
	 * @return void
	 */
	function builderius_base_dequeue_block_styles() {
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
	}
}
add_action( 'wp_enqueue_scripts', 'builderius_base_dequeue_block_styles', 999 );

// GitHub updates via the Update URI header (stripped from the wordpress.org build by
// scripts/build-wporg.sh, because the directory does not allow the header).
require_once get_template_directory() . '/inc/updater.php';
