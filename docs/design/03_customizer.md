# 03. カスタマイザー設計（外観 > カスタマイズ）

> デフォルト文言は `docs/ui_reference` のコピーを起点とする。
> 実装時は `ember_default( $key )`（`inc/helpers.php`）を唯一の定義元にする。

## 3.1 設計方針

- 店名以外でも運用者が変える可能性のある値はテンプレートにハードコードしない。
- `add_setting` には **必ず `sanitize_callback`** を指定。
- テンプレート側は `get_theme_mod( 'ember_xxx', ember_default( 'ember_xxx' ) )` で取得。
- 画像は `WP_Customize_Media_Control` + `absint`、表示時は `wp_get_attachment_image_url( $id, 'full' )`。

## 3.2 セクション一覧

| セクション ID | タイトル | priority |
|---|---|---|
| （標準）`title_tagline` | サイトのタイトル=店名 / キャッチフレーズ / ロゴ | - |
| `ember_colors` | カラー | 32 |
| `ember_hero` | はじめにページ | 35 |
| `ember_about` | お店についてページ | 36 |
| `ember_shop` | 店舗情報 | 37 |
| `ember_sns` | SNS | 38 |
| `ember_reserve` | 予約 | 39 |
| `ember_footer` | フッター（任意） | 40 |
| `ember_menu_archive` | お品書きページ見出し（任意） | 41 |

## 3.3 設定一覧

### サイト基本情報（標準 `title_tagline`）

WordPress 標準のサイトタイトル（店名）・キャッチフレーズに加え、`custom-logo` テーマサポートでロゴ画像を扱う。

| 設定キー | type | sanitize | デフォルト（要約） |
|---|---|---|---|
| `custom_logo` | cropped image（WP 標準） | コア | 未設定。推奨は背景透明・幅 100px × 高さ 32px の WebP または PNG |

- 未設定時はヘッダー・フッターにサイト名テキスト（`Cinzel` / `.f-logo`）を表示する。
- 設定時はサイト名テキストの代わりに画像（`.site-logo-image`）を表示する。
- カスタマイザーのラベル・説明は `ember_customize_site_identity_logo()` で上書きする。

### カラー（`ember_colors`）

背景・文字・アクセントの 8 ロールを `theme_mod` で上書きし、`:root` の CSS 変数へ反映する。
実装は `inc/colors.php`。プリセット UI は `inc/customize/class-ember-customize-color-presets-control.php`。

| 設定キー | ロール | CSS 変数 | sanitize | デフォルト |
|---|---|---|---|---|
| `ember_color_void` | ページ背景 | `--color-bg-void` | hex | `#120e0c` |
| `ember_color_panel` | カード・パネル背景 | `--color-bg-panel` | hex | `#1c1512` |
| `ember_color_panel_2` | サブパネル背景 | `--color-bg-panel-2` | hex | `#241a15` |
| `ember_color_ember` | アクセント（CTA・火花） | `--color-ember` | hex | `#e2571f` |
| `ember_color_ember_deep` | アクセント（濃い） | `--color-ember-deep` | hex | `#a63a15` |
| `ember_color_gold` | ゴールド（枠・飾り） | `--color-gold` | hex | `#c79a3f` |
| `ember_color_paper` | 文字色（メイン） | `--color-paper` | hex | `#f2e7d8` |
| `ember_color_paper_dim` | 文字色（サブ） | `--color-paper-dim` | hex | `#a9998a` |
| `ember_color_presets` | 保存済みプリセット一覧 | — | `ember_sanitize_color_presets` | `[]`（最大 12 件） |
| `ember_smoke_enabled` | WebGL 煙背景 | — | `ember_sanitize_smoke_enabled` | `true` |
| `ember_smoke_density` | 密度 | — | `ember_sanitize_smoke_param_value` | `0.55`（0.2–3） |
| `ember_smoke_opacity` | 濃さ（不透明度） | — | 同上 | `0.5`（0–1） |
| `ember_smoke_rise_speed` | 上昇速度 | — | 同上 | `0.17`（0.05–1） |
| `ember_smoke_sway` | 揺れ | — | 同上 | `0.1`（0–0.8） |
| `ember_smoke_fade_height` | 上部フェード | — | 同上 | `0.25`（0.2–0.95） |
| `ember_smoke_base_width` | 下の幅 | — | 同上 | `0.0005`（0.00001–0.6） |
| `ember_smoke_top_width` | 上の幅 | — | 同上 | `1.8`（0.4–2） |
| `ember_smoke_spread_power` | 広がり曲線 | — | 同上 | `0.2`（0.2–2.5） |

