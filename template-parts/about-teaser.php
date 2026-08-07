<?php
/**
 * トップの ABOUT 抜粋
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$lead  = (string) ember_get_theme_mod( 'ember_about_lead' );
$title = (string) ember_get_theme_mod( 'ember_about_title' );
$body  = (string) ember_get_theme_mod( 'ember_about_body' );
$about = get_page_by_path( 'about' );
$about_url = $about instanceof WP_Post ? (string) get_permalink( $about ) : home_url( '/about/' );

// リードが "THE OTHER SIDE — ..." 形式なら eyebrow / 見出しに分割.
$eyebrow = 'THE OTHER SIDE';
$heading = '灯りの向こう側';
if ( str_contains( $lead, '—' ) ) {
	$parts = array_map( 'trim', explode( '—', $lead, 2 ) );
	if ( isset( $parts[0], $parts[1] ) && '' !== $parts[0] && '' !== $parts[1] ) {
		$eyebrow = $parts[0];
		$heading = $parts[1];
	}
} elseif ( '' !== $title ) {
	$heading = $title;
}
?>
<section id="about" class="px-5 md:px-8 py-4 md:py-8">
	<div class="max-w-2xl mx-auto text-center reveal">
		<p class="eyebrow mb-4 justify-center flex"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="f-display text-4xl md:text-5xl text-paper mb-6"><?php echo esc_html( $heading ); ?></h2>
		<?php if ( '' !== $body ) : ?>
			<div class="text-paper-dim text-sm md:text-base leading-relaxed">
				<?php echo ember_format_about_body_html( $body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="flex justify-center mt-12 reveal">
		<a href="<?php echo esc_url( $about_url ); ?>" class="btn-outline"><?php esc_html_e( 'お店について', 'restaurant-ember' ); ?></a>
	</div>
</section>
