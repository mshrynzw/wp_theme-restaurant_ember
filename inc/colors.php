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
 * 煙背景の有効フラグ設定 ID。
 *
 * @return string
 */
function ember_get_smoke_enabled_setting_id() {
	return 'ember_smoke_enabled';
}

/**
 * 煙背景の有効フラグをサニタイズする。
 *
 * @param mixed $value 入力値。
 * @return bool
 */
function ember_sanitize_smoke_enabled( $value ) {
	if ( is_bool( $value ) ) {
		return $value;
	}
	if ( is_string( $value ) ) {
		$normalized = strtolower( trim( $value ) );
		if ( in_array( $normalized, array( '0', 'false', 'off', 'no', '' ), true ) ) {
			return false;
		}
		if ( in_array( $normalized, array( '1', 'true', 'on', 'yes' ), true ) ) {
			return true;
		}
	}
	if ( is_int( $value ) || is_float( $value ) ) {
		return (bool) $value;
	}
	return (bool) $value;
}

/**
 * 煙背景が有効か。デフォルトは ON。
 *
 * @return bool
 */
function ember_is_smoke_background_enabled() {
	$raw = get_theme_mod( ember_get_smoke_enabled_setting_id(), true );
	return ember_sanitize_smoke_enabled( $raw );
}

/**
 * カスタマイザー用: 煙パラメータコントロールの表示可否。
 * 未保存のプレビュー値も manager 経由で参照する。
 *
 * @param WP_Customize_Control|null $control コントロール。
 * @return bool
 */
function ember_customize_is_smoke_background_enabled( $control = null ) {
	if ( is_object( $control ) && isset( $control->manager ) && is_object( $control->manager ) ) {
		$setting = $control->manager->get_setting( ember_get_smoke_enabled_setting_id() );
		if ( $setting ) {
			return ember_sanitize_smoke_enabled( $setting->value() );
		}
	}
	return ember_is_smoke_background_enabled();
}

/**
 * 煙パラメータ定義（カスタマイザー / localize の唯一の定義元）。
 *
 * @return array<string, array{setting: string, label: string, default: float, min: float, max: float, step: float}>
 */
function ember_get_smoke_param_definitions() {
	return array(
		'density'     => array(
			'setting' => 'ember_smoke_density',
			'label'   => __( '密度', 'restaurant-ember' ),
			'default' => 0.55,
			'min'     => 0.2,
			'max'     => 3.0,
			'step'    => 0.01,
		),
		'opacity'     => array(
			'setting' => 'ember_smoke_opacity',
			'label'   => __( '濃さ（不透明度）', 'restaurant-ember' ),
			'default' => 0.5,
			'min'     => 0.0,
			'max'     => 1.0,
			'step'    => 0.01,
		),
		'riseSpeed'   => array(
			'setting' => 'ember_smoke_rise_speed',
			'label'   => __( '上昇速度', 'restaurant-ember' ),
			'default' => 0.17,
			'min'     => 0.05,
			'max'     => 1.0,
			'step'    => 0.01,
		),
		'sway'        => array(
			'setting' => 'ember_smoke_sway',
			'label'   => __( '揺れ', 'restaurant-ember' ),
			'default' => 0.1,
			'min'     => 0.0,
			'max'     => 0.8,
			'step'    => 0.01,
		),
		'fadeHeight'  => array(
			'setting' => 'ember_smoke_fade_height',
			'label'   => __( '上部フェード', 'restaurant-ember' ),
			'default' => 0.25,
			'min'     => 0.2,
			'max'     => 0.95,
			'step'    => 0.01,
		),
		'baseWidth'   => array(
			'setting' => 'ember_smoke_base_width',
			'label'   => __( '下の幅', 'restaurant-ember' ),
			'default' => 0.0005,
			'min'     => 0.00001,
			'max'     => 0.6,
			'step'    => 0.00001,
		),
		'topWidth'    => array(
			'setting' => 'ember_smoke_top_width',
			'label'   => __( '上の幅', 'restaurant-ember' ),
			'default' => 1.8,
			'min'     => 0.4,
			'max'     => 2.0,
			'step'    => 0.01,
		),
		'spreadPower' => array(
			'setting' => 'ember_smoke_spread_power',
			'label'   => __( '広がり曲線', 'restaurant-ember' ),
			'default' => 0.2,
			'min'     => 0.2,
			'max'     => 2.5,
			'step'    => 0.01,
		),
	);
}

/**
 * 煙パラメータの theme_mod 設定 ID。
 *
 * @param string $key パラメータキー（density など）。
 * @return string
 */
function ember_get_smoke_param_setting_id( $key ) {
	$defs = ember_get_smoke_param_definitions();
	if ( isset( $defs[ $key ]['setting'] ) ) {
		return $defs[ $key ]['setting'];
	}
	return 'ember_smoke_' . sanitize_key( (string) $key );
}

/**
 * 煙パラメータ値を範囲内の float にサニタイズする。
 *
 * @param mixed  $value 入力値。
 * @param string $key   パラメータキー。
 * @return float
 */
