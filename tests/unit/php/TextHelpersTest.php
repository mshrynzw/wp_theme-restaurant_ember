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
		ember_test_reset_videos();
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

	public function test_hero_media_type_defaults_to_video(): void {
		self::assertSame('video', ember_get_hero_media_type());
		self::assertFalse(ember_customize_is_hero_image_media());
		self::assertTrue(ember_customize_is_hero_video_media());
	}

	public function test_hero_media_type_sanitizes_unknown_to_video(): void {
		self::assertSame('video', ember_sanitize_hero_media_type('video'));
		self::assertSame('image', ember_sanitize_hero_media_type('image'));
		self::assertSame('video', ember_sanitize_hero_media_type('gif'));
		self::assertSame('video', ember_sanitize_hero_media_type(null));
	}

	public function test_hero_media_type_uses_theme_mod_image(): void {
		set_theme_mod('ember_hero_media_type', 'image');
		self::assertSame('image', ember_get_hero_media_type());
		self::assertTrue(ember_customize_is_hero_image_media());
		self::assertFalse(ember_customize_is_hero_video_media());
	}

	public function test_hero_video_attrs_use_theme_bundled_files(): void {
		$attrs = ember_get_hero_video_attrs();
		self::assertSame('https://example.test/theme/videos/hero-default.webm', $attrs['webm']);
		self::assertSame('https://example.test/theme/videos/hero-default.mp4', $attrs['mp4']);
	}

	public function test_hero_video_attrs_use_uploaded_mp4_when_set(): void {
		ember_test_set_video_attachment(21, 'https://example.test/uploads/hero-custom.mp4', 'video/mp4');
		set_theme_mod('ember_hero_video', 21);

		$attrs = ember_get_hero_video_attrs();
		self::assertSame('', $attrs['webm']);
		self::assertSame('https://example.test/uploads/hero-custom.mp4', $attrs['mp4']);
	}

	public function test_hero_video_attrs_use_uploaded_webm_when_set(): void {
		ember_test_set_video_attachment(22, 'https://example.test/uploads/hero-custom.webm', 'video/webm');
		set_theme_mod('ember_hero_video', 22);

		$attrs = ember_get_hero_video_attrs();
		self::assertSame('https://example.test/uploads/hero-custom.webm', $attrs['webm']);
		self::assertSame('', $attrs['mp4']);
	}

	public function test_hero_template_switches_video_and_image(): void {
		$path     = dirname(__DIR__, 3) . '/template-parts/hero.php';
		$contents = file_get_contents($path);

		self::assertNotFalse($contents);
		self::assertStringContainsString('ember_get_hero_media_type', $contents);
		self::assertStringContainsString('<video', $contents);
		self::assertStringContainsString('ember_get_hero_video_attrs', $contents);
	}

	public function test_script_loader_tag_adds_module_type(): void {
		$tag = '<script src="https://example.test/theme.js" id="ember-main-js"></script>';
		$out = ember_script_loader_tag($tag, 'ember-main');
		self::assertStringContainsString('type="module"', $out);

		$other = ember_script_loader_tag($tag, 'other');
		self::assertSame($tag, $other);
	}
}
