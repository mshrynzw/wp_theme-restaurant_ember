<?php
/**
 * Tests for menu card markup used by the detail modal.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class MenuCardMarkupTest extends TestCase {
	public function test_inner_anchor_does_not_duplicate_data_menu_open(): void {
		$path     = dirname( __DIR__, 3 ) . '/template-parts/card-menu.php';
		$contents = file_get_contents( $path );

		self::assertNotFalse( $contents );
		self::assertMatchesRegularExpression( '/<article\s[^>]*\bdata-menu-open\b/s', $contents );
		self::assertSame( 1, preg_match( '/<a\s[^>]*>/', $contents, $matches ) );
		self::assertStringNotContainsString( 'data-menu-open', $matches[0] );
	}
}
