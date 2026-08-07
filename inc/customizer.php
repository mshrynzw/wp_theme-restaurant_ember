<?php
/**
 * 外観 > カスタマイズ: ヒーロー・お店について・店舗情報・SNS・予約ほか
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * カスタマイザー登録。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function ember_customize_register( $wp_customize ) {
	/* -----------------------------------------------------------------
	 * Section: ヒーロー
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_hero',
		array(
			'title'       => __( 'フロント: ヒーロー', 'restaurant-ember' ),
			'description' => __( 'トップページ上部のメインビジュアル・コピーを設定します。', 'restaurant-ember' ),
			'priority'    => 35,
		)
	);

	$hero_settings = array(
		'ember_hero_eyebrow'   => array(
			'default'  => ember_default( 'ember_hero_eyebrow' ),
			'label'    => __( '小見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_hero_title'     => array(
			'default'  => ember_default( 'ember_hero_title' ),
			'label'    => __( '見出し（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_hero_subtitle'  => array(
			'default'  => ember_default( 'ember_hero_subtitle' ),
			'label'    => __( 'サブ本文（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_hero_cta_label' => array(
			'default'  => ember_default( 'ember_hero_cta_label' ),
			'label'    => __( 'CTA ラベル', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
	);
	foreach ( $hero_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_hero', $id, $cfg );
	}

	$wp_customize->add_setting(
		'ember_hero_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'ember_hero_image',
			array(
				'label'     => __( 'ヒーロー画像', 'restaurant-ember' ),
				'section'   => 'ember_hero',
				'mime_type' => 'image',
			)
		)
	);

	/* -----------------------------------------------------------------
	 * Section: お店について
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_about',
		array(
			'title'       => __( 'お店について', 'restaurant-ember' ),
			'description' => __( 'トップの ABOUT 抜粋やお店についてページで使う文言。', 'restaurant-ember' ),
			'priority'    => 36,
		)
	);

	$about_settings = array(
		'ember_about_eyebrow' => array(
			'default'  => ember_default( 'ember_about_eyebrow' ),
			'label'    => __( '小見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_title'   => array(
			'default'  => ember_default( 'ember_about_title' ),
			'label'    => __( '見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_lead'    => array(
			'default'  => ember_default( 'ember_about_lead' ),
			'label'    => __( 'リード文', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_body'    => array(
			'default'  => ember_default( 'ember_about_body' ),
			'label'    => __( '本文（改行可・空行で段落）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $about_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_about', $id, $cfg );
	}

	$wp_customize->add_setting(
		'ember_about_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'ember_about_image',
			array(
				'label'     => __( 'お店について画像', 'restaurant-ember' ),
				'section'   => 'ember_about',
				'mime_type' => 'image',
			)
		)
	);

	/* -----------------------------------------------------------------
	 * Section: 店舗情報
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_shop',
		array(
			'title'       => __( '店舗情報', 'restaurant-ember' ),
			'description' => __( 'フッター・ヒーロー脇・予約モーダルなどで使う店舗情報。', 'restaurant-ember' ),
			'priority'    => 37,
		)
	);

	$shop_settings = array(
		'ember_shop_address'       => array(
			'default'  => ember_default( 'ember_shop_address' ),
			'label'    => __( '住所（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_shop_phone'         => array(
			'default'  => ember_default( 'ember_shop_phone' ),
			'label'    => __( '電話番号（表示用）', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_shop_email'         => array(
			'default'  => ember_default( 'ember_shop_email' ),
			'label'    => __( 'メールアドレス', 'restaurant-ember' ),
			'type'     => 'email',
			'sanitize' => 'sanitize_email',
		),
		'ember_shop_hours'         => array(
			'default'  => ember_default( 'ember_shop_hours' ),
			'label'    => __( '営業時間（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_shop_holiday'       => array(
			'default'  => ember_default( 'ember_shop_holiday' ),
			'label'    => __( '定休日', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_shop_access'        => array(
			'default'  => ember_default( 'ember_shop_access' ),
			'label'    => __( 'アクセス（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_shop_map_embed_url' => array(
			'default'  => ember_default( 'ember_shop_map_embed_url' ),
			'label'    => __( 'Google マップ埋め込み URL（iframe の src）', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_shop_noren_mark'    => array(
			'default'  => ember_default( 'ember_shop_noren_mark' ),
			'label'    => __( '暖簾中央の文字', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
	);
	foreach ( $shop_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_shop', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: SNS
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_sns',
		array(
			'title'    => __( 'SNS', 'restaurant-ember' ),
			'priority' => 38,
		)
	);

	$sns_settings = array(
		'ember_sns_facebook_url'  => array(
			'default'  => ember_default( 'ember_sns_facebook_url' ),
			'label'    => 'Facebook URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_sns_x_url'         => array(
			'default'  => ember_default( 'ember_sns_x_url' ),
			'label'    => 'X (Twitter) URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_sns_instagram_url' => array(
			'default'  => ember_default( 'ember_sns_instagram_url' ),
			'label'    => 'Instagram URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_sns_youtube_url'   => array(
			'default'  => ember_default( 'ember_sns_youtube_url' ),
			'label'    => 'YouTube URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_sns_tiktok_url'    => array(
			'default'  => ember_default( 'ember_sns_tiktok_url' ),
			'label'    => 'TikTok URL',
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
	);
	foreach ( $sns_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_sns', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: 予約
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_reserve',
		array(
			'title'       => __( '予約', 'restaurant-ember' ),
			'description' => __( '予約モーダルから飛ばす外部予約サービス・電話を設定します。', 'restaurant-ember' ),
			'priority'    => 39,
		)
	);

	$reserve_settings = array(
		'ember_reserve_gurunavi_url'  => array(
			'default'  => ember_default( 'ember_reserve_gurunavi_url' ),
			'label'    => __( 'Rakuten ぐるなび URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_reserve_hotpepper_url' => array(
			'default'  => ember_default( 'ember_reserve_hotpepper_url' ),
			'label'    => __( 'ホットペッパーグルメ URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_reserve_line_url'      => array(
			'default'  => ember_default( 'ember_reserve_line_url' ),
			'label'    => __( 'LINE URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_reserve_tel'           => array(
			'default'  => ember_default( 'ember_reserve_tel' ),
			'label'    => __( '予約用電話（空なら店舗電話を使用）', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_reserve_subtitle'      => array(
			'default'  => ember_default( 'ember_reserve_subtitle' ),
			'label'    => __( '予約モーダル サブ文', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $reserve_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_reserve', $id, $cfg );
	}

	/* -----------------------------------------------------------------
	 * Section: フッター
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_footer',
		array(
			'title'    => __( 'フッター', 'restaurant-ember' ),
			'priority' => 40,
		)
	);

	ember_customize_add(
		$wp_customize,
		'ember_footer',
		'ember_footer_copyright',
		array(
			'default'  => ember_default( 'ember_footer_copyright' ),
			'label'    => __( 'コピーライト表記', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		)
	);

	/* -----------------------------------------------------------------
	 * Section: お品書きページ
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_menu_archive',
		array(
			'title'    => __( 'お品書きページ', 'restaurant-ember' ),
			'priority' => 41,
		)
	);

	$menu_archive_settings = array(
		'ember_menu_archive_eyebrow' => array(
			'default'  => ember_default( 'ember_menu_archive_eyebrow' ),
			'label'    => __( '小見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_menu_archive_title'   => array(
			'default'  => ember_default( 'ember_menu_archive_title' ),
			'label'    => __( '見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_menu_archive_lead'    => array(
			'default'  => ember_default( 'ember_menu_archive_lead' ),
			'label'    => __( 'リード文', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $menu_archive_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_menu_archive', $id, $cfg );
	}
}
add_action( 'customize_register', 'ember_customize_register' );

/**
 * 設定 + コントロールを一括登録するヘルパー。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 * @param string               $section      Section ID。
 * @param string               $setting_id   Setting ID。
 * @param array<string, mixed> $cfg          default / label / type / sanitize。
 */
