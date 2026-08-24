<?php
/**
 * PHPUnit bootstrap for WordPress-free unit tests.
 *
 * @package restaurant-ember
 */

declare(strict_types=1);

$autoload = dirname(__DIR__, 3) . '/vendor/autoload.php';
if (is_readable($autoload)) {
	require_once $autoload;
}

defined('ABSPATH') || define('ABSPATH', dirname(__DIR__, 3) . '/');

if (! class_exists('WP_User')) {
	class WP_User {
		public int $ID;
		public string $display_name;

		public function __construct(int $id = 0, string $display_name = '') {
			$this->ID           = $id;
			$this->display_name = $display_name;
		}
	}
}

if (! class_exists('WP_Post')) {
	class WP_Post {
		public int $ID = 0;
		public string $post_name = '';
		public string $post_type = 'post';
	}
}

if (! class_exists('WP_Term')) {
	class WP_Term {
		public int $term_id = 0;
		public string $name = '';
		public string $slug = '';
		public string $taxonomy = 'category';
	}
}

$GLOBALS['ember_test_user_meta']    = array();
$GLOBALS['ember_test_theme_mods']   = array();
$GLOBALS['ember_test_videos']       = array();
$GLOBALS['ember_test_categories']   = array();
$GLOBALS['ember_test_flags']      = array(
	'is_front_page' => false,
	'is_home'       => false,
	'is_singular'   => false,
	'singular_type' => 'post',
	'is_category'   => false,
	'is_tag'        => false,
	'is_date'       => false,
	'is_author'     => false,
	'is_tax'        => false,
	'taxonomy'      => '',
	'is_post_type_archive' => false,
	'post_type_archive'    => '',
	'page_template' => '',
	'queried'       => null,
	'page_for_posts'=> 0,
	'about_page'    => null,
	'menu_archive'  => '',
);

function ember_test_set_user_meta(int $user_id, string $key, mixed $value): void {
	$GLOBALS['ember_test_user_meta'][$user_id][$key] = $value;
}

function ember_test_reset_user_meta(): void {
	$GLOBALS['ember_test_user_meta'] = array();
}

function ember_test_reset_theme_mods(): void {
	$GLOBALS['ember_test_theme_mods'] = array();
}

function ember_test_set_video_attachment(int $id, string $url, string $mime = 'video/mp4'): void {
	$GLOBALS['ember_test_videos'][$id] = array(
		'url'  => $url,
		'mime' => $mime,
	);
}

function ember_test_reset_videos(): void {
	$GLOBALS['ember_test_videos'] = array();
}

function ember_test_set_categories(int $post_id, array $terms): void {
	$GLOBALS['ember_test_categories'][$post_id] = $terms;
}

function ember_test_reset_categories(): void {
	$GLOBALS['ember_test_categories'] = array();
}

function ember_test_reset_flags(): void {
	$GLOBALS['ember_test_flags'] = array(
		'is_front_page' => false,
		'is_home'       => false,
		'is_singular'   => false,
		'singular_type' => 'post',
		'is_category'   => false,
		'is_tag'        => false,
		'is_date'       => false,
		'is_author'     => false,
		'is_tax'        => false,
		'taxonomy'      => '',
		'is_post_type_archive' => false,
		'post_type_archive'    => '',
		'page_template' => '',
		'queried'       => null,
		'page_for_posts'=> 0,
		'about_page'    => null,
		'menu_archive'  => '',
	);
}

if (! function_exists('get_user_meta')) {
	function get_user_meta($user_id, $key = '', $single = false) {
		$meta = $GLOBALS['ember_test_user_meta'][(int) $user_id] ?? array();
		if ('' === $key) {
			return $meta;
		}
		$value = $meta[(string) $key] ?? '';
		return $single ? $value : array($value);
	}
}

if (! function_exists('get_theme_mod')) {
	function get_theme_mod($name, $default = false) {
		$key = (string) $name;
		if (array_key_exists($key, $GLOBALS['ember_test_theme_mods'])) {
			return $GLOBALS['ember_test_theme_mods'][$key];
		}
		return $default;
	}
}

if (! function_exists('set_theme_mod')) {
	function set_theme_mod($name, $value): void {
		$GLOBALS['ember_test_theme_mods'][(string) $name] = $value;
	}
}

if (! function_exists('remove_theme_mod')) {
	function remove_theme_mod($name): void {
		unset($GLOBALS['ember_test_theme_mods'][(string) $name]);
	}
}

if (! function_exists('sanitize_hex_color')) {
	function sanitize_hex_color($color) {
		$color = trim((string) $color);
		if (preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color)) {
			return $color;
		}
		return null;
	}
}

