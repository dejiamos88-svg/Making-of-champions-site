<?php
/**
 * Core theme setup, editor styles, block style variations, and Site Logo fallback.
 *
 * @package MakingOfChampions
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and editor stylesheets.
 */
function moc_theme_setup(): void {
	load_theme_textdomain( 'making-of-champions', MOC_THEME_DIR . '/languages' );

	add_theme_support( 'editor-styles' );
	add_editor_style(
		array(
			'assets/css/main.css',
			'assets/css/editor.css',
		)
	);
}
add_action( 'after_setup_theme', 'moc_theme_setup' );

/**
 * Register custom Gutenberg block style variations.
 */
function moc_register_block_styles(): void {
	register_block_style(
		'core/button',
		array(
			'name'  => 'moc-gold',
			'label' => __( 'Secondary (Gold)', 'making-of-champions' ),
		)
	);
}
add_action( 'init', 'moc_register_block_styles' );

/**
 * Assign the uploaded Making of Champions logo as the default Site Logo
 * only if no Site Logo has been configured yet in WordPress.
 */
function moc_maybe_assign_site_logo(): void {
	if ( get_option( 'site_logo' ) ) {
		return;
	}

	$attachments = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_mime_type' => 'image',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_wp_attached_file',
					'value'   => 'Making-Of-Champions-LogoProper',
					'compare' => 'LIKE',
				),
			),
		)
	);

	if ( ! empty( $attachments ) ) {
		update_option( 'site_logo', (int) $attachments[0] );
	}
}
add_action( 'init', 'moc_maybe_assign_site_logo' );

/**
 * Render the bundled official Making of Champions logo if core/site-logo
 * has not yet been assigned a custom logo in the Site Editor.
 *
 * @param string $block_content Rendered block HTML.
 */
function moc_fallback_site_logo( string $block_content ): string {
	if ( '' !== trim( $block_content ) ) {
		return $block_content;
	}

	$logo_rel = '/assets/images/moc-logo.png';
	if ( ! file_exists( MOC_THEME_DIR . $logo_rel ) ) {
		return $block_content;
	}

	$logo_url  = esc_url( MOC_THEME_URI . $logo_rel );
	$home_url  = esc_url( home_url( '/' ) );
	$site_name = esc_attr( get_bloginfo( 'name' ) ?: 'Making of Champions' );

	return sprintf(
		'<div class="wp-block-site-logo"><a href="%1$s" class="custom-logo-link" rel="home"><img src="%2$s" class="custom-logo" alt="%3$s" width="64" height="64" decoding="async" /></a></div>',
		$home_url,
		$logo_url,
		$site_name
	);
}
add_filter( 'render_block_core/site-logo', 'moc_fallback_site_logo' );

/**
 * Ensure dedicated theme pages (/get-involved/ and /our-story/) exist as published
 * WordPress pages so their FSE templates (page-get-involved.html, page-our-story.html)
 * always resolve cleanly without returning a 404 or empty fallback.
 */
function moc_ensure_core_pages(): void {
	$required_pages = array(
		'get-involved' => __( 'Get Involved', 'making-of-champions' ),
		'our-story'    => __( 'Our Story', 'making-of-champions' ),
	);

	$created = false;

	foreach ( $required_pages as $slug => $title ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $existing ) {
			$post_id = wp_insert_post(
				array(
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				$created = true;
			}
		} elseif ( 'publish' !== $existing->post_status ) {
			wp_update_post(
				array(
					'ID'          => $existing->ID,
					'post_status' => 'publish',
				)
			);
			$created = true;
		}
	}

	if ( $created ) {
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'moc_ensure_core_pages', 20 );

/**
 * Always render the minimalist footer pattern for the footer template part so
 * stale database-cached template parts cannot hide or override the redesigned footer.
 *
 * @param string $block_content Rendered template-part HTML.
 * @param array  $block         Parsed block array.
 * @return string
 */
function moc_render_minimal_footer_part( string $block_content, array $block ): string {
	$slug = isset( $block['attrs']['slug'] ) ? (string) $block['attrs']['slug'] : '';
	if ( 'footer' !== $slug ) {
		return $block_content;
	}

	$pattern_file = MOC_THEME_DIR . '/patterns/footer-minimal.php';
	if ( ! file_exists( $pattern_file ) ) {
		return $block_content;
	}

	ob_start();
	include $pattern_file;
	$raw_markup = (string) ob_get_clean();
	$rendered   = do_blocks( $raw_markup );

	return '<footer class="wp-block-template-part moc-site-footer-wrap">' . $rendered . '</footer>';
}
add_filter( 'render_block_core/template-part', 'moc_render_minimal_footer_part', 10, 2 );
