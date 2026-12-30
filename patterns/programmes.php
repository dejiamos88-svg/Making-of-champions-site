<?php
/**
 * Title: Our Programmes (Airy Editorial 3-Column)
 * Slug: making-of-champions/programmes
 * Categories: making-of-champions
 * Description: Borderless 3-column editorial programmes showcase on a crisp white background with a single editable data array.
 */

declare(strict_types=1);

/**
 * Editable Programmes Configuration
 *
 * Update any programme card directly inside this array:
 * - 'id'          => Unique identifier.
 * - 'image'       => Theme-relative path inside assets/images/ (or Media Library URL).
 * - 'alt'         => Descriptive image alt text.
 * - 'category'    => Uppercase eyebrow label (e.g., 'TALENT DEVELOPMENT').
 * - 'title'       => Clean sentence-case programme title.
 * - 'description' => Concise programme overview.
 * - 'ctaText'     => Inline action link label (arrow is appended automatically).
 * - 'href'        => Destination URL.
 */
$programmes = array(
	array(
		'id'          => 'programme-academy',
		'image'       => get_theme_file_uri( 'assets/images/hero-slide-1.jpg' ),
		'alt'         => 'Sprinters exploding out of starting blocks at MoC Athletics Academy',
		'category'    => 'TALENT DEVELOPMENT',
		'title'       => 'MoC Athletics Academy',
		'description' => 'High-performance coaching, sports science, nutrition, and academic support preparing Nigeria’s top sprint and field prospects for global competition.',
		'ctaText'     => 'Explore Academy',
		'href'        => '/programmes/',
	),
	array(
		'id'          => 'programme-grand-prix',
		'image'       => get_theme_file_uri( 'assets/images/hero-slide-2.jpg' ),
		'alt'         => 'Athletes competing at MoC Grand Prix track meet',
		'category'    => 'COMPETITIONS & TRIALS',
		'title'       => 'MoC Grand Prix & Relays',
		'description' => 'Sanctioned, electronically timed track and field meets creating competitive international-standard stages for Nigerian and African athletes.',
		'ctaText'     => 'View Competitions',
		'href'        => '/programmes/',
	),
	array(
		'id'          => 'programme-media',
		'image'       => get_theme_file_uri( 'assets/images/hero-slide-3.jpg' ),
		'alt'         => 'Track athlete celebrating under stadium floodlights',
		'category'    => 'MEDIA & MANAGEMENT',
		'title'       => 'Athlete Management & Film',
		'description' => 'Global athlete representation, brand partnerships, and original sports documentaries elevating the stories of African athletics.',
		'ctaText'     => 'Explore Media',
		'href'        => '/programmes/',
	),
);
?>
<!-- wp:group {"anchor":"programmes","align":"full","className":"moc-programmes-section","backgroundColor":"base","layout":{"type":"default"}} -->
<section id="programmes" class="wp-block-group alignfull moc-programmes-section has-base-background-color has-background">
	<div class="moc-programmes-section__inner">
		<div class="moc-programmes-section__header">
			<h2 class="moc-programmes-section__heading">Our programmes</h2>
		</div>

		<div class="moc-programmes-editorial-grid">
			<?php foreach ( $programmes as $programme ) : ?>
				<article class="moc-programme-item" id="<?php echo esc_attr( $programme['id'] ); ?>">
					<a class="moc-programme-item__link" href="<?php echo esc_url( $programme['href'] ); ?>">
						<div class="moc-programme-item__media">
							<img
								src="<?php echo esc_url( $programme['image'] ); ?>"
								alt="<?php echo esc_attr( $programme['alt'] ); ?>"
								loading="lazy"
								decoding="async"
							/>
						</div>

						<div class="moc-programme-item__body">
							<span class="moc-programme-item__category"><?php echo esc_html( $programme['category'] ); ?></span>
							<h3 class="moc-programme-item__title"><?php echo esc_html( $programme['title'] ); ?></h3>
							<p class="moc-programme-item__desc"><?php echo esc_html( $programme['description'] ); ?></p>
							<span class="moc-programme-item__cta">
								<?php echo esc_html( $programme['ctaText'] ); ?>
								<span class="moc-programme-item__arrow" aria-hidden="true">→</span>
							</span>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:group -->
