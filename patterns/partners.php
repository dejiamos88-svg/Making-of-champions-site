<?php
/**
 * Title: Partners and Sponsors (Borderless Left-Aligned Rows)
 * Slug: making-of-champions/partners
 * Categories: making-of-champions
 * Description: European Athletics-inspired left-aligned, borderless partner logo rows with a single editable $partner_rows data array.
 */

declare(strict_types=1);

// Ensure Upcoming Events renders directly above Partners on the homepage even if
// a previously saved Front Page template in the WordPress database omits it.
if ( function_exists( 'is_front_page' ) && is_front_page() && empty( $GLOBALS['moc_upcoming_events_rendered'] ) ) {
	$events_pattern = MOC_THEME_DIR . '/patterns/upcoming-events.php';
	if ( file_exists( $events_pattern ) ) {
		include $events_pattern;
	}
}

/**
 * Editable Partner Rows Configuration
 *
 * All edits happen ONLY inside $partner_rows below:
 * - Each top-level item is a horizontal row containing one or more category 'groups'.
 * - On desktop (>= 1024px), groups inside the same row sit side by side; on mobile/tablet they stack cleanly.
 * - To rename a category: edit 'title'.
 * - To swap a logo: update 'logo' (all assets live in assets/images/partners/, including partner-nssf.png).
 * - To add, remove, or move partners: copy/delete/move any array(...) block inside 'partners'.
 * - Set 'href' to a partner website URL to make the logo clickable, or '' for a static logo.
 * - Set 'rounded' => true for circular emblems so outer corners clip cleanly.
 */
$partner_rows = array(
	array(
		'id'     => 'row-primary-partners',
		'groups' => array(
			array(
				'id'       => 'group-official-partners',
				'title'    => 'Official Partners',
				'partners' => array(
					array(
						'id'      => 'partner-mtn',
						'name'    => 'MTN',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-mtn.png' ),
						'href'    => '',
						'rounded' => false,
					),
					array(
						'id'      => 'partner-mtn-champs',
						'name'    => 'MTN CHAMPS',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-mtn-champs.png' ),
						'href'    => '',
						'rounded' => false,
					),
					array(
						'id'      => 'partner-shell',
						'name'    => 'Shell',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-shell.jpg' ),
						'href'    => '',
						'rounded' => false,
					),
					array(
						'id'      => 'partner-beacon',
						'name'    => 'Beacon Power Services',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-beacon.png' ),
						'href'    => '',
						'rounded' => false,
					),
				),
			),
			array(
				'id'       => 'group-institutional',
				'title'    => 'Institutional Partner',
				'partners' => array(
					array(
						'id'      => 'partner-nsc',
						'name'    => 'National Sports Commission',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-nsc.png' ),
						'href'    => '',
						'rounded' => true,
					),
				),
			),
		),
	),
	array(
		'id'     => 'row-suppliers-supporters',
		'groups' => array(
			array(
				'id'       => 'group-suppliers-timing',
				'title'    => 'Official Suppliers & Timing',
				'partners' => array(
					array(
						'id'      => 'partner-roster',
						'name'    => 'Roster Athletics',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-roster-athletics.png' ),
						'href'    => '',
						'rounded' => false,
					),
				),
			),
			array(
				'id'       => 'group-supporters',
				'title'    => 'Programme Supporters',
				'partners' => array(
					array(
						'id'      => 'partner-emblem',
						'name'    => 'Partner Emblem',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-emblem.png' ),
						'href'    => '',
						'rounded' => true,
					),
					array(
						'id'      => 'partner-eroton',
						'name'    => 'Eroton Exploration and Production',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-eroton.jpg' ),
						'href'    => '',
						'rounded' => false,
					),
					array(
						'id'      => 'partner-nd-western',
						'name'    => 'ND Western',
						'logo'    => get_theme_file_uri( 'assets/images/partners/partner-nd-western.jpg' ),
						'href'    => '',
						'rounded' => false,
					),
				),
			),
		),
	),
);
?>
<!-- wp:html -->
<section id="partners" class="moc-partners-clean">
	<div class="moc-partners-clean__inner">
		<div class="moc-partners-clean__rows">
			<?php foreach ( $partner_rows as $row ) : ?>
				<div class="moc-partner-row" id="<?php echo esc_attr( $row['id'] ); ?>">
					<?php foreach ( $row['groups'] as $group ) : ?>
						<div class="moc-partner-group" id="<?php echo esc_attr( $group['id'] ); ?>">
							<h3 class="moc-partner-group__title"><?php echo esc_html( $group['title'] ); ?></h3>

							<div class="moc-partner-group__logos">
								<?php foreach ( $group['partners'] as $partner ) : ?>
									<?php
									$img_class = ! empty( $partner['rounded'] )
										? 'moc-partner-logo__img moc-partner-logo__img--round'
										: 'moc-partner-logo__img';
									$has_link  = ! empty( $partner['href'] );
									?>
									<?php if ( $has_link ) : ?>
										<a
											class="moc-partner-logo"
											id="<?php echo esc_attr( $partner['id'] ); ?>"
											href="<?php echo esc_url( $partner['href'] ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											aria-label="<?php echo esc_attr( $partner['name'] ); ?>"
										>
											<img
												class="<?php echo esc_attr( $img_class ); ?>"
												src="<?php echo esc_url( $partner['logo'] ); ?>"
												alt="<?php echo esc_attr( $partner['name'] ); ?>"
												loading="lazy"
												decoding="async"
											/>
										</a>
									<?php else : ?>
										<span class="moc-partner-logo" id="<?php echo esc_attr( $partner['id'] ); ?>">
											<img
												class="<?php echo esc_attr( $img_class ); ?>"
												src="<?php echo esc_url( $partner['logo'] ); ?>"
												alt="<?php echo esc_attr( $partner['name'] ); ?>"
												loading="lazy"
												decoding="async"
											/>
										</span>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:html -->
