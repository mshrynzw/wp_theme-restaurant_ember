# wp_theme-restaurant_ember

EMBER（居酒屋）デモサイト用の WordPress テーマ。
`docs/ui_reference/` の静的 HTML を WordPress 化したもの。

このファイルは Cursor / OpenAI Codex / Claude Code など、AGENTS.md 規約に
対応した AI コーディングアシスタントに対する **プロジェクト共通の指示書** です。
人間の開発者向けの README は `README.md` を参照してください。

---

## 1. プロジェクト概要

- **テーマ ID（ディレクトリ名）**: `wp_theme-restaurant_ember`
- **テキストドメイン**: `restaurant-ember`
- **関数プレフィックス**: `ember_`（グローバル汚染防止のため必ず付ける）
- **想定 WordPress**: 6.9 系 / PHP 8.2 系
- **想定ローカル環境**: Local by Flywheel
- **参考テーマ**: `wp_theme-hair_salon_atelier`（兄弟テーマ。構成・テスト方針の手本）

### 確定した画面方針（準備時に決定）

| 項目 | 方針 |
|---|---|
| NEWS 詳細 | 一覧モーダル **＋** `single.php`（両方） |
| MENU 詳細 | アーカイブ上モーダル **＋** `single-menu_item.php`（両方） |
| 検索 | `search.php` 基盤で UI 参照の type/cat/tag フィルタ＋ページネーションを再現 |
| お店について / STAFF | 固定ページ `about`（`page-about.php`）に STAFF を含める。STAFF 専用 URL は作らない |
| GALLERY | **作らない**（UI 参照に画面なし） |

### フロントエンドビルド

- Vite 6 + TypeScript 5 + Tailwind CSS 4（CSS-first 設定）
- パッケージマネージャ: pnpm（npm でも可）
- 開発: `pnpm dev`（= `vite build --watch`） / 本番: `pnpm run build`
- 出力先は固定:
  - JS → `dist/js/theme.js`
  - CSS → `dist/css/app.css`

---

## 2. ディレクトリ構成（追加時はこの場所に）

```
.
├── AGENTS.md                  ← このファイル
├── README.md                  ← 人間向け
├── style.css                  ← テーマヘッダー（必須）
├── functions.php              ← 初期化・アセット読込・カスタマイザー入口
├── header.php / footer.php / index.php
├── front-page.php             ← トップ（docs/ui_reference/0_top 相当）
├── page-about.php             ← お店について + STAFF（1_about）
├── home.php / single.php      ← お知らせ（標準 post）
├── archive-menu_item.php      ← お品書き一覧
├── single-menu_item.php       ← お品書き詳細（直リンク用）
├── search.php                 ← 検索結果（4_search）
├── 404.php
├── inc/                       ← 機能別 PHP モジュール
│   ├── helpers.php
│   ├── colors.php             ← サイトカラー・プリセット
│   ├── nav-menus.php          ← 外観 > メニュー（primary / footer）
│   ├── enqueue.php
│   ├── customizer.php
│   ├── customize/             ← カスタマイザー用コントロール
│   ├── menu.php               ← CPT: menu_item + tax: menu_category
│   ├── staff.php              ← WP ユーザー拡張（CPT は作らない）
│   └── setup-pages.php        ← 有効化時の固定ページ自動構成
├── template-parts/            ← 再利用テンプレート
│   ├── header-nav.php
│   ├── hero.php
│   ├── card-news.php
│   ├── card-staff.php
│   ├── card-menu.php
│   ├── reserve-modal.php
│   ├── news-detail-modal.php
│   └── menu-detail-modal.php
├── images/                    ← テーマ同梱の固定画像
├── assets/                    ← カスタマイザー用 JS / CSS
├── src/                       ← Vite ソース
│   ├── main.ts
│   ├── styles/theme.css
│   ├── header.ts
│   ├── reserve-modal.ts
│   ├── reveal.ts
│   ├── embers.ts
│   ├── smoke-theme-config.ts  ← WebGL 煙の ON/OFF（Three.js 非依存）
│   ├── smoke-background.ts    ← Three.js 煙背景
│   ├── shaders/               ← smoke vertex / fragment
│   ├── menu-tabs.ts
│   ├── search-url.ts          ← 検索フィルタ URL（cat / tag）
│   ├── news-detail-modal.ts
│   ├── news-filters.ts
│   ├── menu-detail-modal.ts
│   └── search-filters.ts
├── dist/                      ← Vite 出力（コミット対象）
├── docs/
│   ├── ui_reference/          ← 元デザイン（参照専用・編集禁止）
│   └── design/                ← 設計書（01〜06）
├── tests/                     ← 単体・結合・総合テスト
├── .cursor/rules/
├── package.json / pnpm-lock.yaml
├── tsconfig.json
└── vite.config.ts
```

