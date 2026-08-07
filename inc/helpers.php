<?php
/**
 * 共通ヘルパー関数（ナビ・店舗情報の取得・整形・デフォルト値）
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * ヘッダーナビ項目（はじめに / お店について / お品書き / お知らせ）。
 *
 * @return array<int, array{url: string, label: string, active: bool}>
 */
function ember_get_header_nav_items() {
	$home_url = home_url( '/' );

	$about_page = get_page_by_path( 'about' );
	$about_url  = $about_page instanceof WP_Post ? (string) get_permalink( $about_page ) : home_url( '/about/' );

	$menu_archive = get_post_type_archive_link( 'menu_item' );
	if ( ! is_string( $menu_archive ) || '' === $menu_archive ) {
		$menu_archive = home_url( '/menu/' );
	}

	$blog_url       = '';
	$page_for_posts = (int) get_option( 'page_for_posts' );
	if ( $page_for_posts > 0 ) {
		$blog_url = (string) get_permalink( $page_for_posts );
	}
	if ( '' === $blog_url ) {
		$blog_url = home_url( '/news/' );
	}

	return array(
		array(
			'url'    => $home_url,
			'label'  => __( 'はじめに', 'restaurant-ember' ),
			'active' => is_front_page(),
		),
		array(
			'url'    => $about_url,
			'label'  => __( 'お店について', 'restaurant-ember' ),
			'active' => ember_is_about_context(),
		),
		array(
			'url'    => $menu_archive,
			'label'  => __( 'お品書き', 'restaurant-ember' ),
			'active' => ember_is_menu_context(),
		),
		array(
			'url'    => $blog_url,
			'label'  => __( 'お知らせ', 'restaurant-ember' ),
			'active' => ember_is_news_context(),
		),
	);
}

/**
 * NEWS（投稿）系の表示中かを判定。
 *
 * @return bool
 */
function ember_is_news_context() {
	if ( is_singular( 'post' ) ) {
		return true;
	}
	if ( is_home() && ! is_front_page() ) {
		return true;
	}
	if ( is_category() || is_tag() || is_date() || is_author() ) {
		return true;
	}
	return false;
}

/**
 * MENU 系の表示中かを判定。
 *
 * @return bool
 */
function ember_is_menu_context() {
	if ( is_post_type_archive( 'menu_item' ) || is_singular( 'menu_item' ) ) {
		return true;
	}
	if ( is_tax( 'menu_category' ) ) {
		return true;
	}
	return false;
}

/**
 * お店について（about）系の表示中かを判定。
 *
 * @return bool
 */
function ember_is_about_context() {
	if ( is_page_template( 'page-about.php' ) ) {
		return true;
	}
	$queried = get_queried_object();
	if ( $queried instanceof WP_Post && 'about' === $queried->post_name ) {
		return true;
	}
	return false;
}

/**
 * 添付画像 ID から URL と alt を取得（未設定時はデフォルト）。
 *
 * @param int    $attachment_id 添付画像 ID。
 * @param string $default_url   未設定時の画像 URL。
 * @param string $default_alt   未設定時の代替テキスト。
 * @return array{url: string, alt: string}
 */
function ember_get_image_attrs( $attachment_id, $default_url, $default_alt ) {
	$attachment_id = absint( $attachment_id );

	if ( $attachment_id && wp_attachment_is_image( $attachment_id ) ) {
		$src = wp_get_attachment_image_url( $attachment_id, 'full' );
		if ( $src ) {
			$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
			if ( ! is_string( $alt ) || '' === $alt ) {
				$alt = $default_alt;
			}
			return array(
				'url' => $src,
				'alt' => $alt,
			);
		}
	}

	return array(
		'url' => $default_url,
		'alt' => $default_alt,
	);
}

/**
 * 電話番号を tel: リンク用に正規化（数字と + のみ残す）。
 *
 * @param string $raw 元の電話番号。
 * @return string
 */
function ember_normalize_tel( $raw ) {
	$raw = (string) $raw;
	return preg_replace( '/[^0-9+]/', '', $raw ) ?? '';
}

/**
 * 改行を保持した HTML（esc_html + nl2br）。
 *
 * @param string $raw 改行入り文字列。
 * @return string
 */
function ember_text_with_breaks( $raw ) {
	return nl2br( esc_html( (string) $raw ) );
}

/**
 * カスタマイザー設定をデフォルト付きで取得。
 *
 * @param string $key 設定 ID。
 * @return mixed
 */
function ember_get_theme_mod( $key ) {
	$key = (string) $key;
	return get_theme_mod( $key, ember_default( $key ) );
}

/**
 * 空でない SNS リンク一覧。
 *
 * @return array<int, array{network: string, label: string, url: string}>
 */
