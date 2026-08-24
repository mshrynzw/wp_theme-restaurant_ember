# 05. フロントエンド設計（TypeScript / ビルド / デザイントークン）

> 出典: `docs/ui_reference/*/index.html` / `.cursor/rules/frontend.mdc` / `vite.config.ts`

## 5.1 ビルド構成

| 項目 | 値 |
|---|---|
| バンドラ | Vite 6（`@tailwindcss/vite`） |
| 言語 | TypeScript 5（strict） |
| エントリ | `src/main.ts` |
| 出力 JS | `dist/js/theme.js` |
| 出力 CSS | `dist/css/app.css`（`cssCodeSplit: false`） |
| `emptyOutDir` | true |

- 読み込みは `inc/enqueue.php` が `dist/` の存在を確認して `wp_enqueue_*`。
- JS は `script_loader_tag` で `type="module"` を付与。
- CSS は Google Fonts ハンドルに依存させる。

## 5.2 初期化フロー（`main.ts`）

```ts
import './styles/theme.css';
import { initHeader } from './header';
import { initReserveModal } from './reserve-modal';
import { initReveal } from './reveal';
import { initEmbers } from './embers';
import { initMenuTabs } from './menu-tabs';
import { initNewsDetailModal } from './news-detail-modal';
import { initMenuDetailModal } from './menu-detail-modal';
import { initSearchFilters } from './search-filters';
import { initNewsFilters } from './news-filters';
import { isSmokeBackgroundEnabledFromTheme } from './smoke-theme-config';

ready(() => {
  if (isSmokeBackgroundEnabledFromTheme()) {
    void import('./smoke-background').then(({ initSmokeBackground }) => {
      initSmokeBackground();
    });
  }
  initHeader();
  initReserveModal();
  initReveal();
  initEmbers();
  initMenuTabs();
  initNewsDetailModal();
  initMenuDetailModal();
  initSearchFilters();
  initNewsFilters();
});
```

- 各 `init*` は対象 DOM が無ければ早期 return。
- `onclick="openModal()"` 等のレガシー API は使わない。

## 5.3 モジュール仕様

| モジュール | 対象 DOM | 役割 |
|---|---|---|
| `header.ts` | `#siteHeader` / `#menuToggle` / `#mobileNav` | `scrolled`、モバイルナビ開閉、body スクロールロック、サブメニューの `aria-expanded` |
| `reserve-modal.ts` | `[data-open-reserve]` + 予約モーダル | 開閉・Esc・フォーカス復帰 |
| `reveal.ts` | `.reveal` | IntersectionObserver で `.in` 付与 |
| `embers.ts` | `#embers` | canvas パーティクル。色は `--color-ember`。タブ非表示時は停止を検討 |
| `smoke-theme-config.ts` | `window.emberThemeColors` | カスタマイザーの煙 ON/OFF。Three.js 非依存 |
| `smoke-background.ts` | `#smoke-bg` | Three.js 煙（void 背景の直上、`.grain` / `#embers` の下）。`?smoke-gui=1` で lil-gui |
| `menu-tabs.ts` | `.cat-tab[data-cat]` | お品書きカテゴリ切替 |
| `search-url.ts` | - | 検索フィルタ URL（`s` + cat/tag）。モーダル pill の href に使う |
| `news-detail-modal.ts` | NEWS カード + モーダル枠 | data-* から内容表示。カテゴリ／タグ pill は検索結果へリンク |
| `menu-detail-modal.ts` | MENU カード + モーダル枠 | 同上 |
| `search-filters.ts` | `#typeChips` 等 / 結果リスト | type/cat/tag/keyword UI。サーバクエリと連携 |
| `news-filters.ts` | `[data-news-filters]` / `[data-news-grid]` | お知らせ一覧のカテゴリ・タグ・キーワード絞り込みとページネーション |

### モーダル共通パターン

1. `lastFocus` 保持
2. open クラス付与 → `body` overflow hidden → 閉じるボタンへ focus
3. Esc / 背景クリックでクローズ → focus 復帰
4. 可能なら `ember:close-overlays` CustomEvent で一括クローズ

## 5.4 デザイントークン（`src/styles/theme.css`）

```css
@theme {
  --color-bg-void: #120e0c;
  --color-bg-panel: #1c1512;
  --color-bg-panel-2: #241a15;
  --color-ember: #e2571f;
  --color-ember-deep: #a63a15;
  --color-gold: #c79a3f;
  --color-paper: #f2e7d8;
  --color-paper-dim: #a9998a;

  --font-display: 'Shippori Mincho', serif;
  --font-logo: 'Cinzel', serif;
  --font-body: 'Noto Sans JP', sans-serif;

  --spacing-site-header: 4.75rem;
}
```

- `--line` は `color-mix(in srgb, var(--color-paper) 10%, transparent)` として派生させ、文字色の変更に追従する。
- 半透明の影・ボーダー・オーバーレイも `color-mix` + 上記トークンで表現し、hex / rgba の直書きを避ける。
- カスタマイザー「カラー」で 8 ロールを上書きすると `:root` の CSS 変数が差し替わる（`inc/colors.php`）。
- `.btn-ember` / `.menu-card` / `.reveal` / `.site-header` 等は `@layer components` に UI 参照から移植。
- `.f-logo .site-logo-image` は幅 100px × 高さ 32px（`object-fit: contain`）。ロゴ未設定時はサイト名テキスト。
- `.smoke-bg-canvas` は `position: fixed; z-index: 1`（`body` の `--color-bg-void` の直上、`.grain` が 2、`#embers` が 3）。

## 5.5 Google Fonts

`inc/enqueue.php` から読み込む:

- Cinzel（500–700）
- Shippori Mincho（500–700）
- Noto Sans JP（300–700）

CDN Tailwind（`cdn.tailwindcss.com`）は本番で使わない。

## 5.6 アクセシビリティ / パフォーマンス

- `aria-label` / `aria-modal` / `role="search"` を UI 参照どおり維持
- 画像は `loading="lazy"`（hero の静止画のみ eager + `fetchpriority="high"`。動画時は `autoplay muted loop playsinline`、`prefers-reduced-motion` では静止画フォールバック）
- Three.js 煙は `smoke-background` を dynamic import し、OFF / `prefers-reduced-motion` では読み込まない
- GSAP は使わない
