<?php
/**
 * お品書き詳細
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$menu_url = get_post_type_archive_link( 'menu_item' );
if ( ! is_string( $menu_url ) || '' === $menu_url ) {
	$menu_url = home_url( '/' );
}
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<a href="<?php echo esc_url( $menu_url ); ?>"><?php esc_html_e( 'お品書き', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php the_title(); ?></span>
		</div>
	</div>

	<?php
	while ( have_posts() ) :
		the_post();
		$price    = (string) get_post_meta( get_the_ID(), 'ember_menu_item_price', true );
		$terms    = get_the_terms( get_the_ID(), 'menu_category' );
		$cat_term = ( is_array( $terms ) && ! empty( $terms ) && $terms[0] instanceof WP_Term ) ? $terms[0] : null;
		$cat      = $cat_term instanceof WP_Term ? (string) $cat_term->name : '';
		$cat_slug = $cat_term instanceof WP_Term ? (string) $cat_term->slug : '';
		$thumb    = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		$tags     = get_the_tags();
		?>
		<article <?php post_class( 'px-5 md:px-8 pt-8 pb-20 md:pb-28' ); ?>>
			<div class="max-w-3xl mx-auto">
				<h1 class="f-display text-3xl md:text-4xl text-paper mb-3"><?php the_title(); ?></h1>
				<?php if ( '' !== $price ) : ?>
					<p class="text-xl text-gold mb-6"><?php echo esc_html( $price ); ?></p>
				<?php endif; ?>

				<div class="flex flex-wrap items-center gap-2 mb-6">
					<?php if ( '' !== $cat ) : ?>
						<?php
						$cat_href = '' !== $cat_slug
							? ember_get_search_filter_url( array( 'cat' => $cat_slug ) )
							: '';
						?>
						<?php if ( '' !== $cat_href ) : ?>
							<a class="cat-pill" href="<?php echo esc_url( $cat_href ); ?>"><?php echo esc_html( $cat ); ?></a>
						<?php else : ?>
							<span class="cat-pill"><?php echo esc_html( $cat ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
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
							<a class="tag-pill" href="<?php echo esc_url( $tag_href ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
								<?php
							else :
								?>
							<span class="tag-pill">#<?php echo esc_html( $tag->name ); ?></span>
								<?php
							endif;
						endforeach;
					endif;
					?>
				</div>

				<?php if ( is_string( $thumb ) && '' !== $thumb ) : ?>
					<div class="item-thumb rounded-2xl overflow-hidden mb-8 aspect-video">
						<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="1200" height="675" class="w-full h-full object-cover" decoding="async" />
					</div>
				<?php endif; ?>

				<div class="entry-content text-paper-dim text-sm md:text-base leading-relaxed">
					<?php the_content(); ?>
				</div>

				<p class="mt-12">
					<a href="<?php echo esc_url( $menu_url ); ?>" class="btn-outline"><?php esc_html_e( 'お品書き一覧へ', 'restaurant-ember' ); ?></a>
				</p>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
