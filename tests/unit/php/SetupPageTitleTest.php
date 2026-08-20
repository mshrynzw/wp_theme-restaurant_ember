<?php
/**
 * Tests for ember_should_relocalize_page_title().
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 3) . '/inc/setup-pages.php';

final class SetupPageTitleTest extends TestCase {
	public function test_relocalizes_english_about_and_news_titles(): void {
		self::assertTrue(ember_should_relocalize_page_title('About', array('About'), 'お店について'));
		self::assertTrue(ember_should_relocalize_page_title('News', array('News'), 'お知らせ'));
	}

	public function test_does_not_overwrite_custom_or_already_localized_titles(): void {
		self::assertFalse(ember_should_relocalize_page_title('お店について', array('About'), 'お店について'));
		self::assertFalse(ember_should_relocalize_page_title('私たちについて', array('About'), 'お店について'));
		self::assertFalse(ember_should_relocalize_page_title('お知らせ', array('News'), 'お知らせ'));
		self::assertFalse(ember_should_relocalize_page_title('店からのお知らせ', array('News'), 'お知らせ'));
	}

	public function test_does_not_relocalize_empty_or_non_legacy_titles(): void {
		self::assertFalse(ember_should_relocalize_page_title('', array('About'), 'お店について'));
		self::assertFalse(ember_should_relocalize_page_title('About', array(), 'お店について'));
		self::assertFalse(ember_should_relocalize_page_title('About', array('About'), ''));
		self::assertFalse(ember_should_relocalize_page_title('Home', array(), 'Home'));
	}
}
