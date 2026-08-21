<?php
/**
 * Integration tests for color customizer settings.
 *
 * @package restaurant-ember
 */

class ColorsCustomizerTest extends WP_UnitTestCase {
	public function tear_down(): void {
		foreach ( ember_get_color_role_keys() as $role ) {
			remove_theme_mod( ember_get_color_setting_id( $role ) );
		}
		remove_theme_mod( 'ember_color_presets' );
		remove_theme_mod( ember_get_smoke_enabled_setting_id() );
		foreach ( ember_get_smoke_param_definitions() as $meta ) {
			remove_theme_mod( $meta['setting'] );
		}
		parent::tear_down();
	}

	public function test_theme_mod_overrides_palette_and_css(): void {
		set_theme_mod( 'ember_color_paper', '#224466' );
		set_theme_mod( 'ember_color_void', '#ddeeff' );

		$palette = ember_get_color_palette();
		self::assertSame( '#224466', $palette['paper'] );
		self::assertSame( '#ddeeff', $palette['void'] );

		$css = ember_get_color_palette_css();
		self::assertStringContainsString( '--color-paper: #224466', $css );
		self::assertStringContainsString( '--color-bg-void: #ddeeff', $css );
	}

	public function test_invalid_theme_mod_falls_back_to_default(): void {
		set_theme_mod( 'ember_color_paper', 'nope' );

		$palette = ember_get_color_palette();
		self::assertSame( '#f2e7d8', $palette['paper'] );
	}

	public function test_saved_presets_round_trip(): void {
		set_theme_mod(
			'ember_color_presets',
			array(
				array(
					'id'     => 'my_preset',
					'name'   => '候補A',
					'colors' => array( 'paper' => '#101010' ),
				),
			)
		);

		$presets = ember_get_saved_color_presets();
		self::assertCount( 1, $presets );
		self::assertSame( 'my_preset', $presets[0]['id'] );
		self::assertSame( '候補A', $presets[0]['name'] );
		self::assertSame( '#101010', $presets[0]['colors']['paper'] );
		self::assertSame( '#120e0c', $presets[0]['colors']['void'] );
	}

	public function test_smoke_enabled_off_reaches_js_payload(): void {
		set_theme_mod( ember_get_smoke_enabled_setting_id(), false );

		self::assertFalse( ember_is_smoke_background_enabled() );
		$js = ember_get_theme_colors_for_js();
		self::assertSame( '0', $js['enabled'] );
	}

	public function test_smoke_param_theme_mod_reaches_js_payload(): void {
		set_theme_mod( ember_get_smoke_param_setting_id( 'density' ), 0.9 );
		set_theme_mod( ember_get_smoke_param_setting_id( 'opacity' ), 0.4 );

		self::assertSame( 0.9, ember_get_smoke_params()['density'] );
		self::assertSame( 0.4, ember_get_smoke_params()['opacity'] );
		self::assertSame( '0.9', ember_get_theme_colors_for_js()['density'] );
		self::assertSame( '0.4', ember_get_theme_colors_for_js()['opacity'] );
	}

	public function test_customize_smoke_params_hidden_when_disabled(): void {
		set_theme_mod( ember_get_smoke_enabled_setting_id(), false );
		self::assertFalse( ember_customize_is_smoke_background_enabled() );

		set_theme_mod( ember_get_smoke_enabled_setting_id(), true );
		self::assertTrue( ember_customize_is_smoke_background_enabled() );
	}

	public function test_customizer_registers_color_section_and_controls(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		self::assertNotNull( $wp_customize->get_section( 'ember_colors' ) );

		$presets_control = $wp_customize->get_control( 'ember_color_presets' );
		self::assertNotNull( $presets_control );
		self::assertInstanceOf( Ember_Customize_Color_Presets_Control::class, $presets_control );
		self::assertSame( 'ember_color_presets', $presets_control->type );

		$smoke_enabled_id      = ember_get_smoke_enabled_setting_id();
		$smoke_enabled_setting = $wp_customize->get_setting( $smoke_enabled_id );
		$smoke_enabled_control = $wp_customize->get_control( $smoke_enabled_id );
		self::assertNotNull( $smoke_enabled_setting );
		self::assertNotNull( $smoke_enabled_control );
		self::assertTrue( $smoke_enabled_setting->default );
		self::assertSame( 'refresh', $smoke_enabled_setting->transport );
		self::assertInstanceOf( Ember_Customize_Checkbox_Control::class, $smoke_enabled_control );
		self::assertSame( 'ember_checkbox', $smoke_enabled_control->type );
		self::assertSame( 'ember_colors', $smoke_enabled_control->section );

		foreach ( ember_get_smoke_param_definitions() as $key => $meta ) {
			$setting = $wp_customize->get_setting( $meta['setting'] );
			$control = $wp_customize->get_control( $meta['setting'] );
			self::assertNotNull( $setting, $meta['setting'] );
			self::assertNotNull( $control, $meta['setting'] );
			self::assertSame( 'postMessage', $setting->transport );
			self::assertSame( $meta['default'], $setting->default );
			self::assertSame( 'number', $control->type );
			self::assertSame( 'ember_colors', $control->section );
			self::assertSame( 'ember_customize_is_smoke_background_enabled', $control->active_callback );
		}

		$reset_control = $wp_customize->get_control( 'ember_smoke_params_reset' );
		self::assertNotNull( $reset_control );
		self::assertInstanceOf( Ember_Customize_Smoke_Reset_Control::class, $reset_control );
		self::assertSame( 'ember_smoke_reset', $reset_control->type );
		self::assertSame( 'ember_colors', $reset_control->section );
		self::assertSame( 'ember_customize_is_smoke_background_enabled', $reset_control->active_callback );

		foreach ( ember_get_color_role_keys() as $role ) {
			$setting_id = ember_get_color_setting_id( $role );
			$setting    = $wp_customize->get_setting( $setting_id );
			$control    = $wp_customize->get_control( $setting_id );

			self::assertNotNull( $setting, $setting_id );
			self::assertNotNull( $control, $setting_id );
			self::assertSame( 'postMessage', $setting->transport );
			self::assertSame( 'ember_colors', $control->section );
			self::assertInstanceOf( WP_Customize_Color_Control::class, $control );
		}
	}
}
