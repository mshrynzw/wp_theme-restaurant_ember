<?php
/**
 * フロントページ（0_top）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$menu_items = ember_get_recommended_menu_items( 4 );
$menu_url   = get_post_type_archive_link( 'menu_item' );
if ( ! is_string( $menu_url ) || '' === $menu_url ) {
	$menu_url = home_url( '/menu/' );
}
?>
<main id="main" class="site-main">
	<?php get_template_part( 'template-parts/hero' ); ?>

	<?php
	get_template_part(
		'template-parts/noren',
		null,
		array(
			'mark'               => (string) ember_get_theme_mod( 'ember_shop_noren_mark' ),
			'strip_duration_key' => 'ember_shop_noren_strip_duration',
			'mark_duration_key'  => 'ember_shop_noren_mark_duration',
		)
	);
	?>

	<section id="menu" class="px-5 md:px-8 py-20 md:py-28">
		<div class="max-w-7xl mx-auto">
			<div class="text-center max-w-xl mx-auto mb-14 reveal">
				<p class="eyebrow mb-4 justify-center flex"><?php esc_html_e( 'RECOMMENDED', 'restaurant-ember' ); ?></p>
				<h2 class="f-display text-3xl md:text-4xl text-paper mb-4"><?php esc_html_e( 'おすすめメニュー', 'restaurant-ember' ); ?></h2>
				<p class="text-paper-dim text-sm leading-relaxed">
					<?php esc_html_e( '炭火で炙った旬の一皿から、余韻に浸る一杯まで。季節ごとに移ろう肴を、その日いちばんの状態で。', 'restaurant-ember' ); ?>
				</p>
			</div>

			<?php if ( ! empty( $menu_items ) ) : ?>
				<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
					<?php foreach ( $menu_items as $menu_post ) : ?>
						<?php
						if ( ! $menu_post instanceof WP_Post ) {
							continue;
						}
						get_template_part( 'template-parts/card-menu', null, array( 'post' => $menu_post ) );
						?>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="text-center text-sm text-paper-dim"><?php esc_html_e( 'おすすめメニューは準備中です。', 'restaurant-ember' ); ?></p>
			<?php endif; ?>

			<div class="flex justify-center mt-12 reveal">
				<a href="<?php echo esc_url( $menu_url ); ?>" class="btn-outline"><?php esc_html_e( 'お品書きを見る', 'restaurant-ember' ); ?></a>
			</div>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/noren',
		null,
		array(
			'mark'               => (string) ember_get_theme_mod( 'ember_shop_noren_mark_after_menu' ),
			'class'              => 'mt-4',
			'strip_duration_key' => 'ember_shop_noren_after_menu_strip_duration',
			'mark_duration_key'  => 'ember_shop_noren_after_menu_mark_duration',
		)
	);
	?>

	<?php get_template_part( 'template-parts/about-teaser' ); ?>
</main>
<?php
get_footer();
