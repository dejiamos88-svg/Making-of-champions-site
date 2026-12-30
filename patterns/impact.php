<?php
/**
 * Title: Impact and Achievements (Executive Dark Green)
 * Slug: making-of-champions/impact
 * Categories: making-of-champions
 * Description: Deep forest green architectural impact section with editable 4-column stat array and count-up animation.
 */

declare(strict_types=1);

/**
 * Editable Impact Statistics Configuration
 *
 * Update any stat item directly inside this array:
 * - 'id'          => Unique identifier.
 * - 'value'       => Display stat value (count-up animation reads numeric value + suffix automatically).
 * - 'label'       => Uppercase stat label.
 * - 'description' => Concise supporting description.
 */
$impact_stats = array(
	array(
		'id'          => 'stat-athletes',
		'value'       => '150+',
		'label'       => 'ATHLETES DEVELOPED',
		'description' => 'Sprinters, hurdlers, and field talents nurtured through structured coaching and scholarships.',
	),
	array(
		'id'          => 'stat-medals',
		'value'       => '40+',
		'label'       => 'INTERNATIONAL MEDALS',
		'description' => 'Podium finishes across African, Commonwealth, World Relays, and continental championships.',
	),
	array(
		'id'          => 'stat-years',
		'value'       => '10+',
		'label'       => 'YEARS OF EXCELLENCE',
		'description' => 'Established in Nigeria to transform talent identification, athlete management, and sports media.',
	),
	array(
		'id'          => 'stat-reach',
		'value'       => '10M+',
		'label'       => 'CONTINENTAL REACH',
		'description' => 'Viewers reached through documentaries, Grand Prix broadcasts, and digital athletics coverage.',
	),
);
?>
<!-- wp:group {"anchor":"impact","align":"full","className":"moc-impact-exec","layout":{"type":"default"}} -->
<section id="impact" class="wp-block-group alignfull moc-impact-exec">
	<div class="moc-impact-exec__inner">
		<div class="moc-impact-exec__header">
			<h2 class="moc-impact-exec__headline">ELEVATING NIGERIAN<br>ATHLETICS ON THE GLOBAL STAGE.</h2>
			<p class="moc-impact-exec__subtitle">Measurable progress from grassroots discovery to international podiums.</p>
		</div>

		<div class="moc-impact-exec__grid">
			<?php foreach ( $impact_stats as $stat ) : ?>
				<div class="moc-impact-exec__item" id="<?php echo esc_attr( $stat['id'] ); ?>">
					<div class="moc-impact-exec__bar" aria-hidden="true"></div>
					<p class="moc-stat-number moc-impact-exec__number"><?php echo esc_html( $stat['value'] ); ?></p>
					<h3 class="moc-impact-exec__label"><?php echo esc_html( $stat['label'] ); ?></h3>
					<p class="moc-impact-exec__desc"><?php echo esc_html( $stat['description'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<!-- /wp:group -->
