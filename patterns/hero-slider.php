<?php
/**
 * Title: Hero Image Slider
 * Slug: making-of-champions/hero-slider
 * Categories: making-of-champions
 * Description: Full-width cinematic 3-slide editorial hero with large bottom-left condensed headline, outlined gold CTA button, subtle bottom black gradient, and bottom-right circular slide controls.
 */

declare(strict_types=1);

$slide_1_img = esc_url( get_theme_file_uri( 'assets/images/hero-slide-1.jpg' ) );
$slide_2_img = esc_url( get_theme_file_uri( 'assets/images/hero-slide-2.jpg' ) );
$slide_3_img = esc_url( get_theme_file_uri( 'assets/images/hero-slide-3.jpg' ) );
$bottom_grad = 'linear-gradient(0deg,rgba(0,0,0,0.85) 0%,rgba(0,0,0,0.45) 32%,rgba(0,0,0,0) 62%)';
?>
<!-- wp:moc/hero-slider {"align":"full","autoplay":true,"autoplayInterval":6000,"showArrows":true,"showIndicators":false} -->
<!-- wp:cover {"url":"<?php echo $slide_1_img; ?>","dimRatio":100,"customGradient":"<?php echo $bottom_grad; ?>","isUserOverlayColor":true,"minHeight":84,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left" style="min-height:84vh"><img class="wp-block-cover__image-background" alt="Elite African sprinters exploding out of starting blocks on an athletics track" src="<?php echo $slide_1_img; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient" style="background:<?php echo $bottom_grad; ?>"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"moc-hero-headline-wrap","layout":{"type":"constrained","contentSize":"46rem"}} -->
<div class="wp-block-group moc-hero-headline-wrap"><!-- wp:heading {"level":1,"textColor":"base","className":"moc-hero-headline"} -->
<h1 class="wp-block-heading moc-hero-headline has-base-color has-text-color">BUILDING NIGERIA'S NEXT GENERATION OF CHAMPIONS.</h1>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"moc-hero-cta","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons moc-hero-cta" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/about-us/">DISCOVER OUR MISSION</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo $slide_2_img; ?>","dimRatio":100,"customGradient":"<?php echo $bottom_grad; ?>","isUserOverlayColor":true,"minHeight":84,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left" style="min-height:84vh"><img class="wp-block-cover__image-background" alt="Competitive sprinters mid-stride in a championship 100m race" src="<?php echo $slide_2_img; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient" style="background:<?php echo $bottom_grad; ?>"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"moc-hero-headline-wrap","layout":{"type":"constrained","contentSize":"46rem"}} -->
<div class="wp-block-group moc-hero-headline-wrap"><!-- wp:heading {"level":2,"textColor":"base","className":"moc-hero-headline"} -->
<h2 class="wp-block-heading moc-hero-headline has-base-color has-text-color">THE FUTURE OF AFRICAN ATHLETICS STARTS HERE.</h2>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"moc-hero-cta","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons moc-hero-cta" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/#programmes">EXPLORE OUR PROGRAMMES</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:cover {"url":"<?php echo $slide_3_img; ?>","dimRatio":100,"customGradient":"<?php echo $bottom_grad; ?>","isUserOverlayColor":true,"minHeight":84,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full"} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left" style="min-height:84vh"><img class="wp-block-cover__image-background" alt="Triumphant African track athlete celebrating on an international stadium track" src="<?php echo $slide_3_img; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim has-background-gradient" style="background:<?php echo $bottom_grad; ?>"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"moc-hero-headline-wrap","layout":{"type":"constrained","contentSize":"46rem"}} -->
<div class="wp-block-group moc-hero-headline-wrap"><!-- wp:heading {"level":2,"textColor":"base","className":"moc-hero-headline"} -->
<h2 class="wp-block-heading moc-hero-headline has-base-color has-text-color">FROM POTENTIAL TO THE WORLD STAGE.</h2>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"moc-hero-cta","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons moc-hero-cta" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/#athletes">MEET OUR ATHLETES</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
<!-- /wp:moc/hero-slider -->