function ember_get_sns_links() {
	$map = array(
		'facebook'  => array(
			'key'   => 'ember_sns_facebook_url',
			'label' => 'Facebook',
		),
		'x'         => array(
			'key'   => 'ember_sns_x_url',
			'label' => 'X',
		),
		'instagram' => array(
			'key'   => 'ember_sns_instagram_url',
			'label' => 'Instagram',
		),
		'youtube'   => array(
			'key'   => 'ember_sns_youtube_url',
			'label' => 'YouTube',
		),
		'tiktok'    => array(
			'key'   => 'ember_sns_tiktok_url',
			'label' => 'TikTok',
		),
	);

	$links = array();
	foreach ( $map as $network => $cfg ) {
		$url = trim( (string) ember_get_theme_mod( $cfg['key'] ) );
		if ( '' === $url ) {
			continue;
		}
		$links[] = array(
			'network' => $network,
			'label'   => $cfg['label'],
			'url'     => $url,
		);
	}
	return $links;
}

/**
 * 空でない予約導線一覧。
 *
 * @return array<int, array{id: string, label: string, url: string, type: string}>
 */
function ember_get_reserve_links() {
	$defs = array(
		array(
			'id'    => 'gurunavi',
			'key'   => 'ember_reserve_gurunavi_url',
			'label' => __( 'Rakuten ぐるなび', 'restaurant-ember' ),
			'type'  => 'url',
		),
		array(
			'id'    => 'hotpepper',
			'key'   => 'ember_reserve_hotpepper_url',
			'label' => __( 'ホットペッパーグルメ', 'restaurant-ember' ),
			'type'  => 'url',
		),
		array(
			'id'    => 'line',
			'key'   => 'ember_reserve_line_url',
			'label' => __( 'LINE', 'restaurant-ember' ),
			'type'  => 'url',
		),
	);

	$links = array();
	foreach ( $defs as $def ) {
		$url = trim( (string) ember_get_theme_mod( $def['key'] ) );
		if ( '' === $url ) {
			continue;
		}
		$links[] = array(
			'id'    => $def['id'],
			'label' => $def['label'],
			'url'   => $url,
			'type'  => 'url',
		);
	}

	$tel = trim( (string) ember_get_theme_mod( 'ember_reserve_tel' ) );
	if ( '' === $tel ) {
		$tel = trim( (string) ember_get_theme_mod( 'ember_shop_phone' ) );
	}
	$tel_normalized = ember_normalize_tel( $tel );
	if ( '' !== $tel_normalized ) {
		$links[] = array(
			'id'    => 'tel',
			'label' => __( '電話で予約', 'restaurant-ember' ),
			'url'   => 'tel:' . $tel_normalized,
			'type'  => 'tel',
		);
	}

	return $links;
}

/**
 * カスタマイザー設定のデフォルト値（唯一の定義元）。
 *
 * @param string $key 設定 ID。
 * @return string デフォルト値（未定義キーは空文字）。
 */
function ember_default( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array(
			// ヒーロー.
			'ember_hero_eyebrow'            => 'IZAKAYA EMBER — SINCE 2016',
			'ember_hero_title'              => "灯りの先は、\n異空間。",
			'ember_hero_subtitle'           => "暖簾をくぐった先は、日常から切り離された酒場。\n炎の温もりが、夜をゆっくりとほぐしていく。",
			'ember_hero_cta_label'          => 'ご予約',
			// お店について.
			'ember_about_eyebrow'           => 'ABOUT',
			'ember_about_title'             => 'お店について',
			'ember_about_lead'              => 'THE OTHER SIDE — 灯りの向こう側',
			'ember_about_body'              => "格子越しに揺れる炎、低く響く声、湯気の匂い。\n\n扉を一枚くぐるだけで、街の喧騒はずいぶんと遠くなる。",
			// 店舗情報.
			'ember_shop_address'            => '東京都新宿区◯◯町3-8-1',
			'ember_shop_phone'              => '03-XXXX-XXXX',
			'ember_shop_email'              => 'info@ember.example',
			'ember_shop_hours'              => '17:00 – 24:00（L.O. 23:00）',
			'ember_shop_holiday'            => '不定休',
			'ember_shop_access'             => '',
			'ember_shop_map_embed_url'      => '',
			'ember_shop_noren_mark'         => '炭 火 酒 場',
			// SNS.
			'ember_sns_facebook_url'        => '',
			'ember_sns_x_url'               => '',
			'ember_sns_instagram_url'       => '',
			'ember_sns_youtube_url'         => '',
			'ember_sns_tiktok_url'          => '',
			// 予約.
			'ember_reserve_gurunavi_url'    => '',
			'ember_reserve_hotpepper_url'   => '',
			'ember_reserve_line_url'        => '',
			'ember_reserve_tel'             => '',
			'ember_reserve_subtitle'        => "ご予約は以下の方法からお選びください。\nはじめての方もお気軽にどうぞ。",
			// フッター.
			'ember_footer_copyright'        => '© ' . gmdate( 'Y' ) . ' EMBER. All rights reserved.',
			// お品書きアーカイブ.
			'ember_menu_archive_eyebrow'    => 'MENU',
			'ember_menu_archive_title'      => 'お品書き',
			'ember_menu_archive_lead'       => '炭火で炙った肴から、季節の日本酒まで。気になる一品を選ぶと、詳しい説明がご覧いただけます。',
		);
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}
