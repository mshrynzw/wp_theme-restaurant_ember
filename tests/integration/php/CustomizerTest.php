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

		$instagram = $wp_customize->get_setting( 'ember_sns_instagram_url' );
		self::assertNotNull( $instagram );
		self::assertSame( 'esc_url_raw', $instagram->sanitize_callback );

		$control = $wp_customize->get_control( 'ember_hero_eyebrow' );
		self::assertNotNull( $control );
		self::assertSame( 'ember_hero', $control->section );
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
}
