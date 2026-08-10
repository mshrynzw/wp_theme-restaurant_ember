<?php
/**
 * ご予約モーダル
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$links    = ember_get_reserve_links();
$sub      = (string) ember_get_theme_mod( 'ember_reserve_subtitle' );
$email    = (string) ember_get_theme_mod( 'ember_shop_email' );
$phone    = (string) ember_get_theme_mod( 'ember_shop_phone' );
$tel_href = ember_normalize_tel( $phone );
?>
<div class="modal-backdrop" data-reserve-modal role="dialog" aria-modal="true" aria-labelledby="ember-reserve-title">
	<div class="modal-box rounded-2xl p-6 md:p-9">
		<div class="flex items-center justify-between mb-8">
			<h3 id="ember-reserve-title" class="f-display text-2xl text-paper"><?php esc_html_e( 'ご予約', 'restaurant-ember' ); ?></h3>
			<button type="button" class="modal-close" data-reserve-close aria-label="<?php esc_attr_e( '閉じる', 'restaurant-ember' ); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
					<path d="M6 6l12 12M18 6L6 18" />
				</svg>
			</button>
		</div>

		<?php if ( '' !== trim( $sub ) ) : ?>
			<p class="text-sm text-paper-dim leading-relaxed mb-6"><?php echo ember_text_with_breaks( $sub ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $links ) ) : ?>
			<div class="grid sm:grid-cols-2 gap-3.5">
				<?php foreach ( $links as $link ) : ?>
					<?php
					$url        = isset( $link['url'] ) ? (string) $link['url'] : '';
					$label      = isset( $link['label'] ) ? (string) $link['label'] : '';
					$icon_file  = isset( $link['icon'] ) ? (string) $link['icon'] : '';
					$full_width = ! empty( $link['full_width'] );
					if ( '' === $url || '' === $label ) {
						continue;
					}
					$icon_url = ember_get_reserve_icon_url( $icon_file );
					$span     = $full_width ? ' sm:col-span-2' : '';
					?>
					<a
						href="<?php echo esc_url( $url ); ?>"
						class="reserve-btn<?php echo esc_attr( $span ); ?>"
						target="_blank"
						rel="noopener noreferrer"
					>
						<?php if ( '' !== $icon_url ) : ?>
							<span class="reserve-ico">
								<img
									src="<?php echo esc_url( $icon_url ); ?>"
									alt=""
									width="22"
									height="22"
									loading="lazy"
									decoding="async"
								/>
							</span>
						<?php endif; ?>
						<span class="text-sm text-paper"><?php echo esc_html( $label ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="text-sm text-paper-dim"><?php esc_html_e( '予約導線はカスタマイザーで設定してください。', 'restaurant-ember' ); ?></p>
		<?php endif; ?>

		<div class="flex items-center gap-4 my-8">
			<span class="flex-1 h-px bg-[color:var(--line)]"></span>
			<span class="text-xs tracking-[0.2em] text-paper-dim"><?php esc_html_e( 'OR', 'restaurant-ember' ); ?></span>
			<span class="flex-1 h-px bg-[color:var(--line)]"></span>
		</div>

		<div class="text-center">
			<p class="f-display text-lg text-gold mb-3"><?php esc_html_e( 'お問い合わせ', 'restaurant-ember' ); ?></p>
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
		</div>
	</div>
</div>
