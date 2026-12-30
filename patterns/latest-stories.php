<?php
/**
 * Title: Latest Stories (4-Column Editorial Grid)
 * Slug: making-of-champions/latest-stories
 * Categories: making-of-champions
 * Description: Crisp 4-column white editorial stories grid with editable data array, category pills, and hover polish.
 */

declare(strict_types=1);

/**
 * Editable Latest Stories Configuration
 *
 * To update any story card, edit the corresponding item below:
 * - 'id'      => Unique card identifier.
 * - 'image'   => Theme-relative path inside assets/images/ (or full Media Library URL).
 * - 'alt'     => Descriptive image alt text for accessibility.
 * - 'date'    => Display date string (e.g., '29 Dec 2026').
 * - 'tags'    => Array of 1–2 short category pill labels (e.g., ['Athletes', 'Stories']).
 * - 'title'   => Concise editorial headline (clamped to 2 lines).
 * - 'excerpt' => Short summary (clamped to 3 lines).
 * - 'href'    => Destination URL for the full article or section.
 */
$latest_stories = array(
	array(
		'id'      => 'story-1',
		'image'   => get_theme_file_uri( 'assets/images/moc-relay-champions.jpg' ),
		'alt'     => 'Nigerian women relay sprinters celebrating on an international stadium track',
		'date'    => '29 Dec 2026',
		'tags'    => array( 'Athletes', 'Competitions' ),
		'title'   => 'Nigeria’s Sprint Relays Set Sights on Global Podium Consistency',
		'excerpt' => 'Inside the technical baton-exchange camps and structured relay build-up preparing Nigeria’s top sprinters for major championships.',
		'href'    => '/news-media/',
	),
	array(
		'id'      => 'story-2',
		'image'   => get_theme_file_uri( 'assets/images/moc-top-sprinter.jpg' ),
		'alt'     => 'Young Nigerian athletes warming up during Top Sprinter track trials',
		'date'    => '21 Dec 2026',
		'tags'    => array( 'Programmes', 'Stories' ),
		'title'   => 'From Grassroots Trials to the Academy: Discovering Nigeria’s Next Wave',
		'excerpt' => 'How nationwide talent hunts and school track circuits continue to uncover raw sprinting potential across Nigerian states.',
		'href'    => '/news-media/',
	),
	array(
		'id'      => 'story-3',
		'image'   => get_theme_file_uri( 'assets/images/hero-slide-1.jpg' ),
		'alt'     => 'Sprinters exploding out of starting blocks under stadium floodlights',
		'date'    => '14 Dec 2026',
		'tags'    => array( 'Competitions' ),
		'title'   => 'MoC Grand Prix Season Preview: Raising the Bar for Domestic Meets',
		'excerpt' => 'Electronic timing, World Athletics standards, and head-to-head sprint fields return as athletes open their new outdoor campaign.',
		'href'    => '/news-media/',
	),
	array(
		'id'      => 'story-4',
		'image'   => get_theme_file_uri( 'assets/images/moc-archival-story.jpg' ),
		'alt'     => 'Making of Champions athletes and leadership together on the stadium track',
		'date'    => '05 Dec 2026',
		'tags'    => array( 'Stories', 'Athletes' ),
		'title'   => 'Behind the Lens: Telling Authentic Stories of African Athletics',
		'excerpt' => 'Following athletes through early-morning sessions, championship pressure, and the milestones shaping Making of Champions.',
		'href'    => '/news-media/',
	),
);
?>
<!-- wp:group {"anchor":"latest-stories","align":"full","className":"moc-latest-stories","backgroundColor":"base","layout":{"type":"default"}} -->
<section id="latest-stories" class="wp-block-group alignfull moc-latest-stories has-base-background-color has-background">
	<div class="moc-latest-stories__inner">
		<div class="moc-latest-stories__header">
			<h2 class="moc-latest-stories__heading">Latest stories</h2>
			<a class="moc-latest-stories__see-all" href="/news-media/">See all stories <span class="moc-see-all-arrow" aria-hidden="true">→</span></a>
		</div>

		<div class="moc-stories-grid">
			<?php foreach ( $latest_stories as $story ) : ?>
				<article class="moc-story-tile" id="<?php echo esc_attr( $story['id'] ); ?>">
					<a class="moc-story-tile__link" href="<?php echo esc_url( $story['href'] ); ?>">
						<div class="moc-story-tile__media">
							<img
								src="<?php echo esc_url( $story['image'] ); ?>"
								alt="<?php echo esc_attr( $story['alt'] ); ?>"
								loading="lazy"
								decoding="async"
							/>
						</div>

						<div class="moc-story-tile__content">
							<time class="moc-story-tile__date"><?php echo esc_html( $story['date'] ); ?></time>

							<?php if ( ! empty( $story['tags'] ) && is_array( $story['tags'] ) ) : ?>
								<div class="moc-story-tile__tags">
									<?php foreach ( $story['tags'] as $tag ) : ?>
										<span class="moc-story-tile__tag"><?php echo esc_html( $tag ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<h3 class="moc-story-tile__title"><?php echo esc_html( $story['title'] ); ?></h3>

							<p class="moc-story-tile__excerpt"><?php echo esc_html( $story['excerpt'] ); ?></p>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:group -->
