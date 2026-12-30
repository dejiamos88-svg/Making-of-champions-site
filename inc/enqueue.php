<?php
/**
 * Enqueue vanilla frontend stylesheets and scripts.
 *
 * Font families (Barlow Condensed & Inter) are registered locally via theme.json
 * fontFace definitions in assets/fonts/ so WordPress loads them automatically in
 * both the frontend and Site Editor.
 *
 * @package MakingOfChampions
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a file modification timestamp for cache-busting, or theme version as fallback.
 *
 * @param string $relative_path Path relative to the theme root.
 */
function moc_asset_version( string $relative_path ): string {
	$full_path = MOC_THEME_DIR . $relative_path;

	if ( file_exists( $full_path ) ) {
		$mtime = filemtime( $full_path );
		if ( false !== $mtime ) {
			return (string) $mtime;
		}
	}

	return (string) MOC_THEME_VERSION;
}

/**
 * Enqueue frontend CSS and JavaScript assets.
 */
function moc_enqueue_assets(): void {
	$main_css = '/assets/css/main.css';
	if ( file_exists( MOC_THEME_DIR . $main_css ) ) {
		wp_enqueue_style(
			'moc-main',
			MOC_THEME_URI . $main_css,
			array(),
			moc_asset_version( $main_css )
		);
	}

	$main_js = '/assets/js/main.js';
	if ( file_exists( MOC_THEME_DIR . $main_js ) ) {
		wp_enqueue_script(
			'moc-main',
			MOC_THEME_URI . $main_js,
			array(),
			moc_asset_version( $main_js ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'moc_enqueue_assets' );
