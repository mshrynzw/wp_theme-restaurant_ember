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
 * メニュー項目が現在ページかどうか（単体テスト対象の純粋ロジック）。
 *
 * @param array<int, string> $classes メニュー項目の CSS クラス。
 * @return bool
 */
function ember_nav_item_is_current( array $classes ) {
	$current_classes = array(
		'current-menu-item',
		'current-menu-ancestor',
		'current-menu-parent',
	);

	foreach ( $current_classes as $class ) {
		if ( in_array( $class, $classes, true ) ) {
			return true;
		}
	}

	return false;
}

/**
 * メニュー項目に子があるかどうか（単体テスト対象の純粋ロジック）。
 *
 * @param array<int, string> $classes メニュー項目の CSS クラス。
 * @return bool
 */
function ember_nav_item_has_children( array $classes ) {
	return in_array( 'menu-item-has-children', $classes, true );
}

/**
 * ナビ項目を包む要素名を返す。不要なら空文字。
 *
 * @param string $variant      'flat'（ヘッダー）または 'list'（フッター）。
 * @param int    $depth        深さ（0 がトップ）。
 * @param bool   $has_children 子項目があるか。
 * @return string 'div' | 'li' | ''
 */
function ember_nav_item_wrapper_tag( $variant, $depth, $has_children ) {
	$variant = ( 'list' === $variant ) ? 'list' : 'flat';
	$depth   = (int) $depth;

	if ( 'list' === $variant || $depth > 0 ) {
		return 'li';
	}

	if ( $has_children ) {
		return 'div';
	}

	return '';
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
 * カスタムロゴの推奨サイズ（カスタマイザー表示・add_theme_support で共用）。
 *
 * @return array{width: int, height: int}
 */
function ember_get_custom_logo_recommended_size() {
	return array(
		'width'  => 100,
		'height' => 32,
	);
}

/**
 * カスタマイザー「ロゴ」コントロールのラベル文言。
 *
 * @return string
 */
function ember_get_custom_logo_label() {
	$size = ember_get_custom_logo_recommended_size();

	return sprintf(
		/* translators: 1: recommended width in px, 2: recommended height in px */
		__( 'ロゴ（サイズ：%1$dpx × %2$dpx 推奨）', 'restaurant-ember' ),
		$size['width'],
		$size['height']
	);
}

/**
 * カスタマイザー「ロゴ」コントロールの説明文。
 *
 * @return string
 */
function ember_get_custom_logo_description() {
	return __( '背景透明の WebP または PNG を推奨します。ロゴを設定した場合、ヘッダーとフッターのサイト名は画像に置き換わります。', 'restaurant-ember' );
}

/**
 * サイトロゴの HTML を組み立てる（テスト可能な純粋ロジック）。
 *
 * @param array{site_name?: string, home_url?: string, image_html?: string} $context 表示コンテキスト。
 * @param array{variant?: string, link?: bool, wrapper_class?: string}      $args    表示オプション。
 * @return string
 */
function ember_build_site_logo_html( array $context, array $args = array() ) {
	$site_name  = (string) ( $context['site_name'] ?? '' );
	$home_url   = (string) ( $context['home_url'] ?? '/' );
	$image_html = (string) ( $context['image_html'] ?? '' );

	if ( '' === $site_name ) {
		$site_name = 'EMBER';
	}

	$variant       = isset( $args['variant'] ) ? (string) $args['variant'] : 'header';
	$wrapper_class = isset( $args['wrapper_class'] ) && '' !== (string) $args['wrapper_class']
		? (string) $args['wrapper_class']
		: ( 'footer' === $variant
			? 'f-logo text-2xl tracking-[0.18em] text-paper mb-4'
			: 'f-logo text-2xl tracking-[0.18em] text-paper' );
	$link = array_key_exists( 'link', $args )
		? (bool) $args['link']
		: ( 'header' === $variant );

	$inner_html = '' !== trim( $image_html ) ? $image_html : esc_html( $site_name );

	if ( $link ) {
		$aria_label = sprintf(
			/* translators: %s: site name */
			__( '%s トップへ', 'restaurant-ember' ),
			$site_name
		);

		return sprintf(
			'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s</a>',
			esc_url( $home_url ),
			esc_attr( $wrapper_class ),
			esc_attr( $aria_label ),
			$inner_html
		);
	}

	return sprintf(
		'<p class="%1$s">%2$s</p>',
		esc_attr( $wrapper_class ),
		$inner_html
	);
}

/**
 * ヘッダー / フッター向けにサイトロゴを出力する。
 *
 * @param array{variant?: string, link?: bool, wrapper_class?: string, image_class?: string} $args 表示オプション。
 */
function ember_render_site_logo( array $args = array() ) {
	$site_name   = (string) get_bloginfo( 'name', 'display' );
	$image_html  = '';
	$image_class = isset( $args['image_class'] ) && '' !== (string) $args['image_class']
		? (string) $args['image_class']
		: 'site-logo-image';
	$image_alt = '' === $site_name ? 'EMBER' : $site_name;

	if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $logo_id > 0 ) {
			$image_html = wp_get_attachment_image(
				$logo_id,
				'full',
				false,
				array(
					'class' => $image_class,
					'alt'   => $image_alt,
				)
			);
		}
	}

	$context = array(
		'site_name'  => $site_name,
		'home_url'   => (string) home_url( '/' ),
		'image_html' => is_string( $image_html ) ? $image_html : '',
	);

	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- ember_build_site_logo_html() escapes.
	echo ember_build_site_logo_html( $context, $args );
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
 * ヒーロー背景の種類を video / image に正規化する。
 *
 * @param mixed $value 入力値。
 * @return string
 */
