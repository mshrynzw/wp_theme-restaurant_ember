<?php
/**
 * サイトカラー（背景・文字・アクセント）・プリセット・インライン CSS
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * カラーロール定義（setting サフィックス => メタ）。
 *
 * @return array<string, array{label: string, css: list<string>, default: string}>
 */
function ember_get_color_role_definitions() {
	return array(
		'void'       => array(
			'label'   => __( 'ページ背景', 'restaurant-ember' ),
			'css'     => array( '--color-bg-void' ),
			'default' => '#120e0c',
		),
		'panel'      => array(
			'label'   => __( 'カード・パネル背景', 'restaurant-ember' ),
			'css'     => array( '--color-bg-panel' ),
			'default' => '#1c1512',
		),
		'panel_2'    => array(
			'label'   => __( 'サブパネル背景', 'restaurant-ember' ),
			'css'     => array( '--color-bg-panel-2' ),
			'default' => '#241a15',
		),
		'ember'      => array(
			'label'   => __( 'アクセント（CTA・火花）', 'restaurant-ember' ),
			'css'     => array( '--color-ember' ),
			'default' => '#e2571f',
		),
		'ember_deep' => array(
			'label'   => __( 'アクセント（濃い）', 'restaurant-ember' ),
			'css'     => array( '--color-ember-deep' ),
			'default' => '#a63a15',
		),
		'gold'       => array(
			'label'   => __( 'ゴールド（枠・飾り）', 'restaurant-ember' ),
			'css'     => array( '--color-gold' ),
			'default' => '#c79a3f',
		),
		'paper'      => array(
			'label'   => __( '文字色（メイン）', 'restaurant-ember' ),
			'css'     => array( '--color-paper' ),
			'default' => '#f2e7d8',
		),
		'paper_dim'  => array(
			'label'   => __( '文字色（サブ）', 'restaurant-ember' ),
			'css'     => array( '--color-paper-dim' ),
			'default' => '#a9998a',
		),
	);
}

/**
 * カラー role キー一覧。
 *
 * @return list<string>
 */
function ember_get_color_role_keys() {
	return array_keys( ember_get_color_role_definitions() );
}

/**
 * theme_mod 設定 ID（例: ember_color_void）。
 *
 * @param string $role ロールキー。
 * @return string
 */
function ember_get_color_setting_id( $role ) {
	return 'ember_color_' . $role;
}

/**
 * デフォルトパレット（ロール => #rrggbb）。
 *
 * @return array<string, string>
 */
function ember_get_default_color_palette() {
	$palette = array();
	foreach ( ember_get_color_role_definitions() as $role => $meta ) {
		$palette[ $role ] = $meta['default'];
	}
	return $palette;
}

/**
 * 組み込みカラープリセット。
 *
 * @return array<string, array{label: string, colors: array<string, string>}>
 */
function ember_get_builtin_color_presets() {
	$default = ember_get_default_color_palette();

	return array(
		'default'        => array(
			'label'  => __( 'デフォルト', 'restaurant-ember' ),
			'colors' => $default,
		),
		'charcoal_warm'  => array(
			'label'  => __( '炭火', 'restaurant-ember' ),
			'colors' => array(
				'void'       => '#1a0e08',
				'panel'      => '#261610',
				'panel_2'    => '#321c14',
				'ember'      => '#ff6a2a',
				'ember_deep' => '#c44412',
				'gold'       => '#e0b45a',
				'paper'      => '#f7ead8',
				'paper_dim'  => '#c4a88c',
			),
		),
		'cool_night'     => array(
			'label'  => __( '夜', 'restaurant-ember' ),
			'colors' => array(
				'void'       => '#0c1014',
				'panel'      => '#151a20',
				'panel_2'    => '#1c232c',
				'ember'      => '#d45a3a',
				'ember_deep' => '#8a3020',
				'gold'       => '#8a9bb0',
				'paper'      => '#e8eef4',
				'paper_dim'  => '#8a96a4',
			),
		),
		'high_contrast'  => array(
			'label'  => __( 'ハイコントラスト', 'restaurant-ember' ),
			'colors' => array(
				'void'       => '#0a0807',
				'panel'      => '#161210',
				'panel_2'    => '#221c18',
				'ember'      => '#ff5a1f',
				'ember_deep' => '#cc3a0f',
				'gold'       => '#f0c050',
				'paper'      => '#fff8ee',
				'paper_dim'  => '#c8b8a8',
			),
		),
	);
}

