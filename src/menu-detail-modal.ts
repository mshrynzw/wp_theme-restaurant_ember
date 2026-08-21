/**
 * MENU 詳細モーダル。カードの data から内容を埋める。
 */
import { buildSearchFilterUrl, createSearchFilterPill } from './search-url';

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

function fillMenuModal(backdrop: HTMLElement, source: HTMLElement): void {
  const home = backdrop.dataset.searchHome ?? '/';

  setText(backdrop, '[data-menu-modal-name]', source.dataset.menuName ?? '');
  setText(backdrop, '[data-menu-modal-price]', source.dataset.menuPrice ?? '');
  setText(backdrop, '[data-menu-modal-desc]', source.dataset.menuDesc ?? '');

  const catRoot = backdrop.querySelector<HTMLElement>('[data-menu-modal-cat]');
  if (catRoot) {
    catRoot.innerHTML = '';
    const name = (source.dataset.menuCat ?? '').trim();
    const slug = (source.dataset.menuCatSlug ?? '').trim();
    if (name !== '') {
      const href = slug !== '' ? buildSearchFilterUrl(home, { cat: slug }) : '';
      catRoot.appendChild(createSearchFilterPill('cat-pill', name, href));
    }
  }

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
    const names = splitCsv(source.dataset.menuTags ?? '');
    const slugs = splitCsv(source.dataset.menuTagSlug ?? '');
    names.forEach((tag, index) => {
      const slug = slugs[index] ?? '';
      const href = slug !== '' ? buildSearchFilterUrl(home, { tag: slug }) : '';
      tagsRoot.appendChild(createSearchFilterPill('tag-pill', `#${tag}`, href));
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
