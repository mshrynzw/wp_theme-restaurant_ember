<?php
/**
 * Integration tests for the hero video / image background.
 *
 * @package restaurant-ember
 */

class HeroMediaTest extends WP_UnitTestCase {
	public function tear_down(): void {
		remove_theme_mod( 'ember_hero_media_type' );
		remove_theme_mod( 'ember_hero_video' );
		parent::tear_down();
	}

	public function test_hero_defaults_to_theme_video(): void {
		ob_start();
		get_template_part( 'template-parts/hero' );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( '<video', $html );
		self::assertStringContainsString( 'hero-default.webm', $html );
		self::assertStringContainsString( 'hero-default.mp4', $html );
		self::assertStringContainsString( 'autoplay', $html );
		self::assertStringContainsString( 'muted', $html );
		self::assertStringContainsString( 'playsinline', $html );
		self::assertStringContainsString( 'hero-bg-fallback', $html );
	}

	public function test_hero_outputs_image_when_media_type_is_image(): void {
		set_theme_mod( 'ember_hero_media_type', 'image' );

		ob_start();
		get_template_part( 'template-parts/hero' );
		$html = (string) ob_get_clean();

		self::assertStringNotContainsString( '<video', $html );
		self::assertStringContainsString( 'hero-default.webp', $html );
		self::assertStringNotContainsString( 'hero-bg-fallback', $html );
	}

	public function test_hero_outputs_uploaded_video_when_set(): void {
		$uploads = wp_upload_dir();
		self::assertEmpty( $uploads['error'] );

		$file_path = trailingslashit( $uploads['basedir'] ) . 'hero-custom.mp4';
		self::assertNotFalse( file_put_contents( $file_path, 'fake-mp4' ) );

		$attachment_id = wp_insert_attachment(
			array(
				'post_title'     => 'hero-custom',
				'post_status'    => 'inherit',
				'post_mime_type' => 'video/mp4',
				'guid'           => trailingslashit( $uploads['baseurl'] ) . 'hero-custom.mp4',
			),
			$file_path
		);
		self::assertNotWPError( $attachment_id );
		self::assertGreaterThan( 0, (int) $attachment_id );

		set_theme_mod( 'ember_hero_video', (int) $attachment_id );

		ob_start();
		get_template_part( 'template-parts/hero' );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( '<video', $html );
		self::assertStringContainsString( 'hero-custom.mp4', $html );
		self::assertStringNotContainsString( 'hero-default.mp4', $html );
		self::assertStringNotContainsString( 'hero-default.webm', $html );
	}
}
