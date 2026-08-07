<?php
/**
 * Integration tests for setup helpers.
 *
 * @package restaurant-ember
 */

class SetupPagesTest extends WP_UnitTestCase {
	public function test_ensure_page_creates_page_once_and_returns_existing_id(): void {
		$first_id  = ember_ensure_page( 'integration-test-page', 'Integration Test Page' );
		$second_id = ember_ensure_page( 'integration-test-page', 'Changed Title' );

		self::assertGreaterThan( 0, $first_id );
		self::assertSame( $first_id, $second_id );

		$page = get_post( $first_id );
		self::assertInstanceOf( WP_Post::class, $page );
		self::assertSame( 'integration-test-page', $page->post_name );
		self::assertSame( 'Integration Test Page', $page->post_title );
		self::assertSame( 'page', $page->post_type );
		self::assertSame( 'publish', $page->post_status );
	}

	public function test_setup_pages_on_switch_assigns_front_posts_and_about_template(): void {
		ember_setup_pages_on_switch();

		$home  = get_page_by_path( 'home' );
		$news  = get_page_by_path( 'news' );
		$about = get_page_by_path( 'about' );

		self::assertInstanceOf( WP_Post::class, $home );
		self::assertInstanceOf( WP_Post::class, $news );
		self::assertInstanceOf( WP_Post::class, $about );

		self::assertSame( 'page', get_option( 'show_on_front' ) );
		self::assertSame( (string) $home->ID, (string) get_option( 'page_on_front' ) );
		self::assertSame( (string) $news->ID, (string) get_option( 'page_for_posts' ) );
		self::assertSame( 'page-about.php', get_post_meta( $about->ID, '_wp_page_template', true ) );
	}
}
