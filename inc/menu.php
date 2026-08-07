<?php
/**
 * お品書き: カスタム投稿タイプ menu_item + タクソノミー menu_category
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * CPT・タクソノミー登録。
 */
function ember_register_menu_item_cpt() {
	$labels = array(
		'name'               => __( 'お品書き', 'restaurant-ember' ),
		'singular_name'      => __( 'お品書き', 'restaurant-ember' ),
		'add_new'            => __( '新規追加', 'restaurant-ember' ),
		'add_new_item'       => __( 'お品書きを追加', 'restaurant-ember' ),
		'edit_item'          => __( 'お品書きを編集', 'restaurant-ember' ),
		'new_item'           => __( '新しいお品書き', 'restaurant-ember' ),
		'view_item'          => __( 'お品書きを表示', 'restaurant-ember' ),
		'search_items'       => __( 'お品書きを検索', 'restaurant-ember' ),
		'not_found'          => __( 'お品書きが見つかりません', 'restaurant-ember' ),
		'not_found_in_trash' => __( 'ゴミ箱にお品書きはありません', 'restaurant-ember' ),
		'all_items'          => __( 'お品書き一覧', 'restaurant-ember' ),
		'menu_name'          => __( 'お品書き', 'restaurant-ember' ),
	);

	register_post_type(
		'menu_item',
		array(
			'labels'            => $labels,
			'public'            => true,
			'has_archive'       => true,
			'show_ui'           => true,
			'show_in_menu'      => true,
			'show_in_nav_menus' => true,
			'show_in_admin_bar' => true,
			'show_in_rest'      => true,
			'menu_icon'         => 'dashicons-food',
			'menu_position'     => 20,
			'capability_type'   => 'post',
			'supports'          => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'taxonomies'        => array( 'post_tag' ),
			'rewrite'           => array(
				'slug'       => 'menu',
				'with_front' => false,
			),
		)
	);

	$tax_labels = array(
		'name'          => __( 'お品書きカテゴリ', 'restaurant-ember' ),
		'singular_name' => __( 'お品書きカテゴリ', 'restaurant-ember' ),
		'search_items'  => __( 'カテゴリを検索', 'restaurant-ember' ),
		'all_items'     => __( 'すべてのカテゴリ', 'restaurant-ember' ),
		'edit_item'     => __( 'カテゴリを編集', 'restaurant-ember' ),
		'update_item'   => __( 'カテゴリを更新', 'restaurant-ember' ),
		'add_new_item'  => __( '新規カテゴリを追加', 'restaurant-ember' ),
		'new_item_name' => __( '新しいカテゴリ名', 'restaurant-ember' ),
	);

	register_taxonomy(
		'menu_category',
		array( 'menu_item' ),
		array(
			'labels'            => $tax_labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'         => 'menu-category',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);

	register_taxonomy_for_object_type( 'post_tag', 'menu_item' );
}
add_action( 'init', 'ember_register_menu_item_cpt', 0 );

/**
 * 投稿メタ: 価格表示用。
 */
function ember_register_menu_item_post_meta() {
	register_post_meta(
		'menu_item',
		'ember_menu_item_price',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'ember_register_menu_item_post_meta' );

/**
 * 管理画面: 価格メタボックス。
 */
function ember_menu_item_price_meta_box() {
	add_meta_box(
		'ember_menu_item_price',
		__( '価格', 'restaurant-ember' ),
		'ember_menu_item_price_meta_box_render',
		'menu_item',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'ember_menu_item_price_meta_box' );

/**
 * @param WP_Post $post Post object.
 */
function ember_menu_item_price_meta_box_render( $post ) {
	wp_nonce_field( 'ember_menu_item_price_save', 'ember_menu_item_price_nonce' );
	$price = get_post_meta( $post->ID, 'ember_menu_item_price', true );
	$price = is_string( $price ) ? $price : '';
	?>
	<p>
		<label for="ember_menu_item_price_input"><?php esc_html_e( '価格（表示用）', 'restaurant-ember' ); ?></label>
		<input
			type="text"
			id="ember_menu_item_price_input"
			name="ember_menu_item_price"
			class="widefat"
			value="<?php echo esc_attr( $price ); ?>"
			placeholder="<?php echo esc_attr__( '例: 700円（税込み）', 'restaurant-ember' ); ?>"
		/>
	</p>
	<p class="description"><?php esc_html_e( '税込価格で入力してください。空欄なら表示されません。', 'restaurant-ember' ); ?></p>
	<?php
}

/**
 * @param int $post_id Post ID.
 */
function ember_menu_item_price_save( $post_id ) {
	if ( ! isset( $_POST['ember_menu_item_price_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['ember_menu_item_price_nonce'] ) ),
		'ember_menu_item_price_save'
	) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'menu_item' !== get_post_type( $post_id ) ) {
		return;
	}

	$price = isset( $_POST['ember_menu_item_price'] ) ? sanitize_text_field( wp_unslash( $_POST['ember_menu_item_price'] ) ) : '';
	update_post_meta( $post_id, 'ember_menu_item_price', $price );
}
add_action( 'save_post_menu_item', 'ember_menu_item_price_save' );

/**
 * お品書きアーカイブ URL。
 *
 * @return string
 */
function ember_get_menu_archive_url() {
	$url = get_post_type_archive_link( 'menu_item' );
	return is_string( $url ) && '' !== $url ? $url : home_url( '/menu/' );
}

/**
 * 初期カテゴリを未登録時のみ作成（冪等）。
 */
function ember_seed_menu_categories() {
	if ( get_option( 'ember_menu_categories_seeded' ) ) {
		return;
	}

	$defs = array(
		array(
			'name'  => 'お飲み物',
			'slug'  => 'drink',
			'order' => 10,
		),
		array(
			'name'  => '主食',
			'slug'  => 'staple',
			'order' => 20,
		),
		array(
			'name'  => '前菜',
			'slug'  => 'starter',
			'order' => 30,
		),
		array(
			'name'  => 'おつまみ',
			'slug'  => 'otsumami',
			'order' => 40,
		),
	);

	foreach ( $defs as $def ) {
		if ( term_exists( $def['slug'], 'menu_category' ) ) {
			continue;
		}
		$result = wp_insert_term(
			$def['name'],
			'menu_category',
			array( 'slug' => $def['slug'] )
		);
		if ( is_wp_error( $result ) ) {
			continue;
		}
		$term_id = isset( $result['term_id'] ) ? (int) $result['term_id'] : 0;
		if ( $term_id > 0 ) {
			update_term_meta( $term_id, 'ember_menu_category_order', (int) $def['order'] );
		}
	}

	update_option( 'ember_menu_categories_seeded', '1', false );
}

/**
 * タームメタ: 表示順。
 */
function ember_register_menu_category_term_meta() {
	register_term_meta(
		'menu_category',
		'ember_menu_category_order',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'show_in_rest'      => true,
			'auth_callback'     => static function () {
				return current_user_can( 'manage_categories' );
			},
		)
	);
}
add_action( 'init', 'ember_register_menu_category_term_meta' );

/**
 * カテゴリ追加画面に「表示順」フィールド。
 *
 * @param string $taxonomy Taxonomy slug.
 */
function ember_menu_category_add_fields( $taxonomy ) {
	unset( $taxonomy );
	wp_nonce_field( 'ember_menu_category_meta_save', 'ember_menu_category_meta_nonce' );
	?>
	<div class="form-field term-order-wrap">
		<label for="ember_menu_category_order"><?php esc_html_e( '表示順（小さいほど上）', 'restaurant-ember' ); ?></label>
		<input type="number" name="ember_menu_category_order" id="ember_menu_category_order" value="0" min="0" step="1" class="small-text" />
	</div>
	<?php
}
add_action( 'menu_category_add_form_fields', 'ember_menu_category_add_fields' );

/**
 * @param WP_Term $term Term object.
 */
function ember_menu_category_edit_fields( $term ) {
	wp_nonce_field( 'ember_menu_category_meta_save', 'ember_menu_category_meta_nonce' );
	$order = (int) get_term_meta( $term->term_id, 'ember_menu_category_order', true );
	?>
	<tr class="form-field term-order-wrap">
		<th scope="row"><label for="ember_menu_category_order"><?php esc_html_e( '表示順（小さいほど上）', 'restaurant-ember' ); ?></label></th>
		<td>
			<input type="number" name="ember_menu_category_order" id="ember_menu_category_order" value="<?php echo esc_attr( (string) $order ); ?>" min="0" step="1" class="small-text" />
		</td>
	</tr>
	<?php
}
add_action( 'menu_category_edit_form_fields', 'ember_menu_category_edit_fields' );

/**
 * @param int $term_id Term ID.
 */
function ember_menu_category_save_fields( $term_id ) {
	if ( ! isset( $_POST['ember_menu_category_meta_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['ember_menu_category_meta_nonce'] ) ),
		'ember_menu_category_meta_save'
	) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$order = isset( $_POST['ember_menu_category_order'] ) ? absint( $_POST['ember_menu_category_order'] ) : 0;
	update_term_meta( $term_id, 'ember_menu_category_order', $order );
}
add_action( 'created_menu_category', 'ember_menu_category_save_fields' );
add_action( 'edited_menu_category', 'ember_menu_category_save_fields' );

/**
 * 投稿があるカテゴリを表示順メタでソート。
 *
 * @param bool $hide_empty 空カテゴリを隠すか。
 * @return array<int, WP_Term>
 */
function ember_get_menu_categories_sorted( $hide_empty = true ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'menu_category',
			'hide_empty' => (bool) $hide_empty,
		)
	);
	if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, 'ember_menu_category_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'ember_menu_category_order', true );
			if ( $oa === $ob ) {
				return $a->term_id <=> $b->term_id;
			}
			return $oa <=> $ob;
		}
	);
	return $terms;
}

/**
 * 指定カテゴリの menu_item を取得。
 *
 * @param int $term_id ターム ID。
 * @return WP_Post[]
 */
function ember_get_menu_items_in_category( $term_id ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'menu_item',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
			'tax_query'      => array(
				array(
					'taxonomy' => 'menu_category',
					'field'    => 'term_id',
					'terms'    => (int) $term_id,
				),
			),
		)
	);
	return $q->posts;
}

/**
 * トップおすすめ用の menu_item を取得。
 *
 * @param int $n 件数。
 * @return WP_Post[]
 */
function ember_get_recommended_menu_items( $n = 4 ) {
	$n = max( 1, absint( $n ) );
	$q = new WP_Query(
		array(
			'post_type'      => 'menu_item',
			'posts_per_page' => $n,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
	return $q->posts;
}

/**
 * テーマ有効化時: 初期カテゴリ + リライト flush。
 */
function ember_menu_on_switch_theme() {
	ember_seed_menu_categories();
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'ember_menu_on_switch_theme' );

/**
 * 初回 init でシードとリライトを保証。
 */
function ember_menu_maybe_flush_rewrite_once() {
	if ( get_option( 'ember_rewrite_flushed_v1' ) ) {
		return;
	}
	ember_seed_menu_categories();
	flush_rewrite_rules( false );
	update_option( 'ember_rewrite_flushed_v1', '1', false );
}
add_action( 'init', 'ember_menu_maybe_flush_rewrite_once', 99 );
