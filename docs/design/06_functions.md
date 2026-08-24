# 06. PHP 関数・フック仕様（単体テスト基準）

> 命名はすべて `ember_` プレフィックス。
> §6.1〜6.9 は実装済み（`functions.php` / `inc/{helpers,colors,nav-menus,enqueue,customizer,menu,staff,setup-pages}.php`）。

## 6.1 初期化・セットアップ（`functions.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_setup()` | `after_setup_theme` | テーマサポート、テキストドメイン、画像サイズ |
| `ember_set_posts_per_page( $query )` | `pre_get_posts` | NEWS 一覧（`is_home`）を全件 |
| `ember_body_class( $classes )` | `body_class` | `is-menu-context` / `is-news-context` / `is-about-context` |
| （検索拡張・未実装） | `pre_get_posts` | 検索で `post` + `menu_item`、フィルタ引数反映 |

require 順: `helpers → colors → nav-menus → enqueue → customizer → menu → staff → setup-pages`。

## 6.2 アセット（`inc/enqueue.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_register_google_fonts()` | `wp_enqueue_scripts`(5) | Cinzel / Shippori Mincho / Noto Sans JP |
| `ember_resource_hints()` | `wp_resource_hints` | fonts.googleapis / gstatic preconnect |
| `ember_enqueue_assets()` | `wp_enqueue_scripts`(20) | `dist/css/app.css` / `dist/js/theme.js`（存在時）。カラー上書きは `ember_get_color_palette_css()` をインライン。煙 ON/OFF は `emberThemeColors` を localize |
| `ember_script_loader_tag()` | `script_loader_tag` | `ember-main` に `type="module"` |

## 6.3 ヘルパー（`inc/helpers.php`）

| 関数 | 出力 / 役割 |
|---|---|
| `ember_default( $key )` | カスタマイザー既定値 |
| `ember_get_theme_mod( $key )` | mod + default |
| `ember_get_header_nav_items()` | フォールバック用ナビ配列 |
| `ember_nav_item_is_current( $classes )` | 現在ページ判定 |
| `ember_nav_item_has_children( $classes )` | 子項目の有無 |
| `ember_nav_item_wrapper_tag( $variant, $depth, $has_children )` | サブメニュー用ラッパー要素名 |
| `ember_is_news_context()` | bool |
| `ember_is_menu_context()` | bool |
| `ember_is_about_context()` | bool |
| `ember_normalize_tel( $raw )` | `tel:` 用文字列 |
| `ember_get_sns_networks()` | Facebook / X / Instagram / YouTube / TikTok の表示順 |
| `ember_collect_sns_links( $urls )` | network=>url から空でないリンク配列 |
| `ember_get_sns_links()` | 空でない店舗 SNS リンク |
| `ember_get_reserve_links()` | 空でない予約リンク |
| `ember_text_with_breaks( $raw )` | `nl2br( esc_html() )` |
| `ember_get_search_query_args( $keyword, $type, $cat, $tag, $paged )` | 検索 `WP_Query` 引数。該当が空でも cat は `menu_category` と `category` を OR |
| `ember_get_search_filter_url( $filters )` | 検索結果 URL。空の `s` 必須。`cat` / `tag` はスラッグ。type は付けない |
| `ember_get_custom_logo_recommended_size()` | `{ width: 100, height: 32 }` |
| `ember_get_custom_logo_label()` / `ember_get_custom_logo_description()` | カスタマイザー「ロゴ」文言 |
| `ember_build_site_logo_html( $context, $args )` | ロゴ HTML（画像があればサイト名テキストを置換） |
| `ember_render_site_logo( $args )` | `has_custom_logo()` なら画像、なければサイト名 |

## 6.4 ナビメニュー（`inc/nav-menus.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_render_primary_nav()` | - | ヘッダー / モバイル。`primary` があれば `wp_nav_menu()`（`depth` 2）、なければ固定4項目 |
| `ember_render_footer_nav()` | - | フッターサイトマップ。`footer` → `primary` → 固定4項目。サブメニューは入れ子の `<ul class="sub-menu">` |
| `ember_resolve_nav_location( $preferred )` | - | 使う theme_location を決める |
| `ember_ensure_nav_menu( $name )` | - | メニュー取得または作成 |
| `ember_seed_default_nav_menu_items( $id )` | - | 空メニューに固定4項目を投入 |
| `ember_setup_default_menus()` | `after_switch_theme`(20) | primary / footer へ割り当て |
| `ember_maybe_bootstrap_nav_menus()` | `init`(20) | primary 未割り当て時のみ整備 |

## 6.5 カスタマイザー（`inc/customizer.php`）

