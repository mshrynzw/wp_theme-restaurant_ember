<?php
/**
 * カスタマイザー: 煙パラメータを初期値に戻すボタン。
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * 煙の見た目をまとめてリセットするコントロール。
 */
class Ember_Customize_Smoke_Reset_Control extends WP_Customize_Control {
	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'ember_smoke_reset';

	/**
	 * コントロールマークアップ。
	 */
	public function render_content() {
		?>
		<?php if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>
		<button type="button" class="button button-secondary ember-smoke-reset__button">
			<?php esc_html_e( '初期状態に戻す', 'restaurant-ember' ); ?>
		</button>
		<?php
	}
}
