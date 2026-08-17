<?php
/**
 * Tests for ember_format_staff().
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class FormatStaffTest extends TestCase {
	protected function tearDown(): void {
		ember_test_reset_user_meta();
		parent::tearDown();
	}

	public function test_staff_sns_meta_key_matches_network(): void {
		self::assertSame('ember_staff_facebook_url', ember_staff_sns_meta_key('facebook'));
		self::assertSame('ember_staff_x_url', ember_staff_sns_meta_key('x'));
		self::assertSame('ember_staff_instagram_url', ember_staff_sns_meta_key('instagram'));
		self::assertSame('ember_staff_youtube_url', ember_staff_sns_meta_key('youtube'));
		self::assertSame('ember_staff_tiktok_url', ember_staff_sns_meta_key('tiktok'));
	}

	public function test_formats_staff_with_defaults(): void {
		$user = new WP_User(10, '高橋 隼人');

		$staff = ember_format_staff($user);

		self::assertSame(10, $staff['id']);
		self::assertSame('高橋 隼人', $staff['name']);
		self::assertSame('スタッフ', $staff['position']);
		self::assertSame('', $staff['message']);
		self::assertSame('', $staff['facebook']);
		self::assertSame('', $staff['x_url']);
		self::assertSame('', $staff['instagram']);
		self::assertSame('', $staff['youtube']);
		self::assertSame('', $staff['tiktok']);
		self::assertSame(array(), $staff['sns_links']);
		self::assertSame('https://example.test/theme/images/staff-default.webp', $staff['photo_url']);
		self::assertSame('高橋 隼人', $staff['photo_alt']);
	}

	public function test_formats_staff_with_meta(): void {
		$user = new WP_User(11, 'Fallback Name');
		ember_test_set_user_meta(11, 'ember_staff_position', '料理長');
		ember_test_set_user_meta(11, 'ember_staff_message', '炭火焼きひと筋15年。');
		ember_test_set_user_meta(11, 'ember_staff_instagram_url', 'https://www.instagram.com/example/');
		ember_test_set_user_meta(11, 'ember_staff_x_url', 'https://x.com/example');
		ember_test_set_user_meta(11, 'ember_staff_facebook_url', 'https://www.facebook.com/example');
		ember_test_set_user_meta(11, 'ember_staff_youtube_url', 'https://www.youtube.com/@example');
		ember_test_set_user_meta(11, 'ember_staff_tiktok_url', 'https://www.tiktok.com/@example');
		ember_test_set_user_meta(11, 'ember_staff_photo_id', 99);

		$staff = ember_format_staff($user);

		self::assertSame('Fallback Name', $staff['name']);
		self::assertSame('料理長', $staff['position']);
		self::assertSame('炭火焼きひと筋15年。', $staff['message']);
		self::assertSame('https://www.facebook.com/example', $staff['facebook']);
		self::assertSame('https://x.com/example', $staff['x_url']);
		self::assertSame('https://www.instagram.com/example/', $staff['instagram']);
		self::assertSame('https://www.youtube.com/@example', $staff['youtube']);
		self::assertSame('https://www.tiktok.com/@example', $staff['tiktok']);
		self::assertSame(
			array('facebook', 'x', 'instagram', 'youtube', 'tiktok'),
			array_column($staff['sns_links'], 'network')
		);
		self::assertSame('https://example.test/uploads/99-full.jpg', $staff['photo_url']);
	}

	public function test_staff_sns_links_skip_empty_urls_and_keep_footer_order(): void {
		$user = new WP_User(12, '部分公開スタッフ');
		ember_test_set_user_meta(12, 'ember_staff_facebook_url', 'https://www.facebook.com/example');
		ember_test_set_user_meta(12, 'ember_staff_tiktok_url', 'https://www.tiktok.com/@example');

		$staff = ember_format_staff($user);

		self::assertSame(
			array(
				array(
					'network' => 'facebook',
					'label' => 'Facebook',
					'url' => 'https://www.facebook.com/example',
				),
				array(
					'network' => 'tiktok',
					'label' => 'TikTok',
					'url' => 'https://www.tiktok.com/@example',
				),
			),
			$staff['sns_links']
		);
	}
}
