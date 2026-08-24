# 04. テンプレート設計（テンプレート階層・画面遷移）

> UI マッピングの詳細は `.cursor/rules/ui-reference.mdc` も参照。

## 4.1 テンプレート階層と対応画面

| 表示条件 | 使用テンプレート | 画面（ui_reference） |
|---|---|---|
| フロントページ（固定ページ Home） | `front-page.php` | `0_top` |
| 固定ページ（テンプレ「お店について」） | `page-about.php` | `1_about`（STAFF 含む） |
| 投稿ページ（News） | `home.php` | `3_news` |
| 投稿詳細 `post` | `single.php` | NEWS 詳細（直リンク） |
| `menu_item` アーカイブ | `archive-menu_item.php` | `2_menu` |
| `menu_item` 詳細 | `single-menu_item.php` | MENU 詳細（直リンク） |
| 検索結果 | `search.php` | `4_search` |
| その他固定ページ | `page.php` | 汎用 |
| 404 | `404.php` | Not Found |
| フォールバック | `index.php` | - |

## 4.2 共通レイアウト

### `header.php`

- `<head>`: `wp_head()` のみ（`<script>` / `<link>` 直書きなし）
- ロゴ: 未設定時はサイト名（`Cinzel` / `.f-logo`）。`custom_logo` 設定時は画像（幅 100px × 高さ 32px 推奨、`.site-logo-image`）に差し替え。`ember_render_site_logo( array( 'variant' => 'header' ) )`
- グローバルナビ: `ember_render_primary_nav()`（外観 > メニューの `primary`。未割り当て時は固定4項目）。親子（サブメニュー）は **深さ 2 まで**（トップ + 1 段）。PC はホバー / フォーカスでドロップダウン、モバイルはインデントして常時表示。
- ヘッダー検索フォーム: `role="search"`、`action` は `home_url( '/' )`、`name="s"`
- ご予約ボタン: `data-open-reserve`
- ハンバーガー: `#menuToggle` / `#mobileNav`
- `#embers` canvas（共通）は `header.php` 直後または body 冒頭

### ナビゲーション項目（未割り当て時のフォールバック `ember_get_header_nav_items`）

管理画面「外観 > メニュー」で `メインメニュー（ヘッダー）` / `フッターナビ` に割り当てた項目を表示する。未割り当てのときだけ次の固定4項目を使う。

| ラベル | URL | active 判定 |
|---|---|---|
| はじめに | フロントページ permalink | `is_front_page()` |
| お店について | 固定ページ `about` | about 文脈 |
| お品書き | `menu_item` アーカイブ | menu 文脈 |
| お知らせ | 投稿ページ permalink | news 文脈 |

### `footer.php`

- ロゴ: ヘッダーと同じ `ember_render_site_logo( array( 'variant' => 'footer' ) )`（リンクなしの `<p>`）
- 店舗情報・SNS・フッターナビ（`ember_render_footer_nav()`。`footer` 未割り当てなら `primary`）
- 予約モーダル / NEWS 詳細モーダル / MENU 詳細モーダルを 1 回だけ読み込み
- `wp_footer()`

## 4.3 テンプレートパーツ（予定）

| パーツ | 主な `$args` | 出力概要 |
|---|---|---|
| `header-nav.php` | - | `ember_render_primary_nav()`（深さ 2 までのサブメニュー含む） |
| `hero.php` | - | トップヒーロー（デフォルトは同梱動画、カスタマイザーで画像に切替） |
| `about-teaser.php` | - | トップの ABOUT 抜粋 |
| `card-menu.php` | `post: WP_Post` | メニューカード + モーダル用 data |
| `card-news.php` | `post: WP_Post` | NEWS カード + 詳細 JSON |
| `card-staff.php` | `user: WP_User` | スタッフカード |
| `reserve-modal.php` | - | ご予約モーダル |
| `news-detail-modal.php` | - | NEWS 詳細モーダル枠 |
| `menu-detail-modal.php` | - | MENU 詳細モーダル枠 |
| `mobile-nav.php` | - | モバイルナビ |

## 4.4 画面別の構成

### front-page.php（`0_top`）

ヒーロー（カスタマイザー + 新着お知らせカード）
→ 暖簾ディバイダ
→ おすすめメニュー（`menu_item` クエリ）
→ ABOUT 抜粋
→ （必要なら追加セクション）
→ footer / モーダル

### page-about.php（`1_about`）

見出し → 非対称ギャラリー（5枚）
→ オーナー / 歴史タイムライン
→ CONCEPT 見出し + 詳細カード（業態・席数・営業時間・設備）
→ アクセス（地図アプリ導線 + 埋め込み地図）
→ 暖簾 → プロフィール（`ember_about_people_*`） → STAFF グリッド（`ember_get_public_staff()`）

### archive-menu_item.php（`2_menu`）

見出し → カテゴリタブ（`.cat-tab` / `data-cat`）
→ カテゴリ別パネル → カード → MENU 詳細モーダル

### home.php（`3_news`）

見出し + リード
→ NEWS グリッド（`lg:grid-cols-4`、カードは枠付き＋タグ／メタ）
→ クライアント側ページネーション
→ 検索フィルター（カテゴリ複数・タグ複数・キーワード）
→ NEWS 詳細モーダル

### single.php / single-menu_item.php

モーダルと同内容をページとして表示。パンくず + 戻るリンク。
カテゴリ／タグ pill は `ember_get_search_filter_url()` で検索結果（選択状態）へリンクする。

### search.php（`4_search`）

キーワード入力・type/cat/tag チップ・結果一覧・件数・ページネーション・空状態。
結果クリックで MENU/NEWS モーダル、または各 single へ。

## 4.5 画面遷移（要約）

```
トップ ──ナビ──▶ about / menu / news / search
menu カード ──▶ モーダル（同一ページ） / single-menu_item
news カード ──▶ モーダル（同一ページ） / single
詳細・モーダルのカテゴリ／タグ ──▶ search.php?s=&cat=... / tag=...
ヘッダー検索 ──▶ search.php?s=...
ご予約 ──▶ 予約モーダル（外部 URL / tel）
```
