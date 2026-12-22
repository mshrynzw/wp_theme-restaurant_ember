# wp_theme-restaurant_ember

居酒屋 **EMBER** のデモサイト用 WordPress テーマです。
`docs/ui_reference/` の静的デザインを WordPress 化したもので、フロントエンドビルドには Vite + TypeScript + Tailwind CSS v4 を使用します。

<img width="1200" height="824" alt="image" src="https://github.com/user-attachments/assets/6c2ec929-aeb8-40b7-bf33-6ae261f60a11" />

設計書は `docs/design/`、エージェント向け指示は `AGENTS.md` を参照してください。

## 前提環境

- WordPress: 6.9 系（Local by Flywheel を想定）
- PHP: 8.2.x ~
- Node.js: v20+ / pnpm 9+（npm 可）
- 開発環境: VS Code または Cursor

## 画面方針（確定）

| 項目 | 方針 |
|---|---|
| NEWS 詳細 | 一覧モーダル + `single.php` |
| MENU 詳細 | アーカイブ上モーダル + `single-menu_item.php` |
| 検索 | `search.php` で type/cat/tag フィルタまで再現 |
| お店について / STAFF | `page-about.php`（スラッグ `about`）に STAFF を含む。`/staff/` なし |
| GALLERY | なし |

## インストール / 有効化

1. このテーマディレクトリを `wp-content/themes/wp_theme-restaurant_ember` に配置
2. 依存インストールとビルド

   ```bash
   pnpm install
   pnpm run build
   ```

3. WordPress 管理画面 `外観 > テーマ` から **Restaurant Ember** を有効化
4. `外観 > カスタマイズ` でヒーロー・店舗情報・SNS・予約 URL を設定
5. 表示設定（有効化フック未実装の間は手動）
   - ホームページ: 固定ページ `Home`
   - 投稿ページ: `News`
   - お店について: 固定ページ `About`（テンプレート「お店について」）
6. コンテンツ投入
   - `お品書き`（`menu_item`）とカテゴリ
   - `投稿`（お知らせ）
   - `ユーザー` のスタッフ情報（公開フラグ・写真など）

## 開発

```bash
pnpm install   # 初回のみ
pnpm dev       # src/ 保存のたびに dist/ へ自動ビルド
```

- PHP だけの編集はビルド不要
- `Tasks: Run Task` →「Vite: ウォッチ」でも起動可

本番:

```bash
pnpm run build
```

## テスト

| 種別 | コマンド | 前提 |
|------|----------|------|
| PHP 単体 | `composer test:unit` | `composer install` |
| PHP 結合 | `composer test:integration` | `composer install` + DB + `tests/integration/.env` |
| TS 単体 | `pnpm test` | `pnpm install` |

ロジックを追加・変更したら、同じ変更内でテストも追加してください。

## ディレクトリの要点

- `docs/ui_reference/` … デザイン参照（**編集禁止**）
- `docs/design/` … 設計書
- `src/` … Vite ソース
- `dist/` … ビルド成果物（手動編集禁止）
- `inc/` … PHP 機能モジュール（実装時に追加）

## ライセンス

GNU General Public License v3.0（全文は `LICENSE`）
