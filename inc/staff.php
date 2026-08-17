<?php
/**
 * STAFF: WordPress ユーザーをスタッフとして扱う拡張
 *
 * - スタッフ専用 CPT は作らない
 * - 追加情報は user_meta（ember_staff_*）に保存
 * - 表示場所は page-about.php 内のみ
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

const EMBER_STAFF_META_KEYS = array(
	'ember_staff_is_public',
	'ember_staff_order',
	'ember_staff_position',
	'ember_staff_message',
	'ember_staff_facebook_url',
	'ember_staff_x_url',
	'ember_staff_instagram_url',
	'ember_staff_youtube_url',
	'ember_staff_tiktok_url',
	'ember_staff_photo_id',
);

/**
 * スタッフ SNS の user_meta キー。
 *
 * @param string $network facebook / x / instagram / youtube / tiktok。
 * @return string
 */
function ember_staff_sns_meta_key( $network ) {
	return 'ember_staff_' . (string) $network . '_url';
}

/**
 * スタッフの SNS URL 一覧（空文字を含む。キーは network）。
 *
 * @param WP_User $user ユーザー。
 * @return array<string, string>
 */
function ember_get_staff_sns_urls( $user ) {
	$urls = array();
	foreach ( array_keys( ember_get_sns_networks() ) as $network ) {
		$urls[ $network ] = (string) get_user_meta( $user->ID, ember_staff_sns_meta_key( $network ), true );
	}
	return $urls;
}

/**
 * ユーザー編集画面に「スタッフ情報」セクションを追加。
 *
 * @param WP_User $user 編集対象ユーザー。
 */
function ember_render_staff_fields( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) {
		return;
	}

	wp_nonce_field( 'ember_staff_user_save', 'ember_staff_user_nonce' );

	$is_public        = (string) get_user_meta( $user->ID, 'ember_staff_is_public', true );
	$order            = (int) get_user_meta( $user->ID, 'ember_staff_order', true );
	$position         = (string) get_user_meta( $user->ID, 'ember_staff_position', true );
	$message          = (string) get_user_meta( $user->ID, 'ember_staff_message', true );
	$sns_urls         = ember_get_staff_sns_urls( $user );
	$photo_id         = (int) get_user_meta( $user->ID, 'ember_staff_photo_id', true );
	$photo_url        = $photo_id ? wp_get_attachment_image_url( $photo_id, 'medium' ) : '';
	$sns_placeholders = array(
		'facebook'  => 'https://www.facebook.com/...',
		'x'         => 'https://x.com/...',
		'instagram' => 'https://www.instagram.com/...',
		'youtube'   => 'https://www.youtube.com/...',
		'tiktok'    => 'https://www.tiktok.com/...',
	);
	?>
	<h2><?php esc_html_e( 'スタッフ情報（テーマ拡張）', 'restaurant-ember' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'お店についてページの STAFF セクションに表示する情報です。公開フラグを ON にしてください。', 'restaurant-ember' ); ?>
	</p>
	<table class="form-table" role="presentation"><tbody>

		<tr>
			<th scope="row"><label for="ember_staff_is_public"><?php esc_html_e( '公開する', 'restaurant-ember' ); ?></label></th>
			<td>
				<label>
					<input type="checkbox" id="ember_staff_is_public" name="ember_staff_is_public" value="1" <?php checked( $is_public, '1' ); ?> />
					<?php esc_html_e( 'お店についてページに表示する', 'restaurant-ember' ); ?>
				</label>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="ember_staff_order"><?php esc_html_e( '表示順', 'restaurant-ember' ); ?></label></th>
			<td>
				<input type="number" id="ember_staff_order" name="ember_staff_order" value="<?php echo esc_attr( (string) $order ); ?>" min="0" step="1" class="small-text" />
				<p class="description"><?php esc_html_e( '小さい数字ほど上に表示されます。', 'restaurant-ember' ); ?></p>
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="ember_staff_position"><?php esc_html_e( '役職', 'restaurant-ember' ); ?></label></th>
			<td>
				<input type="text" id="ember_staff_position" name="ember_staff_position" value="<?php echo esc_attr( $position ); ?>" class="regular-text" placeholder="<?php echo esc_attr__( '料理長 / 女将', 'restaurant-ember' ); ?>" />
			</td>
		</tr>

		<tr>
			<th scope="row"><label for="ember_staff_message"><?php esc_html_e( '紹介文', 'restaurant-ember' ); ?></label></th>
			<td>
				<textarea id="ember_staff_message" name="ember_staff_message" rows="4" class="large-text"><?php echo esc_textarea( $message ); ?></textarea>
			</td>
		</tr>

		<?php foreach ( ember_get_sns_networks() as $network => $label ) : ?>
			<?php
			$meta_key    = ember_staff_sns_meta_key( $network );
			$field_val   = isset( $sns_urls[ $network ] ) ? $sns_urls[ $network ] : '';
			$placeholder = isset( $sns_placeholders[ $network ] ) ? $sns_placeholders[ $network ] : 'https://...';
			?>
		<tr>
			<th scope="row"><label for="<?php echo esc_attr( $meta_key ); ?>"><?php echo esc_html( $label . ' URL' ); ?></label></th>
			<td>
				<input type="url" id="<?php echo esc_attr( $meta_key ); ?>" name="<?php echo esc_attr( $meta_key ); ?>" value="<?php echo esc_attr( $field_val ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $placeholder ); ?>" />
			</td>
		</tr>
		<?php endforeach; ?>

		<tr>
			<th scope="row"><?php esc_html_e( 'スタッフ写真', 'restaurant-ember' ); ?></th>
			<td>
				<div class="ember-staff-photo-field" data-photo-input="#ember_staff_photo_id" data-photo-preview="#ember_staff_photo_preview">
					<input type="hidden" id="ember_staff_photo_id" name="ember_staff_photo_id" value="<?php echo esc_attr( (string) $photo_id ); ?>" />
					<div id="ember_staff_photo_preview" style="margin-bottom:.75rem;">
						<?php if ( $photo_url ) : ?>
							<img src="<?php echo esc_url( $photo_url ); ?>" alt="" style="max-width:160px;height:auto;display:block;" />
						<?php endif; ?>
					</div>
					<button type="button" class="button" data-action="select-photo"><?php esc_html_e( 'メディアから選択', 'restaurant-ember' ); ?></button>
					<button type="button" class="button button-link-delete" data-action="remove-photo"><?php esc_html_e( '解除', 'restaurant-ember' ); ?></button>
					<p class="description"><?php esc_html_e( '推奨: 正方形 / 長辺 800px 以上。', 'restaurant-ember' ); ?></p>
				</div>
			</td>
		</tr>

	</tbody></table>
	<?php
}
add_action( 'show_user_profile', 'ember_render_staff_fields' );
add_action( 'edit_user_profile', 'ember_render_staff_fields' );

