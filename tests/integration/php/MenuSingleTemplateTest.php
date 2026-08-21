<?php
/**
 * Integration tests for menu item single template pills.
 *
 * @package restaurant-ember
 */

class MenuSingleTemplateTest extends WP_UnitTestCase {
	public function test_single_menu_item_pills_link_to_search_filters(): void {
		$post_id = self::factory()->post->create(
			array(
				'post_type'    => 'menu_item',
				'post_title'   => '炭火焼き鳥',
				'post_content' => '炭火で焼き上げた定番。',
				'post_status'  => 'publish',
			)
		);

		$term = self::factory()->term->create_and_get(
			array(
				'taxonomy' => 'menu_category',
				'name'     => 'おつまみ',
				'slug'     => 'otsumami',
			)
		);
		self::assertInstanceOf( WP_Term::class, $term );
		wp_set_object_terms( $post_id, array( (int) $term->term_id ), 'menu_category' );
		wp_set_post_tags( $post_id, array( '人気' ) );

		$this->go_to( get_permalink( $post_id ) );

		ob_start();
		include get_stylesheet_directory() . '/single-menu_item.php';
		$html = (string) ob_get_clean();

		self::assertStringContainsString(
			'<a class="cat-pill" href="' . esc_url( ember_get_search_filter_url( array( 'cat' => 'otsumami' ) ) ) . '">おつまみ</a>',
			$html
		);

		$post_tags = wp_get_post_tags( $post_id );
		self::assertNotEmpty( $post_tags );
		foreach ( $post_tags as $tag ) {
			if ( ! $tag instanceof WP_Term ) {
				continue;
			}
			self::assertStringContainsString(
				'<a class="tag-pill" href="' . esc_url( ember_get_search_filter_url( array( 'tag' => $tag->slug ) ) ) . '">#' . $tag->name . '</a>',
				$html
			);
		}
	}
}