function ember_sanitize_hero_media_type( $value ) {
	$value = is_string( $value ) ? $value : '';
	if ( 'image' === $value ) {
		return 'image';
	}
	return 'video';
}

/**
 * ヒーロー背景の種類。
 *
 * @return string
 */
function ember_get_hero_media_type() {
	return ember_sanitize_hero_media_type( ember_get_theme_mod( 'ember_hero_media_type' ) );
}

/**
 * 暖簾アニメーション秒数を 0.5〜10 に収める。
 *
 * @param mixed $value    入力値。
 * @param float $fallback 非数値のときの値。
 * @return float
 */
function ember_sanitize_noren_duration( $value, $fallback = 0.5 ) {
	if ( ! is_numeric( $value ) ) {
		$value = $fallback;
	}

	$seconds = (float) $value;
	if ( $seconds < 0.5 ) {
		return 0.5;
	}
	if ( $seconds > 10 ) {
		return 10.0;
	}

	return round( $seconds, 1 );
}

/**
 * カスタマイザー用: 設定キーのデフォルトをフォールバックにして秒数をサニタイズ。
 *
 * @param mixed       $value   入力値。
 * @param object|null $setting WP_Customize_Setting（id プロパティを参照）。
 * @return float
 */
function ember_sanitize_noren_duration_setting( $value, $setting = null ) {
	$fallback = 0.5;
	if ( is_object( $setting ) && isset( $setting->id ) ) {
		$default = ember_default( (string) $setting->id );
		if ( is_numeric( $default ) ) {
			$fallback = (float) $default;
		}
	}

	return ember_sanitize_noren_duration( $value, $fallback );
}

/**
 * 秒数を CSS の time 値にする（例: 4.5 → 4.5s、3 → 3s）。
 *
 * @param float $seconds 秒。
 * @return string
 */
function ember_format_css_seconds( $seconds ) {
	$formatted = number_format( (float) $seconds, 1, '.', '' );
	$formatted = rtrim( rtrim( $formatted, '0' ), '.' );
	if ( '' === $formatted ) {
		$formatted = '0';
	}

	return $formatted . 's';
}

/**
 * 暖簾アニメ秒数を設定キーから取得してサニタイズする。
 *
 * @param string $key 設定 ID。
 * @return float
 */
function ember_get_noren_duration_seconds( $key ) {
	$key = (string) $key;
	return ember_sanitize_noren_duration(
		ember_get_theme_mod( $key ),
		(float) ember_default( $key )
	);
}

