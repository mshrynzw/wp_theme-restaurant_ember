<?php
/**
 * Integration tests for WordPress nav menu setup and rendering.
 *
 * @package restaurant-ember
 */

class NavMenusTest extends WP_UnitTestCase {
	public function set_up(): void {
		parent::set_up();
		update_option( 'permalink_structure', '/%postname%/' );
		global $wp_rewrite;
		$wp_rewrite->init();
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		flush_rewrite_rules( false );
	}

	public function tear_down(): void {
		$this->reset_nav_menu_locations();
		parent::tear_down();
	}

	private function reset_nav_menu_locations(): void {
		set_theme_mod( 'nav_menu_locations', array() );
	}

	private function delete_all_nav_menus(): void {
		$menus = wp_get_nav_menus();
		if ( ! is_array( $menus ) ) {
			return;
		}
		foreach ( $menus as $menu ) {
			wp_delete_nav_menu( (int) $menu->term_id );
		}
	}

	public function test_ensure_nav_menu_creates_menu_once(): void {
		$first_id  = ember_ensure_nav_menu( 'Integration Nav Menu' );
		$second_id = ember_ensure_nav_menu( 'Integration Nav Menu' );

		self::assertGreaterThan( 0, $first_id );
		self::assertSame( $first_id, $second_id );
	}

	public function test_seed_default_nav_menu_items_matches_fallback_items(): void {
		ember_setup_pages_on_switch();

		$menu_id = ember_ensure_nav_menu( 'Seed Test Menu' );
		ember_seed_default_nav_menu_items( $menu_id );

		$menu_items = wp_get_nav_menu_items( $menu_id );
		$fallback   = ember_get_header_nav_items();

		self::assertIsArray( $menu_items );
		self::assertCount( count( $fallback ), $menu_items );

		foreach ( $fallback as $index => $expected ) {
			$actual = $menu_items[ $index ];
			self::assertInstanceOf( WP_Post::class, $actual );
			self::assertSame( $expected['label'], $actual->title );
			self::assertSame( $expected['url'], $actual->url );
		}

		$before_count = count( $menu_items );
		ember_seed_default_nav_menu_items( $menu_id );
		$after_items = wp_get_nav_menu_items( $menu_id );

		self::assertIsArray( $after_items );
		self::assertCount( $before_count, $after_items );
	}

	public function test_setup_default_menus_assigns_primary_location(): void {
		$this->delete_all_nav_menus();
		$this->reset_nav_menu_locations();
		ember_setup_pages_on_switch();
		ember_setup_default_menus();

		self::assertTrue( has_nav_menu( 'primary' ) );

		$locations = get_nav_menu_locations();
		self::assertArrayHasKey( 'primary', $locations );
		self::assertArrayHasKey( 'footer', $locations );
		self::assertGreaterThan( 0, (int) $locations['primary'] );
		self::assertSame( (int) $locations['primary'], (int) $locations['footer'] );

		$menu_items = wp_get_nav_menu_items( (int) $locations['primary'] );
		self::assertIsArray( $menu_items );
		self::assertCount( 4, $menu_items );
	}