| 関数 | 役割 |
|---|---|
| `ember_customize_register( $wp_customize )` | セクション・設定登録 |
| `ember_customize_site_identity_logo( $wp_customize )` | 標準ロゴコントロールのラベル・説明 |
| `ember_customize_add( ... )` | setting+control 一括登録ヘルパー |
| `ember_get_hero_image_attrs()` | hero 画像 |
| `ember_get_hero_video_attrs()` | hero 動画 URL（アップロード優先、未設定は同梱） |
| `ember_get_hero_media_type()` / `ember_sanitize_hero_media_type()` | hero 背景種類 |
| `ember_customize_is_hero_image_media()` | 画像コントロールの表示可否 |
| `ember_customize_is_hero_video_media()` | 動画コントロールの表示可否 |

詳細キーは `03_customizer.md`。

## 6.6 カラー（`inc/colors.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_get_color_role_definitions()` | - | 8 ロールのラベル / CSS 変数 / デフォルト |
| `ember_sanitize_hex_color_value()` / `ember_normalize_hex_color()` | - | `#rrggbb` 正規化 |
| `ember_sanitize_color_palette()` / `ember_sanitize_color_presets()` | setting | パレット・保存プリセット |
| `ember_get_color_palette()` / `ember_get_color_palette_css()` | - | theme_mod → `:root` CSS |
| `ember_get_builtin_color_presets()` | - | デフォルト / 炭火 / 夜 / ハイコントラスト |
| `ember_sanitize_smoke_enabled()` / `ember_is_smoke_background_enabled()` | - | WebGL 煙の ON/OFF（既定 ON） |
| `ember_get_smoke_param_definitions()` / `ember_sanitize_smoke_param_value()` | - | 煙の見た目 8 項目（密度・濃さなど） |
| `ember_get_smoke_params()` / `ember_format_smoke_param_for_js()` | - | theme_mod → JS 向け数値 |
| `ember_customize_is_smoke_background_enabled()` | active_callback | 煙 ON のときだけ数値コントロールを表示 |
| `ember_get_theme_colors_for_js()` | - | `{ enabled, density, … }`（`wp_localize_script` 用） |
| `ember_colors_customize_register()` | `customize_register` | セクション「カラー」＋煙チェック＋数値＋リセット |
| `ember_colors_customize_controls_enqueue()` | `customize_controls_enqueue_scripts` | プリセット UI |
| `ember_colors_customize_preview_localize()` | `customize_preview_init` | プレビューのライブ反映 |

## 6.7 MENU（`inc/menu.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_register_menu_item_cpt()` | `init`(0) | CPT + tax |
| `ember_register_menu_item_post_meta()` | `init` | 価格メタ |
| `ember_menu_item_price_meta_box*()` | meta box / save | 価格保存 |
| `ember_seed_menu_categories()` | after_switch / init | 初期カテゴリ 4 件 |
| `ember_register_menu_category_term_meta()` | `init` | 表示順 |
| `ember_get_menu_categories_sorted()` | - | 並び替え済みターム |
| `ember_get_menu_items_in_category( $term_id )` | - | カテゴリ内投稿 |
| `ember_get_recommended_menu_items( $n )` | - | トップおすすめ |
| `ember_get_menu_archive_url()` | - | アーカイブ URL |

## 6.8 STAFF（`inc/staff.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_render_staff_fields( $user )` | show/edit_user_profile | 入力欄 |
| `ember_save_staff_fields( $user_id )` | personal/edit_user_profile_update | 保存 |
| `ember_admin_enqueue_staff_assets( $hook )` | admin_enqueue_scripts | メディア選択 |
| `ember_staff_sns_meta_key( $network )` | - | `ember_staff_{network}_url` |
| `ember_get_staff_sns_urls( $user )` | - | スタッフ SNS URL（空文字含む） |
| `ember_get_public_staff()` | - | 公開スタッフ配列 |
| `ember_format_staff( $user )` | - | 表示用配列（単体テスト対象） |

## 6.9 セットアップ（`inc/setup-pages.php`）

| 関数 | フック | 役割 |
|---|---|---|
| `ember_setup_pages_on_switch()` | `after_switch_theme` | Home / お知らせ / お店について 固定ページ作成、表示設定、テンプレ割当、rewrite flush |
| `ember_maybe_relocalize_setup_page_titles()` | `init` | 既存の英語タイトル（About / News）を日本語へ一度だけ差し替え |
| `ember_ensure_about_template()` | - | `about` に `page-about.php` を割当 |

作成する固定ページ:

| タイトル | スラッグ | 用途 |
|---|---|---|
| Home | `home` | フロントページ |
| お知らせ | `news` | 投稿ページ（旧タイトル `News` は自動差し替え） |
| お店について | `about` | お店について（`page-about.php`。旧タイトル `About` は自動差し替え） |
