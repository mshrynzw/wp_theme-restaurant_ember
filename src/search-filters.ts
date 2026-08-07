/**
 * 検索結果ページの type/cat/tag UI。
 * ラベル選択で selected を同期し、ラジオ変更でフォーム送信する。
 */
export function initSearchFilters(): void {
  const root = document.querySelector<HTMLElement>('[data-search-filters]');
  if (!root) {
    return;
  }

  const form = root.closest('form') ?? (root instanceof HTMLFormElement ? root : null);

  const toggle = document.querySelector<HTMLElement>('#filterToggle');
  const body = document.querySelector<HTMLElement>('#filterBody');
  if (toggle && body) {
    toggle.addEventListener('click', () => {
      const open = body.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  const syncSelected = (): void => {
    root.querySelectorAll<HTMLLabelElement>('label.filter-chip').forEach((label) => {
      const input = label.querySelector<HTMLInputElement>('input');
      label.classList.toggle('selected', Boolean(input?.checked));
    });
  };

  root.querySelectorAll<HTMLInputElement>('input[type="radio"]').forEach((input) => {
    input.addEventListener('change', () => {
      syncSelected();
      if (form instanceof HTMLFormElement) {
        form.requestSubmit();
      }
    });
  });

  syncSelected();
}
