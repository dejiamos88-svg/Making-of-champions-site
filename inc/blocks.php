<?php
/**
 * Custom lightweight Gutenberg block registrations.
 *
 * @package MakingOfChampions
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme Gutenberg blocks and their editor scripts.
 */
function moc_register_blocks(): void {
	$slider_js = '/blocks/hero-slider/index.js';

	if ( file_exists( MOC_THEME_DIR . $slider_js ) ) {
		wp_register_script(
			'moc-hero-slider-editor',
			MOC_THEME_URI . $slider_js,
			array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ),
			moc_asset_version( $slider_js ),
			true
		);
	}

	if ( file_exists( MOC_THEME_DIR . '/blocks/hero-slider/block.json' ) ) {
		register_block_type( MOC_THEME_DIR . '/blocks/hero-slider' );
	}
}
add_action( 'init', 'moc_register_blocks' );
