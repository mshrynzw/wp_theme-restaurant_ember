<?php
/**
 * カスタマイザー: タイトル付きチェックボックス。
 *
 * 標準 checkbox は label がチェック横にしか出ないため、
 * カラー項目と同様に customize-control-title で見出しを出す。
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * タイトル + 説明 + チェックボックス。
 */
class Ember_Customize_Checkbox_Control extends WP_Customize_Control {
	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'ember_checkbox';

	/**
	 * チェックボックス横の短いラベル（空なら「有効にする」）。
	 *
	 * @var string
	 */
	public $checkbox_label = '';

	/**
	 * JSON（プレビュー用）。
	 */
	public function to_json() {
		parent::to_json();
		$this->json['checkboxLabel'] = $this->checkbox_label
			? $this->checkbox_label
			: __( '有効にする', 'restaurant-ember' );
	}

	/**
	 * コントロールマークアップ。
	 */
	public function render_content() {
		$input_id         = '_customize-input-' . $this->id;
		$description_id   = '_customize-description-' . $this->id;
		$checkbox_label   = $this->checkbox_label
			? $this->checkbox_label
			: __( '有効にする', 'restaurant-ember' );
		$describedby_attr = ! empty( $this->description )
			? ' aria-describedby="' . esc_attr( $description_id ) . '" '
			: '';
		?>
		<?php if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $this->description ) ) : ?>
			<span id="<?php echo esc_attr( $description_id ); ?>" class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>
		<label for="<?php echo esc_attr( $input_id ); ?>">
			<input
				id="<?php echo esc_attr( $input_id ); ?>"
				type="checkbox"
				value="1"
				<?php
				echo $describedby_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
				<?php checked( $this->value() ); ?>
				<?php $this->link(); ?>
			/>
			<?php echo esc_html( $checkbox_label ); ?>
		</label>
		<?php
	}
}
