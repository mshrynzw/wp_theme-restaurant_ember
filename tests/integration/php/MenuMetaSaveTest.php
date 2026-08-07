<?php
/**
 * Integration tests for menu item meta saving.
 *
 * @package restaurant-ember
 */

class MenuMetaSaveTest extends WP_UnitTestCase {
	public function tear_down(): void {
		$_POST = array();
		wp_set_current_user( 0 );
		parent::tear_down();
	}

	public function test_saves_price_meta_with_valid_nonce_and_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );

		$_POST['ember_menu_item_price_nonce'] = wp_create_nonce( 'ember_menu_item_price_save' );
		$_POST['ember_menu_item_price']       = '700円（税込み）';

		ember_menu_item_price_save( $post_id );

		self::assertSame( '700円（税込み）', get_post_meta( $post_id, 'ember_menu_item_price', true ) );
	}

	public function test_does_not_save_without_valid_nonce(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );

		$_POST['ember_menu_item_price_nonce'] = 'invalid';
		$_POST['ember_menu_item_price']       = '980円（税込み）';

		ember_menu_item_price_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'ember_menu_item_price', true ) );
	}

	public function test_does_not_save_without_edit_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$post_id = self::factory()->post->create( array( 'post_type' => 'menu_item' ) );

		$_POST['ember_menu_item_price_nonce'] = wp_create_nonce( 'ember_menu_item_price_save' );
		$_POST['ember_menu_item_price']       = '980円（税込み）';

		ember_menu_item_price_save( $post_id );

		self::assertSame( '', get_post_meta( $post_id, 'ember_menu_item_price', true ) );
	}
}
