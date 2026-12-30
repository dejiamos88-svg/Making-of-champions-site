<?php
/**
 * Title: About Us Page Content
 * Slug: making-of-champions/about-us-page
 * Categories: making-of-champions
 * Description: Complete About Us page sections: Introduction, Our Story (founded 2012 by Bambo Akani), Mission & Vision panels, What We Do, and Verified Impact & Milestones.
 */

declare(strict_types=1);

$story_img        = esc_url( get_theme_file_uri( 'assets/images/moc-archival-story.jpg' ) );
$talent_img       = esc_url( get_theme_file_uri( 'assets/images/moc-top-sprinter.jpg' ) );
$management_img   = esc_url( get_theme_file_uri( 'assets/images/hero-slide-3.jpg' ) );
$media_img        = esc_url( get_theme_file_uri( 'assets/images/hero-slide-1.jpg' ) );
?>
<!-- wp:group {"anchor":"our-story","align":"full","className":"moc-section-lg","backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div id="our-story" class="wp-block-group alignfull moc-section-lg has-surface-background-color has-background">
	<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"width":"50%","verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:paragraph {"backgroundColor":"accent","textColor":"contrast","fontSize":"x-small","className":"moc-hero-badge"} -->
			<p class="moc-hero-badge has-contrast-color has-accent-background-color has-text-color has-background has-x-small-font-size">FOUNDED 2012 • LAGOS, NIGERIA</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">OUR STORY</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">Making of Champions was founded in <strong>2012 by Bambo Akani</strong> after Nigeria returned from the London 2012 Olympic Games without a medal. Determined to uncover why one of the world's greatest sprinting nations had fallen behind—and how to restore its place on the global podium—MoC began with the landmark documentary <em>Making of Champions: The History</em>.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color">What started as a documentary project quickly evolved into a movement to revive Nigerian athletics from the ground up. Through nationwide talent hunts such as <em>Top Sprinter</em>, the establishment of the MoC Track Club, and world-class athletics coverage, Making of Champions continues to build the structure required to nurture Africa's future Olympic champions.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"50%","verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
			<!-- wp:image {"sizeSlug":"large","className":"moc-media-frame moc-story-photo"} -->
			<figure class="wp-block-image size-large moc-media-frame moc-story-photo"><img src="<?php echo $story_img; ?>" alt="Making of Champions athletes and leadership on the stadium track"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"mission-vision","align":"full","className":"moc-section-lg","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div id="mission-vision" class="wp-block-group alignfull moc-section-lg has-base-background-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"46rem"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","className":"moc-eyebrow"} -->
		<p class="moc-eyebrow has-secondary-color has-text-color has-small-font-size">PURPOSE &amp; DIRECTION</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":2} -->
		<h2 class="wp-block-heading">MISSION &amp; VISION</h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","className":"moc-mv-grid","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide moc-mv-grid" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column {"backgroundColor":"primary","textColor":"base","className":"moc-mv-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-column moc-mv-card has-base-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"small","className":"moc-eyebrow"} -->
			<p class="moc-eyebrow has-accent-color has-text-color has-small-font-size">01 / OUR MISSION</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"base","fontSize":"xx-large"} -->
			<h3 class="wp-block-heading has-base-color has-text-color has-xx-large-font-size">DISCOVER, DEVELOP &amp; EMPOWER AFRICAN CHAMPIONS.</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"surface"} -->
			<p class="has-surface-color has-text-color">To identify raw sporting talent across Nigeria and Africa, provide world-class coaching, competition pathways, and holistic athlete support, and prepare champions to compete and win medals on the global stage.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"backgroundColor":"contrast","textColor":"base","className":"moc-mv-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-column moc-mv-card has-base-color has-contrast-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"small","className":"moc-eyebrow"} -->
			<p class="moc-eyebrow has-accent-color has-text-color has-small-font-size">02 / OUR VISION</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"base","fontSize":"xx-large"} -->
			<h3 class="wp-block-heading has-base-color has-text-color has-xx-large-font-size">A SUSTAINABLE OLYMPIC PIPELINE FOR NIGERIA &amp; AFRICA.</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"surface"} -->
			<p class="has-surface-color has-text-color">To establish Nigeria and Africa as a consistent powerhouse in world athletics—backed by professional sports management, international-standard competitions, and inspiring media storytelling.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"what-we-do","align":"full","className":"moc-section-lg","backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div id="what-we-do" class="wp-block-group alignfull moc-section-lg has-surface-background-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"layout":{"type":"constrained","contentSize":"42rem"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"textColor":"secondary","fontSize":"small","className":"moc-eyebrow"} -->
			<p class="moc-eyebrow has-secondary-color has-text-color has-small-font-size">OUR PILLARS</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">WHAT WE DO</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"textColor":"muted","fontSize":"medium"} -->
		<p class="has-muted-color has-text-color has-medium-font-size">Three integrated pillars powering Nigerian and African athletics.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","className":"moc-programmes-grid","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide moc-programmes-grid" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:column {"backgroundColor":"base","className":"moc-card"} -->
		<div class="wp-block-column moc-card has-base-background-color has-background">
			<!-- wp:image {"sizeSlug":"large","className":"moc-card__media"} -->
			<figure class="wp-block-image size-large moc-card__media"><img src="<?php echo $talent_img; ?>" alt="Top Sprinter grassroots track training camp in Nigeria"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"moc-card__body","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-group moc-card__body" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"x-small","className":"moc-eyebrow"} -->
				<p class="moc-eyebrow has-secondary-color has-text-color has-x-small-font-size">PILLAR 01</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
				<h3 class="wp-block-heading has-x-large-font-size">TALENT DEVELOPMENT</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color">Discovering promising young athletes through grassroots trials and developing them via structured academy coaching, sports science, and scholarship support.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/#programmes">EXPLORE PROGRAMMES</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"backgroundColor":"base","className":"moc-card"} -->
		<div class="wp-block-column moc-card has-base-background-color has-background">
			<!-- wp:image {"sizeSlug":"large","className":"moc-card__media"} -->
			<figure class="wp-block-image size-large moc-card__media"><img src="<?php echo $management_img; ?>" alt="Track athlete celebrating on an international stadium track"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"moc-card__body","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-group moc-card__body" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"x-small","className":"moc-eyebrow"} -->
				<p class="moc-eyebrow has-secondary-color has-text-color has-x-small-font-size">PILLAR 02</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
				<h3 class="wp-block-heading has-x-large-font-size">ATHLETE MANAGEMENT</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color">Guiding professional careers through competition planning, corporate sponsorships, brand partnerships, and representation on the international athletics circuit.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/#athletes">MEET OUR ATHLETES</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"backgroundColor":"base","className":"moc-card"} -->
		<div class="wp-block-column moc-card has-base-background-color has-background">
			<!-- wp:image {"sizeSlug":"large","className":"moc-card__media"} -->
			<figure class="wp-block-image size-large moc-card__media"><img src="<?php echo $media_img; ?>" alt="Sprinters launching from starting blocks under stadium floodlights"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"moc-card__body","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
			<div class="wp-block-group moc-card__body" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:paragraph {"textColor":"secondary","fontSize":"x-small","className":"moc-eyebrow"} -->
				<p class="moc-eyebrow has-secondary-color has-text-color has-x-small-font-size">PILLAR 03</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
				<h3 class="wp-block-heading has-x-large-font-size">SPORTS MEDIA &amp; STORYTELLING</h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"muted"} -->
				<p class="has-muted-color has-text-color">Producing original documentaries, live athletics coverage, and digital journalism that spotlight African athletes and inspire a new generation of sports fans.</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/#news">NEWS &amp; MEDIA</a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"about-impact","align":"full","className":"moc-section-lg moc-impact-band","backgroundColor":"primary","textColor":"base","layout":{"type":"constrained"}} -->
