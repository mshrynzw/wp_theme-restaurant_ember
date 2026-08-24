<?php
/**
 * 外観 > メニュー とヘッダー / フッター / モバイルナビの連携
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * 1段のサブメニューに対応した Walker。
 *
 * ヘッダー（flat）はトップを <a> または <div class="nav-item"> で出力し、
 * フッター（list）は <li> の入れ子リストにする。
 */
class Ember_Nav_Menu_Walker extends Walker_Nav_Menu {
	/**
	 * @var string 'flat' | 'list'
	 */
	public $ember_variant = 'flat';

	/**
	 * start_el で開けたラッパーの閉じタグ。end_el 時点の has_children は子の値に上書きされるためスタックで持つ。
	 *
	 * @var array<int, string>
	 */
	private $ember_close_tags = array();

	/**
	 * @param string $variant 'flat' または 'list'。
	 */
	public function __construct( $variant = 'flat' ) {
		$this->ember_variant = ( 'list' === $variant ) ? 'list' : 'flat';
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		unset( $depth, $args );
		$output .= '<ul class="sub-menu">';
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		unset( $depth, $args );
		$output .= '</ul>';
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param WP_Post  $item   メニュー項目。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 * @param int      $id     項目 ID。
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		unset( $id );

		if ( ! $item instanceof WP_Post ) {
			$this->ember_close_tags[] = '';
			return;
		}

		$url   = ! empty( $item->url ) ? (string) $item->url : '';
		$title = (string) $item->title;
		if ( '' === $url || '' === $title ) {
			$this->ember_close_tags[] = '';
			return;
		}

		$depth        = (int) $depth;
		$has_children = (bool) $this->has_children;
		$wrapper_tag  = ember_nav_item_wrapper_tag( $this->ember_variant, $depth, $has_children );

		if ( '' !== $wrapper_tag ) {
			$wrapper_class = $has_children ? ' class="nav-item nav-item--has-children"' : '';
			$output       .= '<' . $wrapper_tag . $wrapper_class . '>';
			$this->ember_close_tags[] = '</' . $wrapper_tag . '>';
		} else {
			$this->ember_close_tags[] = '';
		}

		$is_current = ember_nav_item_is_current( (array) $item->classes );

		$atts           = array();
		$atts['href']   = $url;
		$atts['class']  = $is_current ? 'nav-link active' : 'nav-link';
		$atts['title']  = ! empty( $item->attr_title ) ? (string) $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? (string) $item->target : '';
		$atts['rel']    = ! empty( $item->xfn ) ? (string) $item->xfn : '';
		if ( $is_current ) {
			$atts['aria-current'] = 'page';
		}
		if ( $has_children ) {
			$atts['aria-haspopup'] = 'true';
			$atts['aria-expanded'] = 'false';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( '' === $value ) {
				continue;
			}
			if ( 'href' === $attr ) {
				$value = esc_url( $value );
			} else {
				$value = esc_attr( $value );
			}
			$attributes .= ' ' . $attr . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $title, $item->ID );
		$caret = $has_children ? '<span class="nav-caret" aria-hidden="true"></span>' : '';
		$output .= '<a' . $attributes . '>' . esc_html( $title ) . $caret . '</a>';
	}

