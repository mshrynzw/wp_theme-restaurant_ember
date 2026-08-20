<?php
/**
 * テーマ有効化時に固定ページ・表示設定を自動構成
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * 自動構成する固定ページ（スラッグ => タイトル・旧英語タイトル）。
 *
 * @return array<string, array{title: string, legacy: string[]}>
 */
function ember_get_setup_pages() {
	return array(
		'home'  => array(
			'title'  => _x( 'Home', 'auto page title', 'restaurant-ember' ),
			'legacy' => array(),
		),
		'news'  => array(
			'title'  => _x( 'お知らせ', 'auto page title', 'restaurant-ember' ),
			'legacy' => array( 'News' ),
		),
		'about' => array(
			'title'  => _x( 'お店について', 'auto page title', 'restaurant-ember' ),
			'legacy' => array( 'About' ),
		),
	);
}

/**
 * テーマ有効化時に Home / お知らせ / お店について を用意し、表示設定へ割り当てる。
 */
function ember_setup_pages_on_switch() {
	$pages = ember_get_setup_pages();

	$home_id  = ember_ensure_page( 'home', $pages['home']['title'] );
	$news_id  = ember_ensure_page( 'news', $pages['news']['title'] );
	$about_id = ember_ensure_page( 'about', $pages['about']['title'] );

	ember_relocalize_setup_page_titles();
	update_option( 'ember_setup_page_titles_ja', '1' );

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
 * 既存サイトの英語タイトル（About / News）を日本語へ一度だけ差し替える。
 */
function ember_maybe_relocalize_setup_page_titles() {
	if ( '1' === (string) get_option( 'ember_setup_page_titles_ja', '' ) ) {
		return;
	}

	$news  = get_page_by_path( 'news' );
	$about = get_page_by_path( 'about' );
	if ( ! $news instanceof WP_Post && ! $about instanceof WP_Post ) {
		return;
	}

	ember_relocalize_setup_page_titles();
	update_option( 'ember_setup_page_titles_ja', '1' );
}
add_action( 'init', 'ember_maybe_relocalize_setup_page_titles', 20 );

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
 * 自動作成時の英語タイトルだけを日本語へ差し替える。
 *
 * 運用者が付けた独自タイトルは上書きしない。
 */
function ember_relocalize_setup_page_titles() {
	foreach ( ember_get_setup_pages() as $slug => $def ) {
		ember_relocalize_page_title( $slug, $def['legacy'], $def['title'] );
	}
}

/**
 * 1ページ分のタイトル差し替え。
 *
 * @param string   $slug          ページスラッグ。
 * @param string[] $legacy_titles 差し替え対象の旧タイトル。
 * @param string   $desired_title 新しいタイトル。
 * @return int 対象ページの ID（未処理・失敗時は 0）。
 */
function ember_relocalize_page_title( $slug, $legacy_titles, $desired_title ) {
	$page = get_page_by_path( $slug );
	if ( ! $page instanceof WP_Post ) {
		return 0;
	}
	if ( ! ember_should_relocalize_page_title( $page->post_title, $legacy_titles, $desired_title ) ) {
		return (int) $page->ID;
	}

	$updated = wp_update_post(
		array(
			'ID'         => (int) $page->ID,
			'post_title' => $desired_title,
		)
	);

	return is_wp_error( $updated ) ? 0 : (int) $page->ID;
}

/**
 * 既存固定ページのタイトルを日本語へ差し替えてよいか。
 *
 * @param string   $current_title 現在のタイトル。
 * @param string[] $legacy_titles 差し替え対象の旧タイトル。
 * @param string   $desired_title 新しいタイトル。
 * @return bool
 */
function ember_should_relocalize_page_title( $current_title, $legacy_titles, $desired_title ) {
	$current_title = (string) $current_title;
	$desired_title = (string) $desired_title;
	if ( '' === $desired_title || $current_title === $desired_title ) {
		return false;
	}
	if ( ! is_array( $legacy_titles ) || array() === $legacy_titles ) {
		return false;
	}

	return in_array( $current_title, $legacy_titles, true );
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
