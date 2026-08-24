<?php
/**
 * Tests for about page helpers (history / gallery / detail cards / map URL).
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class AboutHelpersTest extends TestCase {
	protected function setUp(): void {
		ember_test_reset_theme_mods();
	}

	public function test_parse_about_history_splits_date_and_title(): void {
		$items = ember_parse_about_history("2013.06.01|オープン\n2018.03.14|現在の場所へ移転\n\n");

		self::assertCount(2, $items);
		self::assertSame('2013.06.01', $items[0]['date']);
		self::assertSame('オープン', $items[0]['title']);
		self::assertSame('2018.03.14', $items[1]['date']);
		self::assertSame('現在の場所へ移転', $items[1]['title']);
	}

	public function test_parse_about_history_skips_empty_and_allows_title_only_separator(): void {
		$items = ember_parse_about_history("|タイトルのみ\n日付のみ");

		self::assertCount(2, $items);
		self::assertSame('', $items[0]['date']);
		self::assertSame('タイトルのみ', $items[0]['title']);
		self::assertSame('日付のみ', $items[1]['date']);
		self::assertSame('', $items[1]['title']);
	}

	public function test_get_about_history_items_uses_default(): void {
		$items = ember_get_about_history_items();

		self::assertGreaterThanOrEqual(4, count($items));
		self::assertSame('2013.06.01', $items[0]['date']);
		self::assertSame('オープン', $items[0]['title']);
	}

	public function test_get_about_gallery_attrs_defaults_to_theme_images(): void {
		$gallery = ember_get_about_gallery_attrs();

		self::assertCount(5, $gallery);
		self::assertSame('https://example.test/theme/images/about_00.webp', $gallery[0]['url']);
		self::assertSame('https://example.test/theme/images/about_01.webp', $gallery[1]['url']);
		self::assertSame('https://example.test/theme/images/about_04.webp', $gallery[4]['url']);
	}

	public function test_get_about_gallery_attrs_uses_attachment_and_legacy_about_image(): void {
		set_theme_mod('ember_about_image', 21);
		set_theme_mod('ember_about_gallery_1', 31);

		$gallery = ember_get_about_gallery_attrs();

		self::assertSame('https://example.test/uploads/21-full.jpg', $gallery[0]['url']);
		self::assertSame('https://example.test/uploads/31-full.jpg', $gallery[1]['url']);
	}

	public function test_get_about_detail_cards_returns_four_defaults(): void {
		$cards = ember_get_about_detail_cards();

		self::assertCount(4, $cards);
		self::assertSame('business', $cards[0]['id']);
		self::assertSame('業態', $cards[0]['title']);
		self::assertStringContainsString('炭火焼き居酒屋', $cards[0]['body']);
		self::assertSame('facilities', $cards[3]['id']);
	}

	public function test_get_map_app_url_uses_explicit_setting(): void {
		set_theme_mod('ember_shop_map_app_url', 'https://maps.example/ember');

		self::assertSame('https://maps.example/ember', ember_get_map_app_url());
	}

	public function test_get_map_app_url_builds_from_address_when_empty(): void {
		$url = ember_get_map_app_url();

		self::assertStringStartsWith('https://www.google.com/maps/search/?api=1&query=', $url);
		self::assertStringContainsString(rawurlencode('東京都新宿区◯◯町3丁目8-1'), $url);
	}

	public function test_about_teaser_lead_and_body_keep_theme_mod_keys(): void {
		set_theme_mod('ember_about_lead', 'FRONT LEAD');
		set_theme_mod('ember_about_body', "para1\n\npara2");

		self::assertSame('FRONT LEAD', ember_get_theme_mod('ember_about_lead'));
		self::assertSame("para1\n\npara2", ember_get_theme_mod('ember_about_body'));
	}

	public function test_people_profile_copy_uses_defaults_and_theme_mod(): void {
		self::assertSame('OUR PEOPLE', ember_get_theme_mod('ember_about_people_eyebrow'));
		self::assertSame('灯りを、囲む顔ぶれ。', ember_get_theme_mod('ember_about_people_heading'));
		self::assertStringContainsString('火を熾す者', ember_get_theme_mod('ember_about_people_body'));

		set_theme_mod('ember_about_people_eyebrow', 'THE TEAM');
		set_theme_mod('ember_about_people_heading', "囲む\n顔ぶれ");
		set_theme_mod('ember_about_people_body', "一行目\n二行目");

		self::assertSame('THE TEAM', ember_get_theme_mod('ember_about_people_eyebrow'));
		self::assertSame("囲む\n顔ぶれ", ember_get_theme_mod('ember_about_people_heading'));
		self::assertSame("一行目\n二行目", ember_get_theme_mod('ember_about_people_body'));
	}
}