- 各色は `WP_Customize_Color_Control`、`transport` は `postMessage`。
- 煙背景は `Ember_Customize_Checkbox_Control`、`transport` は `refresh`。OFF 時は canvas を出さず、`prefers-reduced-motion` 時も初期化しない。
- 煙の数値 8 項目は煙 ON のときだけ表示（`active_callback`）。`transport` は `postMessage` でプレビュー即時反映。
- 「初期状態に戻す」（`Ember_Customize_Smoke_Reset_Control`）で 8 項目をデフォルトに戻す。
- 組み込みプリセット: デフォルト / 炭火 / 夜 / ハイコントラスト。
- デフォルトと同一のときはインライン CSS を出さない。変更時のみ `wp_add_inline_style( 'ember-app', … )`。
- `--line` など半透明は CSS 側で `color-mix(in srgb, var(--color-paper) …)` として派生させる。

### ヒーロー（`ember_hero`）

| 設定キー | type | sanitize | デフォルト（要約） |
|---|---|---|---|
| `ember_hero_eyebrow` | text | `sanitize_text_field` | `IZAKAYA EMBER — SINCE 2016` |
| `ember_hero_title` | textarea | `sanitize_textarea_field` | `灯りの先は、\n異空間。` |
| `ember_hero_subtitle` | textarea | `sanitize_textarea_field` | 暖簾をくぐった先は… |
| `ember_hero_cta_label` | text | `sanitize_text_field` | `ご予約` |
| `ember_hero_media_type` | radio | `ember_sanitize_hero_media_type` | `video`（`video` / `image`） |
| `ember_hero_video` | media（動画） | `absint` | `0`（未設定 → `videos/hero-default.mp4` / `.webm`。`video` 選択時のみ表示） |
| `ember_hero_image` | media | `absint` | `0`（未設定 → `images/hero-default.webp`。`image` 選択時のみ表示。動画時はポスターにも使う） |
| `ember_shop_noren_mark` | text | `sanitize_text_field` | `炭 火 酒 場`（先頭の暖簾） |
| `ember_shop_noren_strip_duration` | number | `ember_sanitize_noren_duration_setting` | `4.5`（先頭・布、秒、0.5〜10） |
| `ember_shop_noren_mark_duration` | number | `ember_sanitize_noren_duration_setting` | `3`（先頭・文字、秒、0.5〜10） |
| `ember_shop_noren_mark_after_menu` | text | `sanitize_text_field` | `今 宵 も`（おすすめ下の暖簾） |
| `ember_shop_noren_after_menu_strip_duration` | number | `ember_sanitize_noren_duration_setting` | `4.5`（おすすめ下・布） |
| `ember_shop_noren_after_menu_mark_duration` | number | `ember_sanitize_noren_duration_setting` | `3`（おすすめ下・文字） |
| `ember_about_lead` | textarea | `sanitize_textarea_field` | 「お店について」のリード文（キーは互換のため `ember_about_*`） |
| `ember_about_body` | textarea | `sanitize_textarea_field` | 「お店について」の本文（改行可・空行で段落） |

### お店について（`ember_about`）

| 設定キー | type | sanitize | デフォルト（要約） |
|---|---|---|---|
| `ember_about_eyebrow` | text | `sanitize_text_field` | `ABOUT` |
| `ember_about_title` | text | `sanitize_text_field` | `お店について` |
| `ember_about_gallery_0`〜`4` | media | `absint` | `0`（未設定 → `images/about_0N.webp`） |
| `ember_about_image` | media | `absint` | `0`（互換・ギャラリー中央のフォールバック） |
| `ember_about_owner_label` | text | `sanitize_text_field` | `オーナー` |
| `ember_about_owner_name` | text | `sanitize_text_field` | `鈴木一郎` |
| `ember_about_owner_bio` | textarea | `sanitize_textarea_field` | オーナー紹介 |
| `ember_about_history_label` | text | `sanitize_text_field` | `歴史` |
| `ember_about_history` | textarea | `sanitize_textarea_field` | `日付\|できごと` を改行区切り |
| `ember_about_concept_eyebrow` | text | `sanitize_text_field` | `CONCEPT` |
| `ember_about_concept_heading` | textarea | `sanitize_textarea_field` | CONCEPT 見出し |
| `ember_about_detail_*_title/body` | text/textarea | sanitize_* | 業態・席数・営業時間・設備カード |
| `ember_shop_noren_mark_about` | text | `sanitize_text_field` | `迎 え る 者` |
| `ember_shop_noren_about_strip_duration` | number | `ember_sanitize_noren_duration_setting` | `4.5`（布、秒、0.5〜10） |
| `ember_shop_noren_about_mark_duration` | number | `ember_sanitize_noren_duration_setting` | `3`（文字、秒、0.5〜10） |
| `ember_about_people_eyebrow` | text | `sanitize_text_field` | `OUR PEOPLE` |
| `ember_about_people_heading` | textarea | `sanitize_textarea_field` | `灯りを、囲む顔ぶれ。` |
| `ember_about_people_body` | textarea | `sanitize_textarea_field` | STAFF 前のプロフィール本文 |

ギャラリー配置（UI 参照どおり）: `0`=中央大 / `1`=左上 / `2`=左下 / `3`=右上 / `4`=右下。

