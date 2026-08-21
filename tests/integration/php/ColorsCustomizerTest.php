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

	public function test_customizer_registers_color_section_and_controls(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		self::assertNotNull( $wp_customize->get_section( 'ember_colors' ) );

		$presets_control = $wp_customize->get_control( 'ember_color_presets' );
		self::assertNotNull( $presets_control );
		self::assertInstanceOf( Ember_Customize_Color_Presets_Control::class, $presets_control );
		self::assertSame( 'ember_color_presets', $presets_control->type );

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
