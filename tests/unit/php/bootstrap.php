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

$GLOBALS['ember_test_user_meta']  = array();
$GLOBALS['ember_test_theme_mods'] = array();

/**
 * @param int    $user_id User ID.
 * @param string $key     Meta key.
 * @param mixed  $value   Meta value.
 */
function ember_test_set_user_meta(int $user_id, string $key, mixed $value): void {
	$GLOBALS['ember_test_user_meta'][$user_id][$key] = $value;
}

function ember_test_reset_user_meta(): void {
	$GLOBALS['ember_test_user_meta'] = array();
}

function ember_test_reset_theme_mods(): void {
	$GLOBALS['ember_test_theme_mods'] = array();
}

if (! function_exists('get_user_meta')) {
	/**
	 * @param int    $user_id User ID.
	 * @param string $key     Meta key.
	 * @param bool   $single  Single value.
	 * @return mixed
	 */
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
	/**
	 * @param string $name    Setting name.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	function get_theme_mod($name, $default = false) {
		$key = (string) $name;
		if (array_key_exists($key, $GLOBALS['ember_test_theme_mods'])) {
			return $GLOBALS['ember_test_theme_mods'][$key];
		}
		return $default;
	}
}

if (! function_exists('sanitize_text_field')) {
	function sanitize_text_field($str) {
		return trim(strip_tags((string) $str));
	}
}

if (! function_exists('sanitize_textarea_field')) {
	function sanitize_textarea_field($str) {
		return trim((string) $str);
	}
}

if (! function_exists('esc_url_raw')) {
	function esc_url_raw($url) {
		return filter_var((string) $url, FILTER_SANITIZE_URL) ?: '';
	}
}

if (! function_exists('absint')) {
	function absint($value) {
		return abs((int) $value);
	}
}

if (! function_exists('esc_html')) {
	function esc_html($text) {
		return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
	}
}

if (! function_exists('esc_attr')) {
	function esc_attr($text) {
		return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
	}
}

if (! function_exists('esc_url')) {
	function esc_url($url) {
		return htmlspecialchars((string) $url, ENT_QUOTES, 'UTF-8');
	}
}
