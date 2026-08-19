<?php
/**
 * Integration tests for news card category pills.
 *
 * @package restaurant-ember
 */

class NewsCardTemplateTest extends WP_UnitTestCase {
	public function test_rendered_card_outputs_every_assigned_category(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_title'   => '7月の休業日',
				'post_content' => '07月分の臨時休業日のお知らせです。',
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
		$menu  = self::factory()->category->create_and_get(
			array(
				'name' => 'お品書き',
				'slug' => 'menu',
			)
		);
		self::assertInstanceOf( WP_Term::class, $news );
		self::assertInstanceOf( WP_Term::class, $event );
		self::assertInstanceOf( WP_Term::class, $menu );

		wp_set_object_terms(
			$post_id,
			array( (int) $news->term_id, (int) $event->term_id, (int) $menu->term_id ),
			'category'
		);

		$post = get_post( $post_id );
		self::assertInstanceOf( WP_Post::class, $post );

		ob_start();
		get_template_part( 'template-parts/card-news', null, array( 'post' => $post ) );
		$html = (string) ob_get_clean();

		self::assertMatchesRegularExpression( '/\bdata-news-cat="[^"]*お知らせ[^"]*"/u', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat="[^"]*イベント[^"]*"/u', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat="[^"]*お品書き[^"]*"/u', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat-slug="[^"]*\bnews\b[^"]*"/', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat-slug="[^"]*\bevent\b[^"]*"/', $html );
		self::assertMatchesRegularExpression( '/\bdata-news-cat-slug="[^"]*\bmenu\b[^"]*"/', $html );
		self::assertSame( 1, preg_match_all( '/class="cat-pill cat-news w-fit"/', $html ) );
		self::assertSame( 1, preg_match_all( '/class="cat-pill cat-event w-fit"/', $html ) );
		self::assertSame( 1, preg_match_all( '/class="cat-pill cat-menu w-fit"/', $html ) );
		self::assertStringContainsString( '>お知らせ</span>', $html );
		self::assertStringContainsString( '>イベント</span>', $html );
		self::assertStringContainsString( '>お品書き</span>', $html );
	}
}
