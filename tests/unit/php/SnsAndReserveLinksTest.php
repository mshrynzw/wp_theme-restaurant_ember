<?php
/**
 * Tests for SNS / reserve link helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SnsAndReserveLinksTest extends TestCase {
	protected function setUp(): void {
		ember_test_reset_theme_mods();
	}

	public function test_sns_links_skip_empty_urls(): void {
		set_theme_mod('ember_sns_instagram_url', 'https://instagram.com/ember');
		set_theme_mod('ember_sns_x_url', '');

		$links = ember_get_sns_links();

		self::assertCount(1, $links);
		self::assertSame('instagram', $links[0]['network']);
		self::assertSame('https://instagram.com/ember', $links[0]['url']);
	}

	public function test_sns_icon_files_cover_supported_networks(): void {
		$files = ember_get_sns_icon_files();

		self::assertSame('facebook-brands-solid-full.svg', $files['facebook']);
		self::assertSame('x-twitter-brands-solid-full.svg', $files['x']);
		self::assertSame('instagram-brands-solid-full.svg', $files['instagram']);
		self::assertSame('youtube-brands-solid-full.svg', $files['youtube']);
		self::assertSame('tiktok-brands-solid-full.svg', $files['tiktok']);
	}

	public function test_sns_icon_html_inlines_svg_with_current_color(): void {
		$html = ember_get_sns_icon_html('facebook');

		self::assertStringContainsString('<svg', $html);
		self::assertStringContainsString('fill="currentColor"', $html);
		self::assertStringContainsString('aria-hidden="true"', $html);
		self::assertStringContainsString('<path', $html);
		self::assertStringNotContainsString('Font Awesome', $html);
	}

	public function test_sns_icon_html_returns_empty_for_unknown_network(): void {
		self::assertSame('', ember_get_sns_icon_html('unknown'));
	}

	public function test_reserve_links_include_tel_from_shop_phone_fallback(): void {
		set_theme_mod('ember_reserve_hotpepper_url', 'https://hotpepper.example/ember');
		set_theme_mod('ember_reserve_tel', '');
		set_theme_mod('ember_shop_phone', '03-1234-5678');

		$links = ember_get_reserve_links();

		self::assertCount(2, $links);
		self::assertSame('hotpepper', $links[0]['id']);
		self::assertSame('tel', $links[1]['id']);
		self::assertSame('tel:0312345678', $links[1]['url']);
		self::assertSame('tel', $links[1]['type']);
	}

	public function test_get_theme_mod_uses_default(): void {
		self::assertSame('ご予約', ember_get_theme_mod('ember_hero_cta_label'));
		set_theme_mod('ember_hero_cta_label', 'Reserve now');
		self::assertSame('Reserve now', ember_get_theme_mod('ember_hero_cta_label'));
	}
}
