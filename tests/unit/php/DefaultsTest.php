<?php
/**
 * Tests for ember_default().
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class DefaultsTest extends TestCase {
	public function test_returns_known_customizer_default(): void {
		self::assertSame('IZAKAYA EMBER — SINCE 2016', ember_default('ember_hero_eyebrow'));
		self::assertSame('video', ember_default('ember_hero_media_type'));
		self::assertSame('03-XXXX-XXXX', ember_default('ember_shop_phone'));
		self::assertSame('', ember_default('ember_sns_instagram_url'));
		self::assertSame('お品書き', ember_default('ember_menu_archive_title'));
		self::assertSame('THE OTHER SIDE — 灯りの向こう側', ember_default('ember_about_lead'));
		self::assertStringContainsString('格子越しに揺れる炎', ember_default('ember_about_body'));
		self::assertSame('お店について', ember_default('ember_about_title'));
		self::assertSame('OUR PEOPLE', ember_default('ember_about_people_eyebrow'));
		self::assertSame('灯りを、囲む顔ぶれ。', ember_default('ember_about_people_heading'));
		self::assertStringContainsString('火を熾す者', ember_default('ember_about_people_body'));
		self::assertSame('鈴木一郎', ember_default('ember_about_owner_name'));
		self::assertSame('業態', ember_default('ember_about_detail_business_title'));
		self::assertStringContainsString('2013.06.01|オープン', ember_default('ember_about_history'));
		self::assertSame('炭 火 酒 場', ember_default('ember_shop_noren_mark'));
		self::assertSame('今 宵 も', ember_default('ember_shop_noren_mark_after_menu'));
		self::assertSame('迎 え る 者', ember_default('ember_shop_noren_mark_about'));
		self::assertSame('4.5', ember_default('ember_shop_noren_strip_duration'));
		self::assertSame('3', ember_default('ember_shop_noren_mark_duration'));
		self::assertSame('4.5', ember_default('ember_shop_noren_after_menu_strip_duration'));
		self::assertSame('3', ember_default('ember_shop_noren_after_menu_mark_duration'));
		self::assertSame('4.5', ember_default('ember_shop_noren_about_strip_duration'));
		self::assertSame('3', ember_default('ember_shop_noren_about_mark_duration'));
	}

	public function test_returns_empty_string_for_unknown_key(): void {
		self::assertSame('', ember_default('ember_unknown_key'));
	}

	public function test_footer_copyright_contains_current_year(): void {
		$copyright = ember_default('ember_footer_copyright');

		self::assertStringContainsString(gmdate('Y'), $copyright);
		self::assertStringContainsString('EMBER', $copyright);
	}
}
