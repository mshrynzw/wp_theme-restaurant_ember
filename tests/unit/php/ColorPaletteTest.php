<?php
/**
 * Tests for color palette sanitize / CSS helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class ColorPaletteTest extends TestCase {
	protected function tearDown(): void {
		ember_test_reset_theme_mods();
		parent::tearDown();
	}

	public function test_default_palette_matches_role_definitions(): void {
		$palette = ember_get_default_color_palette();

		self::assertSame('#120e0c', $palette['void']);
		self::assertSame('#1c1512', $palette['panel']);
		self::assertSame('#241a15', $palette['panel_2']);
		self::assertSame('#e2571f', $palette['ember']);
		self::assertSame('#a63a15', $palette['ember_deep']);
		self::assertSame('#c79a3f', $palette['gold']);
		self::assertSame('#f2e7d8', $palette['paper']);
		self::assertSame('#a9998a', $palette['paper_dim']);
		self::assertCount(8, $palette);
	}

	public function test_sanitize_hex_falls_back_to_default(): void {
		self::assertSame('#1a1a1a', ember_sanitize_hex_color_value('', '#1a1a1a'));
		self::assertSame('#1a1a1a', ember_sanitize_hex_color_value('not-a-color', '#1a1a1a'));
		self::assertSame('#1a1a1a', ember_sanitize_hex_color_value(array(), '#1a1a1a'));
	}

	public function test_sanitize_hex_normalizes_short_and_long(): void {
		self::assertSame('#aabbcc', ember_sanitize_hex_color_value('#abc', '#000000'));
		self::assertSame('#abcdef', ember_sanitize_hex_color_value('#ABCDEF', '#000000'));
	}

	public function test_sanitize_palette_fills_missing_keys(): void {
		$palette = ember_sanitize_color_palette(array('paper' => '#112233'));

		self::assertSame('#112233', $palette['paper']);
		self::assertSame('#120e0c', $palette['void']);
		self::assertCount(count(ember_get_color_role_keys()), $palette);
	}

	public function test_sanitize_presets_rejects_invalid_and_limits_count(): void {
		$items = array();
		for ($i = 0; $i < 15; $i++) {
			$items[] = array(
				'id'     => 'preset_' . $i,
				'name'   => '候補 ' . $i,
				'colors' => array('paper' => '#123456'),
			);
		}
		$items[] = array('id' => '', 'name' => 'bad');
		$items[] = array('id' => 'dup', 'name' => 'first', 'colors' => array());
		$items[] = array('id' => 'dup', 'name' => 'second', 'colors' => array());

		$sanitized = ember_sanitize_color_presets($items);

		self::assertCount(ember_get_color_presets_max(), $sanitized);
		self::assertSame('preset_0', $sanitized[0]['id']);
		self::assertSame('#123456', $sanitized[0]['colors']['paper']);
	}

	public function test_sanitize_presets_accepts_json_string(): void {
		$json = json_encode(
			array(
				array(
					'id'     => 'p1',
					'name'   => 'マイパレット',
					'colors' => array('void' => '#ccddee'),
				),
			)
		);

		$sanitized = ember_sanitize_color_presets($json);

		self::assertCount(1, $sanitized);
		self::assertSame('p1', $sanitized[0]['id']);
		self::assertSame('#ccddee', $sanitized[0]['colors']['void']);
	}

	public function test_palette_css_empty_when_defaults(): void {
		self::assertSame('', ember_get_color_palette_css(ember_get_default_color_palette()));
	}

	public function test_palette_css_emits_custom_variables(): void {
		$palette          = ember_get_default_color_palette();
		$palette['paper'] = '#334455';
		$palette['void']  = '#aabbcc';

		$css = ember_get_color_palette_css($palette);

		self::assertStringContainsString('--color-paper: #334455', $css);
		self::assertStringContainsString('--color-bg-void: #aabbcc', $css);
		self::assertStringStartsWith(':root {', $css);
	}

	public function test_theme_colors_for_js_returns_enabled_flag(): void {
		$colors = ember_get_theme_colors_for_js();

		self::assertSame('1', $colors['enabled']);
		self::assertSame('0.55', $colors['density']);
		self::assertSame('0.5', $colors['opacity']);
		self::assertSame('0.17', $colors['riseSpeed']);
		self::assertSame('0.1', $colors['sway']);
		self::assertSame('0.25', $colors['fadeHeight']);
		self::assertSame('0.0005', $colors['baseWidth']);
		self::assertSame('1.8', $colors['topWidth']);
		self::assertSame('0.2', $colors['spreadPower']);
	}

	public function test_smoke_param_definitions_match_expected_defaults(): void {
		$defs = ember_get_smoke_param_definitions();

		self::assertSame('ember_smoke_density', $defs['density']['setting']);
		self::assertSame('ember_smoke_opacity', $defs['opacity']['setting']);
		self::assertSame(0.55, $defs['density']['default']);
		self::assertSame(0.5, $defs['opacity']['default']);
		self::assertSame(0.0, $defs['opacity']['min']);
		self::assertSame(1.0, $defs['opacity']['max']);
		self::assertSame(0.17, $defs['riseSpeed']['default']);
		self::assertSame(0.1, $defs['sway']['default']);
		self::assertSame(0.25, $defs['fadeHeight']['default']);
		self::assertSame(0.0005, $defs['baseWidth']['default']);
		self::assertSame(1.8, $defs['topWidth']['default']);
		self::assertSame(0.2, $defs['spreadPower']['default']);
		self::assertCount(8, $defs);
	}

	public function test_format_smoke_param_for_js_avoids_scientific_notation(): void {
		self::assertSame('0.0005', ember_format_smoke_param_for_js(0.0005));
		self::assertSame('0.55', ember_format_smoke_param_for_js(0.55));
		self::assertSame('1.8', ember_format_smoke_param_for_js(1.8));
	}

	public function test_sanitize_smoke_param_clamps_and_falls_back(): void {
		self::assertSame(0.7, ember_sanitize_smoke_param_value('0.7', 'density'));
		self::assertSame(0.2, ember_sanitize_smoke_param_value(-1, 'density'));
		self::assertSame(3.0, ember_sanitize_smoke_param_value(99, 'density'));
		self::assertSame(0.55, ember_sanitize_smoke_param_value('nope', 'density'));
		self::assertSame(0.4, ember_sanitize_smoke_param_value('0.4', 'opacity'));
		self::assertSame(0.0, ember_sanitize_smoke_param_value(-1, 'opacity'));
		self::assertSame(1.0, ember_sanitize_smoke_param_value(99, 'opacity'));
		self::assertSame(0.0, ember_sanitize_smoke_param_value(1, 'unknown'));
	}

	public function test_smoke_param_theme_mod_reaches_js_payload(): void {
		set_theme_mod(ember_get_smoke_param_setting_id('density'), 0.8);
		set_theme_mod(ember_get_smoke_param_setting_id('opacity'), 0.4);

		$params = ember_get_smoke_params();
		self::assertSame(0.8, $params['density']);
		self::assertSame(0.4, $params['opacity']);
		self::assertSame('0.8', ember_get_theme_colors_for_js()['density']);
		self::assertSame('0.4', ember_get_theme_colors_for_js()['opacity']);
	}

	public function test_sanitize_smoke_enabled(): void {
		self::assertTrue(ember_sanitize_smoke_enabled(true));
		self::assertTrue(ember_sanitize_smoke_enabled('1'));
		self::assertTrue(ember_sanitize_smoke_enabled('true'));
		self::assertTrue(ember_sanitize_smoke_enabled('on'));
		self::assertFalse(ember_sanitize_smoke_enabled(false));
		self::assertFalse(ember_sanitize_smoke_enabled('0'));
		self::assertFalse(ember_sanitize_smoke_enabled('false'));
		self::assertFalse(ember_sanitize_smoke_enabled('off'));
		self::assertFalse(ember_sanitize_smoke_enabled(''));
	}

	public function test_smoke_enabled_theme_mod_reaches_js_payload(): void {
		set_theme_mod(ember_get_smoke_enabled_setting_id(), false);

		self::assertFalse(ember_is_smoke_background_enabled());
		$colors = ember_get_theme_colors_for_js();
		self::assertSame('0', $colors['enabled']);

		remove_theme_mod(ember_get_smoke_enabled_setting_id());
		self::assertTrue(ember_is_smoke_background_enabled());
	}

	public function test_theme_mod_is_read_by_palette_helper(): void {
		set_theme_mod('ember_color_ember', '#224466');

		$palette = ember_get_color_palette();
		self::assertSame('#224466', $palette['ember']);
		self::assertStringContainsString('--color-ember: #224466', ember_get_color_palette_css());
	}

	public function test_builtin_presets_cover_all_roles(): void {
		$roles = ember_get_color_role_keys();
		foreach (ember_get_builtin_color_presets() as $key => $preset) {
			self::assertArrayHasKey('label', $preset, $key);
			self::assertArrayHasKey('colors', $preset, $key);
			foreach ($roles as $role) {
				self::assertArrayHasKey($role, $preset['colors'], $key . ':' . $role);
				self::assertMatchesRegularExpression(
					'/^#[0-9a-f]{6}$/',
					ember_normalize_hex_color($preset['colors'][$role]),
					$key . ':' . $role
				);
			}
		}
	}
}
