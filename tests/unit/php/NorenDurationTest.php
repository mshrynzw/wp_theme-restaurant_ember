<?php
/**
 * Tests for noren animation duration helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NorenDurationTest extends TestCase {
	protected function setUp(): void {
		ember_test_reset_theme_mods();
	}

	public function test_sanitize_keeps_valid_seconds(): void {
		self::assertSame(4.5, ember_sanitize_noren_duration(4.5));
		self::assertSame(3.0, ember_sanitize_noren_duration('3'));
		self::assertSame(2.6, ember_sanitize_noren_duration('2.56'));
	}

	public function test_sanitize_clamps_out_of_range_values(): void {
		self::assertSame(0.5, ember_sanitize_noren_duration(0));
		self::assertSame(0.5, ember_sanitize_noren_duration(-2));
		self::assertSame(10.0, ember_sanitize_noren_duration(99));
	}

	public function test_sanitize_uses_fallback_for_non_numeric(): void {
		self::assertSame(0.5, ember_sanitize_noren_duration('fast'));
		self::assertSame(4.5, ember_sanitize_noren_duration('fast', 4.5));
		self::assertSame(3.0, ember_sanitize_noren_duration(null, 3.0));
	}

	public function test_sanitize_setting_uses_default_for_setting_id(): void {
		$strip = (object) array('id' => 'ember_shop_noren_strip_duration');
		$mark  = (object) array('id' => 'ember_shop_noren_mark_duration');

		self::assertSame(4.5, ember_sanitize_noren_duration_setting('nope', $strip));
		self::assertSame(3.0, ember_sanitize_noren_duration_setting('nope', $mark));
		self::assertSame(6.0, ember_sanitize_noren_duration_setting('6', $strip));
	}

	public function test_format_css_seconds_trims_trailing_zero(): void {
		self::assertSame('4.5s', ember_format_css_seconds(4.5));
		self::assertSame('3s', ember_format_css_seconds(3.0));
		self::assertSame('0.5s', ember_format_css_seconds(0.5));
	}

	public function test_duration_style_uses_defaults_when_unset(): void {
		self::assertSame(
			'--noren-strip-duration:4.5s;--noren-mark-duration:3s;',
			ember_get_noren_duration_style('ember_shop_noren_strip_duration', 'ember_shop_noren_mark_duration')
		);
		self::assertSame(
			'--noren-strip-duration:4.5s;--noren-mark-duration:3s;',
			ember_get_noren_duration_style('ember_shop_noren_after_menu_strip_duration', 'ember_shop_noren_after_menu_mark_duration')
		);
		self::assertSame(
			'--noren-strip-duration:4.5s;--noren-mark-duration:3s;',
			ember_get_noren_duration_style('ember_shop_noren_about_strip_duration', 'ember_shop_noren_about_mark_duration')
		);
	}

	public function test_duration_style_uses_theme_mod_overrides_per_noren(): void {
		set_theme_mod('ember_shop_noren_strip_duration', '7.2');
		set_theme_mod('ember_shop_noren_mark_duration', '1.5');
		set_theme_mod('ember_shop_noren_after_menu_strip_duration', '5');
		set_theme_mod('ember_shop_noren_after_menu_mark_duration', '2.5');

		self::assertSame(
			'--noren-strip-duration:7.2s;--noren-mark-duration:1.5s;',
			ember_get_noren_duration_style('ember_shop_noren_strip_duration', 'ember_shop_noren_mark_duration')
		);
		self::assertSame(
			'--noren-strip-duration:5s;--noren-mark-duration:2.5s;',
			ember_get_noren_duration_style('ember_shop_noren_after_menu_strip_duration', 'ember_shop_noren_after_menu_mark_duration')
		);
	}

	public function test_duration_style_falls_back_when_theme_mod_is_invalid(): void {
		set_theme_mod('ember_shop_noren_about_strip_duration', 'fast');
		set_theme_mod('ember_shop_noren_about_mark_duration', 'slow');

		self::assertSame(
			'--noren-strip-duration:4.5s;--noren-mark-duration:3s;',
			ember_get_noren_duration_style('ember_shop_noren_about_strip_duration', 'ember_shop_noren_about_mark_duration')
		);
	}
}
