/**
 * NEWS 詳細モーダル。カードの data / JSON から内容を埋める（実装時に拡充）。
 */
export function initNewsDetailModal(): void {
  const backdrop = document.querySelector<HTMLElement>('[data-news-modal]');
  if (!backdrop) {
    return;
  }

  const close = (): void => {
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
  };

  document.addEventListener('click', (event: MouseEvent) => {
    const card = (event.target as Element | null)?.closest<HTMLElement>('[data-news-open]');
    if (card) {
      event.preventDefault();
      backdrop.classList.add('open');
      document.body.style.overflow = 'hidden';
      return;
    }
    if (event.target === backdrop) {
      close();
    }
  });

  backdrop.querySelectorAll<HTMLElement>('[data-news-close]').forEach((btn) => {
    btn.addEventListener('click', close);
  });

  document.addEventListener('keydown', (event: KeyboardEvent) => {
    if (event.key === 'Escape' && backdrop.classList.contains('open')) {
      close();
    }
  });
}
