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
	 * Section: はじめにページ
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_hero',
		array(
			'title'       => __( 'はじめにページ', 'restaurant-ember' ),
			'description' => __( 'はじめにページのメインビジュアル・コピーを設定します。', 'restaurant-ember' ),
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
		'ember_hero_media_type',
		array(
			'default'           => ember_default( 'ember_hero_media_type' ),
			'sanitize_callback' => 'ember_sanitize_hero_media_type',
		)
	);
	$wp_customize->add_control(
		'ember_hero_media_type',
		array(
			'label'   => __( 'ヒーロー背景', 'restaurant-ember' ),
			'section' => 'ember_hero',
			'type'    => 'radio',
			'choices' => array(
				'video' => __( '動画', 'restaurant-ember' ),
				'image' => __( '画像', 'restaurant-ember' ),
			),
		)
	);

	$wp_customize->add_setting(
		'ember_hero_video',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'ember_hero_video',
			array(
				'label'           => __( 'ヒーロー動画（1920px × 1080px、MP4 / WebM、10MB 以下推奨）', 'restaurant-ember' ),
				'description'     => __( '未設定時はテーマ同梱の hero-default.mp4 / .webm を使います。', 'restaurant-ember' ),
				'section'         => 'ember_hero',
				'mime_type'       => 'video',
				'active_callback' => 'ember_customize_is_hero_video_media',
			)
		)
	);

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
				'label'           => __( 'ヒーロー画像（サイズ 2560px x 1600px 推奨）', 'restaurant-ember' ),
				'description'     => __( '未設定時はテーマ同梱の hero-default.webp を使います。', 'restaurant-ember' ),
				'section'         => 'ember_hero',
				'mime_type'       => 'image',
				'active_callback' => 'ember_customize_is_hero_image_media',
			)
		)
	);

	ember_customize_add(
		$wp_customize,
		'ember_hero',
		'ember_shop_noren_mark',
		array(
			'default'  => ember_default( 'ember_shop_noren_mark' ),
			'label'    => __( '先頭の暖簾文字', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		)
	);
	ember_customize_add_noren_duration(
		$wp_customize,
		'ember_hero',
		'ember_shop_noren_strip_duration',
		__( '先頭の暖簾・布が開く速さ（秒）デフォルト：4.5', 'restaurant-ember' )
	);
	ember_customize_add_noren_duration(
		$wp_customize,
		'ember_hero',
		'ember_shop_noren_mark_duration',
		__( '先頭の暖簾・文字が消える速さ（秒）デフォルト：3.0', 'restaurant-ember' )
	);
	ember_customize_add(
		$wp_customize,
		'ember_hero',
		'ember_shop_noren_mark_after_menu',
		array(
			'default'  => ember_default( 'ember_shop_noren_mark_after_menu' ),
			'label'    => __( 'おすすめ下の暖簾文字', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		)
	);
	ember_customize_add_noren_duration(
		$wp_customize,
		'ember_hero',
		'ember_shop_noren_after_menu_strip_duration',
		__( 'おすすめ下の暖簾・布が開く速さ（秒）デフォルト：4.5', 'restaurant-ember' )
	);
	ember_customize_add_noren_duration(
		$wp_customize,
		'ember_hero',
		'ember_shop_noren_after_menu_mark_duration',
		__( 'おすすめ下の暖簾・文字が消える速さ（秒）デフォルト：3.0', 'restaurant-ember' )
	);
	ember_customize_add(
		$wp_customize,
		'ember_hero',
		'ember_about_lead',
		array(
			'default'  => ember_default( 'ember_about_lead' ),
			'label'    => __( '「お店について」のリード文', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		)
	);
	ember_customize_add(
		$wp_customize,
		'ember_hero',
		'ember_about_body',
		array(
			'default'  => ember_default( 'ember_about_body' ),
			'label'    => __( '「お店について」の本文（改行可・空行で段落）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		)
	);

	/* -----------------------------------------------------------------
	 * Section: お店についてページ
	 * -----------------------------------------------------------------*/
	$wp_customize->add_section(
		'ember_about',
		array(
			'title'       => __( 'お店についてページ', 'restaurant-ember' ),
			'description' => __( 'お店についてページのメインビジュアル・コピーを設定します。', 'restaurant-ember' ),
			'priority'    => 36,
		)
	);

	$about_settings = array(
		'ember_about_eyebrow'                 => array(
			'default'  => ember_default( 'ember_about_eyebrow' ),
			'label'    => __( '小見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_title'                   => array(
			'default'  => ember_default( 'ember_about_title' ),
			'label'    => __( '見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_owner_label'             => array(
			'default'  => ember_default( 'ember_about_owner_label' ),
			'label'    => __( 'オーナー見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_owner_name'              => array(
			'default'  => ember_default( 'ember_about_owner_name' ),
			'label'    => __( 'オーナー名', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_owner_bio'               => array(
			'default'  => ember_default( 'ember_about_owner_bio' ),
			'label'    => __( 'オーナー紹介（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_history_label'           => array(
			'default'  => ember_default( 'ember_about_history_label' ),
			'label'    => __( '歴史見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_history'                 => array(
			'default'  => ember_default( 'ember_about_history' ),
			'label'    => __( '歴史（1行ごと「日付|できごと」）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_concept_eyebrow'         => array(
			'default'  => ember_default( 'ember_about_concept_eyebrow' ),
			'label'    => __( 'CONCEPT 小見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_concept_heading'         => array(
			'default'  => ember_default( 'ember_about_concept_heading' ),
			'label'    => __( 'CONCEPT 見出し（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_detail_business_title'   => array(
			'default'  => ember_default( 'ember_about_detail_business_title' ),
			'label'    => __( 'カード1 見出し（業態）', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_detail_business_body'    => array(
			'default'  => ember_default( 'ember_about_detail_business_body' ),
			'label'    => __( 'カード1 本文（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_detail_seats_title'      => array(
			'default'  => ember_default( 'ember_about_detail_seats_title' ),
			'label'    => __( 'カード2 見出し（席数）', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_detail_seats_body'       => array(
			'default'  => ember_default( 'ember_about_detail_seats_body' ),
			'label'    => __( 'カード2 本文（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_detail_hours_title'      => array(
			'default'  => ember_default( 'ember_about_detail_hours_title' ),
			'label'    => __( 'カード3 見出し（営業時間）', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_detail_hours_body'       => array(
			'default'  => ember_default( 'ember_about_detail_hours_body' ),
			'label'    => __( 'カード3 本文（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
		'ember_about_detail_facilities_title' => array(
			'default'  => ember_default( 'ember_about_detail_facilities_title' ),
			'label'    => __( 'カード4 見出し（設備）', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		),
		'ember_about_detail_facilities_body'  => array(
			'default'  => ember_default( 'ember_about_detail_facilities_body' ),
			'label'    => __( 'カード4 本文（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		),
	);
	foreach ( $about_settings as $id => $cfg ) {
		ember_customize_add( $wp_customize, 'ember_about', $id, $cfg );
	}

	ember_customize_add(
		$wp_customize,
		'ember_about',
		'ember_shop_noren_mark_about',
		array(
			'default'  => ember_default( 'ember_shop_noren_mark_about' ),
			'label'    => __( '暖簾文字', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		)
	);
	ember_customize_add_noren_duration(
		$wp_customize,
		'ember_about',
		'ember_shop_noren_about_strip_duration',
		__( '暖簾・布が開く速さ（秒）デフォルト：4.5', 'restaurant-ember' )
	);
	ember_customize_add_noren_duration(
		$wp_customize,
		'ember_about',
		'ember_shop_noren_about_mark_duration',
		__( '暖簾・文字が消える速さ（秒）デフォルト：3.0', 'restaurant-ember' )
	);

	ember_customize_add(
		$wp_customize,
		'ember_about',
		'ember_about_people_eyebrow',
		array(
			'default'  => ember_default( 'ember_about_people_eyebrow' ),
			'label'    => __( 'プロフィール小見出し', 'restaurant-ember' ),
			'type'     => 'text',
			'sanitize' => 'sanitize_text_field',
		)
	);
	ember_customize_add(
		$wp_customize,
		'ember_about',
		'ember_about_people_heading',
		array(
			'default'  => ember_default( 'ember_about_people_heading' ),
			'label'    => __( 'プロフィール見出し（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		)
	);
	ember_customize_add(
		$wp_customize,
		'ember_about',
		'ember_about_people_body',
		array(
			'default'  => ember_default( 'ember_about_people_body' ),
			'label'    => __( 'プロフィールサブ本文（改行可）', 'restaurant-ember' ),
			'type'     => 'textarea',
			'sanitize' => 'sanitize_textarea_field',
		)
	);

	/* 互換: 旧シングル画像（ギャラリー中央のフォールバック）。 */
	$wp_customize->add_setting(
		'ember_about_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);

	$gallery_labels = array(
		0 => __( 'ギャラリー中央（大）', 'restaurant-ember' ),
		1 => __( 'ギャラリー左上', 'restaurant-ember' ),
		2 => __( 'ギャラリー左下', 'restaurant-ember' ),
		3 => __( 'ギャラリー右上', 'restaurant-ember' ),
		4 => __( 'ギャラリー右下', 'restaurant-ember' ),
	);
	foreach ( $gallery_labels as $index => $label ) {
		$setting_id = 'ember_about_gallery_' . $index;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'     => $label,
					'section'   => 'ember_about',
					'mime_type' => 'image',
				)
			)
		);
	}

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
		'ember_shop_map_app_url'   => array(
			'default'  => ember_default( 'ember_shop_map_app_url' ),
			'label'    => __( '地図アプリ URL（空なら住所から自動生成）', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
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
			'description' => __( '予約モーダルから飛ばす外部予約サービスを設定します。電話は店舗情報のお問い合わせ欄に表示されます。', 'restaurant-ember' ),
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
		'ember_reserve_tabelog_url'   => array(
			'default'  => ember_default( 'ember_reserve_tabelog_url' ),
			'label'    => __( '食べログ URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_reserve_hotpepper_url' => array(
			'default'  => ember_default( 'ember_reserve_hotpepper_url' ),
			'label'    => __( 'HOT PEPPER グルメ URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_reserve_ikkyu_url'     => array(
			'default'  => ember_default( 'ember_reserve_ikkyu_url' ),
			'label'    => __( '一休.com URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
		),
		'ember_reserve_line_url'      => array(
			'default'  => ember_default( 'ember_reserve_line_url' ),
			'label'    => __( 'LINE URL', 'restaurant-ember' ),
			'type'     => 'url',
			'sanitize' => 'esc_url_raw',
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
 * サイト基本情報のカスタムロゴコントロール文言を調整する。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 */
function ember_customize_site_identity_logo( $wp_customize ) {
	$control = $wp_customize->get_control( 'custom_logo' );
	if ( ! $control ) {
		return;
	}

	$control->label       = ember_get_custom_logo_label();
	$control->description = ember_get_custom_logo_description();
}
add_action( 'customize_register', 'ember_customize_site_identity_logo', 20 );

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
 * 暖簾アニメ秒数の number コントロールを登録する。
 *
 * @param WP_Customize_Manager $wp_customize Manager。
 * @param string               $section      Section ID。
 * @param string               $setting_id   Setting ID。
 * @param string               $label        ラベル。
 */
function ember_customize_add_noren_duration( $wp_customize, $section, $setting_id, $label ) {
	$wp_customize->add_setting(
		$setting_id,
		array(
			'default'           => (float) ember_default( $setting_id ),
			'sanitize_callback' => 'ember_sanitize_noren_duration_setting',
		)
	);
	$wp_customize->add_control(
		$setting_id,
		array(
			'label'       => $label,
			'description' => __( '大きいほどゆっくりです。0.5〜10。', 'restaurant-ember' ),
			'section'     => $section,
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0.5,
				'max'  => 10,
				'step' => 0.1,
			),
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
 * ヒーロー動画 URL。アップロードがあればそれを使い、未設定時はテーマ同梱の webm / mp4。
 *
 * @return array{webm: string, mp4: string}
 */
function ember_get_hero_video_attrs() {
	$default_webm = esc_url( get_theme_file_uri( '/videos/hero-default.webm' ) );
	$default_mp4  = esc_url( get_theme_file_uri( '/videos/hero-default.mp4' ) );

	$attachment_id = absint( get_theme_mod( 'ember_hero_video', 0 ) );
	if ( $attachment_id && wp_attachment_is( 'video', $attachment_id ) ) {
		$url = wp_get_attachment_url( $attachment_id );
		if ( is_string( $url ) && '' !== $url ) {
			$mime = strtolower( (string) get_post_mime_type( $attachment_id ) );
			if ( 'video/webm' === $mime || str_ends_with( strtolower( $url ), '.webm' ) ) {
				return array(
					'webm' => esc_url( $url ),
					'mp4'  => '',
				);
			}
			return array(
				'webm' => '',
				'mp4'  => esc_url( $url ),
			);
		}
	}

	return array(
		'webm' => $default_webm,
		'mp4'  => $default_mp4,
	);
}

/**
 * カスタマイザー用: ヒーロー背景種類（未保存のプレビュー値も参照）。
 *
 * @param WP_Customize_Control|null $control コントロール。
 * @return string
 */
function ember_customize_get_hero_media_type( $control = null ) {
	if ( is_object( $control ) && isset( $control->manager ) && is_object( $control->manager ) ) {
		$setting = $control->manager->get_setting( 'ember_hero_media_type' );
		if ( $setting ) {
			return ember_sanitize_hero_media_type( $setting->value() );
		}
	}
	return ember_get_hero_media_type();
}

/**
 * カスタマイザー用: ヒーロー画像コントロールの表示可否。
 *
 * @param WP_Customize_Control|null $control コントロール。
 * @return bool
 */
function ember_customize_is_hero_image_media( $control = null ) {
	return 'image' === ember_customize_get_hero_media_type( $control );
}

/**
 * カスタマイザー用: ヒーロー動画コントロールの表示可否。
 *
 * @param WP_Customize_Control|null $control コントロール。
 * @return bool
 */
function ember_customize_is_hero_video_media( $control = null ) {
	return 'video' === ember_customize_get_hero_media_type( $control );
}

/**
 * お店について画像属性（ギャラリー中央。未設定時はテーマ同梱）。
 *
 * @return array{url: string, alt: string}
 */
function ember_get_about_image_attrs() {
	$gallery = ember_get_about_gallery_attrs();
	return isset( $gallery[0] ) ? $gallery[0] : array(
		'url' => esc_url( get_theme_file_uri( '/images/about_00.webp' ) ),
		'alt' => __( 'EMBER のお店について', 'restaurant-ember' ),
	);
}

/**
 * お店についてギャラリー画像（5枚）。インデックスは UI 参照どおり
 * 0=中央大 / 1=左上 / 2=左下 / 3=右上 / 4=右下。
 *
 * @return array<int, array{url: string, alt: string}>
 */
function ember_get_about_gallery_attrs() {
	$defaults = array(
		0 => '/images/about_00.webp',
		1 => '/images/about_01.webp',
		2 => '/images/about_02.webp',
		3 => '/images/about_03.webp',
		4 => '/images/about_04.webp',
	);
	$alt      = __( 'EMBER のお店について', 'restaurant-ember' );
	$out      = array();

	foreach ( $defaults as $index => $path ) {
		$attachment_id = (int) get_theme_mod( 'ember_about_gallery_' . $index, 0 );
		if ( 0 === $index && 0 === $attachment_id ) {
			$attachment_id = (int) get_theme_mod( 'ember_about_image', 0 );
		}
		$out[ $index ] = ember_get_image_attrs(
			$attachment_id,
			esc_url( get_theme_file_uri( $path ) ),
			$alt
		);
	}

	return $out;
}

/**
 * 歴史タイムラインをパースする（1行ごと「日付|できごと」）。
 *
 * @param string $raw 改行区切りテキスト。
 * @return array<int, array{date: string, title: string}>
 */
function ember_parse_about_history( $raw ) {
	$raw   = trim( (string) $raw );
	$items = array();
	if ( '' === $raw ) {
		return $items;
	}

	$lines = preg_split( "/\r\n|\r|\n/", $raw ) ?: array();
	foreach ( $lines as $line ) {
		$line = trim( (string) $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$date  = isset( $parts[0] ) ? $parts[0] : '';
		$title = isset( $parts[1] ) ? $parts[1] : '';
		if ( '' === $date && '' === $title ) {
			continue;
		}
		$items[] = array(
			'date'  => $date,
			'title' => $title,
		);
	}

	return $items;
}

/**
 * 歴史タイムライン（theme_mod）。
 *
 * @return array<int, array{date: string, title: string}>
 */
function ember_get_about_history_items() {
	return ember_parse_about_history( (string) ember_get_theme_mod( 'ember_about_history' ) );
}

/**
 * CONCEPT 詳細カード一覧。
 *
 * @return array<int, array{id: string, title: string, body: string}>
 */
function ember_get_about_detail_cards() {
	$defs = array(
		array(
			'id'    => 'business',
			'title' => 'ember_about_detail_business_title',
			'body'  => 'ember_about_detail_business_body',
		),
		array(
			'id'    => 'seats',
			'title' => 'ember_about_detail_seats_title',
			'body'  => 'ember_about_detail_seats_body',
		),
		array(
			'id'    => 'hours',
			'title' => 'ember_about_detail_hours_title',
			'body'  => 'ember_about_detail_hours_body',
		),
		array(
			'id'    => 'facilities',
			'title' => 'ember_about_detail_facilities_title',
			'body'  => 'ember_about_detail_facilities_body',
		),
	);

	$cards = array();
	foreach ( $defs as $def ) {
		$title = trim( (string) ember_get_theme_mod( $def['title'] ) );
		$body  = trim( (string) ember_get_theme_mod( $def['body'] ) );
		if ( '' === $title && '' === $body ) {
			continue;
		}
		$cards[] = array(
			'id'    => $def['id'],
			'title' => $title,
			'body'  => $body,
		);
	}

	return $cards;
}

/**
 * 地図アプリで開く URL。未設定時は住所から Google Maps 検索 URL を生成。
 *
 * @return string
 */
function ember_get_map_app_url() {
	$url = trim( (string) ember_get_theme_mod( 'ember_shop_map_app_url' ) );
	if ( '' !== $url ) {
		return $url;
	}

	$address = trim( (string) ember_get_theme_mod( 'ember_shop_address' ) );
	if ( '' === $address ) {
		return '';
	}

	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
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
