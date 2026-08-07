import { beforeEach, describe, expect, it } from 'vitest';
import { initMenuTabs } from '../../../src/menu-tabs';

describe('initMenuTabs', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <button class="cat-tab active" data-cat="drink">drink</button>
      <button class="cat-tab" data-cat="staple">staple</button>
      <div data-menu-panel="drink"></div>
      <div data-menu-panel="staple" hidden></div>
    `;
  });

  it('shows only the selected category panel', () => {
    initMenuTabs();
    document.querySelector<HTMLElement>('[data-cat="staple"]')?.click();

    const drink = document.querySelector<HTMLElement>('[data-menu-panel="drink"]');
    const staple = document.querySelector<HTMLElement>('[data-menu-panel="staple"]');
    expect(drink?.hidden).toBe(true);
    expect(staple?.hidden).toBe(false);
    expect(document.querySelector('[data-cat="staple"]')?.classList.contains('active')).toBe(true);
  });
});
