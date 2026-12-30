<?php
/**
 * Title: Latest News (Clean Editorial Horizontal Carousel)
 * Slug: making-of-champions/news-media
 * Categories: making-of-champions
 * Description: Clean white horizontal drag-to-scroll Latest news carousel without category badges, supporting WordPress posts and a single editable fallback array.
 */

declare(strict_types=1);

/**
 * Editable Latest News Configuration
 *
 * Set $use_wp_posts = true to automatically pull published WordPress posts
 * (excluding "Hello world!"), falling back to $latest_news when none exist.
 * Set $use_wp_posts = false to manage every card strictly from $latest_news below.
 *
 * How to edit $latest_news:
 * - 'id'      => Unique card identifier.
 * - 'image'   => Theme-relative path via get_theme_file_uri('assets/images/...') or Media Library URL.
 * - 'date'    => Publication date string (e.g., 'December 24, 2026').
 * - 'title'   => Article headline (clamped to 2 lines).
 * - 'excerpt' => Short 1–2 line summary (clamped to 2 lines).
 * - 'href'    => Destination URL for the full article.
 * To add, remove, or reorder cards, copy/delete/move any array(...) block below.
 */
$use_wp_posts = true;

$latest_news = array(
	array(
		'id'      => 'news-1',
		'image'   => get_theme_file_uri( 'assets/images/moc-relay-champions.jpg' ),
		'date'    => 'December 24, 2026',
		'title'   => 'Making of Champions Athletes Gear Up for 2027 Outdoor Season',
		'excerpt' => 'Sprinters and relay squads intensify technical preparations across Lagos ahead of the new championship calendar.',
		'href'    => '/news-media/',
	),
	array(
		'id'      => 'news-2',
		'image'   => get_theme_file_uri( 'assets/images/moc-top-sprinter.jpg' ),
		'date'    => 'December 18, 2026',
		'title'   => 'Grassroots Sprint Trials Draw Emerging Talent Across Nigeria',
		'excerpt' => 'Hundreds of junior athletes competed in timed heats as coaches scouted prospects for the MoC Athletics Academy.',
		'href'    => '/news-media/',
	),
	array(
		'id'      => 'news-3',
		'image'   => get_theme_file_uri( 'assets/images/hero-slide-1.jpg' ),
		'date'    => 'December 11, 2026',
		'title'   => 'MoC Grand Prix Announces Expanded Electronic Timing Standards',
		'excerpt' => 'Domestic meets continue to align with World Athletics benchmarks to give home-based athletes qualifying opportunities.',
		'href'    => '/news-media/',
	),
	array(
		'id'      => 'news-4',
		'image'   => get_theme_file_uri( 'assets/images/moc-archival-story.jpg' ),
		'date'    => 'December 04, 2026',
		'title'   => 'Inside the MoC Documentary Series Celebrating African Track Legends',
		'excerpt' => 'New behind-the-scenes episodes spotlight the coaches, families, and athletes driving Nigeria’s athletics resurgence.',
		'href'    => '/news-media/',
	),
);

$news_items = array();

if ( $use_wp_posts && function_exists( 'moc_get_latest_news_post_ids' ) ) {
	$post_ids = moc_get_latest_news_post_ids( 8 );
	foreach ( $post_ids as $post_id ) {
		$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
		$raw_excerpt = get_the_excerpt( $post_id );
		if ( '' === trim( (string) $raw_excerpt ) ) {
			$raw_excerpt = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), 20, '…' );
		}

		$news_items[] = array(
			'id'      => 'post-' . $post_id,
			'image'   => $thumb_url ? $thumb_url : get_theme_file_uri( 'assets/images/hero-slide-2.jpg' ),
			'date'    => get_the_date( 'F j, Y', $post_id ),
			'title'   => get_the_title( $post_id ),
			'excerpt' => $raw_excerpt,
			'href'    => get_permalink( $post_id ),
		);
	}
}

if ( empty( $news_items ) ) {
	$news_items = $latest_news;
}
?>
<!-- wp:group {"anchor":"news","align":"full","className":"moc-latest-news","backgroundColor":"base","layout":{"type":"default"}} -->
<section id="news" class="wp-block-group alignfull moc-latest-news has-base-background-color has-background">
	<div class="moc-latest-news__header-wrap">
		<div class="moc-latest-news__header">
			<div class="moc-latest-news__title-group">
				<h2 class="moc-latest-news__heading">Latest news</h2>
				<a class="moc-latest-news__see-all" href="/news-media/">SEE ALL</a>
			</div>

			<div class="moc-news-carousel__nav" aria-label="Latest news carousel controls">
				<button type="button" class="moc-news-carousel__btn moc-news-carousel__btn--prev" aria-label="Scroll news left" disabled>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
				</button>
				<button type="button" class="moc-news-carousel__btn moc-news-carousel__btn--next" aria-label="Scroll news right">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
				</button>
			</div>
		</div>
	</div>

	<div class="moc-news-carousel">
		<div class="moc-news-carousel__track" tabindex="0" role="region" aria-label="Latest news carousel">
			<?php foreach ( $news_items as $item ) : ?>
				<article class="moc-news-slide" id="<?php echo esc_attr( $item['id'] ); ?>">
					<a class="moc-news-slide__link" href="<?php echo esc_url( $item['href'] ); ?>" draggable="false">
						<div class="moc-news-slide__media">
							<img
								src="<?php echo esc_url( $item['image'] ); ?>"
								alt="<?php echo esc_attr( $item['title'] ); ?>"
								draggable="false"
								loading="lazy"
								decoding="async"
							/>
						</div>

						<div class="moc-news-slide__body">
							<time class="moc-news-slide__date"><?php echo esc_html( $item['date'] ); ?></time>
							<h3 class="moc-news-slide__title"><?php echo esc_html( $item['title'] ); ?></h3>
							<p class="moc-news-slide__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
							<span class="moc-news-slide__more">
								Read more
								<span class="moc-news-slide__arrow" aria-hidden="true">→</span>
							</span>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:group -->
