<?php
/**
 * お知らせ一覧（投稿ページ / 3_news）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php esc_html_e( 'お知らせ', 'restaurant-ember' ); ?></span>
		</div>
	</div>

	<section class="px-5 md:px-8 pt-8 pb-10">
		<div class="max-w-7xl mx-auto">
			<p class="eyebrow mb-3 reveal"><?php esc_html_e( 'NEWS', 'restaurant-ember' ); ?></p>
			<h1 class="f-display text-3xl md:text-4xl text-paper reveal"><?php esc_html_e( 'お知らせ', 'restaurant-ember' ); ?></h1>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-20 md:pb-28">
		<div class="max-w-7xl mx-auto">
			<?php if ( have_posts() ) : ?>
				<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card-news', null, array( 'post' => get_post() ) );
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => __( '前へ', 'restaurant-ember' ),
						'next_text' => __( '次へ', 'restaurant-ember' ),
						'class'     => 'ember-pagination mt-14',
					)
				);
				?>
			<?php else : ?>
				<p class="text-sm text-paper-dim text-center py-16"><?php esc_html_e( 'お知らせはまだありません。', 'restaurant-ember' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
