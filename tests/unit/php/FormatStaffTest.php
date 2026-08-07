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

	public function test_formats_staff_with_defaults(): void {
		$user = new WP_User(10, '高橋 隼人');

		$staff = ember_format_staff($user);

		self::assertSame(10, $staff['id']);
		self::assertSame('高橋 隼人', $staff['name']);
		self::assertSame('スタッフ', $staff['position']);
		self::assertSame('', $staff['message']);
		self::assertSame('https://example.test/theme/images/staff-default.webp', $staff['photo_url']);
		self::assertSame('高橋 隼人', $staff['photo_alt']);
	}

	public function test_formats_staff_with_meta(): void {
		$user = new WP_User(11, 'Fallback Name');
		ember_test_set_user_meta(11, 'ember_staff_position', '料理長');
		ember_test_set_user_meta(11, 'ember_staff_message', '炭火焼きひと筋15年。');
		ember_test_set_user_meta(11, 'ember_staff_instagram_url', 'https://www.instagram.com/example/');
		ember_test_set_user_meta(11, 'ember_staff_x_url', 'https://x.com/example');
		ember_test_set_user_meta(11, 'ember_staff_photo_id', 99);

		$staff = ember_format_staff($user);

		self::assertSame('Fallback Name', $staff['name']);
		self::assertSame('料理長', $staff['position']);
		self::assertSame('炭火焼きひと筋15年。', $staff['message']);
		self::assertSame('https://www.instagram.com/example/', $staff['instagram']);
		self::assertSame('https://x.com/example', $staff['x_url']);
		self::assertSame('https://example.test/uploads/99-full.jpg', $staff['photo_url']);
	}
}
