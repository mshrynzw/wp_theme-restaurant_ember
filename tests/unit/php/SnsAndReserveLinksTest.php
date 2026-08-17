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

	public function test_sns_networks_follow_footer_order(): void {
		self::assertSame(
			array('facebook', 'x', 'instagram', 'youtube', 'tiktok'),
			array_keys(ember_get_sns_networks())
		);
	}

	public function test_collect_sns_links_skips_empty_urls(): void {
		$links = ember_collect_sns_links(array(
			'facebook' => 'https://facebook.com/ember',
			'x' => '',
			'instagram' => 'https://instagram.com/ember',
			'youtube' => '   ',
			'tiktok' => 'https://tiktok.com/@ember',
		));

		self::assertSame(
			array('facebook', 'instagram', 'tiktok'),
			array_column($links, 'network')
		);
		self::assertSame('Facebook', $links[0]['label']);
		self::assertSame('https://tiktok.com/@ember', $links[2]['url']);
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

	public function test_reserve_links_follow_ui_order_without_tel_button(): void {
		set_theme_mod('ember_reserve_hotpepper_url', 'https://hotpepper.example/ember');
		set_theme_mod('ember_reserve_tabelog_url', 'https://tabelog.example/ember');
		set_theme_mod('ember_reserve_gurunavi_url', 'https://gurunavi.example/ember');
		set_theme_mod('ember_reserve_ikkyu_url', 'https://ikkyu.example/ember');
		set_theme_mod('ember_reserve_line_url', 'https://line.example/ember');
		set_theme_mod('ember_shop_phone', '03-1234-5678');

		$links = ember_get_reserve_links();

		self::assertCount(5, $links);
		self::assertSame(
			array('gurunavi', 'tabelog', 'hotpepper', 'ikkyu', 'line'),
			array_column($links, 'id')
		);
		self::assertSame('HOT PEPPER グルメ', $links[2]['label']);
		self::assertSame('LINEで予約する', $links[4]['label']);
		self::assertTrue($links[4]['full_width']);
		self::assertSame('logo_line.webp', $links[4]['icon']);
		self::assertNotContains('tel', array_column($links, 'id'));
	}

	public function test_reserve_icon_url_returns_theme_asset(): void {
		$url = ember_get_reserve_icon_url('logo_taberogu.webp');
		self::assertSame('https://example.test/theme/images/logo_taberogu.webp', $url);
		self::assertSame('', ember_get_reserve_icon_url('../evil.svg'));
	}

	public function test_get_theme_mod_uses_default(): void {
		self::assertSame('ご予約', ember_get_theme_mod('ember_hero_cta_label'));
		set_theme_mod('ember_hero_cta_label', 'Reserve now');
		self::assertSame('Reserve now', ember_get_theme_mod('ember_hero_cta_label'));
	}
}
