<?php
/**
 * Tests that news templates loop every category pill.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class NewsTemplateMarkupTest extends TestCase {
	/**
	 * @return array<string, array{0: string}>
	 */
	public function templateProvider(): array {
		$root = dirname( __DIR__, 3 );
		return array(
			'card-news' => array( $root . '/template-parts/card-news.php' ),
			'hero'      => array( $root . '/template-parts/hero.php' ),
			'single'    => array( $root . '/single.php' ),
		);
	}

	/**
	 * @dataProvider templateProvider
	 */
	public function test_templates_loop_news_category_pills( string $path ): void {
		$contents = file_get_contents( $path );

		self::assertNotFalse( $contents );
		self::assertStringContainsString( 'ember_get_news_category_pills', $contents );
		self::assertStringContainsString( 'foreach ( $pills as $pill )', $contents );
		self::assertStringNotContainsString( '$cats[0]', $contents );
	}

	public function test_hero_latest_title_opens_news_modal(): void {
		$path     = dirname( __DIR__, 3 ) . '/template-parts/hero.php';
		$contents = file_get_contents( $path );

		self::assertNotFalse( $contents );
		self::assertStringContainsString( 'data-news-open', $contents );
		self::assertStringContainsString( 'data-news-title', $contents );
		self::assertStringContainsString( 'data-news-desc', $contents );
		self::assertStringContainsString( 'data-news-url', $contents );
		self::assertDoesNotMatchRegularExpression( '/class="btn-outline[^"]*"[^>]*data-news-open/', $contents );
	}

	public function test_single_loops_post_tags_as_pills(): void {
		$path     = dirname( __DIR__, 3 ) . '/single.php';
		$contents = file_get_contents( $path );

		self::assertNotFalse( $contents );
		self::assertStringContainsString( 'get_the_tags()', $contents );
		self::assertStringContainsString( 'foreach ( $tags as $tag )', $contents );
		self::assertStringContainsString( 'ember_get_search_filter_url', $contents );
		self::assertStringContainsString( '#<?php echo esc_html( $tag->name ); ?></a>', $contents );
	}
}