/**
 * 1 枚の暖簾用インライン style（CSS カスタムプロパティ）。
 *
 * @param string $strip_key 布の秒数設定 ID。
 * @param string $mark_key  文字の秒数設定 ID。
 * @return string
 */
function ember_get_noren_duration_style( $strip_key, $mark_key ) {
	return sprintf(
		'--noren-strip-duration:%s;--noren-mark-duration:%s;',
		ember_format_css_seconds( ember_get_noren_duration_seconds( $strip_key ) ),
		ember_format_css_seconds( ember_get_noren_duration_seconds( $mark_key ) )
	);
}

/**
 * SNS ネットワークのラベル一覧（表示順: Facebook / X / Instagram / YouTube / TikTok）。
 *
 * 店舗カスタマイザーとスタッフ user_meta で共通利用する。
 *
 * @return array<string, string> network => label
 */
function ember_get_sns_networks() {
	return array(
		'facebook'  => 'Facebook',
		'x'         => 'X',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
	);
}

/**
 * network => url の連想配列から、空でない SNS リンク一覧を作る。
 *
 * @param array<string, string> $urls network => url。
 * @return array<int, array{network: string, label: string, url: string}>
 */
function ember_collect_sns_links( $urls ) {
	if ( ! is_array( $urls ) ) {
		return array();
	}

	$links = array();
	foreach ( ember_get_sns_networks() as $network => $label ) {
		$url = isset( $urls[ $network ] ) ? trim( (string) $urls[ $network ] ) : '';
		if ( '' === $url ) {
			continue;
		}
		$links[] = array(
			'network' => $network,
			'label'   => $label,
			'url'     => $url,
		);
	}
	return $links;
}

/**
 * 空でない店舗 SNS リンク一覧。
 *
 * @return array<int, array{network: string, label: string, url: string}>
 */
function ember_get_sns_links() {
	$urls = array();
	foreach ( array_keys( ember_get_sns_networks() ) as $network ) {
		$urls[ $network ] = (string) ember_get_theme_mod( 'ember_sns_' . $network . '_url' );
	}
	return ember_collect_sns_links( $urls );
}

/**
 * SNS ネットワーク → テーマ同梱 SVG ファイル名。
 *
 * @return array<string, string>
 */
function ember_get_sns_icon_files() {
	return array(
		'facebook'  => 'facebook-brands-solid-full.svg',
		'x'         => 'x-twitter-brands-solid-full.svg',
		'instagram' => 'instagram-brands-solid-full.svg',
		'youtube'   => 'youtube-brands-solid-full.svg',
		'tiktok'    => 'tiktok-brands-solid-full.svg',
	);
}

/**
 * SNS アイコンのインライン SVG（currentColor で .social-ico の色に追従）。
 *
 * @param string $network facebook / x / instagram / youtube / tiktok。
 * @param int    $size    表示サイズ（px）。
 * @return string 安全化された SVG HTML。未対応・ファイルなしは空文字。
 */
function ember_get_sns_icon_html( $network, $size = 14 ) {
	$files   = ember_get_sns_icon_files();
	$network = (string) $network;
	if ( ! isset( $files[ $network ] ) ) {
		return '';
	}

	$path = get_theme_file_path( '/images/' . $files[ $network ] );
	if ( ! is_readable( $path ) ) {
		return '';
	}

	$svg = file_get_contents( $path );
	if ( ! is_string( $svg ) || '' === trim( $svg ) ) {
		return '';
	}

	$svg  = preg_replace( '/<!--.*?-->/s', '', $svg ) ?? $svg;
	$size = max( 1, absint( $size ) );
	$svg  = preg_replace(
		'/<svg\b([^>]*)>/i',
		sprintf(
			'<svg$1 width="%1$d" height="%1$d" fill="currentColor" aria-hidden="true" focusable="false">',
			$size
		),
		$svg,
		1
	);
	if ( ! is_string( $svg ) ) {
		return '';
	}

	$allowed = array(
		'svg'  => array(
			'xmlns'       => true,
			'viewbox'     => true,
			'width'       => true,
			'height'      => true,
			'fill'        => true,
			'aria-hidden' => true,
			'focusable'   => true,
			'class'       => true,
			'role'        => true,
		),
		'path' => array(
			'd'    => true,
			'fill' => true,
		),
	);

	return wp_kses( $svg, $allowed );
}

