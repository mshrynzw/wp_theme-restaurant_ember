<?php
/**
 * Integration tests for search category filtering.
 *
 * @package restaurant-ember
 */

class SearchQueryTest extends WP_UnitTestCase {
	/**
	 * Unique keyword so WP search does not pick up unrelated fixtures.
	 */
	private const KEYWORD = 'EmberCatFilterProbe';

	/**
	 * @var int
	 */
	private $blog_post_id;

	/**
	 * @var int
	 */
	private $news_post_id;

	/**
	 * @var int
	 */
	private $otsumami_menu_id;

	/**
	 * @var int
	 */
	private $drink_menu_id;

	public function set_up(): void {
		parent::set_up();

		$blog = self::factory()->category->create_and_get(
			array(
				'name' => 'ブログ',
				'slug' => 'ember-cat-blog',
			)
		);
		$news = self::factory()->category->create_and_get(
			array(
				'name' => 'お知らせ',
				'slug' => 'ember-cat-news',
			)
		);
		self::assertInstanceOf( WP_Term::class, $blog );
		self::assertInstanceOf( WP_Term::class, $news );

		$otsumami = wp_insert_term(
			'おつまみ（検索テスト）',
			'menu_category',
			array( 'slug' => 'ember-cat-otsumami' )
		);
		$drink    = wp_insert_term(
			'お飲み物（検索テスト）',
			'menu_category',
			array( 'slug' => 'ember-cat-drink' )
		);
		self::assertIsArray( $otsumami );
		self::assertIsArray( $drink );

		$this->blog_post_id = self::factory()->post->create(
			array(
				'post_title'  => self::KEYWORD . ' 今日のひとこと',
				'post_status' => 'publish',
			)
		);
		$this->news_post_id = self::factory()->post->create(
			array(
				'post_title'  => self::KEYWORD . ' 冬の新メニュー追加',
				'post_status' => 'publish',
			)
		);
		wp_set_object_terms( $this->blog_post_id, array( (int) $blog->term_id ), 'category' );
		wp_set_object_terms( $this->news_post_id, array( (int) $news->term_id ), 'category' );

		$this->otsumami_menu_id = self::factory()->post->create(
			array(
				'post_type'   => 'menu_item',
				'post_title'  => self::KEYWORD . ' 厚切りベーコンの炙り',
				'post_status' => 'publish',
			)
		);
		$this->drink_menu_id    = self::factory()->post->create(
			array(
				'post_type'   => 'menu_item',
				'post_title'  => self::KEYWORD . ' ワイン',
				'post_status' => 'publish',
			)
		);
		wp_set_object_terms( $this->otsumami_menu_id, array( (int) $otsumami['term_id'] ), 'menu_category' );
		wp_set_object_terms( $this->drink_menu_id, array( (int) $drink['term_id'] ), 'menu_category' );
	}

	/**
	 * @param string $type Type filter.
	 * @param string $cat  Category slug.
	 * @return array<int, int>
	 */
	private function search_ids( $type, $cat ) {
		$query = new WP_Query(
			ember_get_search_query_args( self::KEYWORD, $type, $cat )
		);

		return array_map( 'intval', wp_list_pluck( $query->posts, 'ID' ) );
	}

	public function test_all_types_with_news_category_returns_only_that_category(): void {
		$ids = $this->search_ids( '', 'ember-cat-blog' );

		self::assertContains( $this->blog_post_id, $ids );
		self::assertNotContains( $this->news_post_id, $ids );
		self::assertNotContains( $this->otsumami_menu_id, $ids );
		self::assertNotContains( $this->drink_menu_id, $ids );
	}

	public function test_all_types_with_menu_category_returns_only_that_category(): void {
		$ids = $this->search_ids( '', 'ember-cat-otsumami' );

		self::assertContains( $this->otsumami_menu_id, $ids );
		self::assertNotContains( $this->drink_menu_id, $ids );
		self::assertNotContains( $this->blog_post_id, $ids );
		self::assertNotContains( $this->news_post_id, $ids );
	}

	public function test_post_type_filter_still_limits_to_news(): void {
		$ids = $this->search_ids( 'post', 'ember-cat-blog' );

		self::assertSame( array( $this->blog_post_id ), $ids );
	}

	public function test_menu_type_filter_still_limits_to_menu_items(): void {
		$ids = $this->search_ids( 'menu', 'ember-cat-otsumami' );

		self::assertSame( array( $this->otsumami_menu_id ), $ids );
	}

	public function test_all_types_without_cat_returns_matching_posts_and_menus(): void {
		$ids = $this->search_ids( '', '' );

		self::assertEqualsCanonicalizing(
			array( $this->blog_post_id, $this->news_post_id, $this->otsumami_menu_id, $this->drink_menu_id ),
			$ids
		);
	}
}
