<?php
/**
 * Tests for search filter URL assembly.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SearchFilterUrlTest extends TestCase {
	public function test_empty_filters_still_include_search_query(): void {
		$url = ember_get_search_filter_url();

		self::assertSame('https://example.test/?s=', $url);
	}

	public function test_category_slug_is_appended(): void {
		$url = ember_get_search_filter_url(array('cat' => 'event'));

		self::assertSame('https://example.test/?s=&cat=event', $url);
	}

	public function test_tag_slug_is_appended(): void {
		$url = ember_get_search_filter_url(array('tag' => 'kyuugyoubi'));

		self::assertSame('https://example.test/?s=&tag=kyuugyoubi', $url);
	}

	public function test_slugs_are_sanitized(): void {
		$url = ember_get_search_filter_url(
			array(
				'cat' => ' Event ',
				'tag' => 'Special Price',
			)
		);

		self::assertSame('https://example.test/?s=&cat=event&tag=special-price', $url);
	}
}
