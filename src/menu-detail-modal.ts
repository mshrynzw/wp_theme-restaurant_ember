/**
 * MENU 詳細モーダル。カードの data から内容を埋める。
 */
function setText(root: ParentNode, selector: string, value: string): void {
  const el = root.querySelector<HTMLElement>(selector);
  if (el) {
    el.textContent = value;
  }
}

function fillMenuModal(backdrop: HTMLElement, source: HTMLElement): void {
  setText(backdrop, '[data-menu-modal-name]', source.dataset.menuName ?? '');
  setText(backdrop, '[data-menu-modal-price]', source.dataset.menuPrice ?? '');
  setText(backdrop, '[data-menu-modal-cat]', source.dataset.menuCat ?? '');
  setText(backdrop, '[data-menu-modal-desc]', source.dataset.menuDesc ?? '');

  const img = backdrop.querySelector<HTMLImageElement>('[data-menu-modal-img]');
  if (img) {
    img.src = source.dataset.menuImg ?? '';
    img.alt = source.dataset.menuName ?? '';
  }

  const link = backdrop.querySelector<HTMLAnchorElement>('[data-menu-modal-link]');
  if (link) {
    link.href = source.dataset.menuUrl || '#';
  }

  const tagsRoot = backdrop.querySelector<HTMLElement>('[data-menu-modal-tags]');
  if (tagsRoot) {
    tagsRoot.innerHTML = '';
    const tags = (source.dataset.menuTags ?? '').split(',').map((t) => t.trim()).filter(Boolean);
    tags.forEach((tag) => {
      const span = document.createElement('span');
      span.className = 'tag-pill';
      span.textContent = `#${tag}`;
      tagsRoot.appendChild(span);
    });
  }
}

export function initMenuDetailModal(): void {
  const backdrop = document.querySelector<HTMLElement>('[data-menu-modal]');
  if (!backdrop) {
    return;
  }

  const close = (): void => {
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
  };

  document.addEventListener('click', (event: MouseEvent) => {
    const card = (event.target as Element | null)?.closest<HTMLElement>('[data-menu-open]');
    if (card) {
      event.preventDefault();
      fillMenuModal(backdrop, card);
      backdrop.classList.add('open');
      document.body.style.overflow = 'hidden';
      return;
    }
    if (event.target === backdrop) {
      close();
    }
  });

  backdrop.querySelectorAll<HTMLElement>('[data-menu-close]').forEach((btn) => {
    btn.addEventListener('click', close);
  });

  document.addEventListener('keydown', (event: KeyboardEvent) => {
    if (event.key === 'Escape' && backdrop.classList.contains('open')) {
      close();
    }
  });
}