if (! function_exists('sanitize_key')) {
	function sanitize_key($key): string {
		$key = strtolower((string) $key);
		return preg_replace('/[^a-z0-9_\-]/', '', $key) ?? '';
	}
}

if (! function_exists('sanitize_title')) {
	function sanitize_title($title): string {
		$title = strtolower(trim((string) $title));
		$title = preg_replace('/\s+/', '-', $title) ?? '';
		$title = preg_replace('/[^a-z0-9_\-\p{L}]/u', '', $title) ?? '';
		return $title;
	}
}

if (! function_exists('add_query_arg')) {
	/**
	 * @param array<string, string> $query Query args.
	 * @param string                $url   Base URL.
	 */
	function add_query_arg($query, $url): string {
		$url = (string) $url;
		if (! is_array($query)) {
			return $url;
		}
		$pairs = array();
		foreach ($query as $key => $value) {
			$pairs[] = rawurlencode((string) $key) . '=' . rawurlencode((string) $value);
		}
		if (array() === $pairs) {
			return $url;
		}
		$separator = str_contains($url, '?') ? '&' : '?';
		return $url . $separator . implode('&', $pairs);
	}
}

if (! function_exists('sanitize_text_field')) {
	function sanitize_text_field($str): string {
		$str = strip_tags((string) $str);
		$str = preg_replace('/[\r\n\t]+/', ' ', $str) ?? '';
		return trim($str);
	}
}

if (! function_exists('sanitize_textarea_field')) {
	function sanitize_textarea_field($str): string {
		return trim((string) $str);
	}
}

if (! function_exists('sanitize_email')) {
	function sanitize_email($email): string {
		$email = filter_var((string) $email, FILTER_SANITIZE_EMAIL);
		return is_string($email) ? $email : '';
	}
}

if (! function_exists('esc_url_raw')) {
	function esc_url_raw($url): string {
		$clean = filter_var((string) $url, FILTER_SANITIZE_URL);
		return is_string($clean) ? $clean : '';
	}
}

if (! function_exists('absint')) {
	function absint($value): int {
		return abs((int) $value);
	}
}

