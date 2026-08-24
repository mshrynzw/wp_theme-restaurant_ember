<?php
/**
 * モバイルナビ
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;
?>
<div
	id="mobileNav"
	class="lg:hidden max-h-0 overflow-hidden transition-[max-height] duration-500 ease-out bg-[rgba(18,14,12,0.97)] border-t border-[color:var(--line)]"
>
	<nav class="site-nav site-nav--mobile flex flex-col px-6 py-5 gap-4" aria-label="<?php esc_attr_e( 'モバイルメニュー', 'restaurant-ember' ); ?>">
		<?php get_template_part( 'template-parts/header-nav' ); ?>
		<form
			class="header-search header-search--mobile"
			action="<?php echo esc_url( home_url( '/' ) ); ?>"
			method="get"
			role="search"
		>
			<label class="sr-only" for="ember-mobile-search"><?php esc_html_e( 'キーワード検索', 'restaurant-ember' ); ?></label>
			<input
				id="ember-mobile-search"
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
	</nav>
</div>
