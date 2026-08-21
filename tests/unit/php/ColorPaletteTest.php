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
