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

$pills       = ember_get_news_category_pills( $post_obj->ID );
$cat_names   = array_column( $pills, 'name' );
$cat_slugs   = array_column( $pills, 'slug' );
$cat_classes = array_column( $pills, 'class' );

$tags      = get_the_tags( $post_obj->ID );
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

$excerpt   = has_excerpt( $post_obj ) ? get_the_excerpt( $post_obj ) : wp_trim_words( wp_strip_all_tags( $post_obj->post_content ), 50, '…' );
$permalink = get_permalink( $post_obj );
$author    = get_the_author_meta( 'display_name', (int) $post_obj->post_author );
$created   = ember_format_news_datetime( $post_obj->ID, 'created' );
$updated   = ember_format_news_datetime( $post_obj->ID, 'modified' );
$title     = get_the_title( $post_obj );
?>
<article
	class="news-card reveal"
	data-news-open
	data-news-id="<?php echo esc_attr( (string) $post_obj->ID ); ?>"
	data-news-title="<?php echo esc_attr( $title ); ?>"
	data-news-cat="<?php echo esc_attr( implode( ',', $cat_names ) ); ?>"
	data-news-cat-slug="<?php echo esc_attr( implode( ',', $cat_slugs ) ); ?>"
	data-news-cat-class="<?php echo esc_attr( implode( ',', $cat_classes ) ); ?>"
	data-news-desc="<?php echo esc_attr( $excerpt ); ?>"
	data-news-img="<?php echo esc_url( $thumb ); ?>"
	data-news-tags="<?php echo esc_attr( implode( ',', $tag_names ) ); ?>"
	data-news-tag-slug="<?php echo esc_attr( implode( ',', $tag_slugs ) ); ?>"
	data-news-created="<?php echo esc_attr( $created ); ?>"
	data-news-updated="<?php echo esc_attr( $updated ); ?>"
	data-news-author="<?php echo esc_attr( $author ); ?>"
	data-news-url="<?php echo esc_url( is_string( $permalink ) ? $permalink : '' ); ?>"
>
	<div class="news-thumb">
		<img src="<?php echo esc_url( $thumb ); ?>" alt="" width="800" height="450" loading="lazy" decoding="async" />
	</div>
	<div class="p-5 flex flex-col flex-1">
		<p class="news-title mb-3"><?php echo esc_html( $title ); ?></p>
		<div class="flex flex-wrap gap-1.5 mb-2">
			<?php foreach ( $pills as $pill ) : ?>
				<span class="cat-pill <?php echo esc_attr( $pill['class'] ); ?> w-fit"><?php echo esc_html( $pill['name'] ); ?></span>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( $tag_names ) ) : ?>
			<div class="flex flex-wrap gap-1.5 mb-4">
				<?php foreach ( $tag_names as $tag_name ) : ?>
					<span class="hash-pill">#<?php echo esc_html( $tag_name ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="mb-4"></div>
		<?php endif; ?>
		<div class="text-[0.68rem] text-paper-dim leading-relaxed mt-auto pt-3 border-t border-[color:var(--line)]">
			<p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: created datetime */
						__( '作成日時：%s', 'restaurant-ember' ),
						$created
					)
				);
				?>
			</p>
			<p class="flex justify-between gap-2">
				<span>
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: updated datetime */
							__( '更新日時：%s', 'restaurant-ember' ),
							$updated
						)
					);
					?>
				</span>
				<span>
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: author name */
							__( '店員：%s', 'restaurant-ember' ),
							$author
						)
					);
					?>
				</span>
			</p>
		</div>
	</div>
</article>
