<?php
/**
 * MENU 詳細モーダル枠
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="modal-backdrop" data-menu-modal data-search-home="<?php echo esc_url( home_url( '/' ) ); ?>" role="dialog" aria-modal="true" aria-labelledby="ember-menu-modal-name">
	<div class="modal-box item-modal-box rounded-2xl p-6 md:p-9">
		<div class="flex items-start justify-between gap-4 mb-6">
			<h3 id="ember-menu-modal-name" class="f-display text-2xl md:text-3xl text-paper" data-menu-modal-name></h3>
			<button type="button" class="modal-close" data-menu-close aria-label="<?php esc_attr_e( '閉じる', 'restaurant-ember' ); ?>">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
			</button>
		</div>
		<p class="text-xl text-gold mb-6" data-menu-modal-price></p>
		<div class="grid sm:grid-cols-[200px_1fr] gap-6">
			<div class="item-thumb rounded-2xl h-48 sm:h-full w-full overflow-hidden">
				<img src="" alt="" width="800" height="450" decoding="async" data-menu-modal-img class="w-full h-full object-cover" />
			</div>
			<div>
				<div class="flex flex-wrap items-center gap-2 mb-4" data-menu-modal-cat></div>
				<div class="flex flex-wrap gap-2 mb-5" data-menu-modal-tags></div>
				<p class="text-sm text-paper-dim leading-relaxed" data-menu-modal-desc></p>
				<p class="mt-6">
					<a href="#" class="btn-outline" data-menu-modal-link><?php esc_html_e( '詳細ページへ', 'restaurant-ember' ); ?></a>
				</p>
			</div>
		</div>
	</div>
</div>
