/**
 * 検索結果ページの type/cat/tag UI。
 * サーバ側クエリ（GET）と連携する形で実装時に拡充する。
 */
export function initSearchFilters(): void {
  const root = document.querySelector<HTMLElement>('[data-search-filters]');
  if (!root) {
    return;
  }

  const toggle = document.querySelector<HTMLElement>('#filterToggle');
  const body = document.querySelector<HTMLElement>('#filterBody');
  if (toggle && body) {
    toggle.addEventListener('click', () => {
      const open = body.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  root.querySelectorAll<HTMLElement>('.type-toggle[data-type], .filter-chip[data-value]').forEach((chip) => {
    chip.addEventListener('click', () => {
      chip.classList.toggle('selected');
    });
  });
}
