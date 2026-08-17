<?php
/**
 * Integration tests for menu card template markup.
 *
 * @package restaurant-ember
 */

class MenuCardTemplateTest extends WP_UnitTestCase {
	public function test_rendered_card_keeps_data_menu_open_on_article_only(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'menu_item',
				'post_title'   => '炭火焼き鳥',
				'post_content' => '炭火で焼き上げた定番。',
				'post_excerpt' => '説明文',
			)
		);
		update_post_meta( $post_id, 'ember_menu_item_price', '980円' );

		$post = get_post( $post_id );
		self::assertInstanceOf( WP_Post::class, $post );

		ob_start();
		get_template_part( 'template-parts/card-menu', null, array( 'post' => $post ) );
		$html = (string) ob_get_clean();

		self::assertMatchesRegularExpression( '/<article\b[^>]*\bdata-menu-open\b/i', $html );
		self::assertDoesNotMatchRegularExpression( '/<a\b[^>]*\bdata-menu-open\b/i', $html );
		self::assertSame( 1, preg_match_all( '/\bdata-menu-open\b/', $html ) );
		self::assertStringContainsString( 'data-menu-name="炭火焼き鳥"', $html );
		self::assertStringContainsString( 'data-menu-price="980円"', $html );
		self::assertStringContainsString( 'data-menu-desc="説明文"', $html );
	}
}
