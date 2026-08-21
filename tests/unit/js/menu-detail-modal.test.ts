import { beforeEach, describe, expect, it } from 'vitest';
import { initMenuDetailModal } from '../../../src/menu-detail-modal';

describe('initMenuDetailModal', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <article
        data-menu-open
        data-menu-name="炭火焼き鳥"
        data-menu-price="980円"
        data-menu-cat="おつまみ"
        data-menu-cat-slug="otsumami"
        data-menu-desc="説明文"
        data-menu-img="/menu.webp"
        data-menu-tags="人気,炭火"
        data-menu-tag-slug="popular,sumibi"
        data-menu-url="/menu/yakitori/"
      >
        <a href="/menu/yakitori/" class="block">open</a>
      </article>
      <div data-menu-modal data-search-home="https://example.test/">
        <h3 data-menu-modal-name></h3>
        <p data-menu-modal-price></p>
        <div data-menu-modal-cat></div>
        <p data-menu-modal-desc></p>
        <img data-menu-modal-img alt="" />
        <a data-menu-modal-link href="#"></a>
        <div data-menu-modal-tags></div>
        <button type="button" data-menu-close>close</button>
      </div>
    `;
  });

  it('fills modal fields from card data attributes', () => {
    initMenuDetailModal();
    document.querySelector<HTMLElement>('[data-menu-open]')?.click();

    const backdrop = document.querySelector('[data-menu-modal]');
    expect(backdrop?.classList.contains('open')).toBe(true);
    expect(document.querySelector('[data-menu-modal-name]')?.textContent).toBe('炭火焼き鳥');
    expect(document.querySelector('[data-menu-modal-price]')?.textContent).toBe('980円');
    expect(document.querySelector('[data-menu-modal-cat]')?.textContent).toBe('おつまみ');
    expect(document.querySelector('[data-menu-modal-desc]')?.textContent).toBe('説明文');
    expect(document.querySelector<HTMLImageElement>('[data-menu-modal-img]')?.src).toContain('/menu.webp');
    expect(document.querySelector<HTMLAnchorElement>('[data-menu-modal-link]')?.getAttribute('href')).toBe('/menu/yakitori/');
    const catPill = document.querySelector('[data-menu-modal-cat] .cat-pill');
    expect(catPill?.tagName).toBe('A');
    expect(catPill?.getAttribute('href')).toBe('https://example.test/?s=&cat=otsumami');
    const tagPills = Array.from(document.querySelectorAll('[data-menu-modal-tags] .tag-pill'));
    expect(tagPills.map((el) => el.textContent)).toEqual(['#人気', '#炭火']);
    expect(tagPills[0]?.getAttribute('href')).toBe('https://example.test/?s=&tag=popular');
  });

  it('fills modal from parent card when inner link is clicked', () => {
    initMenuDetailModal();
    document.querySelector<HTMLAnchorElement>('article a')?.click();

    expect(document.querySelector('[data-menu-modal]')?.classList.contains('open')).toBe(true);
    expect(document.querySelector('[data-menu-modal-name]')?.textContent).toBe('炭火焼き鳥');
    expect(document.querySelector('[data-menu-modal-price]')?.textContent).toBe('980円');
    expect(document.querySelector('[data-menu-modal-cat]')?.textContent).toBe('おつまみ');
    expect(document.querySelector('[data-menu-modal-desc]')?.textContent).toBe('説明文');
    expect(document.querySelector<HTMLImageElement>('[data-menu-modal-img]')?.src).toContain('/menu.webp');
    expect(document.querySelector<HTMLAnchorElement>('[data-menu-modal-link]')?.getAttribute('href')).toBe('/menu/yakitori/');
    const tagPills = Array.from(document.querySelectorAll('[data-menu-modal-tags] .tag-pill'));
    expect(tagPills.map((el) => el.textContent)).toEqual(['#人気', '#炭火']);
  });

  it('closes on close button', () => {
    initMenuDetailModal();
    document.querySelector<HTMLElement>('[data-menu-open]')?.click();
    document.querySelector<HTMLElement>('[data-menu-close]')?.click();
    expect(document.querySelector('[data-menu-modal]')?.classList.contains('open')).toBe(false);
  });
});
