<?php
/**
 * Title: Get Involved (Compact Executive Layout)
 * Slug: making-of-champions/cta-banner
 * Categories: making-of-champions
 * Description: Compact dark charcoal two-column Get Involved showcase with editable $opportunities array.
 */

declare(strict_types=1);

/**
 * Editable Get Involved Opportunities Configuration
 *
 * Update any opportunity card directly inside this array:
 * - 'id'          => Unique identifier.
 * - 'icon'        => Path to SVG/PNG icon via get_theme_file_uri('assets/icons/...').
 * - 'title'       => Uppercase opportunity title.
 * - 'description' => Concise 1–2 line summary.
 * - 'href'        => Optional link target (set '' for static card).
 */
$opportunities = array(
	array(
		'id'          => 'opp-partnerships',
		'icon'        => get_theme_file_uri( 'assets/icons/icon-partnership.svg' ),
		'title'       => 'CORPORATE PARTNERSHIPS',
		'description' => 'Align your brand with championship meets, academy cohorts, and flagship athletics documentaries.',
		'href'        => 'mailto:info@makingofchamps.com?subject=Corporate%20Partnership%20Enquiry',
	),
	array(
		'id'          => 'opp-donations',
		'icon'        => get_theme_file_uri( 'assets/icons/icon-scholarship.svg' ),
		'title'       => 'DONATIONS & SCHOLARSHIPS',
		'description' => 'Directly fund training camps, sports medicine, competition travel, and education for rising athletes.',
		'href'        => 'mailto:info@makingofchamps.com?subject=Athlete%20Scholarship%20Support',
	),
	array(
		'id'          => 'opp-volunteering',
		'icon'        => get_theme_file_uri( 'assets/icons/icon-coaching.svg' ),
		'title'       => 'VOLUNTEERING & COACHING',
		'description' => 'Support MoC Grand Prix meets, grassroots talent trials, and community youth athletics clinics.',
		'href'        => 'mailto:info@makingofchamps.com?subject=Volunteering%20%26%20Coaching%20Application',
	),
);
?>
<!-- wp:html -->
<section id="get-involved" class="moc-get-involved-exec">
	<div class="moc-get-involved-exec__inner">
		<div class="moc-get-involved-exec__grid">
			<div class="moc-get-involved-exec__left">
				<p class="moc-get-involved-exec__eyebrow">GET INVOLVED</p>
				<h1 class="moc-get-involved-exec__headline">THE NEXT CHAMPION COULD BE YOU.</h1>
				<p class="moc-get-involved-exec__lead">Join Making of Champions in shaping the future of Nigerian and African athletics through strategic partnerships, athlete scholarships, and hands-on volunteering.</p>

				<div class="moc-get-involved-exec__actions">
					<a class="moc-gi-btn moc-gi-btn--gold" href="mailto:info@makingofchamps.com?subject=Partner%20or%20Donate%20to%20MoC">PARTNER OR DONATE</a>
					<a class="moc-gi-btn moc-gi-btn--outline" href="mailto:info@makingofchamps.com?subject=Volunteer%20With%20MoC">VOLUNTEER WITH US</a>
				</div>
			</div>

			<div class="moc-get-involved-exec__right">
				<div class="moc-opp-list">
					<?php foreach ( $opportunities as $opp ) : ?>
						<?php $has_href = ! empty( $opp['href'] ); ?>
						<?php if ( $has_href ) : ?>
							<a class="moc-opp-card" id="<?php echo esc_attr( $opp['id'] ); ?>" href="<?php echo esc_url( $opp['href'] ); ?>">
						<?php else : ?>
							<div class="moc-opp-card" id="<?php echo esc_attr( $opp['id'] ); ?>">
						<?php endif; ?>
								<div class="moc-opp-card__icon" aria-hidden="true">
									<img src="<?php echo esc_url( $opp['icon'] ); ?>" alt="" width="20" height="20"/>
								</div>
								<div class="moc-opp-card__text">
									<h2 class="moc-opp-card__title"><?php echo esc_html( $opp['title'] ); ?></h2>
									<p class="moc-opp-card__desc"><?php echo esc_html( $opp['description'] ); ?></p>
								</div>
						<?php echo $has_href ? '</a>' : '</div>'; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /wp:html -->
