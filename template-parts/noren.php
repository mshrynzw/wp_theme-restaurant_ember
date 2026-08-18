<?php
/**
 * 暖簾ディバイダ
 *
 * @package restaurant-ember
 *
 * @var array{mark?: string, class?: string, strip_duration_key?: string, mark_duration_key?: string} $args
 */

defined( 'ABSPATH' ) || exit;

$mark      = isset( $args['mark'] ) ? (string) $args['mark'] : (string) ember_get_theme_mod( 'ember_shop_noren_mark' );
$class     = isset( $args['class'] ) ? trim( (string) $args['class'] ) : '';
$strip_key = isset( $args['strip_duration_key'] ) ? (string) $args['strip_duration_key'] : 'ember_shop_noren_strip_duration';
$mark_key  = isset( $args['mark_duration_key'] ) ? (string) $args['mark_duration_key'] : 'ember_shop_noren_mark_duration';
$classes   = 'noren';
if ( '' !== $class ) {
	$classes .= ' ' . $class;
}
$style = ember_get_noren_duration_style( $strip_key, $mark_key );
?>
<div class="<?php echo esc_attr( $classes ); ?>" style="<?php echo esc_attr( $style ); ?>" aria-hidden="true">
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
