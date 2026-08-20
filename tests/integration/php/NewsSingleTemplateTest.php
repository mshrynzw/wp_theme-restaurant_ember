<?php
/**
 * Integration tests for news single template tags.
 *
 * @package restaurant-ember
 */

class NewsSingleTemplateTest extends WP_UnitTestCase {
	public function test_single_outputs_category_and_hash_prefixed_tags(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_title'   => 'ドリンクメニューを追加',
				'post_content' => '季節の日本酒を追加しました。',
				'post_status'  => 'publish',
			)
		);

		$menu = self::factory()->category->create_and_get(
			array(
				'name' => 'お品書き',
				'slug' => 'menu',
			)
		);
		self::assertInstanceOf( WP_Term::class, $menu );

		wp_set_object_terms( $post_id, array( (int) $menu->term_id ), 'category' );
		wp_set_post_tags( $post_id, array( 'ビール', '定番' ) );

		$this->go_to( get_permalink( $post_id ) );

		ob_start();
		include get_stylesheet_directory() . '/single.php';
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'class="cat-pill cat-menu"', $html );
		self::assertStringContainsString( '>お品書き</span>', $html );
		self::assertStringContainsString( '<span class="hash-pill">#ビール</span>', $html );
		self::assertStringContainsString( '<span class="hash-pill">#定番</span>', $html );
		self::assertStringNotContainsString( '#お品書き', $html );
	}

	public function test_single_omits_tag_pills_when_post_has_no_tags(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_title'   => 'タグなしお知らせ',
				'post_content' => '本文',
				'post_status'  => 'publish',
			)
		);

		$this->go_to( get_permalink( $post_id ) );

		ob_start();
		include get_stylesheet_directory() . '/single.php';
		$html = (string) ob_get_clean();

		self::assertStringNotContainsString( 'class="hash-pill"', $html );
	}
}
