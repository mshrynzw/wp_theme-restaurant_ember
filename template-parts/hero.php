<?php
/**
 * トップヒーロー
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = (string) ember_get_theme_mod( 'ember_hero_eyebrow' );
$subtitle  = (string) ember_get_theme_mod( 'ember_hero_subtitle' );
$cta_label = (string) ember_get_theme_mod( 'ember_hero_cta_label' );
$hero_img  = ember_get_hero_image_attrs();
$address   = (string) ember_get_theme_mod( 'ember_shop_address' );
$hours     = (string) ember_get_theme_mod( 'ember_shop_hours' );
$holiday   = (string) ember_get_theme_mod( 'ember_shop_holiday' );
$sns_links = ember_get_sns_links();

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
		<img
			src="<?php echo esc_url( $hero_img['url'] ); ?>"
			alt=""
			width="1920"
			height="1080"
			decoding="async"
			fetchpriority="high"
		/>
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
					$pills = ember_get_news_category_pills( (int) $latest_post->ID );
					?>
					<div class="notice-card rounded-2xl p-6 md:p-7">
						<p class="f-display text-lg text-gold mb-5"><?php esc_html_e( '新着のお知らせ', 'restaurant-ember' ); ?></p>
						<div class="hero-panel rounded-xl h-32 mb-5 overflow-hidden">
							<img src="<?php echo esc_url( $thumb ); ?>" alt="" width="800" height="450" decoding="async" class="w-full h-full object-cover" />
						</div>
						<p class="text-xs text-paper-dim tracking-wide mb-2"><?php echo esc_html( get_the_date( 'Y.m.d（D）H:i', $latest_post ) ); ?></p>
						<p class="f-display text-xl text-paper mb-3">
							<a href="<?php echo esc_url( get_permalink( $latest_post ) ); ?>"><?php echo esc_html( get_the_title( $latest_post ) ); ?></a>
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
