<?php
/**
 * カスタマイザー: カラープリセット適用・保存・初期化。
 *
 * @package restaurant-ember
 */

defined( 'ABSPATH' ) || exit;

/**
 * カラープリセット操作用カスタムコントロール。
 */
class Ember_Customize_Color_Presets_Control extends WP_Customize_Control {
	/**
	 * Control type.
	 *
	 * @var string
	 */
	public $type = 'ember_color_presets';

	/**
	 * Enqueue（親の colors enqueue に依存。二重登録は WP が無視）。
	 */
	public function enqueue() {
		if ( function_exists( 'ember_colors_customize_controls_enqueue' ) ) {
			ember_colors_customize_controls_enqueue();
		}
	}

	/**
	 * JSON 出力（JS から saved presets を読む）。
	 */
	public function to_json() {
		parent::to_json();
		$this->json['presets'] = ember_sanitize_color_presets( $this->value() );
	}

	/**
	 * コントロールマークアップ。
	 */
	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		?>
		<?php if ( $this->label ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif; ?>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
		<?php endif; ?>

		<div class="ember-color-presets" data-setting-link="<?php echo esc_attr( $this->id ); ?>">
			<div class="ember-color-presets__apply-row">
				<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>-select">
					<?php esc_html_e( 'プリセットを選ぶ', 'restaurant-ember' ); ?>
				</label>
				<select id="<?php echo esc_attr( $input_id ); ?>-select" class="ember-color-presets__select">
					<option value=""><?php esc_html_e( 'プリセットを選ぶ', 'restaurant-ember' ); ?></option>
				</select>
				<button type="button" class="button button-secondary ember-color-presets__apply">
					<?php esc_html_e( '適用', 'restaurant-ember' ); ?>
				</button>
			</div>

			<div class="ember-color-presets__save-row">
				<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>-name">
					<?php esc_html_e( 'プリセット名', 'restaurant-ember' ); ?>
				</label>
				<input
					type="text"
					id="<?php echo esc_attr( $input_id ); ?>-name"
					class="ember-color-presets__name"
					maxlength="40"
					placeholder="<?php echo esc_attr__( 'プリセット名（例: 候補A）', 'restaurant-ember' ); ?>"
				/>
				<button type="button" class="button button-primary ember-color-presets__save">
					<?php esc_html_e( '現在の組み合わせを保存', 'restaurant-ember' ); ?>
				</button>
			</div>

			<div class="ember-color-presets__actions-row">
				<button type="button" class="button button-secondary ember-color-presets__delete">
					<?php esc_html_e( '選択中のプリセットを削除', 'restaurant-ember' ); ?>
				</button>
				<button type="button" class="button button-secondary ember-color-presets__reset">
					<?php esc_html_e( '初期化に戻す', 'restaurant-ember' ); ?>
				</button>
			</div>

			<span class="description ember-color-presets__hint">
				<?php esc_html_e( '色を調整したあと「保存」すると、後から同じ組み合わせを呼び出せます。「初期化に戻す」はサイト既定の色に戻します。', 'restaurant-ember' ); ?>
			</span>
		</div>
		<?php
	}
}