/**
 * ユーザープリセットの最大件数。
 *
 * @return int
 */
function ember_get_color_presets_max() {
	return 12;
}

/**
 * Hex 色を正規化する。無効時は $default。
 *
 * @param mixed  $value   入力。
 * @param string $default フォールバック（#rrggbb）。
 * @return string
 */
function ember_sanitize_hex_color_value( $value, $default ) {
	$default = ember_normalize_hex_color( $default );
	if ( ! is_string( $value ) && ! is_numeric( $value ) ) {
		return $default;
	}

	$normalized = ember_normalize_hex_color( (string) $value );
	if ( '' === $normalized ) {
		return $default;
	}

	return $normalized;
}

/**
 * #rgb / #rrggbb を #rrggbb 小文字に正規化。失敗時は空文字。
 *
 * @param string $color 色文字列。
 * @return string
 */
function ember_normalize_hex_color( $color ) {
	$color = trim( (string) $color );
	if ( function_exists( 'sanitize_hex_color' ) ) {
		$sanitized = sanitize_hex_color( $color );
		if ( is_string( $sanitized ) && '' !== $sanitized ) {
			$color = $sanitized;
		} else {
			return '';
		}
	}

	if ( preg_match( '/^#([A-Fa-f0-9]{3})$/', $color, $m ) ) {
		$hex = $m[1];
		return strtolower(
			'#' . $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2]
		);
	}

	if ( preg_match( '/^#([A-Fa-f0-9]{6})$/', $color, $m ) ) {
		return '#' . strtolower( $m[1] );
	}

	return '';
}

/**
 * カスタマイザー用: ロール別サニタイズコールバックを返す。
 *
 * @param string $role ロールキー。
 * @return callable
 */
function ember_get_color_sanitize_callback( $role ) {
	return static function ( $value ) use ( $role ) {
		$defs    = ember_get_color_role_definitions();
		$default = isset( $defs[ $role ]['default'] ) ? $defs[ $role ]['default'] : '#000000';
		return ember_sanitize_hex_color_value( $value, $default );
	};
}

/**
 * パレット配列をサニタイズ（不明キー除去・欠損はデフォルト）。
 *
 * @param mixed $colors 入力。
 * @return array<string, string>
 */
function ember_sanitize_color_palette( $colors ) {
	$defaults = ember_get_default_color_palette();
	if ( ! is_array( $colors ) ) {
		return $defaults;
	}

	$out = array();
	foreach ( $defaults as $role => $default ) {
		$out[ $role ] = isset( $colors[ $role ] )
			? ember_sanitize_hex_color_value( $colors[ $role ], $default )
			: $default;
	}
	return $out;
}

/**
 * 保存済みユーザープリセット一覧のサニタイズ。
 *
 * @param mixed $value 配列または JSON 文字列。
 * @return list<array{id: string, name: string, colors: array<string, string>}>
 */
function ember_sanitize_color_presets( $value ) {
	if ( is_string( $value ) ) {
		$decoded = json_decode( $value, true );
		$value   = is_array( $decoded ) ? $decoded : array();
	}

	if ( ! is_array( $value ) ) {
		return array();
	}

	$max  = ember_get_color_presets_max();
	$out  = array();
	$seen = array();

	foreach ( $value as $item ) {
		if ( count( $out ) >= $max ) {
			break;
		}
		if ( ! is_array( $item ) ) {
			continue;
		}

		$id = isset( $item['id'] ) ? sanitize_key( (string) $item['id'] ) : '';
		if ( '' === $id || isset( $seen[ $id ] ) ) {
			continue;
		}

		$name = isset( $item['name'] ) ? sanitize_text_field( (string) $item['name'] ) : '';
		$name = function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 40 ) : substr( $name, 0, 40 );
		if ( '' === $name ) {
			continue;
		}

		$colors = isset( $item['colors'] ) ? $item['colors'] : array();
		$out[]  = array(
			'id'     => $id,
			'name'   => $name,
			'colors' => ember_sanitize_color_palette( $colors ),
		);
		$seen[ $id ] = true;
	}

	return $out;
}

