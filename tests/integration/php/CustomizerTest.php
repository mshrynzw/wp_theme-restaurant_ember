<?php
/**
 * Integration tests for customizer settings.
 *
 * @package restaurant-ember
 */

class CustomizerTest extends WP_UnitTestCase {
	public function tear_down(): void {
		remove_theme_mod( 'ember_shop_phone' );
		remove_theme_mod( 'ember_sns_instagram_url' );
		remove_theme_mod( 'ember_shop_noren_mark_after_menu' );
		remove_theme_mod( 'ember_shop_noren_mark_about' );
		remove_theme_mod( 'ember_hero_media_type' );
		remove_theme_mod( 'ember_hero_video' );
		parent::tear_down();
	}

	public function test_theme_mod_overrides_shop_phone(): void {
		set_theme_mod( 'ember_shop_phone', '03-9999-8888' );

		self::assertSame( '03-9999-8888', ember_get_theme_mod( 'ember_shop_phone' ) );
	}

	public function test_customizer_registers_core_settings_with_sanitize(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		$phone = $wp_customize->get_setting( 'ember_shop_phone' );
		self::assertNotNull( $phone );
		self::assertSame( ember_default( 'ember_shop_phone' ), $phone->default );
		self::assertSame( 'sanitize_text_field', $phone->sanitize_callback );

		$hero_image = $wp_customize->get_setting( 'ember_hero_image' );
		self::assertNotNull( $hero_image );
		self::assertSame( 'absint', $hero_image->sanitize_callback );

		$hero_media = $wp_customize->get_setting( 'ember_hero_media_type' );
		self::assertNotNull( $hero_media );
		self::assertSame( 'video', $hero_media->default );
		self::assertSame( 'ember_sanitize_hero_media_type', $hero_media->sanitize_callback );
		$hero_media_control = $wp_customize->get_control( 'ember_hero_media_type' );
		self::assertNotNull( $hero_media_control );
		self::assertSame( 'ember_hero', $hero_media_control->section );
		self::assertSame( 'radio', $hero_media_control->type );
		self::assertArrayHasKey( 'video', $hero_media_control->choices );
		self::assertArrayHasKey( 'image', $hero_media_control->choices );
		$hero_image_control = $wp_customize->get_control( 'ember_hero_image' );
		self::assertNotNull( $hero_image_control );
		self::assertSame( 'ember_customize_is_hero_image_media', $hero_image_control->active_callback );

		$hero_video = $wp_customize->get_setting( 'ember_hero_video' );
		self::assertNotNull( $hero_video );
		self::assertSame( 'absint', $hero_video->sanitize_callback );
		$hero_video_control = $wp_customize->get_control( 'ember_hero_video' );
		self::assertNotNull( $hero_video_control );
		self::assertSame( 'ember_customize_is_hero_video_media', $hero_video_control->active_callback );
		self::assertSame( 'video', $hero_video_control->mime_type );

		$instagram = $wp_customize->get_setting( 'ember_sns_instagram_url' );
		self::assertNotNull( $instagram );
		self::assertSame( 'esc_url_raw', $instagram->sanitize_callback );

		$control = $wp_customize->get_control( 'ember_hero_eyebrow' );
		self::assertNotNull( $control );
		self::assertSame( 'ember_hero', $control->section );
	}

	public function test_about_teaser_lead_and_body_controls_live_on_hero_section(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		$lead = $wp_customize->get_setting( 'ember_about_lead' );
		self::assertNotNull( $lead );
		self::assertSame( ember_default( 'ember_about_lead' ), $lead->default );
		self::assertSame( 'sanitize_textarea_field', $lead->sanitize_callback );
		$lead_control = $wp_customize->get_control( 'ember_about_lead' );
		self::assertNotNull( $lead_control );
		self::assertSame( 'ember_hero', $lead_control->section );
		self::assertSame( 'textarea', $lead_control->type );

		$body = $wp_customize->get_setting( 'ember_about_body' );
		self::assertNotNull( $body );
		self::assertSame( ember_default( 'ember_about_body' ), $body->default );
		self::assertSame( 'sanitize_textarea_field', $body->sanitize_callback );
		$body_control = $wp_customize->get_control( 'ember_about_body' );
		self::assertNotNull( $body_control );
		self::assertSame( 'ember_hero', $body_control->section );
		self::assertSame( 'textarea', $body_control->type );

		$title_control = $wp_customize->get_control( 'ember_about_title' );
		self::assertNotNull( $title_control );
		self::assertSame( 'ember_about', $title_control->section );
	}

