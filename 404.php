<?php
/**
 * 404
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<section class="px-5 md:px-8 pt-[160px] pb-28">
		<div class="max-w-xl mx-auto text-center">
			<p class="eyebrow mb-4 justify-center flex"><?php esc_html_e( 'NOT FOUND', 'restaurant-ember' ); ?></p>
			<h1 class="f-display text-4xl md:text-5xl text-paper mb-6"><?php esc_html_e( 'ページが見つかりません', 'restaurant-ember' ); ?></h1>
			<p class="text-paper-dim text-sm leading-relaxed mb-10">
				<?php esc_html_e( 'お探しのページは移動または削除された可能性があります。', 'restaurant-ember' ); ?>
			</p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-ember"><?php esc_html_e( 'トップへ戻る', 'restaurant-ember' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