function ember_customize_add( $wp_customize, $section, $setting_id, $cfg ) {
	$default  = isset( $cfg['default'] ) ? $cfg['default'] : '';
	$type     = isset( $cfg['type'] ) ? (string) $cfg['type'] : 'text';
	$label    = isset( $cfg['label'] ) ? (string) $cfg['label'] : $setting_id;
	$sanitize = isset( $cfg['sanitize'] ) && is_callable( $cfg['sanitize'] ) ? $cfg['sanitize'] : 'sanitize_text_field';

	$wp_customize->add_setting(
		$setting_id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
		)
	);
	$wp_customize->add_control(
		$setting_id,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}

/**
 * ヒーロー画像属性（未設定時はテーマ同梱デフォルト）。
 *
 * @return array{url: string, alt: string}
 */
function ember_get_hero_image_attrs() {
	$default_url = esc_url( get_theme_file_uri( '/images/hero-default.webp' ) );
	$default_alt = __( 'EMBER の店内イメージ', 'restaurant-ember' );
	return ember_get_image_attrs(
		(int) get_theme_mod( 'ember_hero_image', 0 ),
		$default_url,
		$default_alt
	);
}

/**
 * お店について画像属性。
 *
 * @return array{url: string, alt: string}
 */
function ember_get_about_image_attrs() {
	$default_url = esc_url( get_theme_file_uri( '/images/about-default.webp' ) );
	$default_alt = __( 'EMBER のお店について', 'restaurant-ember' );
	return ember_get_image_attrs(
		(int) get_theme_mod( 'ember_about_image', 0 ),
		$default_url,
		$default_alt
	);
}

/**
 * ヒーロー見出し HTML（改行を <br> に）。
 *
 * @return string
 */
function ember_get_hero_title_html() {
	return ember_text_with_breaks( (string) ember_get_theme_mod( 'ember_hero_title' ) );
}

/**
 * お店について本文 HTML（空行で段落分割）。
 *
 * @param string $raw 改行入り本文。
 * @return string
 */
function ember_format_about_body_html( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}

	$paragraphs = preg_split( "/\n\s*\n/", $raw ) ?: array();
	$html       = '';
	foreach ( $paragraphs as $paragraph ) {
		$paragraph = trim( $paragraph );
		if ( '' === $paragraph ) {
			continue;
		}
		$html .= '<p>' . nl2br( esc_html( $paragraph ) ) . '</p>';
	}
	return $html;
}

/**
 * お店について本文（theme_mod）。
 *
 * @return string
 */
function ember_get_about_body_html() {
	return ember_format_about_body_html( (string) ember_get_theme_mod( 'ember_about_body' ) );
}
