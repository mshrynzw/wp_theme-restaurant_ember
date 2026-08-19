/**
 * NEWS 詳細モーダル。カードの data から内容を埋める。
 */
function setText(root: ParentNode, selector: string, value: string): void {
  const el = root.querySelector<HTMLElement>(selector);
  if (el) {
    el.textContent = value;
  }
}

function splitCsv(value: string): string[] {
  return value
    .split(',')
    .map((item) => item.trim())
    .filter(Boolean);
}

function fillNewsModal(backdrop: HTMLElement, source: HTMLElement): void {
  setText(backdrop, '[data-news-modal-title]', source.dataset.newsTitle ?? '');
  setText(backdrop, '[data-news-modal-desc]', source.dataset.newsDesc ?? '');
  setText(backdrop, '[data-news-modal-created]', source.dataset.newsCreated ?? '');
  setText(backdrop, '[data-news-modal-updated]', source.dataset.newsUpdated ?? '');
  setText(backdrop, '[data-news-modal-author]', source.dataset.newsAuthor ?? '');

  const catsRoot = backdrop.querySelector<HTMLElement>('[data-news-modal-cats]');
  if (catsRoot) {
    catsRoot.innerHTML = '';
    const names = splitCsv(source.dataset.newsCat ?? '');
    const classes = splitCsv(source.dataset.newsCatClass ?? '');
    names.forEach((name, index) => {
      const span = document.createElement('span');
      span.className = `cat-pill ${classes[index] || 'cat-news'}`;
      span.textContent = name;
      catsRoot.appendChild(span);
    });
  }

  const img = backdrop.querySelector<HTMLImageElement>('[data-news-modal-img]');
  if (img) {
    img.src = source.dataset.newsImg ?? '';
    img.alt = source.dataset.newsTitle ?? '';
  }

  const link = backdrop.querySelector<HTMLAnchorElement>('[data-news-modal-link]');
  if (link) {
    link.href = source.dataset.newsUrl || '#';
  }

  const tagsRoot = backdrop.querySelector<HTMLElement>('[data-news-modal-tags]');
  if (tagsRoot) {
    tagsRoot.innerHTML = '';
    splitCsv(source.dataset.newsTags ?? '').forEach((tag) => {
      const span = document.createElement('span');
      span.className = 'hash-pill';
      span.textContent = `#${tag}`;
      tagsRoot.appendChild(span);
    });
  }
}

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
      fillNewsModal(backdrop, card);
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
