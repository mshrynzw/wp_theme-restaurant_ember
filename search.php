<?php
/**
 * 検索結果（4_search）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$keyword = get_search_query();
$type    = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( (string) $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$cat     = isset( $_GET['cat'] ) ? sanitize_title( wp_unslash( (string) $_GET['cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$tag     = isset( $_GET['tag'] ) ? sanitize_title( wp_unslash( (string) $_GET['tag'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$types = array(
	''     => __( 'すべて', 'restaurant-ember' ),
	'menu' => __( 'お品書き', 'restaurant-ember' ),
	'post' => __( 'お知らせ', 'restaurant-ember' ),
);

$menu_cats = ember_get_menu_categories_sorted();
$post_cats = get_categories( array( 'hide_empty' => true ) );
$all_tags  = get_tags( array( 'hide_empty' => true ) );

$query_args = array(
	'post_status'    => 'publish',
	's'              => $keyword,
	'posts_per_page' => 10,
	'paged'          => max( 1, (int) get_query_var( 'paged' ) ),
);

if ( 'menu' === $type ) {
	$query_args['post_type'] = 'menu_item';
	if ( '' !== $cat ) {
		$query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'menu_category',
				'field'    => 'slug',
				'terms'    => $cat,
			),
		);
	}
} elseif ( 'post' === $type ) {
	$query_args['post_type'] = 'post';
	if ( '' !== $cat ) {
		$query_args['category_name'] = $cat;
	}
} else {
	$query_args['post_type'] = array( 'post', 'menu_item' );
}

if ( '' !== $tag ) {
	$query_args['tag'] = $tag;
}

$search_query = new WP_Query( $query_args );
?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php esc_html_e( '検索結果', 'restaurant-ember' ); ?></span>
		</div>
	</div>

	<section class="px-5 md:px-8 pt-8 pb-8">
		<div class="max-w-7xl mx-auto">
			<p class="eyebrow mb-3 reveal"><?php esc_html_e( 'SEARCH', 'restaurant-ember' ); ?></p>
			<h1 class="f-display text-3xl md:text-4xl text-paper reveal"><?php esc_html_e( '検索結果', 'restaurant-ember' ); ?></h1>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-10">
		<div class="max-w-7xl mx-auto">
			<form class="filter-panel p-6 md:p-7 reveal" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-search-filters>
				<button type="button" id="filterToggle" class="w-full flex items-center justify-between gap-4" aria-expanded="true" aria-controls="filterBody">
					<span class="f-display text-lg text-paper"><?php esc_html_e( '検索フィルター', 'restaurant-ember' ); ?></span>
				</button>

				<div class="filter-body open mt-6" id="filterBody">
					<div class="grid md:grid-cols-[100px_1fr] gap-x-6 gap-y-3 items-start mb-5">
						<p class="text-sm text-paper-dim pt-1.5"><?php esc_html_e( '該当', 'restaurant-ember' ); ?></p>
						<div class="flex flex-wrap gap-2" id="typeChips">
							<?php foreach ( $types as $value => $label ) : ?>
								<label class="filter-chip<?php echo $type === $value ? ' selected' : ''; ?>">
									<input type="radio" name="type" value="<?php echo esc_attr( $value ); ?>" <?php checked( $type, $value ); ?> class="sr-only" />
									<?php echo esc_html( $label ); ?>
								</label>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="grid md:grid-cols-[100px_1fr] gap-x-6 gap-y-3 items-start mb-5">
						<p class="text-sm text-paper-dim pt-1.5"><?php esc_html_e( 'カテゴリー', 'restaurant-ember' ); ?></p>
						<div class="flex flex-wrap gap-2" id="catChips">
							<label class="filter-chip<?php echo '' === $cat ? ' selected' : ''; ?>">
								<input type="radio" name="cat" value="" <?php checked( $cat, '' ); ?> class="sr-only" />
								<?php esc_html_e( 'すべて', 'restaurant-ember' ); ?>
							</label>
							<?php foreach ( $menu_cats as $term ) : ?>
								<?php if ( ! $term instanceof WP_Term ) { continue; } ?>
								<label class="filter-chip<?php echo $cat === $term->slug ? ' selected' : ''; ?>">
									<input type="radio" name="cat" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( $cat, $term->slug ); ?> class="sr-only" />
									<?php echo esc_html( $term->name ); ?>
								</label>
							<?php endforeach; ?>
							<?php if ( is_array( $post_cats ) ) : ?>
								<?php foreach ( $post_cats as $term ) : ?>
									<?php if ( ! $term instanceof WP_Term ) { continue; } ?>
									<label class="filter-chip<?php echo $cat === $term->slug ? ' selected' : ''; ?>">
										<input type="radio" name="cat" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( $cat, $term->slug ); ?> class="sr-only" />
										<?php echo esc_html( $term->name ); ?>
									</label>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>

					<div class="grid md:grid-cols-[100px_1fr] gap-x-6 gap-y-3 items-start mb-6">
						<p class="text-sm text-paper-dim pt-1.5"><?php esc_html_e( 'タグ', 'restaurant-ember' ); ?></p>
						<div class="flex flex-wrap gap-2" id="tagChips">
							<label class="filter-chip<?php echo '' === $tag ? ' selected' : ''; ?>">
								<input type="radio" name="tag" value="" <?php checked( $tag, '' ); ?> class="sr-only" />
								<?php esc_html_e( 'すべて', 'restaurant-ember' ); ?>
							</label>
							<?php if ( is_array( $all_tags ) ) : ?>
								<?php foreach ( $all_tags as $term ) : ?>
									<?php if ( ! $term instanceof WP_Term ) { continue; } ?>
									<label class="filter-chip<?php echo $tag === $term->slug ? ' selected' : ''; ?>">
										<input type="radio" name="tag" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( $tag, $term->slug ); ?> class="sr-only" />
										#<?php echo esc_html( $term->name ); ?>
									</label>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>

					<div class="grid md:grid-cols-[100px_1fr_auto] gap-4 items-center">
						<p class="text-sm text-paper-dim"><?php esc_html_e( 'キーワード', 'restaurant-ember' ); ?></p>
						<input type="search" name="s" value="<?php echo esc_attr( $keyword ); ?>" class="keyword-input" placeholder="<?php echo esc_attr__( 'Search for...', 'restaurant-ember' ); ?>" />
						<button type="submit" class="btn-outline whitespace-nowrap"><?php esc_html_e( '検索', 'restaurant-ember' ); ?></button>
					</div>
				</div>
			</form>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-10">
		<div class="max-w-7xl mx-auto">
			<p class="text-xs text-paper-dim mb-4 reveal">
				<?php
				echo esc_html(
					sprintf(
						/* translators: %d: result count */
						__( '%d件の結果', 'restaurant-ember' ),
						(int) $search_query->found_posts
					)
				);
				?>
			</p>

			<?php if ( $search_query->have_posts() ) : ?>
				<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
					<?php
					while ( $search_query->have_posts() ) :
						$search_query->the_post();
						if ( 'menu_item' === get_post_type() ) {
							get_template_part( 'template-parts/card-menu', null, array( 'post' => get_post() ) );
						} else {
							get_template_part( 'template-parts/card-news', null, array( 'post' => get_post() ) );
						}
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<div class="mt-14 flex justify-center">
					<?php
					echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						array(
							'total'   => (int) $search_query->max_num_pages,
							'current' => max( 1, (int) get_query_var( 'paged' ) ),
							'prev_text' => __( '前へ', 'restaurant-ember' ),
							'next_text' => __( '次へ', 'restaurant-ember' ),
						)
					);
					?>
				</div>
			<?php else : ?>
				<p class="text-center text-sm text-paper-dim py-16"><?php esc_html_e( '該当する結果が見つかりませんでした。', 'restaurant-ember' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
