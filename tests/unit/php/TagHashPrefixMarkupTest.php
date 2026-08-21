<?php
/**
 * Tests that tag labels show a # prefix and categories do not.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class TagHashPrefixMarkupTest extends TestCase {
	public function test_menu_detail_prefixes_tags_but_not_category(): void {
		$contents = file_get_contents( dirname( __DIR__, 3 ) . '/single-menu_item.php' );

		self::assertNotFalse( $contents );
		self::assertStringContainsString( 'ember_get_search_filter_url', $contents );
		self::assertStringContainsString( 'class="cat-pill"', $contents );
		self::assertDoesNotMatchRegularExpression( '/cat-pill[^>]*>#<\?php echo esc_html\( \$cat \)/', $contents );
		self::assertStringContainsString( '#<?php echo esc_html( $tag->name ); ?></a>', $contents );
	}

	public function test_news_detail_prefixes_tags_but_not_category(): void {
		$contents = file_get_contents( dirname( __DIR__, 3 ) . '/single.php' );

		self::assertNotFalse( $contents );
		self::assertStringContainsString( 'ember_get_search_filter_url', $contents );
		self::assertStringContainsString( "esc_html( \$pill['name'] )", $contents );
		self::assertDoesNotMatchRegularExpression( '/cat-pill[^>]*>#<\?php echo esc_html\( \$pill\[\'name\'\] \)/', $contents );
		self::assertStringContainsString( '#<?php echo esc_html( $tag->name ); ?></a>', $contents );
	}

	public function test_search_prefixes_tag_chips_except_all(): void {
		$contents = file_get_contents( dirname( __DIR__, 3 ) . '/search.php' );

		self::assertNotFalse( $contents );
		self::assertSame( 1, preg_match( '/id="tagChips">(.*?)<\/div>/s', $contents, $tag_block ) );
		self::assertStringContainsString( "esc_html_e( 'すべて', 'restaurant-ember' )", $tag_block[1] );
		self::assertDoesNotMatchRegularExpression( '/#<\?php esc_html_e\( \'すべて\'/', $tag_block[1] );
		self::assertStringContainsString( '#<?php echo esc_html( $term->name ); ?>', $tag_block[1] );

		self::assertSame( 1, preg_match( '/id="catChips">(.*?)<\/div>/s', $contents, $cat_block ) );
		self::assertStringNotContainsString( '#<?php echo esc_html( $term->name ); ?>', $cat_block[1] );
		self::assertStringContainsString( '<?php echo esc_html( $term->name ); ?>', $cat_block[1] );
		self::assertStringContainsString( 'ember_get_search_query_args(', $contents );
	}
}
