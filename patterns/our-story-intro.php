<?php
/**
 * Title: Our Story Introduction (Two-Column Split)
 * Slug: making-of-champions/our-story-intro
 * Categories: making-of-champions
 * Description: Preserved two-column Making of Champions introduction with track photo, Mission & Vision split, and impact links.
 */

declare(strict_types=1);

$about_img = esc_url( get_theme_file_uri( 'assets/images/hero-slide-2.jpg' ) );
?>
<!-- wp:group {"anchor":"our-story-intro","align":"full","className":"moc-section-lg","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div id="our-story-intro" class="wp-block-group alignfull moc-section-lg has-base-background-color has-background">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"width":"48%","verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%">
			<!-- wp:image {"sizeSlug":"large","className":"moc-media-frame moc-about-photo"} -->
			<figure class="wp-block-image size-large moc-media-frame moc-about-photo"><img src="<?php echo $about_img; ?>" alt="African sprinters competing on an international athletics track"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"52%","verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","className":"moc-eyebrow"} -->
			<p class="moc-eyebrow has-secondary-color has-text-color has-small-font-size">ABOUT MAKING OF CHAMPIONS</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"fontSize":"display"} -->
			<h1 class="wp-block-heading has-display-font-size">MORE THAN SPORTS. WE ARE BUILDING LEGACIES.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">Making of Champions (MoC) is a pioneering Nigerian sports talent development, athlete management, and film-making organisation built to elevate the standard and global standing of athletics across Nigeria and Africa.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">From grassroots discovery to Olympic and World Championship preparation, we combine elite coaching, competitive meets, and compelling sports storytelling to turn raw African potential into lasting international excellence.</p>
			<!-- /wp:paragraph -->

			<!-- wp:columns {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:column {"className":"moc-about-pillar"} -->
				<div class="wp-block-column moc-about-pillar">
					<!-- wp:heading {"level":4,"textColor":"primary"} -->
					<h4 class="wp-block-heading has-primary-color has-text-color">OUR MISSION</h4>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size">To discover, develop, and empower the next generation of African sporting champions to compete and win medals on the global stage.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->

				<!-- wp:column {"className":"moc-about-pillar"} -->
				<div class="wp-block-column moc-about-pillar">
					<!-- wp:heading {"level":4,"textColor":"primary"} -->
					<h4 class="wp-block-heading has-primary-color has-text-color">OUR VISION &amp; IMPACT</h4>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
					<p class="has-muted-color has-text-color has-small-font-size">Creating a world-class Olympic pipeline across Africa through high-performance academies, sanctioned competitions, and sports media.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->

			<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#our-story">READ OUR HISTORY</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#about-impact">OUR IMPACT</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