/**
 * theme_mod から現在のパレットを取得。
 *
 * @return array<string, string>
 */
function ember_get_color_palette() {
	$defaults = ember_get_default_color_palette();
	$palette  = array();

	foreach ( $defaults as $role => $default ) {
		$setting_id       = ember_get_color_setting_id( $role );
		$raw              = get_theme_mod( $setting_id, $default );
		$palette[ $role ] = ember_sanitize_hex_color_value( $raw, $default );
	}

	return $palette;
}

/**
 * 保存済みユーザープリセットを取得。
 *
 * @return list<array{id: string, name: string, colors: array<string, string>}>
 */
function ember_get_saved_color_presets() {
	$raw = get_theme_mod( 'ember_color_presets', array() );
	return ember_sanitize_color_presets( $raw );
}

/**
 * パレット → :root の CSS 変数宣言。
 *
 * デフォルトと同一の場合は空文字を返し、インライン上書きを省略する。
 *
 * @param array<string, string>|null $palette 省略時は現在値。
 * @param bool                       $force   true ならデフォルトでも出力。
 * @return string
 */
function ember_get_color_palette_css( $palette = null, $force = false ) {
	if ( null === $palette ) {
		$palette = ember_get_color_palette();
	} else {
		$palette = ember_sanitize_color_palette( $palette );
	}

	$defaults = ember_get_default_color_palette();
	$defs     = ember_get_color_role_definitions();

	if ( ! $force && ! ember_color_palette_has_css_overrides( $palette, $defaults ) ) {
		return '';
	}

	$declarations = array();

	foreach ( $palette as $role => $hex ) {
		if ( ! isset( $defs[ $role ]['css'] ) || ! is_array( $defs[ $role ]['css'] ) || empty( $defs[ $role ]['css'] ) ) {
			continue;
		}
		foreach ( $defs[ $role ]['css'] as $css_var ) {
			$declarations[] = $css_var . ': ' . $hex;
		}
	}

	if ( empty( $declarations ) ) {
		return '';
	}

	return ':root { ' . implode( '; ', $declarations ) . '; }';
}

/**
 * CSS 変数対象ロールにデフォルトと異なる値があるか。
 *
 * @param array<string, string> $palette  現在パレット。
 * @param array<string, string> $defaults デフォルトパレット。
 * @return bool
 */
function ember_color_palette_has_css_overrides( $palette, $defaults ) {
	foreach ( ember_get_color_role_definitions() as $role => $meta ) {
		if ( empty( $meta['css'] ) || ! is_array( $meta['css'] ) ) {
			continue;
		}
		$current  = isset( $palette[ $role ] ) ? $palette[ $role ] : '';
		$expected = isset( $defaults[ $role ] ) ? $defaults[ $role ] : '';
		if ( $current !== $expected ) {
			return true;
		}
	}
	return false;
}

/**
 * カスタマイザーにカラーセクションを登録。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function ember_colors_customize_register( $wp_customize ) {
	require_once get_theme_file_path( '/inc/customize/class-ember-customize-color-presets-control.php' );

	$wp_customize->add_section(
		'ember_colors',
		array(
			'title'       => __( 'カラー', 'restaurant-ember' ),
			'description' => __( '背景色・文字色・アクセントを調整し、気に入った組み合わせをプリセットとして保存できます。', 'restaurant-ember' ),
			'priority'    => 32,
		)
	);

	$wp_customize->add_setting(
		'ember_color_presets',
		array(
			'default'           => array(),
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'ember_sanitize_color_presets',
			'transport'         => 'postMessage',
		)
	);

	$wp_customize->add_control(
		new Ember_Customize_Color_Presets_Control(
			$wp_customize,
			'ember_color_presets',
			array(
				'label'    => __( 'カラープリセット', 'restaurant-ember' ),
				'section'  => 'ember_colors',
				'priority' => 5,
			)
		)
	);

	$priority = 10;
	foreach ( ember_get_color_role_definitions() as $role => $meta ) {
		$setting_id = ember_get_color_setting_id( $role );
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $meta['default'],
				'sanitize_callback' => ember_get_color_sanitize_callback( $role ),
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'    => $meta['label'],
					'section'  => 'ember_colors',
					'priority' => $priority,
				)
			)
		);
		$priority += 10;
	}
}
add_action( 'customize_register', 'ember_colors_customize_register' );

/**
 * カスタマイザーコントロール用スクリプトへ色データを渡す。
 */
