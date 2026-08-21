<?php
/**
 * お知らせ詳細
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$news_url = get_permalink( (int) get_option( 'page_for_posts' ) );
if ( ! is_string( $news_url ) || '' === $news_url ) {
	$news_url = home_url( '/' );
}
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<a href="<?php echo esc_url( $news_url ); ?>"><?php esc_html_e( 'お知らせ', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php the_title(); ?></span>
		</div>
	</div>

	<?php
	while ( have_posts() ) :
		the_post();
		$pills = ember_get_news_category_pills( (int) get_the_ID() );
		$thumb = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		$tags  = get_the_tags();
		?>
		<article <?php post_class( 'px-5 md:px-8 pt-8 pb-20 md:pb-28' ); ?>>
			<div class="max-w-3xl mx-auto">
				<p class="text-xs text-paper-dim mb-3"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></p>
				<h1 class="f-display text-3xl md:text-4xl text-paper mb-4"><?php the_title(); ?></h1>
				<div class="flex flex-wrap items-center gap-2 mb-8">
					<?php foreach ( $pills as $pill ) : ?>
						<?php
						$cat_href = '' !== $pill['slug']
							? ember_get_search_filter_url( array( 'cat' => $pill['slug'] ) )
							: '';
						?>
						<?php if ( '' !== $cat_href ) : ?>
							<a class="cat-pill <?php echo esc_attr( $pill['class'] ); ?>" href="<?php echo esc_url( $cat_href ); ?>"><?php echo esc_html( $pill['name'] ); ?></a>
						<?php else : ?>
							<span class="cat-pill <?php echo esc_attr( $pill['class'] ); ?>"><?php echo esc_html( $pill['name'] ); ?></span>
						<?php endif; ?>
					<?php endforeach; ?>
					<?php
					if ( is_array( $tags ) ) :
						foreach ( $tags as $tag ) :
							if ( ! $tag instanceof WP_Term ) {
								continue;
							}
							$tag_href = '' !== (string) $tag->slug
								? ember_get_search_filter_url( array( 'tag' => $tag->slug ) )
								: '';
							if ( '' !== $tag_href ) :
								?>
							<a class="hash-pill" href="<?php echo esc_url( $tag_href ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
								<?php
							else :
								?>
							<span class="hash-pill">#<?php echo esc_html( $tag->name ); ?></span>
								<?php
							endif;
						endforeach;
					endif;
					?>
				</div>

				<?php if ( is_string( $thumb ) && '' !== $thumb ) : ?>
					<div class="item-thumb rounded-2xl overflow-hidden mb-8 aspect-video">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="" width="1200" height="675" class="w-full h-full object-cover" decoding="async" />
					</div>
				<?php endif; ?>

				<div class="entry-content text-paper-dim text-sm md:text-base leading-relaxed">
					<?php the_content(); ?>
				</div>

				<p class="mt-12">
					<a href="<?php echo esc_url( $news_url ); ?>" class="btn-outline"><?php esc_html_e( 'お知らせ一覧へ', 'restaurant-ember' ); ?></a>
				</p>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