詳細な設計は `docs/design/` を正とする。

---

## 3. コンテンツモデル（必ずこの方針で）

| 画面 | 実装 | 備考 |
|---|---|---|
| はじめに（トップ） | `front-page.php` | `docs/ui_reference/0_top` |
| お店について | 固定ページ + `page-about.php` | STAFF セクションを含む |
| お品書き | CPT `menu_item` + tax `menu_category` | 価格は `ember_menu_item_price`。タグは `post_tag` |
| お知らせ | 標準「投稿（`post`）」 | 一覧 `home.php` / 詳細 `single.php` + モーダル |
| 検索結果 | `search.php` | `menu_item` と `post` を横断検索・フィルタ |
| STAFF | **WordPress ユーザー** | CPT を作らない。about 内で表示 |

### STAFF の詳細仕様

- スタッフは **WordPress のユーザーアカウント** とする
- 追加プロフィール項目（`user_meta`）:
  - `ember_staff_position` … 役職（例: 料理長 / 女将）
  - `ember_staff_message` … 紹介文
  - `ember_staff_facebook_url` / `ember_staff_x_url` / `ember_staff_instagram_url` / `ember_staff_youtube_url` / `ember_staff_tiktok_url`
  - `ember_staff_order` … 表示順（数値、小さいほど上）
  - `ember_staff_is_public` … 公開フラグ（`'1'` / `''`）
  - `ember_staff_photo_id` … 写真（attachment ID）
- 入力欄は `show_user_profile` / `edit_user_profile` / `personal_options_update` / `edit_user_profile_update` で実装

---

## 4. サイト情報は「外観 > カスタマイズ」で一元管理

店名・店舗情報・SNS リンク・ヒーロー文言など、**コンテンツ以外で運用者が変えうるものはすべて
カスタマイザー**（`customize_register`）に集約する。テンプレートにハードコードしない。

### セクション設計（最低限）

- **サイト基本情報**（WordPress 標準を流用）… サイトのタイトル＝店名、キャッチフレーズ、サイトアイコン
- **`ember_colors`** … 背景・文字・アクセント（8 ロール + プリセット）と煙背景 ON/OFF
- **`ember_hero`** … ヒーロー（動画/画像、Eyebrow、見出し、サブ、CTA ラベル）とトップの ABOUT 抜粋（`ember_about_lead` / `ember_about_body`）
- **`ember_about`** … お店についてページ（見出し・ギャラリー・オーナー・歴史・CONCEPT・プロフィール）
- **`ember_shop`** … 住所、電話、メール、営業時間、定休日、地図埋め込み URL
- **`ember_sns`** … Facebook / X / Instagram / YouTube / TikTok URL
- **`ember_reserve`** … 予約導線（ぐるなび / 食べログ / HOT PEPPER / 一休.com / LINE）

設定キー・sanitize・デフォルトの一覧は `docs/design/03_customizer.md` を参照。

### 実装ルール