function ember_colors_customize_controls_enqueue() {
	$controls_js_path = get_theme_file_path( '/assets/js/customize-controls.js' );
	if ( ! file_exists( $controls_js_path ) ) {
		return;
	}

	wp_enqueue_script(
		'ember-customize-controls',
		get_theme_file_uri( '/assets/js/customize-controls.js' ),
		array( 'jquery', 'customize-controls' ),
		(string) filemtime( $controls_js_path ),
		true
	);

	$controls_css_path = get_theme_file_path( '/assets/css/customize-controls.css' );
	if ( file_exists( $controls_css_path ) ) {
		wp_enqueue_style(
			'ember-customize-controls',
			get_theme_file_uri( '/assets/css/customize-controls.css' ),
			array( 'customize-controls' ),
			(string) filemtime( $controls_css_path )
		);
	}

	$roles = array();
	foreach ( ember_get_color_role_definitions() as $role => $meta ) {
		$roles[ $role ] = array(
			'setting' => ember_get_color_setting_id( $role ),
			'css'     => $meta['css'],
			'default' => $meta['default'],
		);
	}

	wp_localize_script(
		'ember-customize-controls',
		'emberColorCustomize',
		array(
			'roles'          => $roles,
			'builtins'       => ember_get_builtin_color_presets(),
			'maxPresets'     => ember_get_color_presets_max(),
			'presetsSetting' => 'ember_color_presets',
			'i18n'           => array(
				'apply'           => __( '適用', 'restaurant-ember' ),
				'save'            => __( '現在の組み合わせを保存', 'restaurant-ember' ),
				'reset'           => __( '初期化に戻す', 'restaurant-ember' ),
				'delete'          => __( '選択中のプリセットを削除', 'restaurant-ember' ),
				'namePlaceholder' => __( 'プリセット名（例: 候補A）', 'restaurant-ember' ),
				'selectPreset'    => __( 'プリセットを選ぶ', 'restaurant-ember' ),
				'builtinGroup'    => __( '組み込み', 'restaurant-ember' ),
				'savedGroup'      => __( '保存済み', 'restaurant-ember' ),
				'nameRequired'    => __( 'プリセット名を入力してください。', 'restaurant-ember' ),
				'limitReached'    => __( '保存できるプリセットは最大 %d 件です。', 'restaurant-ember' ),
				'confirmDelete'   => __( 'このプリセットを削除しますか？', 'restaurant-ember' ),
				'confirmReset'    => __( 'すべての色を初期値に戻しますか？', 'restaurant-ember' ),
			),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'ember_colors_customize_controls_enqueue' );

/**
 * プレビュー用にカラーバインディングを渡す。
 */
function ember_colors_customize_preview_localize() {
	$preview_path = get_theme_file_path( '/assets/js/customize-preview.js' );
	if ( ! file_exists( $preview_path ) ) {
		return;
	}

	if ( ! wp_script_is( 'ember-customize-preview', 'enqueued' ) ) {
		wp_enqueue_script(
			'ember-customize-preview',
			get_theme_file_uri( '/assets/js/customize-preview.js' ),
			array( 'customize-preview', 'jquery' ),
			(string) filemtime( $preview_path ),
			true
		);
	}

	$roles = array();
	foreach ( ember_get_color_role_definitions() as $role => $meta ) {
		$roles[ $role ] = array(
			'setting' => ember_get_color_setting_id( $role ),
			'css'     => $meta['css'],
			'default' => $meta['default'],
		);
	}

	wp_localize_script(
		'ember-customize-preview',
		'emberColorPreview',
		array(
			'roles' => $roles,
		)
	);
}
add_action( 'customize_preview_init', 'ember_colors_customize_preview_localize', 20 );