/**
 * 空でない予約導線一覧（UI 参照順。電話ボタンは出さずお問い合わせ欄で案内）。
 *
 * @return array<int, array{id: string, label: string, url: string, type: string, icon: string, full_width: bool}>
 */
function ember_get_reserve_links() {
	$defs = array(
		array(
			'id'         => 'gurunavi',
			'key'        => 'ember_reserve_gurunavi_url',
			'label'      => __( 'Rakuten ぐるなび', 'restaurant-ember' ),
			'icon'       => 'logo_rakuten_gurunabi.webp',
			'full_width' => false,
		),
		array(
			'id'         => 'tabelog',
			'key'        => 'ember_reserve_tabelog_url',
			'label'      => __( '食べログ', 'restaurant-ember' ),
			'icon'       => 'logo_taberogu.webp',
			'full_width' => false,
		),
		array(
			'id'         => 'hotpepper',
			'key'        => 'ember_reserve_hotpepper_url',
			'label'      => __( 'HOT PEPPER グルメ', 'restaurant-ember' ),
			'icon'       => 'logo_hotpepper_gurume.webp',
			'full_width' => false,
		),
		array(
			'id'         => 'ikkyu',
			'key'        => 'ember_reserve_ikkyu_url',
			'label'      => __( '一休.com', 'restaurant-ember' ),
			'icon'       => 'logo_ikkyu_com.webp',
			'full_width' => false,
		),
		array(
			'id'         => 'line',
			'key'        => 'ember_reserve_line_url',
			'label'      => __( 'LINEで予約する', 'restaurant-ember' ),
			'icon'       => 'logo_line.webp',
			'full_width' => true,
		),
	);

	$links = array();
	foreach ( $defs as $def ) {
		$url = trim( (string) ember_get_theme_mod( $def['key'] ) );
		if ( '' === $url ) {
			continue;
		}
		$links[] = array(
			'id'         => $def['id'],
			'label'      => $def['label'],
			'url'        => $url,
			'type'       => 'url',
			'icon'       => $def['icon'],
			'full_width' => (bool) $def['full_width'],
		);
	}

	return $links;
}

/**
 * 予約導線アイコンの URL。
 *
 * @param string $filename images/ 配下のファイル名。
 * @return string
 */
function ember_get_reserve_icon_url( $filename ) {
	$filename = basename( (string) $filename );
	if ( '' === $filename ) {
		return '';
	}
	$path = get_theme_file_path( '/images/' . $filename );
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return esc_url( get_theme_file_uri( '/images/' . $filename ) );
}

/**
 * 検索結果用 WP_Query 引数を組み立てる。
 *
 * 該当（type）が空のときもカテゴリーを効かせる。お品書きは menu_category、
 * お知らせは category。両方を対象にするときは OR で見る。
 *
 * @param string $keyword 検索キーワード。
 * @param string $type    投稿タイプフィルタ（'' / menu / post）。
 * @param string $cat     カテゴリスラッグ。
 * @param string $tag     タグスラッグ。
 * @param int    $paged   ページ番号。
 * @return array<string, mixed>
 */
function ember_get_search_query_args( $keyword, $type = '', $cat = '', $tag = '', $paged = 1 ) {
	$keyword = (string) $keyword;
	$type    = (string) $type;
	$cat     = (string) $cat;
	$tag     = (string) $tag;
	$paged   = max( 1, (int) $paged );

	$query_args = array(
		'post_status'    => 'publish',
		's'              => $keyword,
		'posts_per_page' => 10,
		'paged'          => $paged,
	);

	if ( 'menu' === $type ) {
		$query_args['post_type'] = 'menu_item';
		$cat_taxonomies          = array( 'menu_category' );
	} elseif ( 'post' === $type ) {
		$query_args['post_type'] = 'post';
		$cat_taxonomies          = array( 'category' );
	} else {
		$query_args['post_type'] = array( 'post', 'menu_item' );
		$cat_taxonomies          = array( 'menu_category', 'category' );
	}

	if ( '' !== $cat ) {
		$clauses = array();
		foreach ( $cat_taxonomies as $taxonomy ) {
			$clauses[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $cat,
			);
		}
		if ( count( $clauses ) > 1 ) {
			$query_args['tax_query'] = array_merge( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array( 'relation' => 'OR' ),
				$clauses
			);
		} else {
			$query_args['tax_query'] = $clauses; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		}
	}

	if ( '' !== $tag ) {
		$query_args['tag'] = $tag;
	}

	return $query_args;
}