	public function test_customizer_registers_about_gallery_owner_history_and_concept(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		for ( $i = 0; $i < 5; $i++ ) {
			$setting = $wp_customize->get_setting( 'ember_about_gallery_' . $i );
			self::assertNotNull( $setting, 'gallery setting ' . $i );
			self::assertSame( 'absint', $setting->sanitize_callback );
			self::assertNotNull( $wp_customize->get_control( 'ember_about_gallery_' . $i ) );
		}

		$owner = $wp_customize->get_setting( 'ember_about_owner_name' );
		self::assertNotNull( $owner );
		self::assertSame( ember_default( 'ember_about_owner_name' ), $owner->default );
		self::assertSame( 'sanitize_text_field', $owner->sanitize_callback );

		$history = $wp_customize->get_setting( 'ember_about_history' );
		self::assertNotNull( $history );
		self::assertSame( 'sanitize_textarea_field', $history->sanitize_callback );

		$people_eyebrow = $wp_customize->get_setting( 'ember_about_people_eyebrow' );
		self::assertNotNull( $people_eyebrow );
		self::assertSame( ember_default( 'ember_about_people_eyebrow' ), $people_eyebrow->default );
		self::assertSame( 'sanitize_text_field', $people_eyebrow->sanitize_callback );
		$people_eyebrow_control = $wp_customize->get_control( 'ember_about_people_eyebrow' );
		self::assertNotNull( $people_eyebrow_control );
		self::assertSame( 'ember_about', $people_eyebrow_control->section );
		self::assertSame( 'text', $people_eyebrow_control->type );

		$people_heading = $wp_customize->get_setting( 'ember_about_people_heading' );
		self::assertNotNull( $people_heading );
		self::assertSame( ember_default( 'ember_about_people_heading' ), $people_heading->default );
		self::assertSame( 'sanitize_textarea_field', $people_heading->sanitize_callback );
		$people_heading_control = $wp_customize->get_control( 'ember_about_people_heading' );
		self::assertNotNull( $people_heading_control );
		self::assertSame( 'ember_about', $people_heading_control->section );
		self::assertSame( 'textarea', $people_heading_control->type );

		$people_body = $wp_customize->get_setting( 'ember_about_people_body' );
		self::assertNotNull( $people_body );
		self::assertSame( ember_default( 'ember_about_people_body' ), $people_body->default );
		self::assertSame( 'sanitize_textarea_field', $people_body->sanitize_callback );
		$people_body_control = $wp_customize->get_control( 'ember_about_people_body' );
		self::assertNotNull( $people_body_control );
		self::assertSame( 'ember_about', $people_body_control->section );
		self::assertSame( 'textarea', $people_body_control->type );

		$business = $wp_customize->get_setting( 'ember_about_detail_business_body' );
		self::assertNotNull( $business );
		self::assertSame( 'sanitize_textarea_field', $business->sanitize_callback );

		$map_app = $wp_customize->get_setting( 'ember_shop_map_app_url' );
		self::assertNotNull( $map_app );
		self::assertSame( 'esc_url_raw', $map_app->sanitize_callback );
	}

	public function test_customizer_registers_reserve_tabelog_and_ikkyu_without_tel(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		$tabelog = $wp_customize->get_setting( 'ember_reserve_tabelog_url' );
		self::assertNotNull( $tabelog );
		self::assertSame( 'esc_url_raw', $tabelog->sanitize_callback );

		$ikkyu = $wp_customize->get_setting( 'ember_reserve_ikkyu_url' );
		self::assertNotNull( $ikkyu );
		self::assertSame( 'esc_url_raw', $ikkyu->sanitize_callback );

		self::assertNull( $wp_customize->get_setting( 'ember_reserve_tel' ) );
	}

	public function test_customizer_registers_noren_settings_on_page_sections(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		$hero_texts = array(
			'ember_shop_noren_mark',
			'ember_shop_noren_mark_after_menu',
		);
		foreach ( $hero_texts as $id ) {
			$setting = $wp_customize->get_setting( $id );
			self::assertNotNull( $setting, $id );
			self::assertSame( ember_default( $id ), $setting->default );
			self::assertSame( 'sanitize_text_field', $setting->sanitize_callback );

			$control = $wp_customize->get_control( $id );
			self::assertNotNull( $control, $id . ' control' );
			self::assertSame( 'ember_hero', $control->section );
			self::assertSame( 'text', $control->type );
		}

		$about_mark = $wp_customize->get_setting( 'ember_shop_noren_mark_about' );
		self::assertNotNull( $about_mark );
		self::assertSame( ember_default( 'ember_shop_noren_mark_about' ), $about_mark->default );
		self::assertSame( 'sanitize_text_field', $about_mark->sanitize_callback );
		$about_mark_control = $wp_customize->get_control( 'ember_shop_noren_mark_about' );
		self::assertNotNull( $about_mark_control );
		self::assertSame( 'ember_about', $about_mark_control->section );

		$durations = array(
			'ember_shop_noren_strip_duration'            => 'ember_hero',
			'ember_shop_noren_mark_duration'             => 'ember_hero',
			'ember_shop_noren_after_menu_strip_duration' => 'ember_hero',
			'ember_shop_noren_after_menu_mark_duration'  => 'ember_hero',
			'ember_shop_noren_about_strip_duration'      => 'ember_about',
			'ember_shop_noren_about_mark_duration'       => 'ember_about',
		);
		foreach ( $durations as $id => $section ) {
			$setting = $wp_customize->get_setting( $id );
			self::assertNotNull( $setting, $id );
			self::assertSame( (float) ember_default( $id ), (float) $setting->default );
			self::assertSame( 'ember_sanitize_noren_duration_setting', $setting->sanitize_callback );

			$control = $wp_customize->get_control( $id );
			self::assertNotNull( $control, $id . ' control' );
			self::assertSame( $section, $control->section );
			self::assertSame( 'number', $control->type );
		}
	}

	public function test_theme_mod_overrides_noren_mark_after_menu_and_about(): void {
		set_theme_mod( 'ember_shop_noren_mark_after_menu', '今 夜 も' );
		set_theme_mod( 'ember_shop_noren_mark_about', '迎 え 火' );

		self::assertSame( '今 夜 も', ember_get_theme_mod( 'ember_shop_noren_mark_after_menu' ) );
		self::assertSame( '迎 え 火', ember_get_theme_mod( 'ember_shop_noren_mark_about' ) );
	}
}
