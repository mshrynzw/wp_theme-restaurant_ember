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
| （標準）`title_tagline` | サイトのタイトル=店名 / キャッチフレーズ | - |
| `ember_hero` | フロント: ヒーロー | 35 |
| `ember_about` | お店について | 36 |
| `ember_shop` | 店舗情報 | 37 |
| `ember_sns` | SNS | 38 |
| `ember_reserve` | 予約 | 39 |
| `ember_footer` | フッター（任意） | 40 |
| `ember_menu_archive` | お品書きページ見出し（任意） | 41 |

## 3.3 設定一覧

### ヒーロー（`ember_hero`）

| 設定キー | type | sanitize | デフォルト（要約） |
|---|---|---|---|
| `ember_hero_eyebrow` | text | `sanitize_text_field` | `IZAKAYA EMBER — SINCE 2016` |
| `ember_hero_title` | textarea | `sanitize_textarea_field` | `灯りの先は、\n異空間。` |
| `ember_hero_subtitle` | textarea | `sanitize_textarea_field` | 暖簾をくぐった先は… |
| `ember_hero_cta_label` | text | `sanitize_text_field` | `ご予約` |
| `ember_hero_image` | media | `absint` | `0`（未設定 → `images/hero-default.webp`） |

### お店について（`ember_about`）

| 設定キー | type | sanitize | デフォルト（要約） |
|---|---|---|---|
| `ember_about_eyebrow` | text | `sanitize_text_field` | `ABOUT` |
| `ember_about_title` | text | `sanitize_text_field` | （UI 参照の見出し） |
| `ember_about_lead` | textarea | `sanitize_textarea_field` | リード文 |
| `ember_about_body` | textarea | `sanitize_textarea_field` | 本文（複数段落） |
| `ember_about_image` | media | `absint` | `0` |

※ 固定ページ `about` の本文を優先し、カスタマイザーはフォールバックとしてもよい。実装時にどちらかに寄せて文書を更新する。

### 店舗情報（`ember_shop`）

| 設定キー | type | sanitize | デフォルト |
|---|---|---|---|
| `ember_shop_address` | textarea | `sanitize_textarea_field` | `東京都新宿区◯◯町3-8-1` |
| `ember_shop_phone` | text | `sanitize_text_field` | `03-XXXX-XXXX` |
| `ember_shop_email` | email | `sanitize_email` | `info@ember.example` |
| `ember_shop_hours` | textarea | `sanitize_textarea_field` | `17:00 – 24:00（L.O. 23:00）` |
| `ember_shop_holiday` | text | `sanitize_text_field` | `不定休` |
| `ember_shop_access` | textarea | `sanitize_textarea_field` | （空可） |
| `ember_shop_map_embed_url` | url | `esc_url_raw` | （空可） |
| `ember_shop_noren_mark` | text | `sanitize_text_field` | `炭 火 酒 場` |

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

UI 参照の予約モーダルは複数導線。

| 設定キー | type | sanitize | デフォルトラベル想定 |
|---|---|---|---|
| `ember_reserve_gurunavi_url` | url | `esc_url_raw` | Rakuten ぐるなび |
| `ember_reserve_hotpepper_url` | url | `esc_url_raw` | ホットペッパーグルメ |
| `ember_reserve_line_url` | url | `esc_url_raw` | LINE |
| `ember_reserve_tel` | text | `sanitize_text_field` | 電話（`ember_shop_phone` を流用しても可） |

空 URL のボタンは非表示。すべて空ならモーダルに案内文のみ。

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
| `ember_normalize_tel( $raw )` | `tel:` 用に数字と `+` のみ |
| `ember_get_sns_links()` | 空でない SNS のみの配列 |
| `ember_get_reserve_links()` | 空でない予約導線の配列 |
