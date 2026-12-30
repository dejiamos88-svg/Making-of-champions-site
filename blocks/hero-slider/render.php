<?php
/**
 * Server-side render template for the Hero Image Slider block.
 *
 * @package MakingOfChampions
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered InnerBlocks HTML (core/cover slides).
 * @var WP_Block $block      Block instance.
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slide_count       = is_object( $block ) && ! empty( $block->inner_blocks ) ? count( $block->inner_blocks ) : 0;
$autoplay          = ! empty( $attributes['autoplay'] );
$autoplay_interval = isset( $attributes['autoplayInterval'] ) ? absint( $attributes['autoplayInterval'] ) : 6000;
$show_arrows       = ! empty( $attributes['showArrows'] );
$show_indicators   = ! empty( $attributes['showIndicators'] );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class'                  => 'moc-hero-slider alignfull',
		'role'                   => 'region',
		'aria-roledescription'   => 'carousel',
		'aria-label'             => __( 'Featured Highlights', 'making-of-champions' ),
		'data-autoplay'          => $autoplay ? 'true' : 'false',
		'data-autoplay-interval' => (string) max( 3000, $autoplay_interval ),
	)
);
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="moc-hero-slider__viewport">
		<div class="moc-hero-slider__track">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>

	<?php if ( $slide_count > 1 && ( $show_arrows || $show_indicators ) ) : ?>
		<div class="moc-hero-slider__controls">
			<?php if ( $show_arrows ) : ?>
				<div class="moc-hero-slider__nav">
					<button
						type="button"
						class="moc-hero-slider__arrow moc-hero-slider__arrow--prev"
						aria-label="<?php esc_attr_e( 'Previous slide', 'making-of-champions' ); ?>"
					>
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
					</button>
					<span class="moc-hero-slider__counter" aria-live="polite">
						<span class="moc-hero-slider__current">1</span>/<span class="moc-hero-slider__total"><?php echo esc_html( (string) $slide_count ); ?></span>
					</span>
					<button
						type="button"
						class="moc-hero-slider__arrow moc-hero-slider__arrow--next"
						aria-label="<?php esc_attr_e( 'Next slide', 'making-of-champions' ); ?>"
					>
						<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
					</button>
				</div>
			<?php endif; ?>

			<?php if ( $show_indicators ) : ?>
				<div class="moc-hero-slider__indicators" role="tablist" aria-label="<?php esc_attr_e( 'Slide navigation', 'making-of-champions' ); ?>">
					<?php for ( $i = 0; $i < $slide_count; $i++ ) : ?>
						<button
							type="button"
							class="moc-hero-slider__dot<?php echo 0 === $i ? ' is-active' : ''; ?>"
							role="tab"
							aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Go to slide %d', 'making-of-champions' ), $i + 1 ) ); ?>"
							data-slide-index="<?php echo esc_attr( (string) $i ); ?>"
						></button>
					<?php endfor; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
