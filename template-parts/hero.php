<?php
/**
 * トップヒーロー
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$eyebrow    = (string) ember_get_theme_mod( 'ember_hero_eyebrow' );
$subtitle   = (string) ember_get_theme_mod( 'ember_hero_subtitle' );
$cta_label  = (string) ember_get_theme_mod( 'ember_hero_cta_label' );
$hero_media = ember_get_hero_media_type();
$hero_img   = ember_get_hero_image_attrs();
$hero_video = ember_get_hero_video_attrs();
$address    = (string) ember_get_theme_mod( 'ember_shop_address' );
$hours      = (string) ember_get_theme_mod( 'ember_shop_hours' );
$holiday    = (string) ember_get_theme_mod( 'ember_shop_holiday' );
$sns_links  = ember_get_sns_links();

$latest = get_posts(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 1,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	)
);
$latest_post = ( ! empty( $latest ) && $latest[0] instanceof WP_Post ) ? $latest[0] : null;
$news_url    = get_permalink( (int) get_option( 'page_for_posts' ) );
if ( ! is_string( $news_url ) || '' === $news_url ) {
	$news_url = home_url( '/news/' );
}
?>
<section id="top" class="relative overflow-hidden pt-[130px] pb-20 md:pt-[160px] md:pb-28 px-5 md:px-8">
	<div class="hero-bg" aria-hidden="true">
		<?php if ( 'video' === $hero_media ) : ?>
			<video
				autoplay
				muted
				loop
				playsinline
				preload="metadata"
				poster="<?php echo esc_url( $hero_img['url'] ); ?>"
				width="1920"
				height="1080"
			>
				<?php if ( '' !== $hero_video['webm'] ) : ?>
					<source src="<?php echo esc_url( $hero_video['webm'] ); ?>" type="video/webm" />
				<?php endif; ?>
				<?php if ( '' !== $hero_video['mp4'] ) : ?>
					<source src="<?php echo esc_url( $hero_video['mp4'] ); ?>" type="video/mp4" />
				<?php endif; ?>
			</video>
			<img
				class="hero-bg-fallback"
				src="<?php echo esc_url( $hero_img['url'] ); ?>"
				alt=""
				width="1920"
				height="1080"
				decoding="async"
			/>
		<?php else : ?>
			<img
				src="<?php echo esc_url( $hero_img['url'] ); ?>"
				alt=""
				width="1920"
				height="1080"
				decoding="async"
				fetchpriority="high"
			/>
		<?php endif; ?>
	</div>
	<div class="hero-bg-overlay" aria-hidden="true"></div>

	<div class="hero-inner max-w-7xl mx-auto relative z-10">
		<?php if ( '' !== $eyebrow ) : ?>
			<p class="eyebrow mb-5 reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<div class="grid lg:grid-cols-[1.15fr_0.85fr] gap-10 lg:gap-16 items-start">
			<div>
				<h1 class="f-display text-[2.6rem] leading-[1.25] sm:text-6xl sm:leading-[1.2] md:text-7xl md:leading-[1.15] text-paper reveal">
					<?php echo ember_get_hero_title_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h1>

				<?php if ( '' !== $subtitle ) : ?>
					<p class="text-paper-dim text-sm leading-relaxed max-w-sm mt-8 reveal">
						<?php echo ember_text_with_breaks( $subtitle ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>

				<div class="flex flex-wrap items-center gap-5 mt-10 reveal">
					<button type="button" class="btn-ember" data-open-reserve><?php echo esc_html( $cta_label ); ?></button>
					<?php if ( ! empty( $sns_links ) ) : ?>
						<div class="flex items-center gap-3">
							<?php foreach ( $sns_links as $sns ) : ?>
								<a href="<?php echo esc_url( $sns['url'] ); ?>" class="social-ico" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $sns['label'] ); ?>">
									<?php
									$icon = ember_get_sns_icon_html( $sns['network'] );
									if ( '' !== $icon ) {
										echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses'd SVG.
									} else {
										echo '<span class="text-xs">' . esc_html( mb_substr( $sns['label'], 0, 1 ) ) . '</span>';
									}
									?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="reveal">
				<?php if ( $latest_post instanceof WP_Post ) : ?>
					<?php
					$thumb = get_the_post_thumbnail_url( $latest_post, 'ember-news-card' );
					if ( ! is_string( $thumb ) || '' === $thumb ) {
						$thumb = get_theme_file_uri( '/images/news-default.webp' );
					}
					$pills       = ember_get_news_category_pills( (int) $latest_post->ID );
					$cat_names   = array_column( $pills, 'name' );
					$cat_slugs   = array_column( $pills, 'slug' );
					$cat_classes = array_column( $pills, 'class' );
					$tags        = get_the_tags( $latest_post->ID );
					$tag_names   = array();
					$tag_slugs   = array();
					if ( is_array( $tags ) ) {
						foreach ( $tags as $tag ) {
							if ( $tag instanceof WP_Term ) {
								$tag_names[] = $tag->name;
								$tag_slugs[] = $tag->slug;
							}
						}
					}
					$excerpt   = has_excerpt( $latest_post ) ? get_the_excerpt( $latest_post ) : wp_trim_words( wp_strip_all_tags( $latest_post->post_content ), 50, '…' );
					$permalink = get_permalink( $latest_post );
					$permalink = is_string( $permalink ) ? $permalink : '';
					$title     = get_the_title( $latest_post );
					$author    = get_the_author_meta( 'display_name', (int) $latest_post->post_author );
					$created   = ember_format_news_datetime( (int) $latest_post->ID, 'created' );
					$updated   = ember_format_news_datetime( (int) $latest_post->ID, 'modified' );
					?>
					<div class="notice-card rounded-2xl p-6 md:p-7">
						<p class="f-display text-lg text-gold mb-5"><?php esc_html_e( '新着のお知らせ', 'restaurant-ember' ); ?></p>
						<div class="hero-panel rounded-xl h-32 mb-5 overflow-hidden">
							<img src="<?php echo esc_url( $thumb ); ?>" alt="" width="800" height="450" decoding="async" class="w-full h-full object-cover" />
						</div>
						<p class="text-xs text-paper-dim tracking-wide mb-2"><?php echo esc_html( get_the_date( 'Y.m.d（D）H:i', $latest_post ) ); ?></p>
						<p class="f-display text-xl text-paper mb-3">
							<a
								href="<?php echo esc_url( $permalink ); ?>"
								data-news-open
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
								data-news-url="<?php echo esc_url( $permalink ); ?>"
							><?php echo esc_html( $title ); ?></a>
						</p>
						<div class="flex flex-wrap gap-1.5">
							<?php foreach ( $pills as $pill ) : ?>
								<span class="cat-pill <?php echo esc_attr( $pill['class'] ); ?>"><?php echo esc_html( $pill['name'] ); ?></span>
							<?php endforeach; ?>
						</div>
						<a href="<?php echo esc_url( $news_url ); ?>" class="btn-outline w-full mt-6 !py-3"><?php esc_html_e( 'お知らせ一覧', 'restaurant-ember' ); ?></a>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $address || '' !== $hours ) : ?>
					<div class="mt-6 text-sm text-paper-dim leading-relaxed">
						<?php if ( '' !== $address ) : ?>
							<p><?php echo ember_text_with_breaks( $address ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
						<?php endif; ?>
						<?php if ( '' !== $hours || '' !== $holiday ) : ?>
							<p>
								<?php echo esc_html( trim( preg_replace( '/\s+/u', ' ', $hours ) ?? $hours ) ); ?>
								<?php if ( '' !== $holiday ) : ?>
									／<?php echo esc_html( $holiday ); ?>
								<?php endif; ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
