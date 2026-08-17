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
$sns_links = array();
if ( isset( $staff['sns_links'] ) && is_array( $staff['sns_links'] ) ) {
	$sns_links = $staff['sns_links'];
} else {
	$sns_links = ember_collect_sns_links(
		array(
			'facebook'  => (string) ( $staff['facebook'] ?? '' ),
			'x'         => (string) ( $staff['x_url'] ?? '' ),
			'instagram' => (string) ( $staff['instagram'] ?? '' ),
			'youtube'   => (string) ( $staff['youtube'] ?? '' ),
			'tiktok'    => (string) ( $staff['tiktok'] ?? '' ),
		)
	);
}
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
	<?php if ( ! empty( $sns_links ) ) : ?>
		<div class="flex items-center justify-center gap-2.5 mt-5">
			<?php foreach ( $sns_links as $sns ) : ?>
				<?php
				$sns_url     = isset( $sns['url'] ) ? (string) $sns['url'] : '';
				$sns_label   = isset( $sns['label'] ) ? (string) $sns['label'] : '';
				$sns_network = isset( $sns['network'] ) ? (string) $sns['network'] : '';
				if ( '' === $sns_url ) {
					continue;
				}
				?>
				<a href="<?php echo esc_url( $sns_url ); ?>" class="social-ico" aria-label="<?php echo esc_attr( $sns_label ); ?>" rel="noopener noreferrer" target="_blank">
					<?php
					$icon = ember_get_sns_icon_html( $sns_network );
					if ( '' !== $icon ) {
						echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses'd SVG.
					} else {
						echo '<span class="text-xs">' . esc_html( mb_substr( $sns_label, 0, 1 ) ) . '</span>';
					}
					?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</article>

