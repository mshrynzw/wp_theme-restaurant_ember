<?php
/**
 * お知らせカード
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

$thumb = get_the_post_thumbnail_url( $post_obj, 'ember-news-card' );
if ( ! is_string( $thumb ) || '' === $thumb ) {
	$thumb = get_theme_file_uri( '/images/news-default.webp' );
}
$cats = get_the_category( $post_obj->ID );
$cat  = ( ! empty( $cats ) && $cats[0] instanceof WP_Term ) ? $cats[0]->name : __( 'お知らせ', 'restaurant-ember' );
$tags = get_the_tags( $post_obj->ID );
$tag_names = array();
if ( is_array( $tags ) ) {
	foreach ( $tags as $tag ) {
		if ( $tag instanceof WP_Term ) {
			$tag_names[] = $tag->name;
		}
	}
}
$excerpt = has_excerpt( $post_obj ) ? get_the_excerpt( $post_obj ) : wp_trim_words( wp_strip_all_tags( $post_obj->post_content ), 50, '…' );
$permalink = get_permalink( $post_obj );
$author = get_the_author_meta( 'display_name', (int) $post_obj->post_author );
?>
<article
	class="news-card reveal"
	data-news-open
	data-news-id="<?php echo esc_attr( (string) $post_obj->ID ); ?>"
	data-news-title="<?php echo esc_attr( get_the_title( $post_obj ) ); ?>"
	data-news-cat="<?php echo esc_attr( $cat ); ?>"
	data-news-desc="<?php echo esc_attr( $excerpt ); ?>"
	data-news-img="<?php echo esc_url( $thumb ); ?>"
	data-news-tags="<?php echo esc_attr( implode( ',', $tag_names ) ); ?>"
	data-news-created="<?php echo esc_attr( get_the_date( 'Y.m.d H:i', $post_obj ) ); ?>"
	data-news-updated="<?php echo esc_attr( get_the_modified_date( 'Y.m.d H:i', $post_obj ) ); ?>"
	data-news-author="<?php echo esc_attr( $author ); ?>"
	data-news-url="<?php echo esc_url( is_string( $permalink ) ? $permalink : '' ); ?>"
>
	<a href="<?php echo esc_url( is_string( $permalink ) ? $permalink : '#' ); ?>" class="block">
		<div class="news-thumb rounded-2xl overflow-hidden mb-4">
			<img src="<?php echo esc_url( $thumb ); ?>" alt="" width="800" height="450" loading="lazy" decoding="async" class="w-full h-full object-cover" />
		</div>
		<p class="text-xs text-paper-dim mb-2"><?php echo esc_html( get_the_date( 'Y.m.d', $post_obj ) ); ?></p>
		<h2 class="f-display text-xl text-paper mb-2"><?php echo esc_html( get_the_title( $post_obj ) ); ?></h2>
		<span class="cat-pill cat-news"><?php echo esc_html( $cat ); ?></span>
	</a>
</article>