/**
 * 検索結果ページのフィルタ付き URL。
 *
 * 空の `s` を必ず付けて search.php に載せる。該当（type）は付けず「すべて」。
 *
 * @param array{cat?: string, tag?: string} $filters カテゴリ / タグのスラッグ。
 * @return string
 */
function ember_get_search_filter_url( $filters = array() ) {
	$filters = is_array( $filters ) ? $filters : array();
	$cat     = isset( $filters['cat'] ) ? sanitize_title( (string) $filters['cat'] ) : '';
	$tag     = isset( $filters['tag'] ) ? sanitize_title( (string) $filters['tag'] ) : '';

	$query = array( 's' => '' );
	if ( '' !== $cat ) {
		$query['cat'] = $cat;
	}
	if ( '' !== $tag ) {
		$query['tag'] = $tag;
	}

	return add_query_arg( $query, home_url( '/' ) );
}

/**
 * お知らせカテゴリの pill クラス（UI 参照の cat-news / cat-menu / cat-blog / cat-event）。
 *
 * @param WP_Term|null $term          カテゴリ。
 * @param string       $fallback_name タームがないときの表示名。
 * @return string
 */
function ember_get_news_cat_pill_class( $term = null, $fallback_name = '' ) {
	$slug = '';
	$name = (string) $fallback_name;
	if ( $term instanceof WP_Term ) {
		$slug = strtolower( (string) $term->slug );
		$name = (string) $term->name;
	}

	if ( in_array( $slug, array( 'menu', 'oshinagaki' ), true ) || 'お品書き' === $name ) {
		return 'cat-menu';
	}
	if ( in_array( $slug, array( 'blog', 'burogu' ), true ) || 'ブログ' === $name ) {
		return 'cat-blog';
	}
	if ( in_array( $slug, array( 'event', 'ibento' ), true ) || 'イベント' === $name ) {
		return 'cat-event';
	}

	return 'cat-news';
}

/**
 * お知らせ投稿に紐づくカテゴリ pill 一覧。未設定時は「お知らせ」1件。
 *
 * @param int $post_id 投稿 ID。
 * @return array<int, array{name: string, slug: string, class: string}>
 */
function ember_get_news_category_pills( $post_id ) {
	$post_id = absint( $post_id );
	$cats    = get_the_category( $post_id );
	$pills   = array();

	if ( is_array( $cats ) ) {
		foreach ( $cats as $cat ) {
			if ( ! $cat instanceof WP_Term ) {
				continue;
			}
			$name = (string) $cat->name;
			if ( '' === $name ) {
				continue;
			}
			$pills[] = array(
				'name'  => $name,
				'slug'  => (string) $cat->slug,
				'class' => ember_get_news_cat_pill_class( $cat, $name ),
			);
		}
	}

	if ( array() === $pills ) {
		$fallback_name = __( 'お知らせ', 'restaurant-ember' );
		$pills[]       = array(
			'name'  => $fallback_name,
			'slug'  => 'news',
			'class' => ember_get_news_cat_pill_class( null, $fallback_name ),
		);
	}

	return $pills;
}

/**
 * お知らせカード用の日時表示（例: 2026年08月10日 13:00）。
 *
 * @param int    $post_id 投稿 ID。
 * @param string $which   'created' | 'modified'。
 * @return string
 */
