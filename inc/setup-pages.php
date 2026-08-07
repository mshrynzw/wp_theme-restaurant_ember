<?php
/**
 * テーマ有効化時に固定ページ・表示設定を自動構成
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * テーマ有効化時に Home / News / About を用意し、表示設定へ割り当てる。
 */
function ember_setup_pages_on_switch() {
	$home_id  = ember_ensure_page( 'home', _x( 'Home', 'auto page title', 'restaurant-ember' ) );
	$news_id  = ember_ensure_page( 'news', _x( 'News', 'auto page title', 'restaurant-ember' ) );
	$about_id = ember_ensure_page( 'about', _x( 'About', 'auto page title', 'restaurant-ember' ) );

	if ( $about_id > 0 ) {
		ember_ensure_about_template( $about_id );
	}

	if ( $home_id > 0 ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $news_id > 0 ) {
		update_option( 'page_for_posts', $news_id );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ember_setup_pages_on_switch' );

/**
 * 指定スラッグの固定ページを取得（無ければ作成）し、その ID を返す。
 *
 * @param string $slug  ページスラッグ。
 * @param string $title ページ作成時のタイトル。
 * @return int 固定ページの ID（失敗時は 0）。
 */
function ember_ensure_page( $slug, $title ) {
	$existing = get_page_by_path( $slug );
	if ( $existing instanceof WP_Post ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_type'   => 'page',
		)
	);

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/**
 * about 固定ページに「お店について」テンプレートを割り当てる。
 *
 * テンプレート階層の page-about.php でも表示できるが、
 * 管理画面上でテンプレート選択が分かるよう明示的にセットする。
 *
 * @param int $page_id 固定ページ ID。
 */
function ember_ensure_about_template( $page_id ) {
	$page_id = absint( $page_id );
	if ( $page_id <= 0 ) {
		return;
	}
	$current = (string) get_post_meta( $page_id, '_wp_page_template', true );
	if ( 'page-about.php' === $current ) {
		return;
	}
	update_post_meta( $page_id, '_wp_page_template', 'page-about.php' );
}
