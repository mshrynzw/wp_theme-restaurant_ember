<?php
/**
 * ヘッダーナビリンク
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$items = ember_get_header_nav_items();
foreach ( $items as $item ) :
	$url    = isset( $item['url'] ) ? (string) $item['url'] : '';
	$label  = isset( $item['label'] ) ? (string) $item['label'] : '';
	$active = ! empty( $item['active'] );
	if ( '' === $url || '' === $label ) {
		continue;
	}
	?>
	<a
		href="<?php echo esc_url( $url ); ?>"
		class="nav-link<?php echo $active ? ' active' : ''; ?>"
		<?php echo $active ? ' aria-current="page"' : ''; ?>
	><?php echo esc_html( $label ); ?></a>
	<?php
endforeach;
