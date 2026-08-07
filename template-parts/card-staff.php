<?php
/**
 * STAFF カード
 *
 * @package restaurant-ember
 *
 * @var array{user?: WP_User, staff?: array<string, mixed>} $args
 */

defined( 'ABSPATH' ) || exit;

$staff = null;
if ( isset( $args['staff'] ) && is_array( $args['staff'] ) ) {
	$staff = $args['staff'];
} elseif ( isset( $args['user'] ) && $args['user'] instanceof WP_User ) {
	$staff = ember_format_staff( $args['user'] );
}

if ( ! is_array( $staff ) || ! isset( $staff['name'] ) ) {
	return;
}

$name      = (string) $staff['name'];
$position  = (string) ( $staff['position'] ?? '' );
$message   = (string) ( $staff['message'] ?? '' );
$photo_url = (string) ( $staff['photo_url'] ?? '' );
$photo_alt = (string) ( $staff['photo_alt'] ?? $name );
$instagram = (string) ( $staff['instagram'] ?? '' );
$x_url     = (string) ( $staff['x_url'] ?? '' );
?>
<article class="staff-card reveal">
	<?php if ( '' !== $photo_url ) : ?>
		<div class="staff-photo">
			<img
				src="<?php echo esc_url( $photo_url ); ?>"
				alt="<?php echo esc_attr( $photo_alt ); ?>"
				width="208"
				height="208"
				loading="lazy"
				decoding="async"
			/>
		</div>
	<?php endif; ?>
	<p class="f-display text-xl text-paper"><?php echo esc_html( $name ); ?></p>
	<?php if ( '' !== $position ) : ?>
		<span class="staff-role"><?php echo esc_html( $position ); ?></span>
	<?php endif; ?>
	<?php if ( '' !== $message ) : ?>
		<p class="text-sm text-paper-dim leading-relaxed mt-4"><?php echo esc_html( $message ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $instagram || '' !== $x_url ) : ?>
		<div class="flex items-center justify-center gap-2.5 mt-5">
			<?php if ( '' !== $instagram ) : ?>
				<a href="<?php echo esc_url( $instagram ); ?>" class="social-ico" aria-label="Instagram" rel="noopener noreferrer" target="_blank">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
						<rect x="3" y="3" width="18" height="18" rx="5" />
						<circle cx="12" cy="12" r="3.6" />
						<circle cx="17.4" cy="6.6" r="1" fill="currentColor" stroke="none" />
					</svg>
				</a>
			<?php endif; ?>
			<?php if ( '' !== $x_url ) : ?>
				<a href="<?php echo esc_url( $x_url ); ?>" class="social-ico" aria-label="X" rel="noopener noreferrer" target="_blank">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M18.2 2H21l-6.6 7.5L22.2 22h-6.6l-5.2-6.8L4.4 22H1.6l7.1-8.1L1 2h6.8l4.7 6.2L18.2 2z" />
					</svg>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</article>
