/**
 * ご予約モーダル。data-open-reserve クリックで開く。
 */
export function initReserveModal(): void {
  const backdrop = document.querySelector<HTMLElement>('[data-reserve-modal]');
  if (!backdrop) {
    return;
  }

  let lastFocus: HTMLElement | null = null;

  const open = (): void => {
    lastFocus = document.activeElement instanceof HTMLElement ? document.activeElement : null;
    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
    backdrop.querySelector<HTMLElement>('[data-reserve-close]')?.focus();
  };

  const close = (): void => {
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
    lastFocus?.focus();
  };

  document.addEventListener('click', (event: MouseEvent) => {
    const target = (event.target as Element | null)?.closest<HTMLElement>('[data-open-reserve]');
    if (target) {
      event.preventDefault();
      open();
      return;
    }
    if (event.target === backdrop) {
      close();
    }
  });

  backdrop.querySelectorAll<HTMLElement>('[data-reserve-close]').forEach((btn) => {
    btn.addEventListener('click', close);
  });

  document.addEventListener('keydown', (event: KeyboardEvent) => {
    if (event.key === 'Escape' && backdrop.classList.contains('open')) {
      close();
    }
  });
}
