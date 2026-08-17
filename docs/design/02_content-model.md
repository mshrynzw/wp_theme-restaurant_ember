# 02. コンテンツモデル設計（データ設計）

> 出典方針: `docs/ui_reference/` + `.cursor/rules/php-wordpress.mdc` + 準備時の確定方針。
> 実装後は `inc/menu.php` / `inc/staff.php` / `inc/helpers.php` / `functions.php` を正とする。

## 2.1 NEWS（標準投稿 `post`）

NEWS は WordPress 標準の投稿（`post`）をそのまま使う。専用 CPT は作らない。

| 項目 | 実装 | 備考 |
|---|---|---|
| 投稿タイプ | `post` | 標準 |
| 分類 | `category` / `post_tag` | フロントの絞り込み・検索フィルタに使用 |
| 一覧 | `home.php`（投稿ページ） | UI 参照: `3_news` |
| 詳細 | `single.php` **＋** 一覧上モーダル | 両方実装 |
| アイキャッチ | `post-thumbnail` | 未設定時は `images/news-default.webp`（または SVG） |

### 表示方針

- 一覧カードクリック → JS モーダル（作成日時 / 更新日時 / 店員=著者 / カテゴリ / タグ / 本文）
- カードまたは「詳細を見る」から `single.php` への直リンクも提供（SEO・共有用）
- トップの「新着のお知らせ」は最新 1 件（ヒーロー脇カード）。おすすめ下の抜粋は最新数件でも可（実装時に `front-page.php` で確定）

### 一覧件数の制御（想定）

- `is_home()` のメインクエリは全件または十分な件数（UI 参照はクライアント描画だが WP 化後はサーバ側ループ）
- 管理画面・サブクエリは対象外

### タグ表示ロジック（案）

1. 主カテゴリ名 → 2. なければ先頭タグ → 3. どちらも無ければ `お知らせ`

## 2.2 MENU（CPT `menu_item` + タクソノミー `menu_category`）

### 投稿タイプ `menu_item`

| 設定 | 値 |
|---|---|
| `public` / `has_archive` | true / true |
| `show_in_rest` | true |
| `rewrite.slug` | `menu`（`with_front=false`） |
| `supports` | title, editor, excerpt, thumbnail, page-attributes |
| `taxonomies` | `menu_category`, `post_tag` |
| `menu_icon` | `dashicons-food`（または `dashicons-carrot`） |
| 登録フック | `init`（priority 0） |

### タクソノミー `menu_category`

| 設定 | 値 |
|---|---|
| 対象 | `menu_item` |
| `hierarchical` | true |
| `show_admin_column` | true |
| `rewrite.slug` | `menu-category` |

#### 初期カテゴリ（シード `ember_seed_menu_categories`）

`option: ember_menu_categories_seeded` が未設定のときのみ作成（冪等）。

| name | slug | 表示順メタ |
|---|---|---|
| お飲み物 | drink | 10 |
| 主食 | staple | 20 |
| 前菜 | starter | 30 |
| おつまみ | otsumami | 40 |

UI 参照の `data-cat` と slug を一致させる。

### 投稿メタ

| メタキー | 型 | デフォルト | sanitize | 用途 |
|---|---|---|---|---|
| `ember_menu_item_price` | string | `''` | `sanitize_text_field` | 価格表示（例 `700円（税込み）`） |

- `auth_callback`: `current_user_can('edit_posts')`
- メタボックス（`side`）+ nonce で保存。

### タグ（ハッシュタグ）

- WordPress 標準 `post_tag` を `menu_item` にも紐付ける。
- モーダルのハッシュタグ表示・検索の tag フィルタに使用。

### タームメタ

| メタキー | 型 | デフォルト | sanitize |
|---|---|---|---|
| `ember_menu_category_order` | integer | 0 | `absint` |

### MENU の取得・並び順

| 関数（予定） | 並び順 | 件数 |
|---|---|---|
| `ember_get_menu_categories_sorted()` | `ember_menu_category_order` 昇順 → `term_id` | hide_empty 可 |
| `ember_get_menu_items_in_category($term_id)` | `menu_order` ASC → `date` DESC | 全件 |
| `ember_get_recommended_menu_items()` | sticky または専用メタ / 最新 | トップ用 4 件程度 |

