<?php
/**
 * Tests for text / image helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class TextHelpersTest extends TestCase {
	protected function setUp(): void {
		ember_test_reset_theme_mods();
	}

	public function test_text_with_breaks_escapes_and_converts_newlines(): void {
		$html = ember_text_with_breaks("a <b>x</b>\ny");
		self::assertStringContainsString('a &lt;b&gt;x&lt;/b&gt;<br />', $html);
		self::assertStringContainsString('y', $html);
	}

	public function test_format_about_body_html_splits_paragraphs(): void {
		$html = ember_format_about_body_html("一行目\n続き\n\n二段落");
		self::assertStringContainsString('<p>一行目<br />', $html);
		self::assertStringContainsString('<p>二段落</p>', $html);
	}

	public function test_about_image_attrs_use_gallery_default_when_unset(): void {
		$attrs = ember_get_about_image_attrs();
		self::assertSame('https://example.test/theme/images/about_00.webp', $attrs['url']);
		self::assertNotSame('', $attrs['alt']);
	}

	public function test_hero_image_attrs_use_default_when_unset(): void {
		$attrs = ember_get_hero_image_attrs();
		self::assertSame('https://example.test/theme/images/hero-default.webp', $attrs['url']);
		self::assertNotSame('', $attrs['alt']);
	}

	public function test_hero_image_attrs_use_attachment_when_set(): void {
		set_theme_mod('ember_hero_image', 12);
		$attrs = ember_get_hero_image_attrs();
		self::assertSame('https://example.test/uploads/12-full.jpg', $attrs['url']);
	}

	public function test_script_loader_tag_adds_module_type(): void {
		$tag = '<script src="https://example.test/theme.js" id="ember-main-js"></script>';
		$out = ember_script_loader_tag($tag, 'ember-main');
		self::assertStringContainsString('type="module"', $out);

		$other = ember_script_loader_tag($tag, 'other');
		self::assertSame($tag, $other);
	}
}
