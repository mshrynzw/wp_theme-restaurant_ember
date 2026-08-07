<?php
/**
 * Integration tests for menu category seeding.
 *
 * @package restaurant-ember
 */

class MenuSeedTest extends WP_UnitTestCase {
	public function test_seed_menu_categories_creates_default_terms_once(): void {
		delete_option( 'ember_menu_categories_seeded' );
		foreach ( array( 'drink', 'staple', 'starter', 'otsumami' ) as $slug ) {
			$existing = term_exists( $slug, 'menu_category' );
			if ( is_array( $existing ) && isset( $existing['term_id'] ) ) {
				wp_delete_term( (int) $existing['term_id'], 'menu_category' );
			}
		}

		ember_seed_menu_categories();

		$terms = get_terms(
			array(
				'taxonomy'   => 'menu_category',
				'hide_empty' => false,
				'slug'       => array( 'drink', 'staple', 'starter', 'otsumami' ),
			)
		);

		self::assertIsArray( $terms );
		self::assertCount( 4, $terms );
		self::assertSame( '1', get_option( 'ember_menu_categories_seeded' ) );

		$drink = get_term_by( 'slug', 'drink', 'menu_category' );
		self::assertInstanceOf( WP_Term::class, $drink );
		self::assertSame( '10', get_term_meta( $drink->term_id, 'ember_menu_category_order', true ) );

		ember_seed_menu_categories();

		$terms_after_second_run = get_terms(
			array(
				'taxonomy'   => 'menu_category',
				'hide_empty' => false,
				'slug'       => array( 'drink', 'staple', 'starter', 'otsumami' ),
			)
		);

		self::assertIsArray( $terms_after_second_run );
		self::assertCount( 4, $terms_after_second_run );
	}

	public function test_get_menu_categories_sorted_orders_by_meta(): void {
		delete_option( 'ember_menu_categories_seeded' );
		foreach ( array( 'drink', 'staple', 'starter', 'otsumami' ) as $slug ) {
			$existing = term_exists( $slug, 'menu_category' );
			if ( is_array( $existing ) && isset( $existing['term_id'] ) ) {
				wp_delete_term( (int) $existing['term_id'], 'menu_category' );
			}
		}
		ember_seed_menu_categories();

		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );
		$drink   = get_term_by( 'slug', 'drink', 'menu_category' );
		$staple  = get_term_by( 'slug', 'staple', 'menu_category' );
		wp_set_object_terms( $post_id, array( (int) $drink->term_id, (int) $staple->term_id ), 'menu_category' );

		$sorted = ember_get_menu_categories_sorted( true );
		$slugs  = wp_list_pluck( $sorted, 'slug' );

		self::assertSame( array( 'drink', 'staple' ), $slugs );
	}
}
