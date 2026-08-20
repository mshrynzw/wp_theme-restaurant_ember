<?php
/**
 * Tests for site logo helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SiteLogoHtmlTest extends TestCase {
	public function test_recommended_size_is_100_by_32(): void {
		self::assertSame(
			array(
				'width'  => 100,
				'height' => 32,
			),
			ember_get_custom_logo_recommended_size()
		);
	}

	public function test_custom_logo_label_includes_recommended_size(): void {
		self::assertSame(
			'ロゴ（サイズ：100px × 32px 推奨）',
			ember_get_custom_logo_label()
		);
	}

	public function test_custom_logo_description_recommends_transparent_webp_or_png(): void {
		self::assertSame(
			'背景透明の WebP または PNG を推奨します。ロゴを設定した場合、ヘッダーとフッターのサイト名は画像に置き換わります。',
			ember_get_custom_logo_description()
		);
	}

	public function test_header_text_fallback_uses_site_name_link(): void {
		$html = ember_build_site_logo_html(
			array(
				'site_name'  => 'Ember',
				'home_url'   => 'https://example.test/',
				'image_html' => '',
			),
			array( 'variant' => 'header' )
		);

		self::assertSame(
			'<a href="https://example.test/" class="f-logo text-2xl tracking-[0.18em] text-paper" aria-label="Ember トップへ">Ember</a>',
			$html
		);
	}

	public function test_header_empty_site_name_falls_back_to_ember(): void {
		$html = ember_build_site_logo_html(
			array(
				'site_name'  => '',
				'home_url'   => 'https://example.test/',
				'image_html' => '',
			),
			array( 'variant' => 'header' )
		);

		self::assertStringContainsString('aria-label="EMBER トップへ"', $html);
		self::assertStringContainsString('>EMBER</a>', $html);
	}

	public function test_header_image_replaces_site_name_text(): void {
		$html = ember_build_site_logo_html(
			array(
				'site_name'  => 'Ember',
				'home_url'   => 'https://example.test/',
				'image_html' => '<img src="https://example.test/logo.webp" alt="Ember" class="site-logo-image" />',
			),
			array( 'variant' => 'header' )
		);

		self::assertStringContainsString('class="f-logo text-2xl tracking-[0.18em] text-paper"', $html);
		self::assertStringContainsString('<img src="https://example.test/logo.webp" alt="Ember" class="site-logo-image" />', $html);
		self::assertStringNotContainsString('>Ember</a>', $html);
	}

	public function test_footer_text_fallback_uses_paragraph_without_link(): void {
		$html = ember_build_site_logo_html(
			array(
				'site_name'  => 'Ember',
				'home_url'   => 'https://example.test/',
				'image_html' => '',
			),
			array( 'variant' => 'footer' )
		);

		self::assertSame(
			'<p class="f-logo text-2xl tracking-[0.18em] text-paper mb-4">Ember</p>',
			$html
		);
		self::assertStringNotContainsString('<a ', $html);
	}

	public function test_footer_image_replaces_site_name_text(): void {
		$html = ember_build_site_logo_html(
			array(
				'site_name'  => 'Ember',
				'home_url'   => 'https://example.test/',
				'image_html' => '<img src="https://example.test/logo.webp" alt="Ember" class="site-logo-image" />',
			),
			array( 'variant' => 'footer' )
		);

		self::assertSame(
			'<p class="f-logo text-2xl tracking-[0.18em] text-paper mb-4"><img src="https://example.test/logo.webp" alt="Ember" class="site-logo-image" /></p>',
			$html
		);
	}

	public function test_header_and_footer_templates_render_site_logo(): void {
		$root   = dirname(__DIR__, 3);
		$header = file_get_contents($root . '/header.php');
		$footer = file_get_contents($root . '/footer.php');

		self::assertNotFalse($header);
		self::assertNotFalse($footer);
		self::assertStringContainsString("ember_render_site_logo( array( 'variant' => 'header' ) )", $header);
		self::assertStringContainsString("ember_render_site_logo( array( 'variant' => 'footer' ) )", $footer);
		self::assertStringNotContainsString('get_bloginfo( \'name\'', $header);
		self::assertStringNotContainsString('get_bloginfo( \'name\'', $footer);
	}

	public function test_theme_setup_uses_recommended_logo_size_helper(): void {
		$contents = file_get_contents(dirname(__DIR__, 3) . '/functions.php');

		self::assertNotFalse($contents);
		self::assertStringContainsString('ember_get_custom_logo_recommended_size()', $contents);
		self::assertStringContainsString("'height'      => \$logo_size['height']", $contents);
		self::assertStringContainsString("'width'       => \$logo_size['width']", $contents);
	}
}
