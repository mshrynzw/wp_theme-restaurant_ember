<?php
/**
 * Tests for news card helpers.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NewsHelpersTest extends TestCase {
	public function test_news_cat_pill_class_by_slug_and_name(): void {
		$menu = new WP_Term();
		$menu->slug = 'menu';
		$menu->name = 'お品書き';

		$blog = new WP_Term();
		$blog->slug = 'blog';
		$blog->name = 'ブログ';

		$event = new WP_Term();
		$event->slug = 'event';
		$event->name = 'イベント';

		self::assertSame('cat-menu', ember_get_news_cat_pill_class($menu));
		self::assertSame('cat-blog', ember_get_news_cat_pill_class($blog));
		self::assertSame('cat-event', ember_get_news_cat_pill_class($event));
		self::assertSame('cat-news', ember_get_news_cat_pill_class(null, 'お知らせ'));
		self::assertSame('cat-menu', ember_get_news_cat_pill_class(null, 'お品書き'));
	}

	public function test_format_news_datetime(): void {
		self::assertSame('2026年08月10日 13:00', ember_format_news_datetime(1, 'created'));
		self::assertSame('2026年08月11日 09:30', ember_format_news_datetime(1, 'modified'));
	}
}
