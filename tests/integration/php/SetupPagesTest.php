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

		self::assertSame( 'Home', $home->post_title );
		self::assertSame( 'お知らせ', $news->post_title );
		self::assertSame( 'お店について', $about->post_title );
		self::assertSame( 'news', $news->post_name );
		self::assertSame( 'about', $about->post_name );

		self::assertSame( 'page', get_option( 'show_on_front' ) );
		self::assertSame( (string) $home->ID, (string) get_option( 'page_on_front' ) );
		self::assertSame( (string) $news->ID, (string) get_option( 'page_for_posts' ) );
		self::assertSame( 'page-about.php', get_post_meta( $about->ID, '_wp_page_template', true ) );
		self::assertSame( '1', (string) get_option( 'ember_setup_page_titles_ja' ) );
	}

	public function test_relocalize_updates_english_titles_without_changing_slugs(): void {
		$news_id = wp_insert_post(
			array(
				'post_title'  => 'News',
				'post_name'   => 'news',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
		$about_id = wp_insert_post(
			array(
				'post_title'  => 'About',
				'post_name'   => 'about',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);

		self::assertGreaterThan( 0, $news_id );
		self::assertGreaterThan( 0, $about_id );

		ember_relocalize_setup_page_titles();

		$news  = get_post( $news_id );
		$about = get_post( $about_id );

		self::assertInstanceOf( WP_Post::class, $news );
		self::assertInstanceOf( WP_Post::class, $about );
		self::assertSame( 'お知らせ', $news->post_title );
		self::assertSame( 'お店について', $about->post_title );
		self::assertSame( 'news', $news->post_name );
		self::assertSame( 'about', $about->post_name );
	}

	public function test_relocalize_preserves_custom_titles(): void {
		$about_id = wp_insert_post(
			array(
				'post_title'  => '私たちについて',
				'post_name'   => 'about',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
		$news_id = wp_insert_post(
			array(
				'post_title'  => '店からのお知らせ',
				'post_name'   => 'news',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);

		self::assertGreaterThan( 0, $about_id );
		self::assertGreaterThan( 0, $news_id );

		ember_relocalize_setup_page_titles();

		$about = get_post( $about_id );
		$news  = get_post( $news_id );

		self::assertInstanceOf( WP_Post::class, $about );
		self::assertInstanceOf( WP_Post::class, $news );
		self::assertSame( '私たちについて', $about->post_title );
		self::assertSame( '店からのお知らせ', $news->post_title );
	}

	public function test_maybe_relocalize_updates_existing_english_titles_once(): void {
		delete_option( 'ember_setup_page_titles_ja' );

		wp_insert_post(
			array(
				'post_title'  => 'About',
				'post_name'   => 'about',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);
		wp_insert_post(
			array(
				'post_title'  => 'News',
				'post_name'   => 'news',
				'post_status' => 'publish',
				'post_type'   => 'page',
			)
		);

		ember_maybe_relocalize_setup_page_titles();

		$about = get_page_by_path( 'about' );
		$news  = get_page_by_path( 'news' );

		self::assertInstanceOf( WP_Post::class, $about );
		self::assertInstanceOf( WP_Post::class, $news );
		self::assertSame( 'お店について', $about->post_title );
		self::assertSame( 'お知らせ', $news->post_title );
		self::assertSame( '1', (string) get_option( 'ember_setup_page_titles_ja' ) );

		wp_update_post(
			array(
				'ID'         => (int) $about->ID,
				'post_title' => 'About',
			)
		);

		ember_maybe_relocalize_setup_page_titles();

		$about_again = get_post( $about->ID );
		self::assertInstanceOf( WP_Post::class, $about_again );
		self::assertSame( 'About', $about_again->post_title );
	}
}
