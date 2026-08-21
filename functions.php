<?php
/**
 * テーマ初期化エントリ
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

require_once get_theme_file_path( '/inc/helpers.php' );
require_once get_theme_file_path( '/inc/colors.php' );
require_once get_theme_file_path( '/inc/nav-menus.php' );
require_once get_theme_file_path( '/inc/enqueue.php' );
require_once get_theme_file_path( '/inc/customizer.php' );
require_once get_theme_file_path( '/inc/menu.php' );
require_once get_theme_file_path( '/inc/staff.php' );
require_once get_theme_file_path( '/inc/setup-pages.php' );

/**
 * テーマ機能の有効化。
 */
function ember_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	$logo_size = ember_get_custom_logo_recommended_size();
	add_theme_support(
		'custom-logo',
		array(
			'height'      => $logo_size['height'],
			'width'       => $logo_size['width'],
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	load_theme_textdomain( 'restaurant-ember', get_theme_file_path( '/languages' ) );

	register_nav_menus(
		array(
			'primary' => __( 'メインメニュー（ヘッダー）', 'restaurant-ember' ),
			'footer'  => __( 'フッターナビ', 'restaurant-ember' ),
		)
	);

	add_image_size( 'ember-menu-card', 800, 450, true );
	add_image_size( 'ember-news-card', 800, 450, true );
	add_image_size( 'ember-staff', 416, 416, true );
}
add_action( 'after_setup_theme', 'ember_setup' );

/**
 * NEWS 一覧（ブログ）は全件取得する（クライアント側フィルタ／ページネーション用）。
 *
 * @param WP_Query $query メインクエリ。
 */
function ember_set_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'ember_set_posts_per_page' );

/**
 * <body> に文脈クラスを追加。
 *
 * @param array<int, string> $classes クラス配列。
 * @return array<int, string>
 */
function ember_body_class( $classes ) {
	if ( ember_is_menu_context() ) {
		$classes[] = 'is-menu-context';
	}
	if ( ember_is_news_context() ) {
		$classes[] = 'is-news-context';
	}
	if ( ember_is_about_context() ) {
		$classes[] = 'is-about-context';
	}
	return $classes;
}
add_filter( 'body_class', 'ember_body_class' );
