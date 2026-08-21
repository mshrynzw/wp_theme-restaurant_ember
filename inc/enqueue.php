<?php
/**
 * CSS / JS / Google Fonts の読み込み
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * Google Fonts（UI 参照と同じ 3 書体）を登録のみ。実際の enqueue は CSS の依存として行う。
 */
function ember_register_google_fonts() {
	$font_url = add_query_arg(
		array(
			'family'  => implode(
				'&family=',
				array(
					rawurlencode( 'Cinzel:wght@500;600;700' ),
					rawurlencode( 'Shippori Mincho:wght@500;600;700' ),
					rawurlencode( 'Noto Sans JP:wght@300;400;500;600;700' ),
				)
			),
			'display' => 'swap',
		),
		'https://fonts.googleapis.com/css2'
	);
	wp_register_style( 'ember-google-fonts', $font_url, array(), null );
}
add_action( 'wp_enqueue_scripts', 'ember_register_google_fonts', 5 );

/**
 * Google Fonts に preconnect を入れる。
 *
 * @param array<int, mixed> $urls          リソース URL の配列。
 * @param string            $relation_type 関係タイプ。
 * @return array<int, mixed>
 */
function ember_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}
	if ( ! wp_style_is( 'ember-google-fonts', 'enqueued' ) ) {
		return $urls;
	}
	$urls[] = array(
		'href' => 'https://fonts.googleapis.com',
	);
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);
	return $urls;
}
add_filter( 'wp_resource_hints', 'ember_resource_hints', 10, 2 );

/**
 * Vite ビルド成果物（CSS / JS）を読み込む。
 */
function ember_enqueue_assets() {
	$css_path = get_theme_file_path( '/dist/css/app.css' );
	if ( file_exists( $css_path ) ) {
		wp_enqueue_style(
			'ember-app',
			get_theme_file_uri( '/dist/css/app.css' ),
			array( 'ember-google-fonts' ),
			(string) filemtime( $css_path )
		);
	} else {
		wp_enqueue_style( 'ember-google-fonts' );
	}

	if ( wp_style_is( 'ember-app', 'enqueued' ) && function_exists( 'ember_get_color_palette_css' ) ) {
		$color_css = ember_get_color_palette_css();
		if ( '' !== $color_css ) {
			wp_add_inline_style( 'ember-app', $color_css );
		}
	}

	$js_path = get_theme_file_path( '/dist/js/theme.js' );
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'ember-main',
			get_theme_file_uri( '/dist/js/theme.js' ),
			array(),
			(string) filemtime( $js_path ),
			true
		);
		if ( function_exists( 'ember_get_theme_colors_for_js' ) ) {
			wp_localize_script(
				'ember-main',
				'emberThemeColors',
				ember_get_theme_colors_for_js()
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ember_enqueue_assets', 20 );

/**
 * 出力タグに type="module" を付与（Vite の出力は ESM）。
 *
 * @param string $tag    スクリプトタグ。
 * @param string $handle ハンドル名。
 * @return string
 */
function ember_script_loader_tag( $tag, $handle ) {
	if ( 'ember-main' !== $handle ) {
		return $tag;
	}
	if ( false !== strpos( $tag, ' type=' ) ) {
		$replaced = preg_replace( '/ type=(["\']).*?\1/', ' type="module"', $tag );
		return is_string( $replaced ) ? $replaced : $tag;
	}
	return str_replace( '<script ', '<script type="module" ', $tag );
}
add_filter( 'script_loader_tag', 'ember_script_loader_tag', 10, 2 );