### 店舗情報（`ember_shop`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `ember_shop_address` | textarea | `sanitize_textarea_field` | `東京都新宿区◯◯町3丁目8-1` |
| `ember_shop_phone` | text | `sanitize_text_field` | `03-XXXX-XXXX` |
| `ember_shop_email` | email | `sanitize_email` | `info@ember.example` |
| `ember_shop_hours` | textarea | `sanitize_textarea_field` | `17:00 – 24:00（L.O. 23:00）` |
| `ember_shop_holiday` | text | `sanitize_text_field` | `不定休` |
| `ember_shop_access` | textarea | `sanitize_textarea_field` | `◯◯駅 東口より徒歩4分` |
| `ember_shop_map_embed_url` | url | `esc_url_raw` | （空可） |
| `ember_shop_map_app_url` | url | `esc_url_raw` | （空可・空なら住所から Google Maps 検索 URL） |

### SNS（`ember_sns`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `ember_sns_facebook_url` | url | `esc_url_raw` | `''` |
| `ember_sns_x_url` | url | `esc_url_raw` | `''` |
| `ember_sns_instagram_url` | url | `esc_url_raw` | `''` |
| `ember_sns_youtube_url` | url | `esc_url_raw` | `''` |
| `ember_sns_tiktok_url` | url | `esc_url_raw` | `''` |

- URL が空の項目はフロントで描画しない。

### 予約（`ember_reserve`）

UI 参照の予約モーダルは複数導線（電話ボタンは出さず、お問い合わせ欄で案内）。

| 設定キー | type | sanitize | デフォルトラベル想定 |
|---|---|---|---|
| `ember_reserve_gurunavi_url` | url | `esc_url_raw` | Rakuten ぐるなび |
| `ember_reserve_tabelog_url` | url | `esc_url_raw` | 食べログ |
| `ember_reserve_hotpepper_url` | url | `esc_url_raw` | HOT PEPPER グルメ |
| `ember_reserve_ikkyu_url` | url | `esc_url_raw` | 一休.com |
| `ember_reserve_line_url` | url | `esc_url_raw` | LINEで予約する（全幅） |
| `ember_reserve_subtitle` | textarea | `sanitize_textarea_field` | モーダルリード文 |

空 URL のボタンは非表示。すべて空ならモーダルに案内文のみ。各ボタンには `images/logo_*.webp` のアイコンを表示。

### お品書きアーカイブ（`ember_menu_archive`・任意）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `ember_menu_archive_eyebrow` | text | `sanitize_text_field` | `MENU` |
| `ember_menu_archive_title` | text | `sanitize_text_field` | `お品書き` |
| `ember_menu_archive_lead` | textarea | `sanitize_textarea_field` | （UI 参照のリード） |

## 3.4 ヘルパー（予定）

| 関数 | 役割 |
|---|---|
| `ember_default( $key )` | 全デフォルトの唯一の定義元 |
| `ember_get_theme_mod( $key )` | `get_theme_mod` + `ember_default` |
| `ember_get_hero_image_attrs()` | hero 画像 url/alt |
| `ember_get_hero_video_attrs()` | hero 動画 webm/mp4（アップロード優先、未設定は `videos/hero-default.*`） |
| `ember_get_hero_media_type()` | hero 背景種類（`video` / `image`） |
| `ember_sanitize_hero_media_type()` | `video` / `image` 以外は `video` |
| `ember_get_about_image_attrs()` | about ギャラリー中央画像 url/alt |
| `ember_get_about_gallery_attrs()` | about ギャラリー 5 枚 |
| `ember_parse_about_history( $raw )` | `日付\|できごと` テキスト → 配列 |
| `ember_get_about_history_items()` | 歴史タイムライン |
| `ember_get_about_detail_cards()` | CONCEPT 詳細カード |
| `ember_get_map_app_url()` | 地図アプリ URL（未設定時は住所から生成） |
| `ember_normalize_tel( $raw )` | `tel:` 用に数字と `+` のみ |
| `ember_get_sns_links()` | 空でない SNS のみの配列 |
| `ember_get_reserve_links()` | 空でない予約導線の配列（アイコン・全幅フラグ付き） |
| `ember_get_reserve_icon_url( $filename )` | 予約ボタン用ロゴ URL |
| `ember_get_custom_logo_recommended_size()` | ロゴ推奨サイズ（100×32） |
| `ember_get_custom_logo_label()` | カスタマイザー「ロゴ」ラベル |
| `ember_get_custom_logo_description()` | カスタマイザー「ロゴ」説明 |
| `ember_build_site_logo_html( $context, $args )` | ヘッダー / フッターのロゴ HTML |
| `ember_render_site_logo( $args )` | ロゴ（未設定時はサイト名）を出力 |
| `ember_sanitize_noren_duration( $value, $fallback )` | 暖簾アニメ秒数を 0.5〜10 にクランプ |
| `ember_get_noren_duration_style( $strip_key, $mark_key )` | 1 枚の暖簾用インライン CSS 変数 |
