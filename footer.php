<?php
/**
 * サイト共通フッター + 共通モーダル
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$site_name  = (string) get_bloginfo( 'name', 'display' );
$copyright  = (string) ember_get_theme_mod( 'ember_footer_copyright' );
$address    = (string) ember_get_theme_mod( 'ember_shop_address' );
$phone      = (string) ember_get_theme_mod( 'ember_shop_phone' );
$email      = (string) ember_get_theme_mod( 'ember_shop_email' );
$hours      = (string) ember_get_theme_mod( 'ember_shop_hours' );
$holiday    = (string) ember_get_theme_mod( 'ember_shop_holiday' );
$map_url    = (string) ember_get_theme_mod( 'ember_shop_map_embed_url' );
$sns_links  = ember_get_sns_links();
$nav_items  = ember_get_header_nav_items();
$tel_href   = ember_normalize_tel( $phone );
?>

<footer class="site-footer px-5 md:px-8 py-16 md:py-20 border-t border-[color:var(--line)]" aria-label="<?php esc_attr_e( 'フッター', 'restaurant-ember' ); ?>">
	<div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
		<div>
			<p class="f-logo text-2xl tracking-[0.18em] text-paper mb-4"><?php echo esc_html( $site_name ? $site_name : 'EMBER' ); ?></p>
			<?php if ( ! empty( $sns_links ) ) : ?>
				<div class="flex items-center gap-2.5 mt-5">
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

		<div>
			<p class="f-display text-gold mb-4"><?php esc_html_e( 'サイトマップ', 'restaurant-ember' ); ?></p>
			<ul class="space-y-3 text-sm">
				<?php foreach ( $nav_items as $item ) : ?>
					<li>
						<a
							href="<?php echo esc_url( $item['url'] ); ?>"
							class="nav-link<?php echo ! empty( $item['active'] ) ? ' active' : ''; ?>"
							<?php echo ! empty( $item['active'] ) ? ' aria-current="page"' : ''; ?>
						><?php echo esc_html( $item['label'] ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div>
			<p class="f-display text-gold mb-4"><?php esc_html_e( 'お問い合わせ', 'restaurant-ember' ); ?></p>
			<?php if ( '' !== $email ) : ?>
				<p class="text-sm text-paper-dim">
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</p>
			<?php endif; ?>
			<?php if ( '' !== $phone ) : ?>
				<p class="text-sm text-paper-dim">
					<?php if ( '' !== $tel_href ) : ?>
						<a href="tel:<?php echo esc_attr( $tel_href ); ?>"><?php echo esc_html( $phone ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $phone ); ?>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ( '' !== $hours || '' !== $holiday ) : ?>
				<p class="f-display text-gold mb-2 mt-6"><?php esc_html_e( '営業時間', 'restaurant-ember' ); ?></p>
				<?php if ( '' !== $hours ) : ?>
					<p class="text-sm text-paper-dim"><?php echo ember_text_with_breaks( $hours ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php if ( '' !== $holiday ) : ?>
					<p class="text-sm text-paper-dim"><?php echo esc_html( $holiday ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</div>

		<div>
			<p class="f-display text-gold mb-4"><?php esc_html_e( 'ご住所', 'restaurant-ember' ); ?></p>
			<?php if ( '' !== $address ) : ?>
				<p class="text-sm text-paper-dim mb-5 leading-relaxed"><?php echo ember_text_with_breaks( $address ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
			<?php if ( '' !== $map_url ) : ?>
				<div class="map-tile rounded-xl h-32 overflow-hidden">
					<iframe
						src="<?php echo esc_url( $map_url ); ?>"
						title="<?php esc_attr_e( '地図', 'restaurant-ember' ); ?>"
						loading="lazy"
						referrerpolicy="no-referrer-when-downgrade"
						class="w-full h-full border-0"
					></iframe>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="max-w-7xl mx-auto border-t border-[color:var(--line)] mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-paper-dim">
		<p><?php echo esc_html( $copyright ); ?></p>
	</div>
</footer>

<?php get_template_part( 'template-parts/reserve-modal' ); ?>
<?php get_template_part( 'template-parts/menu-detail-modal' ); ?>
<?php get_template_part( 'template-parts/news-detail-modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>
