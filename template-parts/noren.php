<?php
/**
 * 暖簾ディバイダ
 *
 * @package restaurant-ember
 *
 * @var array{mark?: string, class?: string} $args
 */

defined( 'ABSPATH' ) || exit;

$mark  = isset( $args['mark'] ) ? (string) $args['mark'] : (string) ember_get_theme_mod( 'ember_shop_noren_mark' );
$class = isset( $args['class'] ) ? trim( (string) $args['class'] ) : '';
$classes = 'noren';
if ( '' !== $class ) {
	$classes .= ' ' . $class;
}
?>
<div class="<?php echo esc_attr( $classes ); ?>" aria-hidden="true">
	<div class="noren-strip"></div>
	<div class="noren-strip"></div>
	<div class="noren-strip"></div>
	<div class="noren-strip"></div>
	<div class="noren-strip"></div>
	<div class="noren-strip"></div>
	<div class="noren-strip"></div>
	<?php if ( '' !== $mark ) : ?>
		<div class="noren-mark"><?php echo esc_html( $mark ); ?></div>
	<?php endif; ?>
</div>