function ember_sanitize_smoke_param_value( $value, $key ) {
	$defs = ember_get_smoke_param_definitions();
	if ( ! isset( $defs[ $key ] ) ) {
		return 0.0;
	}

	$meta    = $defs[ $key ];
	$default = (float) $meta['default'];
	if ( ! is_numeric( $value ) ) {
		return $default;
	}

	$number = (float) $value;
	$min    = (float) $meta['min'];
	$max    = (float) $meta['max'];
	if ( $number < $min ) {
		return $min;
	}
	if ( $number > $max ) {
		return $max;
	}
	return $number;
}

/**
 * 現在の煙パラメータを取得する。
 *
 * @return array<string, float>
 */
function ember_get_smoke_params() {
	$out = array();
	foreach ( ember_get_smoke_param_definitions() as $key => $meta ) {
		$raw         = get_theme_mod( $meta['setting'], $meta['default'] );
		$out[ $key ] = ember_sanitize_smoke_param_value( $raw, $key );
	}
	return $out;
}

/**
 * 煙パラメータを JS 向けの十進文字列にする（指数表記を避ける）。
 *
 * @param float $value 値。
 * @return string
 */
function ember_format_smoke_param_for_js( $value ) {
	$formatted = rtrim( rtrim( sprintf( '%.6F', (float) $value ), '0' ), '.' );
	return '' === $formatted || '-' === $formatted ? '0' : $formatted;
}

/**
 * フロント JS（WebGL 背景）向けの有効フラグと煙パラメータ。
 *
 * enabled は '1' / '0'（文字列）。wp_localize_script が bool を
 * "1" / "" に潰すため、明示的に '0' を渡して OFF を判別できるようにする。
 *
 * @return array<string, string>
 */
function ember_get_theme_colors_for_js() {
	$payload = array(
		'enabled' => ember_is_smoke_background_enabled() ? '1' : '0',
	);

	foreach ( ember_get_smoke_params() as $key => $value ) {
		$payload[ $key ] = ember_format_smoke_param_for_js( $value );
	}

	return $payload;
}

/**
 * カスタマイザーにカラーセクションを登録。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function ember_colors_customize_register( $wp_customize ) {
	require_once get_theme_file_path( '/inc/customize/class-ember-customize-color-presets-control.php' );
	require_once get_theme_file_path( '/inc/customize/class-ember-customize-checkbox-control.php' );
	require_once get_theme_file_path( '/inc/customize/class-ember-customize-smoke-reset-control.php' );

	$wp_customize->add_section(
		'ember_colors',
		array(
			'title'       => __( 'カラー', 'restaurant-ember' ),
			'description' => __( '背景色・文字色・アクセントを調整し、気に入った組み合わせをプリセットとして保存できます。煙背景の ON/OFF もここで切り替えられます。', 'restaurant-ember' ),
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

	$smoke_enabled_id = ember_get_smoke_enabled_setting_id();
	$wp_customize->add_setting(
		$smoke_enabled_id,
		array(
			'default'           => true,
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'ember_sanitize_smoke_enabled',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new Ember_Customize_Checkbox_Control(
			$wp_customize,
			$smoke_enabled_id,
			array(
				'label'       => __( '煙背景', 'restaurant-ember' ),
				'description' => __( 'OFF にすると3Dの煙の代わりに「ページ背景」だけが表示されます。', 'restaurant-ember' ),
				'section'     => 'ember_colors',
				'priority'    => 85,
			)
		)
	);

	$smoke_settings_map = array();
	$param_priority     = 86;
	foreach ( ember_get_smoke_param_definitions() as $key => $meta ) {
		$setting_id                 = $meta['setting'];
		$smoke_settings_map[ $key ] = $setting_id;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $meta['default'],
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => static function ( $value ) use ( $key ) {
					return ember_sanitize_smoke_param_value( $value, $key );
				},
				'transport'         => 'postMessage',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'type'            => 'number',
				'label'           => $meta['label'],
				'section'         => 'ember_colors',
				'priority'        => $param_priority,
				'input_attrs'     => array(
					'min'  => $meta['min'],
					'max'  => $meta['max'],
					'step' => $meta['step'],
				),
				'active_callback' => 'ember_customize_is_smoke_background_enabled',
			)
		);
		++$param_priority;
	}

	$wp_customize->add_control(
		new Ember_Customize_Smoke_Reset_Control(
			$wp_customize,
			'ember_smoke_params_reset',
			array(
				'label'           => __( '煙の見た目', 'restaurant-ember' ),
				'description'     => __( '密度などの数値を初期値に戻します。', 'restaurant-ember' ),
				'section'         => 'ember_colors',
				'priority'        => $param_priority,
				'settings'        => $smoke_settings_map,
				'active_callback' => 'ember_customize_is_smoke_background_enabled',
			)
		)
	);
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

	$smoke_params = array();
	foreach ( ember_get_smoke_param_definitions() as $key => $meta ) {
		$smoke_params[ $key ] = array(
			'setting' => $meta['setting'],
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
			'smokeParams'    => $smoke_params,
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

	$smoke_params = array();
	foreach ( ember_get_smoke_param_definitions() as $key => $meta ) {
		$smoke_params[ $key ] = array(
			'setting' => $meta['setting'],
			'default' => $meta['default'],
		);
	}

	wp_localize_script(
		'ember-customize-preview',
		'emberColorPreview',
		array(
			'roles'       => $roles,
			'smokeParams' => $smoke_params,
		)
	);
}
add_action( 'customize_preview_init', 'ember_colors_customize_preview_localize', 20 );