	/**
	 * @param string   $output 出力バッファ。
	 * @param WP_Post  $item   メニュー項目。
	 * @param int      $depth  深さ。
	 * @param stdClass $args   wp_nav_menu 引数。
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		unset( $item, $depth, $args );

		$close = array_pop( $this->ember_close_tags );
		if ( is_string( $close ) && '' !== $close ) {
			$output .= $close;
		}
	}
}

/**
 * 表示に使うメニュー位置を決める。
 *
 * 希望位置に未割り当てなら、フッターは primary を流用する。
 *
 * @param string $preferred 希望する theme_location（primary / footer）。
 * @return string 使う location。未割り当てのときは空文字。
 */
function ember_resolve_nav_location( $preferred ) {
	$preferred = (string) $preferred;
	if ( has_nav_menu( $preferred ) ) {
		return $preferred;
	}
	if ( 'footer' === $preferred && has_nav_menu( 'primary' ) ) {
		return 'primary';
	}
	return '';
}

/**
 * 指定位置のナビを出力する。
 *
 * @param string $location theme_location。
 * @param string $variant  'flat'（ヘッダー）または 'list'（フッター）。
 */
function ember_render_nav( $location, $variant = 'flat' ) {
	$variant  = ( 'list' === $variant ) ? 'list' : 'flat';
	$resolved = ember_resolve_nav_location( (string) $location );

	if ( '' !== $resolved ) {
		wp_nav_menu(
			array(
				'theme_location' => $resolved,
				'container'      => false,
				'items_wrap'     => 'list' === $variant ? '<ul class="space-y-3 text-sm">%3$s</ul>' : '%3$s',
				'fallback_cb'    => false,
				'depth'          => 2,
				'walker'         => new Ember_Nav_Menu_Walker( $variant ),
			)
		);
		return;
	}

	if ( 'list' === $variant ) {
		ember_render_fallback_footer_nav();
		return;
	}

	ember_render_fallback_primary_nav();
}

/**
 * ヘッダー / モバイル向けナビ（<a class="nav-link">。子があればドロップダウン）。
 */
function ember_render_primary_nav() {
	ember_render_nav( 'primary', 'flat' );
}

/**
 * フッターサイトマップ向けナビ（<ul><li><a class="nav-link">）。
 */
function ember_render_footer_nav() {
	ember_render_nav( 'footer', 'list' );
}

/**
 * メニュー未割り当て時のヘッダーナビ（固定4項目）。
 */
function ember_render_fallback_primary_nav() {
	foreach ( ember_get_header_nav_items() as $item ) {
		ember_render_fallback_nav_link( $item );
	}
}

/**
 * メニュー未割り当て時のフッターナビ（固定4項目）。
 */
function ember_render_fallback_footer_nav() {
	echo '<ul class="space-y-3 text-sm">';
	foreach ( ember_get_header_nav_items() as $item ) {
		echo '<li>';
		ember_render_fallback_nav_link( $item );
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * フォールバック1項目の <a class="nav-link"> を出力する。
 *
 * @param array{url?: string, label?: string, active?: bool} $item ナビ項目。
 */
function ember_render_fallback_nav_link( $item ) {
	$url    = isset( $item['url'] ) ? (string) $item['url'] : '';
	$label  = isset( $item['label'] ) ? (string) $item['label'] : '';
	$active = ! empty( $item['active'] );
	if ( '' === $url || '' === $label ) {
		return;
	}

	printf(
		'<a href="%1$s" class="nav-link%2$s"%3$s>%4$s</a>',
		esc_url( $url ),
		$active ? ' active' : '',
		$active ? ' aria-current="page"' : '',
		esc_html( $label )
	);
}

/**
 * デフォルトで作成するナビメニュー名。
 *
 * @return string
 */
function ember_get_default_nav_menu_name() {
	return _x( 'メインナビ', 'default nav menu name', 'restaurant-ember' );
}

/**
 * 名前でナビメニューを取得（無ければ作成）し、term_id を返す。
 *
 * @param string $menu_name メニュー名。
 * @return int
 */
function ember_ensure_nav_menu( $menu_name ) {
	$menu_name = (string) $menu_name;
	if ( '' === $menu_name ) {
		return 0;
	}

	$menu = wp_get_nav_menu_object( $menu_name );
	if ( $menu && ! is_wp_error( $menu ) ) {
		return (int) $menu->term_id;
	}

	$menu_id = wp_create_nav_menu( $menu_name );
	return is_wp_error( $menu_id ) ? 0 : (int) $menu_id;
}

/**
 * デフォルトの4項目をメニューに追加（既に項目がある場合は何もしない）。
 *
 * @param int $menu_id nav_menu term_id。
 */
function ember_seed_default_nav_menu_items( $menu_id ) {
	$menu_id = (int) $menu_id;
	if ( $menu_id <= 0 ) {
		return;
	}

	$existing = wp_get_nav_menu_items( $menu_id );
	if ( is_array( $existing ) && count( $existing ) > 0 ) {
		return;
	}

	$position = 0;
	foreach ( ember_get_header_nav_items() as $item ) {
		$position += 10;
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'    => $item['label'],
				'menu-item-url'      => $item['url'],
				'menu-item-status'   => 'publish',
				'menu-item-position' => $position,
				'menu-item-type'     => 'custom',
			)
		);
	}
}

/**
 * テーマ有効化時にデフォルトメニューを作成し primary / footer に割り当てる。
 *
 * 既に primary が割り当て済みの場合は上書きしない。
 * メニューは1件だけ存在する場合は、そのメニューを自動割り当てする（既存サイト移行用）。
 */
function ember_setup_default_menus() {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		return;
	}

	$menus = wp_get_nav_menus();
	if ( is_array( $menus ) && 1 === count( $menus ) ) {
		$menu_id = (int) $menus[0]->term_id;
		if ( $menu_id > 0 ) {
			set_theme_mod(
				'nav_menu_locations',
				array(
					'primary' => $menu_id,
					'footer'  => $menu_id,
				)
			);
			return;
		}
	}

	$menu_id = ember_ensure_nav_menu( ember_get_default_nav_menu_name() );
	if ( $menu_id <= 0 ) {
		return;
	}

	ember_seed_default_nav_menu_items( $menu_id );

	set_theme_mod(
		'nav_menu_locations',
		array(
			'primary' => $menu_id,
			'footer'  => $menu_id,
		)
	);
}
add_action( 'after_switch_theme', 'ember_setup_default_menus', 20 );

/**
 * テーマ更新後も primary 未割り当てなら一度だけメニューを整備する。
 */
function ember_maybe_bootstrap_nav_menus() {
	ember_setup_default_menus();
}
add_action( 'init', 'ember_maybe_bootstrap_nav_menus', 20 );
