<?php
/**
 * Title: Athlete Spotlight (Horizontal Drag Carousel)
 * Slug: making-of-champions/athletes
 * Categories: making-of-champions
 * Description: World Athletics-inspired horizontal drag-to-scroll Athlete Spotlight with a single editable athlete data array.
 */

declare(strict_types=1);

$flag_ngr = get_theme_file_uri( 'assets/icons/flag-ngr.svg' );

/**
 * Editable Spotlight Athletes Configuration
 *
 * How to update this section (all edits happen ONLY in this array):
 * 1. To replace an athlete's photo, name, event, mark, or country:
 *    - Edit 'image' (use get_theme_file_uri('assets/images/...') or a Media Library URL).
 *    - Edit 'firstName', 'lastName', 'event', 'mark', 'countryCode', 'flag', or 'href'.
 * 2. To add a new athlete card:
 *    - Copy any array(...) block below, paste it at the end, give it a unique 'id', and update its fields.
 * 3. To remove or reorder athlete cards:
 *    - Delete or move any array(...) block inside $spotlight_athletes.
 *
 * Note: 'accentColor' softly alternates card header tints: '#EBF5EF' (light green),
 * '#FDF8E7' (soft gold), '#F0F4F2' (cool gray-green). 'badgeTheme' is 'green' or 'gold'.
 * An extra uploaded photo (athlete-spotlight-7.jpg) is also available in assets/images/.
 */
$spotlight_athletes = array(
	array(
		'id'          => 'athlete-1',
		'image'       => get_theme_file_uri( 'assets/images/athlete-spotlight-1.jpg' ),
		'event'       => '100 metres',
		'mark'        => '10.12',
		'firstName'   => 'Athlete',
		'lastName'    => 'SPOTLIGHT 01',
		'countryCode' => 'NGR',
		'flag'        => $flag_ngr,
		'accentColor' => '#EBF5EF',
		'badgeTheme'  => 'green',
		'href'        => '/athletes/',
	),
	array(
		'id'          => 'athlete-2',
		'image'       => get_theme_file_uri( 'assets/images/athlete-spotlight-2.jpg' ),
		'event'       => '200 metres',
		'mark'        => '20.48',
		'firstName'   => 'Athlete',
		'lastName'    => 'SPOTLIGHT 02',
		'countryCode' => 'NGR',
		'flag'        => $flag_ngr,
		'accentColor' => '#FDF8E7',
		'badgeTheme'  => 'gold',
		'href'        => '/athletes/',
	),
	array(
		'id'          => 'athlete-3',
		'image'       => get_theme_file_uri( 'assets/images/athlete-spotlight-3.jpg' ),
		'event'       => '400 metres',
		'mark'        => '45.32',
		'firstName'   => 'Athlete',
		'lastName'    => 'SPOTLIGHT 03',
		'countryCode' => 'NGR',
		'flag'        => $flag_ngr,
		'accentColor' => '#F0F4F2',
		'badgeTheme'  => 'green',
		'href'        => '/athletes/',
	),
	array(
		'id'          => 'athlete-4',
		'image'       => get_theme_file_uri( 'assets/images/athlete-spotlight-4.jpg' ),
		'event'       => '100 metres',
		'mark'        => '10.25',
		'firstName'   => 'Athlete',
		'lastName'    => 'SPOTLIGHT 04',
		'countryCode' => 'NGR',
		'flag'        => $flag_ngr,
		'accentColor' => '#EBF5EF',
		'badgeTheme'  => 'gold',
		'href'        => '/athletes/',
	),
	array(
		'id'          => 'athlete-5',
		'image'       => get_theme_file_uri( 'assets/images/athlete-spotlight-5.jpg' ),
		'event'       => '200 metres',
		'mark'        => '22.84',
		'firstName'   => 'Athlete',
		'lastName'    => 'SPOTLIGHT 05',
		'countryCode' => 'NGR',
		'flag'        => $flag_ngr,
		'accentColor' => '#FDF8E7',
		'badgeTheme'  => 'green',
		'href'        => '/athletes/',
	),
	array(
		'id'          => 'athlete-6',
		'image'       => get_theme_file_uri( 'assets/images/athlete-spotlight-6.jpg' ),
		'event'       => '400 metres',
		'mark'        => '45.88',
		'firstName'   => 'Athlete',
		'lastName'    => 'SPOTLIGHT 06',
		'countryCode' => 'NGR',
		'flag'        => $flag_ngr,
		'accentColor' => '#F0F4F2',
		'badgeTheme'  => 'gold',
		'href'        => '/athletes/',
	),
);
?>
<!-- wp:group {"anchor":"athletes","align":"full","className":"moc-athletes-section","backgroundColor":"base","layout":{"type":"default"}} -->
<section id="athletes" class="wp-block-group alignfull moc-athletes-section has-base-background-color has-background">
	<div class="moc-athletes-section__header-wrap">
		<div class="moc-athletes-section__header">
			<div class="moc-athletes-section__title-group">
				<h2 class="moc-athletes-section__heading">Athlete Spotlight</h2>
				<a class="moc-athletes-see-all" href="/athletes/">SEE ALL</a>
			</div>

			<div class="moc-athletes-nav" aria-label="Athlete spotlight carousel controls">
				<button type="button" class="moc-athletes-nav__btn moc-athletes-nav__btn--prev" aria-label="Scroll athletes left" disabled>
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
				</button>
				<button type="button" class="moc-athletes-nav__btn moc-athletes-nav__btn--next" aria-label="Scroll athletes right">
					<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
				</button>
			</div>
		</div>
	</div>

	<div class="moc-athletes-carousel">
		<div class="moc-athletes-track" tabindex="0" role="region" aria-label="Featured athletes carousel">
			<?php foreach ( $spotlight_athletes as $athlete ) : ?>
				<?php
				$full_name   = trim( $athlete['firstName'] . ' ' . $athlete['lastName'] );
				$badge_class = 'gold' === ( $athlete['badgeTheme'] ?? 'green' )
					? 'moc-athlete-slide__badge moc-athlete-slide__badge--gold'
					: 'moc-athlete-slide__badge moc-athlete-slide__badge--green';
				?>
				<article class="moc-athlete-slide" id="<?php echo esc_attr( $athlete['id'] ); ?>">
					<a class="moc-athlete-slide__link" href="<?php echo esc_url( $athlete['href'] ); ?>" draggable="false">
						<div class="moc-athlete-slide__media" style="background-color: <?php echo esc_attr( $athlete['accentColor'] ); ?>;">
							<img
								src="<?php echo esc_url( $athlete['image'] ); ?>"
								alt="<?php echo esc_attr( $full_name . ' — ' . $athlete['event'] ); ?>"
								draggable="false"
								loading="lazy"
								decoding="async"
							/>
						</div>

						<div class="moc-athlete-slide__body">
							<div class="moc-athlete-slide__top-row">
								<span class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $athlete['event'] ); ?></span>
								<div class="moc-athlete-slide__mark-wrap">
									<span class="moc-athlete-slide__mark-label">Personal Best</span>
									<span class="moc-athlete-slide__mark-value"><?php echo esc_html( $athlete['mark'] ); ?></span>
								</div>
							</div>

							<div class="moc-athlete-slide__name">
								<span class="moc-athlete-slide__first"><?php echo esc_html( $athlete['firstName'] ); ?></span>
								<span class="moc-athlete-slide__last"><?php echo esc_html( $athlete['lastName'] ); ?></span>
							</div>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:group -->
