<?php
/**
 * NEWS 詳細モーダル枠
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="modal-backdrop" data-news-modal data-search-home="<?php echo esc_url( home_url( '/' ) ); ?>" role="dialog" aria-modal="true" aria-labelledby="ember-news-modal-title">
	<div class="modal-box item-modal-box rounded-2xl p-6 md:p-9">
		<button type="button" class="modal-close-abs" data-news-close aria-label="<?php esc_attr_e( '閉じる', 'restaurant-ember' ); ?>">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
		</button>
		<div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-6 pr-10">
			<h3 id="ember-news-modal-title" class="f-display text-2xl md:text-3xl text-paper" data-news-modal-title></h3>
			<div class="text-xs text-paper-dim leading-relaxed sm:text-right flex-shrink-0">
				<p><?php esc_html_e( '作成日時：', 'restaurant-ember' ); ?><span data-news-modal-created></span></p>
				<p><?php esc_html_e( '更新日時：', 'restaurant-ember' ); ?><span data-news-modal-updated></span></p>
				<p><?php esc_html_e( '店員：', 'restaurant-ember' ); ?><span data-news-modal-author></span></p>
			</div>
		</div>
		<div class="flex flex-wrap items-center gap-2 mb-5">
			<span class="flex flex-wrap gap-2" data-news-modal-cats></span>
			<span class="flex flex-wrap gap-2" data-news-modal-tags></span>
		</div>
		<div class="grid sm:grid-cols-[220px_1fr] gap-6">
			<div class="item-thumb rounded-2xl h-52 sm:h-full w-full overflow-hidden">
				<img src="" alt="" width="800" height="450" decoding="async" data-news-modal-img class="w-full h-full object-cover" />
			</div>
			<div>
				<p class="text-sm text-paper-dim leading-relaxed" data-news-modal-desc></p>
				<p class="mt-6">
					<a href="#" class="btn-outline" data-news-modal-link><?php esc_html_e( '詳細ページへ', 'restaurant-ember' ); ?></a>
				</p>
			</div>
		</div>
	</div>
</div>
