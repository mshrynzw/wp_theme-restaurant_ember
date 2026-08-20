<?php
/**
 * Tests for search WP_Query argument assembly.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class SearchQueryArgsTest extends TestCase {
	/**
	 * @param array<string, mixed> $args Query args.
	 * @return array<int, array<string, mixed>>
	 */
	private function tax_clauses(array $args): array {
		$tax = $args['tax_query'] ?? array();
		if (! is_array($tax)) {
			return array();
		}

		$clauses = array();
		foreach ($tax as $key => $clause) {
			if ('relation' === $key || ! is_array($clause)) {
				continue;
			}
			$clauses[] = $clause;
		}

		return $clauses;
	}

	/**
	 * @param array<int, array<string, mixed>> $clauses Tax query clauses.
	 * @return array<int, string>
	 */
	private function taxonomies(array $clauses): array {
		$names = array();
		foreach ($clauses as $clause) {
			$names[] = (string) ($clause['taxonomy'] ?? '');
		}
		sort($names);
		return $names;
	}

	public function test_all_types_without_cat_does_not_add_tax_query(): void {
		$args = ember_get_search_query_args('炭', '', '', '', 1);

		self::assertSame(array('post', 'menu_item'), $args['post_type']);
		self::assertArrayNotHasKey('tax_query', $args);
		self::assertArrayNotHasKey('category_name', $args);
		self::assertSame('炭', $args['s']);
		self::assertSame(1, $args['paged']);
		self::assertSame(10, $args['posts_per_page']);
		self::assertSame('publish', $args['post_status']);
	}

	public function test_all_types_with_cat_queries_both_taxonomies(): void {
		$args    = ember_get_search_query_args('炭', '', 'blog', '', 2);
		$clauses = $this->tax_clauses($args);

		self::assertSame(array('post', 'menu_item'), $args['post_type']);
		self::assertSame('OR', $args['tax_query']['relation'] ?? '');
		self::assertSame(array('category', 'menu_category'), $this->taxonomies($clauses));
		self::assertCount(2, $clauses);
		foreach ($clauses as $clause) {
			self::assertSame('slug', $clause['field']);
			self::assertSame('blog', $clause['terms']);
		}
		self::assertSame(2, $args['paged']);
	}

	public function test_menu_type_with_cat_queries_menu_category_only(): void {
		$args    = ember_get_search_query_args('炭', 'menu', 'otsumami');
		$clauses = $this->tax_clauses($args);

		self::assertSame('menu_item', $args['post_type']);
		self::assertArrayNotHasKey('relation', $args['tax_query']);
		self::assertSame(array('menu_category'), $this->taxonomies($clauses));
		self::assertSame('otsumami', $clauses[0]['terms']);
	}

	public function test_post_type_with_cat_queries_category_only(): void {
		$args    = ember_get_search_query_args('炭', 'post', 'blog');
		$clauses = $this->tax_clauses($args);

		self::assertSame('post', $args['post_type']);
		self::assertArrayNotHasKey('relation', $args['tax_query']);
		self::assertSame(array('category'), $this->taxonomies($clauses));
		self::assertSame('blog', $clauses[0]['terms']);
		self::assertArrayNotHasKey('category_name', $args);
	}

	public function test_tag_is_applied_regardless_of_type(): void {
		$all  = ember_get_search_query_args('炭', '', '', 'whisky');
		$menu = ember_get_search_query_args('炭', 'menu', 'otsumami', 'bacon');

		self::assertSame('whisky', $all['tag']);
		self::assertSame('bacon', $menu['tag']);
		self::assertArrayNotHasKey('tax_query', $all);
		self::assertArrayHasKey('tax_query', $menu);
	}

	public function test_paged_below_one_becomes_one(): void {
		$args = ember_get_search_query_args('炭', '', '', '', 0);
		self::assertSame(1, $args['paged']);
	}
}