if (! function_exists('esc_html')) {
	function esc_html($text): string {
		return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
}

if (! function_exists('esc_attr')) {
	function esc_attr($text): string {
		return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	}
}

if (! function_exists('esc_url')) {
	function esc_url($url): string {
		return (string) $url;
	}
}

if (! function_exists('__')) {
	function __($text, $domain = 'default'): string {
		return (string) $text;
	}
}

if (! function_exists('add_action')) {
	function add_action($hook_name, $callback, $priority = 10, $accepted_args = 1): bool {
		return true;
	}
}

if (! function_exists('add_filter')) {
	function add_filter($hook_name, $callback, $priority = 10, $accepted_args = 1): bool {
		return true;
	}
}

if (! function_exists('wp_kses')) {
	function wp_kses($string, $allowed_html, $allowed_protocols = array()) {
		return (string) $string;
	}
}

if (! function_exists('get_theme_file_uri')) {
	function get_theme_file_uri($file = ''): string {
		return 'https://example.test/theme' . (string) $file;
	}
}

if (! function_exists('get_theme_file_path')) {
	function get_theme_file_path($file = ''): string {
		return dirname(__DIR__, 3) . (string) $file;
	}
}

if (! function_exists('wp_attachment_is_image')) {
	function wp_attachment_is_image($attachment_id): bool {
		return (int) $attachment_id > 0;
	}
}

if (! function_exists('wp_get_attachment_image_url')) {
	function wp_get_attachment_image_url($attachment_id, $size = 'thumbnail') {
		if ((int) $attachment_id <= 0) {
			return false;
		}
		return 'https://example.test/uploads/' . (int) $attachment_id . '-' . (string) $size . '.jpg';
	}
}

if (! function_exists('wp_attachment_is')) {
	function wp_attachment_is($type, $attachment = null): bool {
		$id = is_object($attachment) && isset($attachment->ID) ? (int) $attachment->ID : (int) $attachment;
		if ('video' === $type) {
			return isset($GLOBALS['ember_test_videos'][$id]);
		}
		return false;
	}
}

if (! function_exists('wp_get_attachment_url')) {
	function wp_get_attachment_url($attachment_id) {
		$id = (int) $attachment_id;
		if (! isset($GLOBALS['ember_test_videos'][$id]['url'])) {
			return false;
		}
		return $GLOBALS['ember_test_videos'][$id]['url'];
	}
}

if (! function_exists('get_post_mime_type')) {
	function get_post_mime_type($post_id = 0) {
		$id = (int) $post_id;
		return $GLOBALS['ember_test_videos'][$id]['mime'] ?? false;
	}
}

if (! function_exists('get_post_meta')) {
	function get_post_meta($post_id, $key = '', $single = false) {
		return $single ? '' : array();
	}
}

if (! function_exists('home_url')) {
	function home_url($path = ''): string {
		return 'https://example.test' . (string) $path;
	}
}

if (! function_exists('get_option')) {
	function get_option($option, $default = false) {
		if ('page_for_posts' === $option) {
			return $GLOBALS['ember_test_flags']['page_for_posts'];
		}
		return $default;
	}
}

if (! function_exists('get_permalink')) {
	function get_permalink($post = 0): string {
		if ($post instanceof WP_Post) {
			return 'https://example.test/' . $post->post_name . '/';
		}
		if ((int) $post === (int) $GLOBALS['ember_test_flags']['page_for_posts'] && (int) $post > 0) {
			return 'https://example.test/news/';
		}
		return 'https://example.test/?p=' . (int) $post;
	}
}

if (! function_exists('get_the_category')) {
	function get_the_category($post_id = 0) {
		return $GLOBALS['ember_test_categories'][(int) $post_id] ?? array();
	}
}

if (! function_exists('get_the_date')) {
	function get_the_date($format = '', $post = null): string {
		unset($format, $post);
		return '2026年08月10日 13:00';
	}
}

if (! function_exists('get_the_modified_date')) {
	function get_the_modified_date($format = '', $post = null): string {
		unset($format, $post);
		return '2026年08月11日 09:30';
	}
}

if (! function_exists('get_page_by_path')) {
	function get_page_by_path($page_path, $output = OBJECT, $post_type = 'page') {
		if ('about' === $page_path) {
			return $GLOBALS['ember_test_flags']['about_page'];
		}
		return null;
	}
}

if (! function_exists('get_post_type_archive_link')) {
	function get_post_type_archive_link($post_type) {
		if ('menu_item' === $post_type) {
			$link = $GLOBALS['ember_test_flags']['menu_archive'];
			return '' !== $link ? $link : false;
		}
		return false;
	}
}

if (! function_exists('is_front_page')) {
	function is_front_page(): bool {
		return (bool) $GLOBALS['ember_test_flags']['is_front_page'];
	}
}

if (! function_exists('is_home')) {
	function is_home(): bool {
		return (bool) $GLOBALS['ember_test_flags']['is_home'];
	}
}

if (! function_exists('is_singular')) {
	function is_singular($post_types = ''): bool {
		if (! $GLOBALS['ember_test_flags']['is_singular']) {
			return false;
		}
		if ('' === $post_types || array() === $post_types) {
			return true;
		}
		$types = (array) $post_types;
		return in_array($GLOBALS['ember_test_flags']['singular_type'], $types, true);
	}
}

if (! function_exists('is_category')) {
	function is_category(): bool {
		return (bool) $GLOBALS['ember_test_flags']['is_category'];
	}
}

if (! function_exists('is_tag')) {
	function is_tag(): bool {
		return (bool) $GLOBALS['ember_test_flags']['is_tag'];
	}
}

if (! function_exists('is_date')) {
	function is_date(): bool {
		return (bool) $GLOBALS['ember_test_flags']['is_date'];
	}
}

if (! function_exists('is_author')) {
	function is_author(): bool {
		return (bool) $GLOBALS['ember_test_flags']['is_author'];
	}
}

if (! function_exists('is_tax')) {
	function is_tax($taxonomy = '', $term = ''): bool {
		if (! $GLOBALS['ember_test_flags']['is_tax']) {
			return false;
		}
		if ('' === $taxonomy) {
			return true;
		}
		return $GLOBALS['ember_test_flags']['taxonomy'] === $taxonomy;
	}
}

if (! function_exists('is_post_type_archive')) {
	function is_post_type_archive($post_types = ''): bool {
		if (! $GLOBALS['ember_test_flags']['is_post_type_archive']) {
			return false;
		}
		if ('' === $post_types) {
			return true;
		}
		return in_array($GLOBALS['ember_test_flags']['post_type_archive'], (array) $post_types, true);
	}
}

if (! function_exists('is_page_template')) {
	function is_page_template($template = ''): bool {
		$current = (string) $GLOBALS['ember_test_flags']['page_template'];
		if ('' === $template) {
			return '' !== $current;
		}
		return $current === $template;
	}
}

if (! function_exists('get_queried_object')) {
	function get_queried_object() {
		return $GLOBALS['ember_test_flags']['queried'];
	}
}

if (! defined('OBJECT')) {
	define('OBJECT', 'OBJECT');
}

require_once dirname(__DIR__, 3) . '/inc/helpers.php';
require_once dirname(__DIR__, 3) . '/inc/colors.php';
require_once dirname(__DIR__, 3) . '/inc/customizer.php';
require_once dirname(__DIR__, 3) . '/inc/enqueue.php';
require_once dirname(__DIR__, 3) . '/inc/staff.php';

