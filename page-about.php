<?php
/**
 * Template Name: お店について
 * お店について + STAFF（docs/ui_reference/1_about）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$eyebrow         = (string) ember_get_theme_mod( 'ember_about_eyebrow' );
$title           = (string) ember_get_theme_mod( 'ember_about_title' );
$gallery         = ember_get_about_gallery_attrs();
$owner_label     = (string) ember_get_theme_mod( 'ember_about_owner_label' );
$owner_name      = (string) ember_get_theme_mod( 'ember_about_owner_name' );
$owner_bio       = (string) ember_get_theme_mod( 'ember_about_owner_bio' );
$history_label   = (string) ember_get_theme_mod( 'ember_about_history_label' );
$history_items   = ember_get_about_history_items();
$concept_eyebrow = (string) ember_get_theme_mod( 'ember_about_concept_eyebrow' );
$concept_heading = (string) ember_get_theme_mod( 'ember_about_concept_heading' );
$people_eyebrow  = (string) ember_get_theme_mod( 'ember_about_people_eyebrow' );
$people_heading  = (string) ember_get_theme_mod( 'ember_about_people_heading' );
$people_body     = (string) ember_get_theme_mod( 'ember_about_people_body' );
$detail_cards    = ember_get_about_detail_cards();

$address     = (string) ember_get_theme_mod( 'ember_shop_address' );
$tel         = (string) ember_get_theme_mod( 'ember_shop_phone' );
$tel_norm    = ember_normalize_tel( $tel );
$tel_href    = '' !== $tel_norm ? 'tel:' . $tel_norm : '';
$map_url     = (string) ember_get_theme_mod( 'ember_shop_map_embed_url' );
$map_app_url = ember_get_map_app_url();
$access      = (string) ember_get_theme_mod( 'ember_shop_access' );

$staff_users = ember_get_public_staff();

$detail_icons = array(
	'business'   => '<path d="M4 10l8-6 8 6v9a1 1 0 01-1 1h-4v-6H9v6H5a1 1 0 01-1-1v-9z"/>',
	'seats'      => '<circle cx="9" cy="8" r="3"/><path d="M2 20c0-3.3 3-5.5 7-5.5s7 2.2 7 5.5"/><circle cx="18" cy="9" r="2.4"/><path d="M15.5 14.2c2.7.3 5 2 5 5.8"/>',
	'hours'      => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4v5M16 4v5"/>',
	'facilities' => '<path d="M4 4h4v4H4zM10 4h4v4h-4zM16 4h4v4h-4zM4 10h4v4H4zM10 10h4v4h-4zM16 10h4v4h-4z"/>',
);
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php esc_html_e( 'お店について', 'restaurant-ember' ); ?></span>
		</div>
	</div>

	<section class="px-5 md:px-8 pt-8 pb-20 md:pb-28">
		<div class="max-w-7xl mx-auto">
			<p class="eyebrow mb-3 reveal"><?php echo esc_html( $eyebrow ); ?></p>
			<h1 class="f-display text-3xl md:text-4xl text-paper mb-10 reveal"><?php echo esc_html( $title ); ?></h1>

			<div class="grid grid-cols-3 gap-3 md:gap-4 reveal">
				<div class="flex flex-col gap-3 md:gap-4">
					<div class="g-tile rounded-2xl h-32 sm:h-40 md:h-52">
						<img
							src="<?php echo esc_url( $gallery[1]['url'] ); ?>"
							alt="<?php echo esc_attr( $gallery[1]['alt'] ); ?>"
							width="800"
							height="600"
							loading="eager"
							decoding="async"
						/>
					</div>
					<div class="g-tile rounded-2xl h-32 sm:h-40 md:h-52">
						<img
							src="<?php echo esc_url( $gallery[2]['url'] ); ?>"
							alt="<?php echo esc_attr( $gallery[2]['alt'] ); ?>"
							width="800"
							height="600"
							loading="lazy"
							decoding="async"
						/>
					</div>
				</div>
				<div class="g-tile rounded-2xl h-[17.5rem] sm:h-[21.5rem] md:h-[27rem]">
					<img
						src="<?php echo esc_url( $gallery[0]['url'] ); ?>"
						alt="<?php echo esc_attr( $gallery[0]['alt'] ); ?>"
						width="800"
						height="1200"
						loading="eager"
						decoding="async"
					/>
				</div>
				<div class="flex flex-col gap-3 md:gap-4 mt-6 md:mt-10">
					<div class="g-tile rounded-2xl h-32 sm:h-40 md:h-52">
						<img
							src="<?php echo esc_url( $gallery[3]['url'] ); ?>"
							alt="<?php echo esc_attr( $gallery[3]['alt'] ); ?>"
							width="800"
							height="600"
							loading="lazy"
							decoding="async"
						/>
					</div>
					<div class="g-tile rounded-2xl h-32 sm:h-40 md:h-52">
						<img
							src="<?php echo esc_url( $gallery[4]['url'] ); ?>"
							alt="<?php echo esc_attr( $gallery[4]['alt'] ); ?>"
							width="800"
							height="600"
							loading="lazy"
							decoding="async"
						/>
					</div>
				</div>
			</div>

			<?php if ( '' !== $owner_name || '' !== $owner_bio || ! empty( $history_items ) ) : ?>
				<div class="grid md:grid-cols-[0.8fr_1.2fr] gap-12 md:gap-16 mt-16 reveal">
					<div>
						<?php if ( '' !== $owner_label ) : ?>
							<p class="f-display text-gold text-lg mb-3"><?php echo esc_html( $owner_label ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $owner_name ) : ?>
							<p class="text-paper text-xl f-display"><?php echo esc_html( $owner_name ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $owner_bio ) : ?>
							<p class="text-sm text-paper-dim leading-relaxed mt-3">
								<?php echo ember_text_with_breaks( $owner_bio ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</p>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $history_items ) ) : ?>
						<div>
							<?php if ( '' !== $history_label ) : ?>
								<p class="f-display text-gold text-lg mb-5"><?php echo esc_html( $history_label ); ?></p>
							<?php endif; ?>
							<div>
								<?php foreach ( $history_items as $item ) : ?>
									<div class="timeline-item">
										<?php if ( '' !== $item['date'] ) : ?>
											<p class="text-sm text-paper-dim"><?php echo esc_html( $item['date'] ); ?></p>
										<?php endif; ?>
										<?php if ( '' !== $item['title'] ) : ?>
											<p class="text-paper f-display mt-1"><?php echo esc_html( $item['title'] ); ?></p>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-20 md:pb-28">
		<div class="max-w-7xl mx-auto">
			<?php if ( '' !== $concept_eyebrow ) : ?>
				<div class="side-heading mb-6 reveal">
					<p class="eyebrow whitespace-nowrap"><?php echo esc_html( $concept_eyebrow ); ?></p>
				</div>
			<?php endif; ?>
			<?php if ( '' !== $concept_heading ) : ?>
				<p class="f-display text-2xl md:text-3xl text-paper leading-relaxed max-w-2xl mb-14 reveal">
					<?php echo ember_text_with_breaks( $concept_heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>

			<?php if ( ! empty( $detail_cards ) ) : ?>
				<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 reveal">
					<?php foreach ( $detail_cards as $card ) : ?>
						<?php
						$icon_path = isset( $detail_icons[ $card['id'] ] ) ? $detail_icons[ $card['id'] ] : $detail_icons['business'];
						?>
						<div class="detail-card">
							<div class="detail-ico">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
									<?php echo $icon_path; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG paths. ?>
								</svg>
							</div>
							<?php if ( '' !== $card['title'] ) : ?>
								<p class="f-display text-lg text-paper mb-1"><?php echo esc_html( $card['title'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $card['body'] ) : ?>
								<p class="text-sm text-paper-dim leading-relaxed">
									<?php echo ember_text_with_breaks( $card['body'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="grid md:grid-cols-2 gap-8 mt-14 reveal">
				<div>
					<p class="f-display text-gold text-lg mb-4"><?php esc_html_e( 'アクセス', 'restaurant-ember' ); ?></p>
					<?php if ( '' !== $address ) : ?>
						<p class="text-sm text-paper-dim leading-relaxed mb-2"><?php echo ember_text_with_breaks( $address ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
					<?php if ( '' !== $access ) : ?>
						<p class="text-sm text-paper-dim leading-relaxed mb-2"><?php echo ember_text_with_breaks( $access ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
					<?php if ( '' !== $tel ) : ?>
						<p class="text-sm text-paper-dim leading-relaxed">
							<?php if ( '' !== $tel_href ) : ?>
								<a href="<?php echo esc_url( $tel_href ); ?>"><?php echo esc_html( $tel ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $tel ); ?>
							<?php endif; ?>
						</p>
					<?php endif; ?>
					<?php if ( '' !== $map_app_url ) : ?>
						<a href="<?php echo esc_url( $map_app_url ); ?>" class="btn-outline mt-6" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( '地図アプリで開く', 'restaurant-ember' ); ?>
						</a>
					<?php endif; ?>
				</div>
				<div class="map-tile rounded-2xl h-56 md:h-64 relative overflow-hidden">
					<?php if ( '' !== $map_url ) : ?>
						<iframe
							src="<?php echo esc_url( $map_url ); ?>"
							title="<?php esc_attr_e( '地図', 'restaurant-ember' ); ?>"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
							class="absolute inset-0 w-full h-full border-0"
						></iframe>
					<?php else : ?>
						<div class="absolute inset-0 flex items-center justify-center" aria-hidden="true">
							<svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" class="text-ember">
								<path d="M12 2a7 7 0 00-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 00-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/>
							</svg>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/noren',
		null,
		array(
			'mark'               => (string) ember_get_theme_mod( 'ember_shop_noren_mark_about' ),
			'strip_duration_key' => 'ember_shop_noren_about_strip_duration',
			'mark_duration_key'  => 'ember_shop_noren_about_mark_duration',
		)
	);
	?>

	<section class="px-5 md:px-8 py-20 md:py-28">
		<div class="max-w-2xl mx-auto text-center reveal">
			<?php if ( '' !== $people_eyebrow ) : ?>
				<p class="eyebrow mb-4 justify-center flex"><?php echo esc_html( $people_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $people_heading ) : ?>
				<h2 class="f-display text-4xl md:text-5xl text-paper mb-6">
					<?php echo ember_text_with_breaks( $people_heading ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</h2>
			<?php endif; ?>
			<?php if ( '' !== $people_body ) : ?>
				<p class="text-paper-dim text-sm md:text-base leading-relaxed">
					<?php echo ember_text_with_breaks( $people_body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-24 md:pb-32" aria-labelledby="ember-staff-heading">
		<div class="max-w-7xl mx-auto">
			<div class="side-heading mb-10 reveal">
				<p id="ember-staff-heading" class="eyebrow whitespace-nowrap"><?php esc_html_e( 'STAFF', 'restaurant-ember' ); ?></p>
			</div>

			<?php if ( empty( $staff_users ) ) : ?>
				<p class="text-sm text-paper-dim"><?php esc_html_e( '公開中のスタッフはまだ登録されていません。', 'restaurant-ember' ); ?></p>
			<?php else : ?>
				<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
					<?php foreach ( $staff_users as $staff_user ) : ?>
						<?php
						if ( ! $staff_user instanceof WP_User ) {
							continue;
						}
						get_template_part( 'template-parts/card-staff', null, array( 'user' => $staff_user ) );
						?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
