<?php
/**
 * お知らせ一覧（投稿ページ / 3_news）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$has_posts = have_posts();
$post_cats = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);
$all_tags  = get_tags(
	array(
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php esc_html_e( 'お知らせ', 'restaurant-ember' ); ?></span>
		</div>
	</div>

	<section class="px-5 md:px-8 pt-8 pb-10">
		<div class="max-w-7xl mx-auto">
			<p class="eyebrow mb-3 reveal"><?php esc_html_e( 'NEWS', 'restaurant-ember' ); ?></p>
			<h1 class="f-display text-3xl md:text-4xl text-paper mb-4 reveal"><?php esc_html_e( 'お知らせ', 'restaurant-ember' ); ?></h1>
			<p class="text-sm text-paper-dim leading-relaxed reveal">
				<?php esc_html_e( '新メニュー、イベント、休業日など最新の情報をお届けします。', 'restaurant-ember' ); ?>
			</p>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-10">
		<div class="max-w-7xl mx-auto">
			<?php if ( $has_posts ) : ?>
				<div id="newsGrid" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6" data-news-grid>
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card-news', null, array( 'post' => get_post() ) );
					endwhile;
					?>
				</div>
				<p id="newsEmptyState" class="hidden text-center text-sm text-paper-dim py-16" data-news-empty>
					<?php esc_html_e( '一致するお知らせが見つかりませんでした。', 'restaurant-ember' ); ?>
				</p>
			<?php else : ?>
				<p class="text-sm text-paper-dim text-center py-16"><?php esc_html_e( 'お知らせはまだありません。', 'restaurant-ember' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $has_posts ) : ?>
		<section class="px-5 md:px-8 pb-10">
			<div class="max-w-7xl mx-auto flex justify-center">
				<div id="newsPagination" class="flex flex-wrap items-center justify-center gap-2" data-news-pagination aria-label="<?php esc_attr_e( 'ページネーション', 'restaurant-ember' ); ?>"></div>
			</div>
		</section>

		<section class="px-5 md:px-8 pb-20 md:pb-28">
			<div class="max-w-7xl mx-auto">
				<div class="filter-panel p-6 md:p-7 reveal" data-news-filters>
					<button type="button" id="newsFilterToggle" class="w-full flex items-center justify-between gap-4" aria-expanded="true" aria-controls="newsFilterBody">
						<span class="f-display text-lg text-paper flex items-center gap-3">
							<span class="filter-toggle-btn" id="newsFilterToggleIcon" aria-hidden="true">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 12h12"/></svg>
							</span>
							<?php esc_html_e( '検索フィルター', 'restaurant-ember' ); ?>
						</span>
					</button>

					<div class="filter-body open mt-6" id="newsFilterBody">
						<div class="grid md:grid-cols-[100px_1fr] gap-x-6 gap-y-3 items-start mb-5">
							<p class="text-sm text-paper-dim pt-1.5"><?php esc_html_e( 'カテゴリー', 'restaurant-ember' ); ?></p>
							<div class="flex flex-wrap gap-2" id="newsCatChips">
								<?php if ( is_array( $post_cats ) ) : ?>
									<?php foreach ( $post_cats as $term ) : ?>
										<?php if ( ! $term instanceof WP_Term ) { continue; } ?>
										<button type="button" class="filter-chip" data-type="cat" data-value="<?php echo esc_attr( $term->slug ); ?>">
											<?php echo esc_html( $term->name ); ?>
										</button>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>

						<div class="grid md:grid-cols-[100px_1fr] gap-x-6 gap-y-3 items-start mb-6">
							<p class="text-sm text-paper-dim pt-1.5"><?php esc_html_e( 'タグ', 'restaurant-ember' ); ?></p>
							<div class="flex flex-wrap gap-2" id="newsTagChips">
								<?php if ( is_array( $all_tags ) ) : ?>
									<?php foreach ( $all_tags as $term ) : ?>
										<?php if ( ! $term instanceof WP_Term ) { continue; } ?>
										<button type="button" class="filter-chip" data-type="tag" data-value="<?php echo esc_attr( $term->name ); ?>">
											#<?php echo esc_html( $term->name ); ?>
										</button>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>

						<div class="grid md:grid-cols-[100px_1fr_auto] gap-4 items-center">
							<p class="text-sm text-paper-dim"><?php esc_html_e( 'キーワード', 'restaurant-ember' ); ?></p>
							<input type="search" id="newsKeywordInput" class="keyword-input" placeholder="<?php echo esc_attr__( 'Search for...', 'restaurant-ember' ); ?>" autocomplete="off" />
							<button type="button" id="newsResetBtn" class="btn-outline whitespace-nowrap"><?php esc_html_e( 'リセット', 'restaurant-ember' ); ?></button>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