### 表示方針

- `archive-menu_item.php`: カテゴリタブ + カード。カードクリックで詳細モーダル
- `single-menu_item.php`: 同じ情報の専用ページ（直リンク・SEO）
- モーダル項目: 名前 / 価格 / 画像 / カテゴリ / タグ / 説明（抜粋または本文）

## 2.3 STAFF（WordPress ユーザー + `user_meta`）

**専用 CPT は作らない。** WP ユーザーをスタッフとして扱う。
表示場所は **お店についてページ（`page-about.php`）内のみ**（`/staff/` は作らない）。

### user_meta 一覧

| メタキー | 入力欄 | 型/sanitize | 用途 |
|---|---|---|---|
| `ember_staff_is_public` | チェックボックス | `'1'` / `''` | 公開フラグ |
| `ember_staff_order` | number | `absint` | 表示順（小さいほど上） |
| `ember_staff_position` | text | `sanitize_text_field` | 役職（料理長 / 女将 など） |
| `ember_staff_message` | textarea | `sanitize_textarea_field` | 紹介文 |
| `ember_staff_facebook_url` | url | `esc_url_raw` | Facebook |
| `ember_staff_x_url` | url | `esc_url_raw` | X |
| `ember_staff_instagram_url` | url | `esc_url_raw` | Instagram |
| `ember_staff_youtube_url` | url | `esc_url_raw` | YouTube |
| `ember_staff_tiktok_url` | url | `esc_url_raw` | TikTok |
| `ember_staff_photo_id` | メディア選択 | `absint` | 写真 attachment ID |

- 表示名は `display_name`（必要なら将来 `ember_staff_name_ja` を追加）
- 入力: `show_user_profile` / `edit_user_profile`
- 保存: `personal_options_update` / `edit_user_profile_update`、nonce + `edit_user` 権限

### 公開スタッフ取得（予定）

```php
get_users( array(
	'meta_key'   => 'ember_staff_is_public',
	'meta_value' => '1',
	'fields'     => 'all',
) );
// ember_staff_order 昇順、同値は ID 昇順で usort
```

## 2.4 検索（`search.php`）

UI 参照 `4_search` を WordPress 化する。

| 項目 | 方針 |
|---|---|
| 対象投稿タイプ | `post`（お知らせ）+ `menu_item`（お品書き） |
| キーワード | WP 標準 `s` クエリ |
| type フィルタ | `menu` / `news`（GET パラメータ、複数選択可） |
| cat フィルタ | menu: `menu_category` slug / news: `category` slug |
| tag フィルタ | `post_tag` slug（両タイプ共通） |
| ページネーション | WP 標準またはクエリ引数 `paged` |
| 結果カード | タイプ別 UI（メニュー価格 / ニュース日時など） |
| 詳細 | 結果クリックで各モーダル、または single / single-menu_item へ |

実装は `pre_get_posts` でメインクエリを拡張するか、`search.php` 内で専用 `WP_Query` を組む。
フィルタ UI のインタラクションは `src/search-filters.ts`。

## 2.5 画像サイズ定義（予定）

| サイズ名 | 寸法 | crop | 用途 |
|---|---|---|---|
| `ember-menu-card` | 800×450 | true | メニューカード |
| `ember-news-card` | 800×450 | true | NEWS カード |
| `ember-staff` | 416×416 | true | スタッフ写真（正方形） |

## 2.6 オプション・フラグ

| option キー | 設定タイミング | 役割 |
|---|---|---|
| `ember_menu_categories_seeded` | シード後 | 初期カテゴリ再作成防止 |
| `ember_rewrite_flushed_v1` | 初回 flush 後 | リライト再 flush 防止 |
| `show_on_front` / `page_on_front` / `page_for_posts` | 有効化時 | Home / News 固定ページ |
| （about ページ ID） | 有効化時 | スラッグ `about` + テンプレ `page-about.php` |
