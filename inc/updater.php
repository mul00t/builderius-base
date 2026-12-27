<?php
/**
 * GitHub update checker for Builderius Base.
 *
 * Uses the WordPress 6.1+ `Update URI` header: WordPress calls the filter
 * `update_themes_{hostname}` for any theme that declares an Update URI, and
 * expects an update array back. We read the latest GitHub release and return
 * its version + ZIP asset, so the theme shows up under Design > Themes with
 * an "Update available" notice and a one-click update.
 *
 * @package builderius-base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BUILDERIUS_BASE_REPO', 'mul00t/builderius-base' );
define( 'BUILDERIUS_BASE_UPDATE_URI', 'https://github.com/mul00t/builderius-base' );
define( 'BUILDERIUS_BASE_RELEASE_ZIP', 'builderius-base.zip' );

/**
 * Latest GitHub release of this theme, cached for 12 hours.
 *
 * Returns an array with keys `version`, `url`, `package` or an empty array
 * when no release could be read.
 *
 * @return array<string, string>
 */
function builderius_base_latest_release() {
	$cache_key = 'builderius_base_latest_release';
	$cached    = get_site_transient( $cache_key );

	if ( is_array( $cached ) ) {
		return $cached;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . BUILDERIUS_BASE_REPO . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'builderius-base-updater/1.0',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		// Do not hammer the API on failure; retry in 15 minutes.
		set_site_transient( $cache_key, array(), 15 * MINUTE_IN_SECONDS );
		return array();
	}

	$release = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $release ) || empty( $release['tag_name'] ) ) {
		set_site_transient( $cache_key, array(), 15 * MINUTE_IN_SECONDS );
		return array();
	}

	$version = ltrim( (string) $release['tag_name'], 'vV' );
	$package = '';

	if ( ! empty( $release['assets'] ) && is_array( $release['assets'] ) ) {
		foreach ( $release['assets'] as $asset ) {
			if ( isset( $asset['name'], $asset['browser_download_url'] ) && BUILDERIUS_BASE_RELEASE_ZIP === $asset['name'] ) {
				$package = (string) $asset['browser_download_url'];
				break;
			}
		}
	}

	if ( '' === $package ) {
		// A release without the ready-made ZIP cannot be installed, ignore it.
		set_site_transient( $cache_key, array(), 15 * MINUTE_IN_SECONDS );
		return array();
	}

	$data = array(
		'version' => $version,
		'url'     => isset( $release['html_url'] ) ? (string) $release['html_url'] : BUILDERIUS_BASE_UPDATE_URI . '/releases',
		'package' => $package,
	);

	set_site_transient( $cache_key, $data, 12 * HOUR_IN_SECONDS );

	return $data;
}

/**
 * Hand Builderius Base its update entry when WordPress checks for theme updates.
 *
 * @param array|false $update          Existing update data.
 * @param array       $theme_data      Theme headers from wp_update_themes().
 * @param string      $theme_stylesheet Theme stylesheet (folder slug).
 * @param string[]    $locales         Installed locales.
 * @return array|false
 */
function builderius_base_update_check( $update, $theme_data, $theme_stylesheet, $locales ) {
	unset( $locales );

	if ( 'builderius-base' !== $theme_stylesheet ) {
		return $update;
	}

	if ( empty( $theme_data['UpdateURI'] ) || untrailingslashit( $theme_data['UpdateURI'] ) !== BUILDERIUS_BASE_UPDATE_URI ) {
		return $update;
	}

	$release = builderius_base_latest_release();

	if ( empty( $release['version'] ) || empty( $release['package'] ) ) {
		return $update;
	}

	return array(
		'id'           => BUILDERIUS_BASE_UPDATE_URI,
		'theme'        => 'builderius-base',
		'version'      => $release['version'],
		'new_version'  => $release['version'],
		'url'          => $release['url'],
		'package'      => $release['package'],
		'tested'       => '7.2',
		'requires_php' => '7.4',
		'autoupdate'   => false,
	);
}
add_filter( 'update_themes_github.com', 'builderius_base_update_check', 10, 4 );
