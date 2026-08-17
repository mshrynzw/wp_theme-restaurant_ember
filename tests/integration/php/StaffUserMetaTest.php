<?php
/**
 * Integration tests for staff user meta.
 *
 * @package restaurant-ember
 */

class StaffUserMetaTest extends WP_UnitTestCase {
	public function tear_down(): void {
		$_POST = array();
		wp_set_current_user( 0 );
		parent::tear_down();
	}

	public function test_saves_staff_user_meta_with_valid_nonce_and_capability(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$user_id = self::factory()->user->create( array( 'display_name' => 'Target User' ) );

		$_POST['ember_staff_user_nonce']    = wp_create_nonce( 'ember_staff_user_save' );
		$_POST['ember_staff_is_public']     = '1';
		$_POST['ember_staff_order']         = '20';
		$_POST['ember_staff_position']      = '料理長';
		$_POST['ember_staff_message']       = "炭火焼きひと筋\n火加減で味を決める";
		$_POST['ember_staff_instagram_url'] = 'https://www.instagram.com/example/';
		$_POST['ember_staff_x_url']         = 'https://x.com/example';
		$_POST['ember_staff_facebook_url']  = 'https://www.facebook.com/example';
		$_POST['ember_staff_youtube_url']   = 'https://www.youtube.com/@example';
		$_POST['ember_staff_tiktok_url']    = 'https://www.tiktok.com/@example';
		$_POST['ember_staff_photo_id']      = '123';

		ember_save_staff_fields( $user_id );

		self::assertSame( '1', get_user_meta( $user_id, 'ember_staff_is_public', true ) );
		self::assertSame( '20', get_user_meta( $user_id, 'ember_staff_order', true ) );
		self::assertSame( '料理長', get_user_meta( $user_id, 'ember_staff_position', true ) );
		self::assertSame( "炭火焼きひと筋\n火加減で味を決める", get_user_meta( $user_id, 'ember_staff_message', true ) );
		self::assertSame( 'https://www.facebook.com/example', get_user_meta( $user_id, 'ember_staff_facebook_url', true ) );
		self::assertSame( 'https://x.com/example', get_user_meta( $user_id, 'ember_staff_x_url', true ) );
		self::assertSame( 'https://www.instagram.com/example/', get_user_meta( $user_id, 'ember_staff_instagram_url', true ) );
		self::assertSame( 'https://www.youtube.com/@example', get_user_meta( $user_id, 'ember_staff_youtube_url', true ) );
		self::assertSame( 'https://www.tiktok.com/@example', get_user_meta( $user_id, 'ember_staff_tiktok_url', true ) );
		self::assertSame( '123', get_user_meta( $user_id, 'ember_staff_photo_id', true ) );
	}

	public function test_does_not_save_without_valid_nonce(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$user_id = self::factory()->user->create();

		$_POST['ember_staff_user_nonce'] = 'invalid';
		$_POST['ember_staff_position']   = '保存されない役職';

		ember_save_staff_fields( $user_id );

		self::assertSame( '', get_user_meta( $user_id, 'ember_staff_position', true ) );
	}

	public function test_get_public_staff_filters_and_sorts_by_order(): void {
		$first  = self::factory()->user->create( array( 'display_name' => 'First' ) );
		$third  = self::factory()->user->create( array( 'display_name' => 'Third' ) );
		$second = self::factory()->user->create( array( 'display_name' => 'Second' ) );
		$hidden = self::factory()->user->create( array( 'display_name' => 'Hidden' ) );

		update_user_meta( $first, 'ember_staff_is_public', '1' );
		update_user_meta( $first, 'ember_staff_order', 10 );
		update_user_meta( $second, 'ember_staff_is_public', '1' );
		update_user_meta( $second, 'ember_staff_order', 20 );
		update_user_meta( $third, 'ember_staff_is_public', '1' );
		update_user_meta( $third, 'ember_staff_order', 30 );
		update_user_meta( $hidden, 'ember_staff_is_public', '' );
		update_user_meta( $hidden, 'ember_staff_order', 1 );

		$users = ember_get_public_staff();
		$ids   = wp_list_pluck( $users, 'ID' );

		self::assertSame( array( $first, $second, $third ), $ids );
	}
}
