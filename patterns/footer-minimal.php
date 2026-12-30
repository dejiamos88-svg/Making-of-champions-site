<?php
/**
 * Title: Minimalist Single-Column Footer
 * Slug: making-of-champions/footer-minimal
 * Categories: making-of-champions
 * Description: Clean left-aligned single-column footer with editable $footer_links and $social_links arrays.
 */

declare(strict_types=1);

/**
 * Editable Footer Links Configuration
 *
 * Add, remove, reorder, or update any link directly inside this array.
 */
$footer_links = array(
	array(
		'label' => 'Terms of Use',
		'href'  => '/terms-of-use/',
	),
	array(
		'label' => 'Cookies',
		'href'  => '/cookies/',
	),
	array(
		'label' => 'Privacy Centre',
		'href'  => '/privacy-policy/',
	),
	array(
		'label' => 'Contact Us',
		'href'  => '/get-involved/',
	),
	array(
		'label' => 'Media Centre',
		'href'  => '/#news',
	),
);

/**
 * Editable Social Media Links Configuration
 *
 * Update each 'href' with the official profile URL. Order: Facebook, Instagram, LinkedIn, TikTok, X, YouTube.
 */
$social_links = array(
	array(
		'id'    => 'facebook',
		'label' => 'Facebook',
		'href'  => 'https://www.facebook.com/makingofchamps/',
		'svg'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.4H7.5v3.2h2.7V22h3.3z"/></svg>',
	),
	array(
		'id'    => 'instagram',
		'label' => 'Instagram',
		'href'  => 'https://www.instagram.com/makingofchamps/',
		'svg'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
	),
	array(
		'id'    => 'linkedin',
		'label' => 'LinkedIn',
		'href'  => 'https://www.linkedin.com/makingofchamps/',
		'svg'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M6.9 8.5H3.6V20h3.3V8.5zM5.2 3.5a1.9 1.9 0 1 0 0 3.8 1.9 1.9 0 0 0 0-3.8zM20.4 13.4c0-3.1-1.7-5.1-4.4-5.1-2 0-3 1.1-3.5 1.9V8.5H9.3V20h3.3v-6.1c0-1.6.3-3.1 2.2-3.1 1.9 0 2 1.8 2 3.2V20h3.6v-6.6z"/></svg>',
	),
	array(
		'id'    => 'tiktok',
		'label' => 'TikTok',
		'href'  => 'https://www.tiktok.com/makingofchamps/',
		'svg'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19.3 6.8a4.7 4.7 0 0 1-3.5-1.6 4.7 4.7 0 0 1-1.2-3.2h-3.1v13.2a2.7 2.7 0 1 1-1.9-2.6V9.4a5.8 5.8 0 1 0 5 5.8V8.5a7.7 7.7 0 0 0 4.7 1.6V6.8z"/></svg>',
	),
	array(
		'id'    => 'x',
		'label' => 'X (Twitter)',
		'href'  => 'https://www.x.com/makingofchamps/',
		'svg'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M18.3 3H21l-6 6.9L22 21h-5.5l-4.3-5.6L7.3 21H4.6l6.4-7.3L4.2 3h5.6l3.9 5.1L18.3 3zm-1 16.2h1.5L9.1 4.7H7.5l9.8 14.5z"/></svg>',
	),
	array(
		'id'    => 'youtube',
		'label' => 'YouTube',
		'href'  => 'https://www.youtube.com/makingofchamps/',
		'svg'   => '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M22.5 7.4a2.8 2.8 0 0 0-2-2C18.7 5 12 5 12 5s-6.7 0-8.5.4a2.8 2.8 0 0 0-2 2A29.7 29.7 0 0 0 1 12a29.7 29.7 0 0 0 .5 4.6 2.8 2.8 0 0 0 2 2c1.8.4 8.5.4 8.5.4s6.7 0 8.5-.4a2.8 2.8 0 0 0 2-2c.3-1.5.5-3.1.5-4.6 0-1.5-.2-3.1-.5-4.6zM9.8 15V9l5.5 3-5.5 3z"/></svg>',
	),
);
?>
<!-- wp:html -->
<div id="footer" class="moc-footer-minimal">
	<div class="moc-footer-minimal__inner">
		<nav class="moc-footer-minimal__nav" aria-label="Footer navigation">
			<?php foreach ( $footer_links as $link ) : ?>
				<a class="moc-footer-minimal__link" href="<?php echo esc_url( $link['href'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<div class="moc-footer-minimal__bottom">
			<p class="moc-footer-minimal__copy">Copyright 2026 Making of Champions</p>

			<div class="moc-footer-minimal__socials" aria-label="Social media links">
				<?php foreach ( $social_links as $social ) : ?>
					<a
						class="moc-footer-minimal__social"
						href="<?php echo esc_url( $social['href'] ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php echo esc_attr( $social['label'] ); ?>"
					>
						<?php echo $social['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
<!-- /wp:html -->