<div id="about-impact" class="wp-block-group alignfull moc-section-lg moc-impact-band has-base-color has-primary-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"layout":{"type":"constrained","contentSize":"44rem"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"small","className":"moc-eyebrow"} -->
			<p class="moc-eyebrow has-accent-color has-text-color has-small-font-size">MILESTONES &amp; IMPACT</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2,"textColor":"base"} -->
			<h2 class="wp-block-heading has-base-color has-text-color">BUILDING A NEW ERA FOR NIGERIAN ATHLETICS.</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"textColor":"surface","fontSize":"medium"} -->
		<p class="has-surface-color has-text-color has-medium-font-size">Key organisational milestones and athlete development foundations since 2012.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","className":"moc-impact-grid","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide moc-impact-grid" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:column {"className":"moc-stat-item"} -->
		<div class="wp-block-column moc-stat-item">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"display","className":"moc-stat-number"} -->
			<p class="moc-stat-number has-accent-color has-text-color has-display-font-size">2012</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"base","fontSize":"large"} -->
			<h3 class="wp-block-heading has-base-color has-text-color has-large-font-size">FOUNDED IN NIGERIA</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"surface","fontSize":"small"} -->
			<p class="has-surface-color has-text-color has-small-font-size">Established by Bambo Akani with <em>Making of Champions: The History</em> to reignite Olympic ambition.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"moc-stat-item"} -->
		<div class="wp-block-column moc-stat-item">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"x-large","className":"moc-milestone-tag"} -->
			<p class="moc-milestone-tag has-accent-color has-text-color has-x-large-font-size">TOP SPRINTER</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"base","fontSize":"large"} -->
			<h3 class="wp-block-heading has-base-color has-text-color has-large-font-size">GRASSROOTS DISCOVERY</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"surface","fontSize":"small"} -->
			<p class="has-surface-color has-text-color has-small-font-size">Nationwide athletics talent trials uncovering young sprinters across Nigerian cities and schools.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"moc-stat-item"} -->
		<div class="wp-block-column moc-stat-item">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"x-large","className":"moc-milestone-tag"} -->
			<p class="moc-milestone-tag has-accent-color has-text-color has-x-large-font-size">MoC TRACK CLUB</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"base","fontSize":"large"} -->
			<h3 class="wp-block-heading has-base-color has-text-color has-large-font-size">ATHLETE PATHWAY</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"surface","fontSize":"small"} -->
			<p class="has-surface-color has-text-color has-small-font-size">Structured coaching, scholarships, and sanctioned competitions including the MoC Grand Prix.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"moc-stat-item"} -->
		<div class="wp-block-column moc-stat-item">
			<!-- wp:paragraph {"textColor":"accent","fontSize":"x-large","className":"moc-milestone-tag"} -->
			<p class="moc-milestone-tag has-accent-color has-text-color has-x-large-font-size">GLOBAL STAGE</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"textColor":"base","fontSize":"large"} -->
			<h3 class="wp-block-heading has-base-color has-text-color has-large-font-size">INTERNATIONAL REPRESENTATION</h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"surface","fontSize":"small"} -->
			<p class="has-surface-color has-text-color has-small-font-size">Preparing Nigerian and African athletes for African Games, Commonwealth, World, and Olympic competition.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