function ember_format_news_datetime( $post_id, $which = 'created' ) {
	$post_id = absint( $post_id );
	$format  = 'Y年m月d日 H:i';
	if ( 'modified' === $which ) {
		return (string) get_the_modified_date( $format, $post_id );
	}
	return (string) get_the_date( $format, $post_id );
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
			'ember_hero_media_type'         => 'video',
			// お店について.
			'ember_about_eyebrow'           => 'ABOUT',
			'ember_about_title'             => 'お店について',
			'ember_about_lead'              => 'THE OTHER SIDE — 灯りの向こう側',
			'ember_about_body'              => "格子越しに揺れる炎、低く響く声、湯気の匂い。\n\n扉を一枚くぐるだけで、街の喧騒はずいぶんと遠くなる。",
			'ember_about_owner_label'       => 'オーナー',
			'ember_about_owner_name'        => '鈴木一郎',
			'ember_about_owner_bio'         => "炭火と対話するように、その日いちばんの火加減を探る。\n「灯りの向こうに、少しの非日常を」が信条。",
			'ember_about_history_label'     => '歴史',
			'ember_about_history'           => "2013.06.01|オープン\n2018.03.14|現在の場所へ移転\n2022.11.02|個室・カウンターを増設しリニューアル\n2026.04.10|「異空間」をテーマに内装を一新",
			'ember_about_concept_eyebrow'   => 'CONCEPT',
			'ember_about_concept_heading'   => "庶民的な価格で、非日常な一夜を。\n暖簾の内と外で、時間の流れを変える酒場。",
			'ember_about_people_eyebrow'    => 'OUR PEOPLE',
			'ember_about_people_heading'    => '灯りを、囲む顔ぶれ。',
			'ember_about_people_body'       => '火を熾す者、酒を選ぶ者、客を迎える者。それぞれの手が、今夜という一夜をつくっている。',
			'ember_about_detail_business_title'   => '業態',
			'ember_about_detail_business_body'    => "炭火焼き居酒屋\nカウンター・個室あり",
			'ember_about_detail_seats_title'      => '席数',
			'ember_about_detail_seats_body'       => "全32席\nカウンター8・テーブル24／個室2部屋",
			'ember_about_detail_hours_title'      => '営業時間',
			'ember_about_detail_hours_body'       => "17:00〜24:00（L.O. 23:00）\n定休日：月曜日",
			'ember_about_detail_facilities_title' => '設備',
			'ember_about_detail_facilities_body'  => "全席禁煙・Wi-Fi完備\nお子様連れ可・個室完全禁煙",
			// 店舗情報.
			'ember_shop_address'            => '東京都新宿区◯◯町3丁目8-1',
			'ember_shop_phone'              => '03-XXXX-XXXX',
			'ember_shop_email'              => 'info@ember.example',
			'ember_shop_hours'              => '17:00 – 24:00（L.O. 23:00）',
			'ember_shop_holiday'            => '不定休',
			'ember_shop_access'             => '◯◯駅 東口より徒歩4分',
			'ember_shop_map_embed_url'      => '',
			'ember_shop_map_app_url'        => '',
			'ember_shop_noren_mark'                     => '炭 火 酒 場',
			'ember_shop_noren_strip_duration'            => '4.5',
			'ember_shop_noren_mark_duration'             => '3',
			'ember_shop_noren_mark_after_menu'          => '今 宵 も',
			'ember_shop_noren_after_menu_strip_duration' => '4.5',
			'ember_shop_noren_after_menu_mark_duration'  => '3',
			'ember_shop_noren_mark_about'               => '迎 え る 者',
			'ember_shop_noren_about_strip_duration'     => '4.5',
			'ember_shop_noren_about_mark_duration'      => '3',
			// SNS.
			'ember_sns_facebook_url'        => '',
			'ember_sns_x_url'               => '',
			'ember_sns_instagram_url'       => '',
			'ember_sns_youtube_url'         => '',
			'ember_sns_tiktok_url'          => '',
			// 予約.
			'ember_reserve_gurunavi_url'    => '',
			'ember_reserve_tabelog_url'     => '',
			'ember_reserve_hotpepper_url'   => '',
			'ember_reserve_ikkyu_url'       => '',
			'ember_reserve_line_url'        => '',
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
