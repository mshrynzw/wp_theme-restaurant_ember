<?php
/**
 * Template Name: お店について
 * お店について + STAFF（docs/ui_reference/1_about）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$eyebrow = (string) ember_get_theme_mod( 'ember_about_eyebrow' );
$title   = (string) ember_get_theme_mod( 'ember_about_title' );
$lead    = (string) ember_get_theme_mod( 'ember_about_lead' );
$body    = (string) ember_get_theme_mod( 'ember_about_body' );
$about_img = ember_get_about_image_attrs();

$lead_eyebrow = '';
$lead_heading = $title;
if ( str_contains( $lead, '—' ) ) {
	$parts = array_map( 'trim', explode( '—', $lead, 2 ) );
	if ( isset( $parts[0], $parts[1] ) && '' !== $parts[0] && '' !== $parts[1] ) {
		$lead_eyebrow = $parts[0];
		$lead_heading = $parts[1];
	}
}

$address  = (string) ember_get_theme_mod( 'ember_shop_address' );
$hours    = (string) ember_get_theme_mod( 'ember_shop_hours' );
$holiday  = (string) ember_get_theme_mod( 'ember_shop_holiday' );
$tel      = (string) ember_get_theme_mod( 'ember_shop_phone' );
$tel_norm = ember_normalize_tel( $tel );
$tel_href = '' !== $tel_norm ? 'tel:' . $tel_norm : '';
$map_url  = (string) ember_get_theme_mod( 'ember_shop_map_embed_url' );
$access   = (string) ember_get_theme_mod( 'ember_shop_access' );

$staff_users = ember_get_public_staff();
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php esc_html_e( 'お店について', 'restaurant-ember' ); ?></span>
		</div>
	</div>

	<section class="px-5 md:px-8 pt-8 pb-16 md:pb-20">
		<div class="max-w-7xl mx-auto">
			<p class="eyebrow mb-3 reveal"><?php echo esc_html( $eyebrow ); ?></p>
			<h1 class="f-display text-3xl md:text-4xl text-paper mb-8 reveal"><?php echo esc_html( $title ); ?></h1>

			<div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start">
				<?php if ( '' !== $about_img['url'] ) : ?>
					<div class="photo-tile rounded-2xl overflow-hidden reveal aspect-[4/3]">
						<img
							src="<?php echo esc_url( $about_img['url'] ); ?>"
							alt="<?php echo esc_attr( $about_img['alt'] ); ?>"
							width="1200"
							height="900"
							loading="eager"
							decoding="async"
							class="w-full h-full object-cover"
						/>
					</div>
				<?php endif; ?>

				<div class="reveal">
					<?php if ( '' !== $lead_eyebrow ) : ?>
						<p class="eyebrow mb-4"><?php echo esc_html( $lead_eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $lead_heading ) : ?>
						<h2 class="f-display text-3xl md:text-4xl text-paper mb-6"><?php echo esc_html( $lead_heading ); ?></h2>
					<?php endif; ?>
					<?php if ( '' !== $body ) : ?>
						<div class="text-paper-dim text-sm md:text-base leading-relaxed">
							<?php echo ember_format_about_body_html( $body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>

					<?php
					while ( have_posts() ) :
						the_post();
						if ( '' !== trim( (string) get_the_content() ) ) :
							?>
							<div class="entry-content text-paper-dim text-sm md:text-base leading-relaxed mt-8">
								<?php the_content(); ?>
							</div>
							<?php
						endif;
					endwhile;
					?>
				</div>
			</div>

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
					<?php if ( '' !== $hours || '' !== $holiday ) : ?>
						<p class="text-sm text-paper-dim leading-relaxed mt-4">
							<?php echo ember_text_with_breaks( $hours ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php if ( '' !== $holiday ) : ?>
								<br /><?php echo esc_html( sprintf( /* translators: %s: holiday */ __( '定休日：%s', 'restaurant-ember' ), $holiday ) ); ?>
							<?php endif; ?>
						</p>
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
			'mark' => __( '迎 え る 者', 'restaurant-ember' ),
		)
	);
	?>

	<section class="px-5 md:px-8 py-20 md:py-28">
		<div class="max-w-2xl mx-auto text-center reveal">
			<p class="eyebrow mb-4 justify-center flex"><?php esc_html_e( 'OUR PEOPLE', 'restaurant-ember' ); ?></p>
			<h2 class="f-display text-4xl md:text-5xl text-paper mb-6">
				<?php esc_html_e( '灯りを、囲む顔ぶれ。', 'restaurant-ember' ); ?>
			</h2>
			<p class="text-paper-dim text-sm md:text-base leading-relaxed">
				<?php esc_html_e( '火を熾す者、酒を選ぶ者、客を迎える者。それぞれの手が、今夜という一夜をつくっている。', 'restaurant-ember' ); ?>
			</p>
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
