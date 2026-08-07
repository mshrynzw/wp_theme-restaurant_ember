import { beforeEach, describe, expect, it } from 'vitest';
import { initHeader } from '../../../src/header';

describe('initHeader', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <header id="siteHeader"></header>
      <button id="menuToggle" aria-expanded="false"></button>
      <nav id="mobileNav"><a href="#about">about</a></nav>
    `;
    Object.defineProperty(window, 'scrollY', { value: 0, writable: true, configurable: true });
  });

  it('adds scrolled class after scroll threshold', () => {
    initHeader();
    const header = document.querySelector('#siteHeader');
    expect(header?.classList.contains('scrolled')).toBe(false);

    Object.defineProperty(window, 'scrollY', { value: 40, writable: true, configurable: true });
    window.dispatchEvent(new Event('scroll'));

    expect(header?.classList.contains('scrolled')).toBe(true);
  });

  it('toggles mobile nav open state', () => {
    initHeader();
    const toggle = document.querySelector<HTMLElement>('#menuToggle');
    const nav = document.querySelector('#mobileNav');
    toggle?.click();
    expect(nav?.classList.contains('open')).toBe(true);
    expect(toggle?.getAttribute('aria-expanded')).toBe('true');
  });
});
