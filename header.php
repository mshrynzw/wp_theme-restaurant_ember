<?php
/**
 * サイト共通ヘッダー
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

$site_name = (string) get_bloginfo( 'name', 'display' );
if ( '' === $site_name ) {
	$site_name = 'EMBER';
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'antialiased' ); ?>>
<?php wp_body_open(); ?>

<div class="grain" aria-hidden="true"></div>
<canvas id="embers" aria-hidden="true"></canvas>

<header class="site-header" id="siteHeader" role="banner">
	<div class="site-header__inner max-w-7xl mx-auto px-5 md:px-8 flex items-center justify-between h-site-header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="f-logo text-2xl tracking-[0.18em] text-paper">
			<?php echo esc_html( $site_name ); ?>
		</a>

		<nav class="hidden lg:flex items-center gap-10" aria-label="<?php esc_attr_e( 'メインメニュー', 'restaurant-ember' ); ?>">
			<?php get_template_part( 'template-parts/header-nav' ); ?>
		</nav>

		<div class="flex items-center gap-4">
			<form
				class="header-search header-search--desktop"
				action="<?php echo esc_url( home_url( '/' ) ); ?>"
				method="get"
				role="search"
			>
				<label class="sr-only" for="ember-header-search"><?php esc_html_e( 'キーワード検索', 'restaurant-ember' ); ?></label>
				<input
					id="ember-header-search"
					type="search"
					name="s"
					value="<?php echo esc_attr( get_search_query() ); ?>"
					placeholder="<?php echo esc_attr__( 'キーワード検索', 'restaurant-ember' ); ?>"
					autocomplete="off"
				/>
				<button type="submit" aria-label="<?php esc_attr_e( '検索', 'restaurant-ember' ); ?>">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
						<circle cx="11" cy="11" r="7" />
						<path d="M21 21l-4.3-4.3" />
					</svg>
				</button>
			</form>

			<button type="button" class="btn-ember" data-open-reserve>
				<?php echo esc_html( (string) ember_get_theme_mod( 'ember_hero_cta_label' ) ); ?>
			</button>

			<button
				type="button"
				id="menuToggle"
				class="lg:hidden w-9 h-9 flex flex-col items-center justify-center gap-[5px]"
				aria-label="<?php esc_attr_e( 'メニュー', 'restaurant-ember' ); ?>"
				aria-expanded="false"
				aria-controls="mobileNav"
			>
				<span class="block w-5 h-px bg-paper" aria-hidden="true"></span>
				<span class="block w-5 h-px bg-paper" aria-hidden="true"></span>
				<span class="block w-5 h-px bg-paper" aria-hidden="true"></span>
			</button>
		</div>
	</div>

	<?php get_template_part( 'template-parts/mobile-nav' ); ?>
</header>
