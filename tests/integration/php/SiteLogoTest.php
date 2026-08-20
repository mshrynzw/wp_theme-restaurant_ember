<?php
/**
 * Integration tests for custom site logo rendering.
 *
 * @package restaurant-ember
 */

class SiteLogoTest extends WP_UnitTestCase {
	/**
	 * @param string $title Attachment title.
	 * @return int
	 */
	private function create_logo_attachment( string $title = 'Site Logo' ): int {
		$file = dirname( __DIR__, 3 ) . '/vendor/wp-phpunit/wp-phpunit/data/images/test-image.jpg';
		if ( ! is_readable( $file ) ) {
			$this->markTestSkipped( 'WordPress test image fixture is unavailable.' );
		}

		return (int) self::factory()->attachment->create_upload_object(
			$file,
			0,
			array(
				'post_title' => $title,
			)
		);
	}

	public function tear_down(): void {
		remove_theme_mod( 'custom_logo' );
		parent::tear_down();
	}

	public function test_custom_logo_theme_support_matches_recommended_size(): void {
		$support = get_theme_support( 'custom-logo' );
		self::assertIsArray( $support );
		self::assertNotEmpty( $support );

		$args = is_array( $support[0] ) ? $support[0] : array();
		$size = ember_get_custom_logo_recommended_size();

		self::assertSame( $size['width'], (int) $args['width'] );
		self::assertSame( $size['height'], (int) $args['height'] );
		self::assertTrue( ! empty( $args['flex-width'] ) );
		self::assertTrue( ! empty( $args['flex-height'] ) );
	}

	public function test_custom_logo_control_uses_recommended_copy(): void {
		require_once ABSPATH . WPINC . '/class-wp-customize-manager.php';
		$wp_customize = new WP_Customize_Manager();
		$wp_customize->wp_loaded();

		$control = $wp_customize->get_control( 'custom_logo' );
		self::assertNotNull( $control );
		self::assertSame( ember_get_custom_logo_label(), $control->label );
		self::assertSame( ember_get_custom_logo_description(), $control->description );
	}

	public function test_custom_logo_theme_mod_enables_has_custom_logo(): void {
		$attachment_id = $this->create_logo_attachment( 'Site Logo' );

		set_theme_mod( 'custom_logo', $attachment_id );

		self::assertTrue( has_custom_logo() );
		self::assertSame( $attachment_id, (int) get_theme_mod( 'custom_logo' ) );
	}

	public function test_render_site_logo_outputs_attachment_image_in_header(): void {
		$attachment_id = $this->create_logo_attachment( 'Rendered Logo' );
		set_theme_mod( 'custom_logo', $attachment_id );

		$site_name = (string) get_bloginfo( 'name', 'display' );
		$logo_url  = (string) wp_get_attachment_image_url( $attachment_id, 'full' );

		ob_start();
		ember_render_site_logo( array( 'variant' => 'header' ) );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'class="f-logo text-2xl tracking-[0.18em] text-paper"', $html );
		self::assertStringContainsString( 'site-logo-image', $html );
		self::assertStringContainsString( '<img', $html );
		self::assertStringContainsString( esc_url( $logo_url ), $html );
		self::assertStringContainsString( 'alt="' . esc_attr( $site_name ) . '"', $html );
		self::assertStringNotContainsString( '>' . $site_name . '</a>', $html );
	}

	public function test_render_site_logo_falls_back_to_site_name_in_footer(): void {
		remove_theme_mod( 'custom_logo' );

		$site_name = (string) get_bloginfo( 'name', 'display' );
		if ( '' === $site_name ) {
			$site_name = 'EMBER';
		}

		ob_start();
		ember_render_site_logo( array( 'variant' => 'footer' ) );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( '<p class="f-logo text-2xl tracking-[0.18em] text-paper mb-4">', $html );
		self::assertStringContainsString( $site_name, $html );
		self::assertStringNotContainsString( '<img', $html );
	}

	public function test_render_site_logo_outputs_attachment_image_in_footer(): void {
		$attachment_id = $this->create_logo_attachment( 'Footer Logo' );
		set_theme_mod( 'custom_logo', $attachment_id );

		$logo_url = (string) wp_get_attachment_image_url( $attachment_id, 'full' );

		ob_start();
		ember_render_site_logo( array( 'variant' => 'footer' ) );
		$html = (string) ob_get_clean();

		self::assertStringContainsString( '<p class="f-logo text-2xl tracking-[0.18em] text-paper mb-4">', $html );
		self::assertStringContainsString( 'site-logo-image', $html );
		self::assertStringContainsString( esc_url( $logo_url ), $html );
		self::assertStringNotContainsString( '<a ', $html );
	}
}
