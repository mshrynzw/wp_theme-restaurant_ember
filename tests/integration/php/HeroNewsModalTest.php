<?php
/**
 * Integration tests for the hero latest-news modal trigger.
 *
 * @package restaurant-ember
 */

class HeroNewsModalTest extends WP_UnitTestCase {
	public function test_hero_latest_title_outputs_news_modal_data_attrs(): void {
		$author_id = self::factory()->user->create(
			array(
				'display_name' => '高橋 隼人',
			)
		);
		$post_id   = self::factory()->post->create(
			array(
				'post_title'   => '7月の休業日',
				'post_content' => '07月分の臨時休業日のお知らせです。',
				'post_excerpt' => '休業のお知らせです。',
				'post_author'  => $author_id,
			)
		);

		$news  = self::factory()->category->create_and_get(
			array(
				'name' => 'お知らせ',
				'slug' => 'news',
			)
		);
		$event = self::factory()->category->create_and_get(
			array(
				'name' => 'イベント',
				'slug' => 'event',
			)
		);
		self::assertInstanceOf( WP_Term::class, $news );
		self::assertInstanceOf( WP_Term::class, $event );

		wp_set_object_terms(
			$post_id,
			array( (int) $news->term_id, (int) $event->term_id ),
			'category'
		);
		wp_set_post_tags( $post_id, array( '休業日', '日程' ) );

		ob_start();
		get_template_part( 'template-parts/hero' );
		$html = (string) ob_get_clean();

		self::assertMatchesRegularExpression( '/<a\b[^>]*\bdata-news-open\b[^>]*>7月の休業日<\/a>/u', $html );
		self::assertStringContainsString( 'data-news-title="7月の休業日"', $html );
		self::assertStringContainsString( 'data-news-desc="休業のお知らせです。"', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat="[^"]*お知らせ[^"]*"/u', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat="[^"]*イベント[^"]*"/u', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat-slug="[^"]*\bnews\b[^"]*"/', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat-slug="[^"]*\bevent\b[^"]*"/', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-tags="[^"]*休業日[^"]*"/u', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-tag-slug="/', $html );
		self::assertStringContainsString( 'data-news-author="高橋 隼人"', $html );
		self::assertDoesNotMatchRegularExpression( '/class="btn-outline[^"]*"[^>]*data-news-open/', $html );
		self::assertStringContainsString( 'お知らせ一覧', $html );
	}
}
