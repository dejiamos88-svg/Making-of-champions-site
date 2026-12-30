<?php
/**
 * Making of Champions theme bootstrap.
 *
 * Loads modular theme configuration files from inc/.
 * Keep this file minimal; avoid putting feature logic directly here.
 *
 * @package MakingOfChampions
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOC_THEME_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'MOC_THEME_DIR', get_template_directory() );
define( 'MOC_THEME_URI', get_template_directory_uri() );

$moc_includes = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/patterns.php',
	'/inc/blocks.php',
	'/inc/editorial.php',
);

foreach ( $moc_includes as $moc_file ) {
	$moc_path = MOC_THEME_DIR . $moc_file;
	if ( file_exists( $moc_path ) ) {
		require_once $moc_path;
	}
}
