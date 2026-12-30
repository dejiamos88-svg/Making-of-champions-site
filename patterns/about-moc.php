<?php
/**
 * Title: About Making of Champions (Centered Editorial)
 * Slug: making-of-champions/about-moc
 * Categories: making-of-champions
 * Description: Centered editorial About Us section with subtle geometric background curves, featured photo card, brand copy, and Our Story CTA.
 */

declare(strict_types=1);

$logo_mark = esc_url( get_theme_file_uri( 'assets/images/moc-logo.png' ) );

$featured_photo   = '';
$asset_candidates = array(
	'assets/images/Coach Deji, Favour Ekpekpe, Bambo Akani.jpg',
	'assets/images/coach-deji-favour-ekpekpe-bambo-akani.jpg',
);

foreach ( $asset_candidates as $candidate ) {
	if ( file_exists( MOC_THEME_DIR . '/' . $candidate ) ) {
		$featured_photo = esc_url( get_theme_file_uri( $candidate ) );
		break;
	}
}

if ( '' === $featured_photo ) {
	$featured_photo = esc_url( get_theme_file_uri( 'assets/images/moc-archival-story.jpg' ) );
}

$chevron_icon       = '';
$chevron_candidates = array(
	'assets/icons/chevron.png',
	'assets/images/chevron.png',
);

foreach ( $chevron_candidates as $candidate ) {
	if ( file_exists( MOC_THEME_DIR . '/' . $candidate ) ) {
		$chevron_icon = esc_url( get_theme_file_uri( $candidate ) );
		break;
	}
}

if ( '' === $chevron_icon && function_exists( 'get_posts' ) ) {
	$chevron_media = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_mime_type' => 'image',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_wp_attached_file',
					'value'   => 'chevron',
					'compare' => 'LIKE',
				),
			),
		)
	);
	if ( ! empty( $chevron_media ) ) {
		$url = wp_get_attachment_image_url( (int) $chevron_media[0], 'full' );
		if ( $url ) {
			$chevron_icon = esc_url( $url );
		}
	}
}

if ( '' === $chevron_icon ) {
	$chevron_icon = esc_url( get_theme_file_uri( 'assets/icons/chevron-fallback.svg' ) );
}
?>
<!-- wp:group {"anchor":"about","align":"full","className":"moc-about-editorial","backgroundColor":"base","layout":{"type":"constrained","contentSize":"56rem"}} -->
<div id="about" class="wp-block-group alignfull moc-about-editorial has-base-background-color has-background">
	<!-- wp:group {"className":"moc-about-editorial__inner","layout":{"type":"constrained","contentSize":"56rem"}} -->
	<div class="wp-block-group moc-about-editorial__inner">
		<!-- wp:image {"align":"center","width":"44px","height":"44px","scale":"contain","className":"moc-about-editorial__mark"} -->
		<figure class="wp-block-image aligncenter is-resized moc-about-editorial__mark"><img src="<?php echo $logo_mark; ?>" alt="Making of Champions" style="object-fit:contain;width:44px;height:44px"/></figure>
		<!-- /wp:image -->

		<!-- wp:paragraph {"align":"center","className":"moc-about-editorial__eyebrow"} -->
		<p class="has-text-align-center moc-about-editorial__eyebrow">OUR VISION</p>
		<!-- /wp:paragraph -->

		<!-- wp:html -->
		<div class="moc-about-editorial__rule" aria-hidden="true"></div>
		<!-- /wp:html -->

		<!-- wp:heading {"textAlign":"center","level":2,"className":"moc-about-editorial__headline"} -->
		<h2 class="wp-block-heading has-text-align-center moc-about-editorial__headline">WELCOME TO<br>MAKING OF CHAMPIONS</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"moc-about-editorial__photo-wrap","layout":{"type":"constrained","contentSize":"48rem"}} -->
		<div class="wp-block-group moc-about-editorial__photo-wrap">
			<!-- wp:image {"align":"center","sizeSlug":"large","className":"moc-about-editorial__photo"} -->
			<figure class="wp-block-image aligncenter size-large moc-about-editorial__photo"><img src="<?php echo $featured_photo; ?>" alt="Coach Deji, Favour Ekpekpe and Bambo Akani"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"align":"center","className":"moc-about-editorial__lead"} -->
		<p class="has-text-align-center moc-about-editorial__lead">Making of Champions (MoC) is a leading Nigerian sports talent development, management, and media organization dedicated to elevating the profile and performance of athletics across Nigeria and Africa.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"align":"center","className":"moc-about-editorial__body"} -->
		<p class="has-text-align-center moc-about-editorial__body">Through elite coaching, sustainable competition pathways, and world-class sports storytelling, we empower the next generation of African athletes—whether you are an aspiring champion, coach, partner, or fan—to achieve more than you ever thought possible.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"align":"center","className":"moc-about-editorial__links"} -->
		<p class="has-text-align-center moc-about-editorial__links">Want to become part of the MoC community? Explore our programmes or discover how you can get involved today.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"className":"moc-about-editorial__cta-wrap"} -->
		<div class="wp-block-buttons moc-about-editorial__cta-wrap">
			<!-- wp:button {"className":"moc-about-editorial__cta"} -->
			<div class="wp-block-button moc-about-editorial__cta"><a class="wp-block-button__link wp-element-button" href="/our-story/">Learn more about Making of Champions<img class="moc-cta-chevron" src="<?php echo $chevron_icon; ?>" alt="" aria-hidden="true"/></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