	public function test_setup_default_menus_does_not_overwrite_existing_assignment(): void {
		$this->reset_nav_menu_locations();
		ember_setup_pages_on_switch();

		$custom_menu_id = ember_ensure_nav_menu( 'Custom Existing Menu' );
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $custom_menu_id,
			)
		);

		ember_setup_default_menus();

		$locations = get_nav_menu_locations();
		self::assertSame( $custom_menu_id, (int) $locations['primary'] );
	}

	public function test_primary_nav_output_uses_assigned_menu(): void {
		$this->reset_nav_menu_locations();

		$menu_id = ember_ensure_nav_menu( 'TEST' );
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'サンプルページ',
				'menu-item-url'    => home_url( '/sample-page/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $menu_id,
				'footer'  => $menu_id,
			)
		);

		ob_start();
		ember_render_primary_nav();
		$header_html = (string) ob_get_clean();

		ob_start();
		ember_render_footer_nav();
		$footer_html = (string) ob_get_clean();

		self::assertStringContainsString( 'サンプルページ', $header_html );
		self::assertStringContainsString( 'nav-link', $header_html );
		self::assertStringContainsString( home_url( '/sample-page/' ), $header_html );
		self::assertStringNotContainsString( 'はじめに', $header_html );

		self::assertStringContainsString( 'サンプルページ', $footer_html );
		self::assertStringContainsString( '<ul class="space-y-3 text-sm">', $footer_html );
		self::assertStringContainsString( '<li>', $footer_html );
		self::assertStringNotContainsString( 'はじめに', $footer_html );
	}

	public function test_primary_nav_fallback_when_unassigned(): void {
		$this->reset_nav_menu_locations();
		ember_setup_pages_on_switch();

		ob_start();
		ember_render_primary_nav();
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'はじめに', $html );
		self::assertStringContainsString( 'お店について', $html );
		self::assertStringContainsString( 'nav-link', $html );
	}

	public function test_footer_nav_falls_back_to_primary_location(): void {
		$this->reset_nav_menu_locations();

		$menu_id = ember_ensure_nav_menu( 'Primary Only Menu' );
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'ヘッダー専用',
				'menu-item-url'    => home_url( '/header-only/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $menu_id,
			)
		);

		ob_start();
		ember_render_footer_nav();
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'ヘッダー専用', $html );
		self::assertStringNotContainsString( 'はじめに', $html );
	}

	public function test_header_and_footer_use_their_own_locations(): void {
		$this->reset_nav_menu_locations();

		$header_menu = ember_ensure_nav_menu( 'Header Only' );
		$footer_menu = ember_ensure_nav_menu( 'Footer Only' );

		wp_update_nav_menu_item(
			$header_menu,
			0,
			array(
				'menu-item-title'  => 'Header Item',
				'menu-item-url'    => home_url( '/header-item/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
		wp_update_nav_menu_item(
			$footer_menu,
			0,
			array(
				'menu-item-title'  => 'Footer Item',
				'menu-item-url'    => home_url( '/footer-item/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $header_menu,
				'footer'  => $footer_menu,
			)
		);

		ob_start();
		ember_render_primary_nav();
		$header_html = (string) ob_get_clean();

		ob_start();
		ember_render_footer_nav();
		$footer_html = (string) ob_get_clean();

		self::assertStringContainsString( 'Header Item', $header_html );
		self::assertStringNotContainsString( 'Footer Item', $header_html );
		self::assertStringContainsString( 'Footer Item', $footer_html );
		self::assertStringNotContainsString( 'Header Item', $footer_html );
	}

	public function test_setup_default_menus_assigns_single_existing_menu(): void {
		$this->delete_all_nav_menus();
		$this->reset_nav_menu_locations();

		$existing_menu_id = ember_ensure_nav_menu( 'Customer Menu' );
		wp_update_nav_menu_item(
			$existing_menu_id,
			0,
			array(
				'menu-item-title'  => 'About',
				'menu-item-url'    => home_url( '/about/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);

		ember_setup_default_menus();

		$locations = get_nav_menu_locations();
		self::assertSame( $existing_menu_id, (int) $locations['primary'] );
	}

	public function test_primary_nav_outputs_submenu_items(): void {
		$this->assign_nested_nav_menu();

		ob_start();
		ember_render_primary_nav();
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'nav-item--has-children', $html );
		self::assertStringContainsString( 'class="sub-menu"', $html );
		self::assertStringContainsString( 'aria-haspopup="true"', $html );
		self::assertStringContainsString( 'お品書き', $html );
		self::assertStringContainsString( 'お店について', $html );
		self::assertStringContainsString( 'はじめに', $html );
	}

	public function test_footer_nav_outputs_nested_list(): void {
		$this->assign_nested_nav_menu();

		ob_start();
		ember_render_footer_nav();
		$html = (string) ob_get_clean();

		self::assertStringContainsString( 'nav-item--has-children', $html );
		self::assertStringContainsString( '<ul class="sub-menu">', $html );
		self::assertStringContainsString( 'お品書き', $html );
		self::assertStringContainsString( 'お店について', $html );
	}

	public function test_nav_does_not_output_third_level_items(): void {
		$this->reset_nav_menu_locations();

		$menu_id   = ember_ensure_nav_menu( 'Deep Nested Menu' );
		$parent_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => '親項目',
				'menu-item-url'    => home_url( '/parent/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
		$child_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => '子項目',
				'menu-item-url'       => home_url( '/child/' ),
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $parent_id,
			)
		);
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => '孫項目',
				'menu-item-url'       => home_url( '/grandchild/' ),
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $child_id,
			)
		);
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $menu_id,
				'footer'  => $menu_id,
			)
		);

		ob_start();
		ember_render_primary_nav();
		$html = (string) ob_get_clean();

		self::assertStringContainsString( '親項目', $html );
		self::assertStringContainsString( '子項目', $html );
		self::assertStringNotContainsString( '孫項目', $html );
	}

	private function assign_nested_nav_menu(): int {
		$this->reset_nav_menu_locations();

		$menu_id   = ember_ensure_nav_menu( 'Nested Nav Menu' );
		$parent_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => 'はじめに',
				'menu-item-url'    => home_url( '/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'お品書き',
				'menu-item-url'       => home_url( '/menu/' ),
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $parent_id,
			)
		);
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'お店について',
				'menu-item-url'       => home_url( '/about/' ),
				'menu-item-status'    => 'publish',
				'menu-item-type'      => 'custom',
				'menu-item-parent-id' => $parent_id,
			)
		);
		set_theme_mod(
			'nav_menu_locations',
			array(
				'primary' => $menu_id,
				'footer'  => $menu_id,
			)
		);

		return $menu_id;
	}
}
