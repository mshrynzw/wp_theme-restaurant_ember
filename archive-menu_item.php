<?php
/**
 * お品書きアーカイブ（2_menu）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

get_header();

$eyebrow = (string) ember_get_theme_mod( 'ember_menu_archive_eyebrow' );
$title   = (string) ember_get_theme_mod( 'ember_menu_archive_title' );
$lead    = (string) ember_get_theme_mod( 'ember_menu_archive_lead' );
$cats    = ember_get_menu_categories_sorted( false );

$items_by_slug = array();
foreach ( $cats as $cat ) {
	if ( ! $cat instanceof WP_Term ) {
		continue;
	}
	$items_by_slug[ $cat->slug ] = array();
}

$all_q = new WP_Query(
	array(
		'post_type'      => 'menu_item',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'no_found_rows'  => true,
	)
);

foreach ( $all_q->posts as $menu_post ) {
	if ( ! $menu_post instanceof WP_Post ) {
		continue;
	}
	$terms = get_the_terms( $menu_post->ID, 'menu_category' );
	if ( ! is_array( $terms ) || empty( $terms ) ) {
		continue;
	}
	foreach ( $terms as $term ) {
		if ( $term instanceof WP_Term && isset( $items_by_slug[ $term->slug ] ) ) {
			$items_by_slug[ $term->slug ][] = $menu_post;
		}
	}
}

?>
<main id="main" class="site-main">
	<div class="breadcrumb px-5 md:px-8">
		<div class="max-w-7xl mx-auto text-xs md:text-sm flex items-center">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'はじめに', 'restaurant-ember' ); ?></a>
			<span class="sep">／</span>
			<span class="current"><?php echo esc_html( $title ); ?></span>
		</div>
	</div>

	<section class="px-5 md:px-8 pt-8 pb-10">
		<div class="max-w-7xl mx-auto">
			<?php if ( '' !== $eyebrow ) : ?>
				<p class="eyebrow mb-3 reveal"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h1 class="f-display text-3xl md:text-4xl text-paper mb-4 reveal"><?php echo esc_html( $title ); ?></h1>
			<?php if ( '' !== $lead ) : ?>
				<p class="text-sm text-paper-dim leading-relaxed reveal max-w-2xl"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="px-5 md:px-8 pb-16">
		<div class="max-w-7xl mx-auto reveal">
			<div class="max-w-3xl mx-auto">
				<?php if ( ! empty( $cats ) ) : ?>
					<div class="tab-scroll flex border-b border-[color:var(--line)]" role="tablist" aria-label="<?php esc_attr_e( 'メニューカテゴリ', 'restaurant-ember' ); ?>">
						<?php foreach ( $cats as $index => $cat ) : ?>
							<?php
							if ( ! $cat instanceof WP_Term ) {
								continue;
							}
							$active = 0 === (int) $index;
							?>
							<button
								type="button"
								class="cat-tab<?php echo $active ? ' active' : ''; ?>"
								data-cat="<?php echo esc_attr( $cat->slug ); ?>"
								role="tab"
								aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
							>
								<?php echo esc_html( $cat->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<?php foreach ( $cats as $index => $cat ) : ?>
						<?php
						if ( ! $cat instanceof WP_Term ) {
							continue;
						}
						$panel_items = $items_by_slug[ $cat->slug ] ?? array();
						$hidden      = 0 !== (int) $index;
						?>
						<div
							class="menu-panel mt-2"
							data-menu-panel="<?php echo esc_attr( $cat->slug ); ?>"
							<?php echo $hidden ? ' hidden' : ''; ?>
						>
							<?php if ( empty( $panel_items ) ) : ?>
								<p class="text-sm text-paper-dim py-10"><?php esc_html_e( 'このカテゴリのメニューは準備中です。', 'restaurant-ember' ); ?></p>
							<?php else : ?>
								<?php foreach ( $panel_items as $menu_post ) : ?>
									<?php get_template_part( 'template-parts/row-menu', null, array( 'post' => $menu_post ) ); ?>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<p class="text-sm text-paper-dim"><?php esc_html_e( 'メニューカテゴリがまだありません。', 'restaurant-ember' ); ?></p>
				<?php endif; ?>

				<p class="text-xs text-paper-dim mt-8"><?php esc_html_e( '※お値段は税込み価格になります。', 'restaurant-ember' ); ?></p>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
