<?php
/**
 * お品書きカード
 *
 * @package restaurant-ember
 *
 * @var array{post?: WP_Post} $args
 */

defined( 'ABSPATH' ) || exit;

$post_obj = isset( $args['post'] ) && $args['post'] instanceof WP_Post ? $args['post'] : null;
if ( ! $post_obj ) {
	return;
}

$price = (string) get_post_meta( $post_obj->ID, 'ember_menu_item_price', true );
$terms = get_the_terms( $post_obj->ID, 'menu_category' );
$cat   = ( is_array( $terms ) && ! empty( $terms ) && $terms[0] instanceof WP_Term ) ? $terms[0]->name : '';
$slug  = ( is_array( $terms ) && ! empty( $terms ) && $terms[0] instanceof WP_Term ) ? $terms[0]->slug : '';
$thumb = get_the_post_thumbnail_url( $post_obj, 'ember-menu-card' );
if ( ! is_string( $thumb ) || '' === $thumb ) {
	$thumb = get_theme_file_uri( '/images/menu-default.webp' );
}
$excerpt = has_excerpt( $post_obj ) ? get_the_excerpt( $post_obj ) : wp_trim_words( wp_strip_all_tags( $post_obj->post_content ), 40, '…' );
$tags    = get_the_tags( $post_obj->ID );
$tag_names = array();
$tag_slugs = array();
if ( is_array( $tags ) ) {
	foreach ( $tags as $tag ) {
		if ( $tag instanceof WP_Term ) {
			$tag_names[] = $tag->name;
			$tag_slugs[] = $tag->slug;
		}
	}
}
$permalink = get_permalink( $post_obj );
?>
<article
	class="menu-card rounded-2xl overflow-hidden reveal"
	data-menu-open
	data-menu-id="<?php echo esc_attr( (string) $post_obj->ID ); ?>"
	data-menu-name="<?php echo esc_attr( get_the_title( $post_obj ) ); ?>"
	data-menu-price="<?php echo esc_attr( $price ); ?>"
	data-menu-cat="<?php echo esc_attr( $cat ); ?>"
	data-menu-cat-slug="<?php echo esc_attr( $slug ); ?>"
	data-menu-desc="<?php echo esc_attr( $excerpt ); ?>"
	data-menu-img="<?php echo esc_url( $thumb ); ?>"
	data-menu-tags="<?php echo esc_attr( implode( ',', $tag_names ) ); ?>"
	data-menu-tag-slug="<?php echo esc_attr( implode( ',', $tag_slugs ) ); ?>"
	data-menu-url="<?php echo esc_url( is_string( $permalink ) ? $permalink : '' ); ?>"
>
	<a href="<?php echo esc_url( is_string( $permalink ) ? $permalink : '#' ); ?>" class="block">
		<div class="menu-thumb h-44 overflow-hidden">
			<img
				src="<?php echo esc_url( $thumb ); ?>"
				alt="<?php echo esc_attr( get_the_title( $post_obj ) ); ?>"
				width="800"
				height="450"
				loading="lazy"
				decoding="async"
				class="w-full h-full object-cover"
			/>
		</div>
		<div class="p-5">
			<p class="f-display text-lg text-paper mb-1"><?php echo esc_html( get_the_title( $post_obj ) ); ?></p>
			<?php if ( '' !== $price ) : ?>
				<p class="text-gold text-sm"><?php echo esc_html( $price ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $cat ) : ?>
				<span class="cat-pill mt-3 inline-block"><?php echo esc_html( $cat ); ?></span>
			<?php endif; ?>
		</div>
	</a>
</article>
