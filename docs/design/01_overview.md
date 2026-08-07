# 01. システム概要・全体構成

> 本書は `wp_theme-restaurant_ember`（居酒屋 EMBER テーマ）の
> 設計を、単体・結合・総合テストの基礎資料として整理したものです。
> 設計書一式は `docs/design/` 配下に分割しています。

## 1.1 ドキュメント一覧

| ファイル | 内容 | 主な対象テスト |
|---|---|---|
| `01_overview.md`（本書） | システム概要・全体構成・ディレクトリ・前提環境 | 総合 |
| `02_content-model.md` | NEWS / MENU / STAFF / 検索のデータ設計 | 単体・結合 |
| `03_customizer.md` | カスタマイザー設定一覧（キー・型・sanitize・デフォルト） | 単体・結合 |
| `04_templates.md` | テンプレート階層・テンプレートパーツ・画面遷移 | 結合・総合 |
| `05_frontend.md` | フロントエンド（TypeScript・ビルド・デザイントークン） | 単体・結合 |
| `06_functions.md` | PHP 関数・フック一覧（入出力・副作用） | 単体 |

## 1.2 プロダクト概要

- **名称**: Restaurant Ember（テーマ表示名）
- **テーマ ID（ディレクトリ名）**: `wp_theme-restaurant_ember`
- **テキストドメイン**: `restaurant-ember`
- **関数・設定・メタのプレフィックス**: `ember_`
- **バージョン**: 0.1.0（準備段階。`style.css`）
- **目的**: `docs/ui_reference/` の静的デザイン（トップ / お店について / お品書き / お知らせ / 検索）を WordPress テーマ化した居酒屋デモサイト。

## 1.3 前提環境

| 項目 | 値 |
|---|---|
| WordPress | 6.5 以上（Tested up to 6.9） |
| PHP | 8.2.x ~ |
| Node.js | v20+ / npm 10+ または pnpm 9+ |
| ローカル環境 | Local by Flywheel 想定 |
| フロントビルド | Vite 6 + TypeScript 5 + Tailwind CSS 4 |

## 1.4 確定方針（準備時）

| 項目 | 方針 |
|---|---|
| NEWS 詳細 | 一覧モーダル **＋** `single.php` |
| MENU 詳細 | アーカイブ上モーダル **＋** `single-menu_item.php` |
| 検索 | `search.php` で type/cat/tag フィルタ＋ページネーションを再現 |
| お店について / STAFF | `page-about.php`（スラッグ `about`）に STAFF を含める。`/staff/` は作らない |
| GALLERY | 作らない |

## 1.5 全体構成図

```
[ブラウザ]
   │  HTTP
   ▼
[WordPress テンプレート階層]
   ├─ front-page.php（トップ）
   ├─ page-about.php（お店について + STAFF）
   ├─ home.php / single.php（NEWS = 標準投稿）
   ├─ archive-menu_item.php / single-menu_item.php（MENU = CPT）
   ├─ search.php（横断検索）
   ├─ page.php / 404.php / index.php
   ├─ header.php / footer.php
   └─ template-parts/*（カード・モーダルなど）
        │ get_theme_mod / get_post_meta / get_user_meta
        ▼
[データ層]
   ├─ 投稿 post（NEWS）+ category / post_tag
   ├─ CPT menu_item + tax menu_category + post_tag + postmeta（価格）
   ├─ ユーザー user + usermeta（ember_staff_*）= STAFF
   └─ theme_mod（カスタマイザー設定 ember_*）
        ▲
[inc/*.php]
   ├─ enqueue.php / customizer.php / helpers.php
   ├─ menu.php / staff.php
   └─ setup-pages.php

[フロント JS（dist/js/theme.js）]
   └─ ヘッダー / モバイルナビ / 予約・NEWS・MENU モーダル
      / reveal / embers / メニュータブ / 検索フィルタ
```

## 1.6 ディレクトリ構成（目標）

```
wp_theme-restaurant_ember/
├── style.css
├── functions.php
├── header.php / footer.php / index.php / 404.php
├── front-page.php
├── page-about.php
├── home.php / single.php
├── archive-menu_item.php / single-menu_item.php
├── search.php
├── page.php
├── inc/
│   ├── helpers.php
│   ├── enqueue.php
│   ├── customizer.php
│   ├── menu.php
│   ├── staff.php
│   └── setup-pages.php
├── template-parts/
├── src/ … Vite ソース
├── dist/ … ビルド成果物
├── images/
├── docs/ui_reference/ … 元デザイン（編集禁止）
├── docs/design/ … 本設計書
└── tests/
```

## 1.7 ビルド・デプロイ

| コマンド | 動作 | 出力 |
|---|---|---|
| `pnpm install` | 依存導入 | `node_modules/` |
| `pnpm dev` / `pnpm watch` | `vite build --watch` | `dist/` |
| `pnpm run build` | 本番ビルド | `dist/css/app.css`, `dist/js/theme.js` |

- 出力パスは固定で、`inc/enqueue.php` がこのパスを参照する。
- PHP のみの編集はビルド不要。

## 1.8 セットアップ手順（総合テストの前提条件）

1. テーマ配置 → `pnpm install` → `pnpm run build`
2. `外観 > テーマ` で有効化（→ 有効化フックで固定ページ Home / News / About を自動生成し表示設定を構成、初期 `menu_category` をシード、リライトルール flush）
3. `外観 > カスタマイズ` で店名・ヒーロー・店舗情報・SNS・予約 URL を設定
4. コンテンツ投入: メニュー・投稿（NEWS）・ユーザー（スタッフ公開フラグ + 写真）
5. `/news/` `/menu/` が 404 の場合は `設定 > パーマリンク` を保存してリライト再生成

> 詳細手順は `README.md`。
