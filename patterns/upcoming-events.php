<?php
/**
 * Title: Upcoming Events (Full-Bleed Green Drag Carousel)
 * Slug: making-of-champions/upcoming-events
 * Categories: making-of-champions
 * Description: European Athletics-inspired full-bleed deep forest green horizontal event carousel with live countdown pills and editable $upcoming_events array.
 */

declare(strict_types=1);

$GLOBALS['moc_upcoming_events_rendered'] = true;

/**
 * Editable Upcoming Events Configuration
 *
 * All edits happen ONLY inside $upcoming_events below:
 * - 'id'         => Unique event identifier.
 * - 'image'      => Theme-relative path via get_theme_file_uri('assets/images/...') or Media Library URL.
 * - 'title'      => Event name (clamped to 2 lines).
 * - 'dateRange'  => Human-readable date range (e.g., '15 Feb 2027 - 17 Feb 2027').
 * - 'targetDate' => ISO-8601 date/time string used by the live countdown pill (e.g., '2027-02-15T09:00:00').
 * - 'location'   => City & country code (e.g., 'Lagos, NGR').
 * - 'href'       => Destination URL for event details or registration.
 * To add, remove, or reorder events, copy/delete/move any array(...) block below.
 */
$upcoming_events = array(
	array(
		'id'         => 'event-moc-grand-prix',
		'image'      => get_theme_file_uri( 'assets/images/hero-slide-1.jpg' ),
		'title'      => 'MoC Grand Prix & Relays',
		'dateRange'  => '15 Feb 2027 - 17 Feb 2027',
		'targetDate' => '2027-02-15T09:00:00',
		'location'   => 'Lagos, NGR',
		'href'       => '/events/',
	),
	array(
		'id'         => 'event-mtn-champs',
		'image'      => get_theme_file_uri( 'assets/images/moc-top-sprinter.jpg' ),
		'title'      => 'MTN CHAMPS Season Opener',
		'dateRange'  => '04 Mar 2027 - 06 Mar 2027',
		'targetDate' => '2027-03-04T09:00:00',
		'location'   => 'Benin City, NGR',
		'href'       => '/events/',
	),
	array(
		'id'         => 'event-afn-u18-u20',
		'image'      => get_theme_file_uri( 'assets/images/athlete-spotlight-5.jpg' ),
		'title'      => 'AFN National U18 & U20 Trials',
		'dateRange'  => '18 Apr 2027 - 20 Apr 2027',
		'targetDate' => '2027-04-18T09:00:00',
		'location'   => 'Abeokuta, NGR',
		'href'       => '/events/',
	),
	array(
		'id'         => 'event-nigerian-champs',
		'image'      => get_theme_file_uri( 'assets/images/moc-relay-champions.jpg' ),
		'title'      => 'Nigerian Athletics Championships',
		'dateRange'  => '22 May 2027 - 25 May 2027',
		'targetDate' => '2027-05-22T09:00:00',
		'location'   => 'Asaba, NGR',
		'href'       => '/events/',
	),
	array(
		'id'         => 'event-lagos-classic',
		'image'      => get_theme_file_uri( 'assets/images/hero-slide-2.jpg' ),
		'title'      => 'Lagos City Athletics Classic',
		'dateRange'  => '14 Jun 2027',
		'targetDate' => '2027-06-14T09:00:00',
		'location'   => 'Lagos, NGR',
		'href'       => '/events/',
	),
	array(
		'id'         => 'event-youth-clinic',
		'image'      => get_theme_file_uri( 'assets/images/moc-archival-story.jpg' ),
		'title'      => 'MoC Youth Athletics Clinic',
		'dateRange'  => '10 Jul 2027 - 12 Jul 2027',
		'targetDate' => '2027-07-10T09:00:00',
		'location'   => 'Abuja, NGR',
		'href'       => '/events/',
	),
);
?>
<!-- wp:html -->
<section id="events" class="moc-events-section">
	<div class="moc-events-section__header-wrap">
		<div class="moc-events-section__header">
			<h2 class="moc-events-section__heading">Upcoming events</h2>

			<div class="moc-events-nav" aria-label="Upcoming events carousel controls">
				<button type="button" class="moc-events-nav__btn moc-events-nav__btn--prev" aria-label="Scroll events left" disabled>
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
				</button>
				<button type="button" class="moc-events-nav__btn moc-events-nav__btn--next" aria-label="Scroll events right">
					<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
				</button>
			</div>
		</div>
	</div>

	<div class="moc-events-carousel">
		<div class="moc-events-track" tabindex="0" role="region" aria-label="Upcoming events carousel">
			<?php foreach ( $upcoming_events as $event ) : ?>
				<article class="moc-event-card" id="<?php echo esc_attr( $event['id'] ); ?>">
					<a class="moc-event-card__link" href="<?php echo esc_url( $event['href'] ); ?>" draggable="false">
						<div class="moc-event-card__media">
							<img
								src="<?php echo esc_url( $event['image'] ); ?>"
								alt="<?php echo esc_attr( $event['title'] . ' — ' . $event['location'] ); ?>"
								draggable="false"
								loading="lazy"
								decoding="async"
							/>
							<span
								class="moc-event-countdown"
								data-target-date="<?php echo esc_attr( $event['targetDate'] ); ?>"
							>UPCOMING</span>
							<span class="moc-event-cal" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
							</span>
						</div>

						<div class="moc-event-card__body">
							<h3 class="moc-event-card__title"><?php echo esc_html( $event['title'] ); ?></h3>
							<p class="moc-event-card__date"><?php echo esc_html( $event['dateRange'] ); ?></p>
							<p class="moc-event-card__location"><?php echo esc_html( $event['location'] ); ?></p>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="moc-events-section__footer">
		<a class="moc-events-see-more" href="/events/">See more events <span class="moc-events-see-more__arrow" aria-hidden="true">→</span></a>
	</div>
</section>
<!-- /wp:html -->
