<?php
/**
 * Tests for nav / context helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NavContextTest extends TestCase {
	protected function setUp(): void {
		ember_test_reset_flags();
	}

	public function test_news_context_for_blog_home(): void {
		$GLOBALS['ember_test_flags']['is_home'] = true;
		$GLOBALS['ember_test_flags']['is_front_page'] = false;
		self::assertTrue(ember_is_news_context());
	}

	public function test_menu_context_for_archive_and_tax(): void {
		$GLOBALS['ember_test_flags']['is_post_type_archive'] = true;
		$GLOBALS['ember_test_flags']['post_type_archive'] = 'menu_item';
		self::assertTrue(ember_is_menu_context());

		ember_test_reset_flags();
		$GLOBALS['ember_test_flags']['is_tax'] = true;
		$GLOBALS['ember_test_flags']['taxonomy'] = 'menu_category';
		self::assertTrue(ember_is_menu_context());
	}

	public function test_about_context_for_template_and_slug(): void {
		$GLOBALS['ember_test_flags']['page_template'] = 'page-about.php';
		self::assertTrue(ember_is_about_context());

		ember_test_reset_flags();
		$post = new WP_Post();
		$post->post_name = 'about';
		$GLOBALS['ember_test_flags']['queried'] = $post;
		self::assertTrue(ember_is_about_context());
	}

	public function test_header_nav_items_structure_and_active(): void {
		$GLOBALS['ember_test_flags']['is_front_page'] = true;
		$GLOBALS['ember_test_flags']['menu_archive'] = 'https://example.test/menu/';
		$GLOBALS['ember_test_flags']['page_for_posts'] = 7;

		$about = new WP_Post();
		$about->ID = 3;
		$about->post_name = 'about';
		$GLOBALS['ember_test_flags']['about_page'] = $about;

		$items = ember_get_header_nav_items();
		self::assertCount(4, $items);
		self::assertSame('はじめに', $items[0]['label']);
		self::assertTrue($items[0]['active']);
		self::assertSame('https://example.test/about/', $items[1]['url']);
		self::assertSame('https://example.test/menu/', $items[2]['url']);
		self::assertSame('https://example.test/news/', $items[3]['url']);
	}

	public function test_nav_item_is_current_for_menu_classes(): void {
		self::assertTrue(
			ember_nav_item_is_current(array('menu-item', 'current-menu-item'))
		);
		self::assertTrue(
			ember_nav_item_is_current(array('menu-item', 'current-menu-ancestor'))
		);
		self::assertTrue(
			ember_nav_item_is_current(array('menu-item', 'current-menu-parent'))
		);
		self::assertFalse(
			ember_nav_item_is_current(array('menu-item', 'menu-item-type-custom'))
		);
	}

	public function test_nav_item_has_children_from_classes(): void {
		self::assertTrue(
			ember_nav_item_has_children(array('menu-item', 'menu-item-has-children'))
		);
		self::assertFalse(
			ember_nav_item_has_children(array('menu-item', 'menu-item-type-custom'))
		);
	}

	public function test_nav_item_wrapper_tag_for_flat_and_list(): void {
		self::assertSame('div', ember_nav_item_wrapper_tag('flat', 0, true));
		self::assertSame('', ember_nav_item_wrapper_tag('flat', 0, false));
		self::assertSame('li', ember_nav_item_wrapper_tag('flat', 1, false));
		self::assertSame('li', ember_nav_item_wrapper_tag('list', 0, true));
		self::assertSame('li', ember_nav_item_wrapper_tag('list', 0, false));
		self::assertSame('li', ember_nav_item_wrapper_tag('list', 1, false));
	}
}