/**
 * ユーザー編集画面で wp.media を有効化 + 写真選択の JS。
 *
 * @param string $hook 管理画面のフック名。
 */
function ember_admin_enqueue_staff_assets( $hook ) {
	if ( 'profile.php' !== $hook && 'user-edit.php' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	$js = <<<'JS'
(function () {
	function init(root) {
		var inputSel = root.getAttribute('data-photo-input');
		var previewSel = root.getAttribute('data-photo-preview');
		if (!inputSel || !previewSel) return;
		var input = document.querySelector(inputSel);
		var preview = document.querySelector(previewSel);
		if (!input || !preview) return;
		var selectBtn = root.querySelector('[data-action="select-photo"]');
		var removeBtn = root.querySelector('[data-action="remove-photo"]');
		var frame;
		if (selectBtn) {
			selectBtn.addEventListener('click', function (e) {
				e.preventDefault();
				if (frame) { frame.open(); return; }
				frame = wp.media({
					title: 'スタッフ写真を選択',
					button: { text: '使用する' },
					library: { type: 'image' },
					multiple: false
				});
				frame.on('select', function () {
					var attachment = frame.state().get('selection').first().toJSON();
					input.value = attachment.id;
					var src = (attachment.sizes && attachment.sizes.medium && attachment.sizes.medium.url) || attachment.url;
					preview.innerHTML = '';
					var img = document.createElement('img');
					img.src = src;
					img.alt = '';
					img.style.maxWidth = '160px';
					img.style.height = 'auto';
					img.style.display = 'block';
					preview.appendChild(img);
				});
				frame.open();
			});
		}
		if (removeBtn) {
			removeBtn.addEventListener('click', function (e) {
				e.preventDefault();
				input.value = '';
				preview.innerHTML = '';
			});
		}
	}
	function boot() {
		document.querySelectorAll('.ember-staff-photo-field').forEach(init);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
JS;
	wp_add_inline_script( 'media-editor', $js );
}
add_action( 'admin_enqueue_scripts', 'ember_admin_enqueue_staff_assets' );

/**
 * 保存ハンドラ。
 *
 * @param int $user_id 保存対象のユーザー ID。
 */
function ember_save_staff_fields( $user_id ) {
	if ( ! isset( $_POST['ember_staff_user_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce(
		sanitize_text_field( wp_unslash( $_POST['ember_staff_user_nonce'] ) ),
		'ember_staff_user_save'
	) ) {
		return;
	}
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	update_user_meta( $user_id, 'ember_staff_is_public', isset( $_POST['ember_staff_is_public'] ) ? '1' : '' );
	update_user_meta( $user_id, 'ember_staff_order', isset( $_POST['ember_staff_order'] ) ? absint( $_POST['ember_staff_order'] ) : 0 );
	update_user_meta( $user_id, 'ember_staff_position', isset( $_POST['ember_staff_position'] ) ? sanitize_text_field( wp_unslash( $_POST['ember_staff_position'] ) ) : '' );
	update_user_meta( $user_id, 'ember_staff_message', isset( $_POST['ember_staff_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ember_staff_message'] ) ) : '' );
	foreach ( array_keys( ember_get_sns_networks() ) as $network ) {
		$meta_key = ember_staff_sns_meta_key( $network );
		update_user_meta( $user_id, $meta_key, isset( $_POST[ $meta_key ] ) ? esc_url_raw( wp_unslash( $_POST[ $meta_key ] ) ) : '' );
	}
	update_user_meta( $user_id, 'ember_staff_photo_id', isset( $_POST['ember_staff_photo_id'] ) ? absint( $_POST['ember_staff_photo_id'] ) : 0 );
}
add_action( 'personal_options_update', 'ember_save_staff_fields' );
add_action( 'edit_user_profile_update', 'ember_save_staff_fields' );

/**
 * 公開スタッフ一覧を取得。
 *
 * @return WP_User[]
 */
function ember_get_public_staff() {
	$users = get_users(
		array(
			'meta_key'   => 'ember_staff_is_public',
			'meta_value' => '1',
			'fields'     => 'all',
		)
	);

	usort(
		$users,
		static function ( $a, $b ) {
			$oa = (int) get_user_meta( $a->ID, 'ember_staff_order', true );
			$ob = (int) get_user_meta( $b->ID, 'ember_staff_order', true );
			if ( $oa === $ob ) {
				return $a->ID <=> $b->ID;
			}
			return $oa <=> $ob;
		}
	);

	return $users;
}

/**
 * フロントに渡しやすい形に整形。
 *
 * @param WP_User $user ユーザー。
 * @return array{
 *   id:int, name:string, position:string, message:string,
 *   facebook:string, instagram:string, x_url:string, youtube:string, tiktok:string,
 *   sns_links: array<int, array{network:string, label:string, url:string}>,
 *   photo_url:string, photo_alt:string
 * }
 */
function ember_format_staff( $user ) {
	$photo_id = (int) get_user_meta( $user->ID, 'ember_staff_photo_id', true );
	$position = (string) get_user_meta( $user->ID, 'ember_staff_position', true );
	$message  = (string) get_user_meta( $user->ID, 'ember_staff_message', true );
	$sns_urls = ember_get_staff_sns_urls( $user );
	$name     = (string) $user->display_name;

	if ( '' === $position ) {
		$position = __( 'スタッフ', 'restaurant-ember' );
	}

	$default_url = esc_url( get_theme_file_uri( '/images/staff-default.webp' ) );
	$img_attrs   = ember_get_image_attrs( $photo_id, $default_url, $name );

	return array(
		'id'        => (int) $user->ID,
		'name'      => $name,
		'position'  => $position,
		'message'   => $message,
		'facebook'  => $sns_urls['facebook'],
		'x_url'     => $sns_urls['x'],
		'instagram' => $sns_urls['instagram'],
		'youtube'   => $sns_urls['youtube'],
		'tiktok'    => $sns_urls['tiktok'],
		'sns_links' => ember_collect_sns_links( $sns_urls ),
		'photo_url' => (string) $img_attrs['url'],
		'photo_alt' => (string) $img_attrs['alt'],
	);
}