- `add_setting` には **必ず `sanitize_callback`** を渡す
- テンプレートでは `get_theme_mod( 'ember_xxx', 'デフォルト' )` で取得し、第2引数のデフォルトを必ず指定
- 画像は `WP_Customize_Media_Control` + `absint`、表示時は `wp_get_attachment_image_url( $id, 'full' )`
- ヘルパー関数は `inc/customizer.php` / `inc/helpers.php` / `inc/colors.php` に集約（デフォルト値の唯一の定義元を持つ）

---

## 5. コーディング規約（短縮版・詳細は `.cursor/rules/` を参照）

### 共通

- 文字コード: UTF-8（BOM なし） / 改行: LF / 末尾改行: あり / 末尾空白なし
- インデント: PHP = タブ、それ以外（TS/CSS/JSON/MD）= スペース2
- 翻訳: テキストドメイン `'restaurant-ember'`

### PHP（WordPress）

- WordPress Coding Standards 準拠
- 出力は必ずエスケープ（`esc_html` / `esc_attr` / `esc_url` / `wp_kses_post`）
- 機能ファイル冒頭に `defined( 'ABSPATH' ) || exit;`
- 直書きの `<script>` / `<link>` は禁止。`wp_enqueue_script/style` 経由
- `functions.php` は薄く保ち、機能は `inc/` に分割して `require_once`

### TS / CSS（フロント）

- `src/main.ts` をエントリにして、機能ごとに `src/<feature>.ts` を `import`
- DOM 取得は `querySelector` で **必ず null チェック**
- jQuery は使わない
- `docs/ui_reference` の `onclick="..."` は `data-*` + イベント委譲に置き換える
- Tailwind v4 の `@theme` で UI 参照のデザイントークン
  （`ember` / `paper` / `gold` 系カラー、`Shippori Mincho` / `Cinzel` / `Noto Sans JP`）を定義
- 出力ファイル名は `dist/js/theme.js`・`dist/css/app.css` 固定

---

## 6. テスト方針

ロジックを追加・変更するときは、原則として同じ変更内で **単体テストと結合テストのコードも書く**。
テストを書けない場合は、理由と手動確認観点を作業報告に明記する。

### 配置

- 単体 PHP: `tests/unit/php/*Test.php`
- 単体 TS: `tests/unit/js/*.test.ts`
- 結合 PHP: `tests/integration/php/*Test.php`
- 総合: `tests/system/`（Excel・手動テスト資料。自動テストコードは置かない）

### 実行コマンド

```bash
composer test:unit
composer test:integration
pnpm test
```

---

## 7. よく使うコマンド

```bash
pnpm install
pnpm dev          # src/ 保存のたびに dist/ へ自動ビルド
pnpm run build    # 本番ビルド
```

PHP だけの編集はビルド不要、ブラウザ更新で反映。

---

## 8. 参考プロジェクト

兄弟テーマ `wp_theme-hair_salon_atelier` が同じ Vite + Tailwind + TS + WordPress 構成。

- `functions.php` / `inc/*` … カスタマイザー・CPT・スタッフ・セットアップのパターン
- `vite.config.ts` / `package.json` / `.vscode/tasks.json` … 流用可
- `docs/design/` … 本書の章立ての手本

新規ファイルを書く前にこのテーマの実装を確認すること。
UI の見た目・文言・画面構成の正は **`docs/ui_reference/`**。

---

## 9. やってはいけないこと

- ❌ `docs/ui_reference/` の編集
- ❌ `dist/` の手動編集（Vite から再生成される）
- ❌ ロジック変更をテストなしで完了扱いにすること（不可の場合は理由と手動確認観点を書く）
- ❌ ハードコードの店名・電話・住所・SNS リンク（カスタマイザー化）
- ❌ STAFF を CPT として実装すること（**ユーザーで実装**）
- ❌ ギャラリー用 CPT の追加（UI 参照にない）
- ❌ jQuery への依存追加
- ❌ `header.php` への `<script>` / `<link>` 直書き
- ❌ プレフィックスなしのグローバル関数定義
- ❌ サロンテーマの `atelier_` プレフィックスや `sample-html/` 前提の流用をそのまま残すこと
