<?php
/**
 * Block pattern category registration.
 *
 * Individual block pattern PHP files placed in /patterns/ are
 * auto-registered by WordPress when they include valid pattern headers.
 *
 * @package MakingOfChampions
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme-specific Gutenberg block pattern categories.
 */
function moc_register_pattern_categories(): void {
	register_block_pattern_category(
		'making-of-champions',
		array(
			'label'       => __( 'Making of Champions', 'making-of-champions' ),
			'description' => __( 'Reusable block patterns for the Making of Champions theme.', 'making-of-champions' ),
		)
	);
}
add_action( 'init', 'moc_register_pattern_categories' );
