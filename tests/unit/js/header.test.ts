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
    const nav = document.querySelector<HTMLElement>('#mobileNav');
    Object.defineProperty(nav, 'scrollHeight', { configurable: true, value: 240 });

    toggle?.click();
    expect(nav?.classList.contains('open')).toBe(true);
    expect(toggle?.getAttribute('aria-expanded')).toBe('true');
    expect(nav?.style.maxHeight).toBe('240px');
    expect(document.body.style.overflow).toBe('hidden');
  });

  it('collapses mobile nav max-height when closed', () => {
    initHeader();
    const toggle = document.querySelector<HTMLElement>('#menuToggle');
    const nav = document.querySelector<HTMLElement>('#mobileNav');
    Object.defineProperty(nav, 'scrollHeight', { configurable: true, value: 240 });

    toggle?.click();
    toggle?.click();

    expect(nav?.classList.contains('open')).toBe(false);
    expect(toggle?.getAttribute('aria-expanded')).toBe('false');
    expect(nav?.style.maxHeight).toBe('0px');
    expect(document.body.style.overflow).toBe('');
  });

  it('closes mobile nav when a link is clicked', () => {
    initHeader();
    const toggle = document.querySelector<HTMLElement>('#menuToggle');
    const nav = document.querySelector<HTMLElement>('#mobileNav');
    const link = nav?.querySelector('a');
    Object.defineProperty(nav, 'scrollHeight', { configurable: true, value: 240 });

    toggle?.click();
    link?.click();

    expect(nav?.classList.contains('open')).toBe(false);
    expect(nav?.style.maxHeight).toBe('0px');
  });

  it('keeps mobile submenu aria-expanded true', () => {
    document.body.innerHTML = `
      <header id="siteHeader"></header>
      <button id="menuToggle" aria-expanded="false"></button>
      <nav id="mobileNav">
        <div class="nav-item nav-item--has-children">
          <a class="nav-link" href="#parent" aria-expanded="false">Parent</a>
          <ul class="sub-menu"><li><a class="nav-link" href="#child">Child</a></li></ul>
        </div>
      </nav>
    `;

    initHeader();

    const trigger = document.querySelector('#mobileNav .nav-item--has-children > a');
    expect(trigger?.getAttribute('aria-expanded')).toBe('true');
  });

  it('still toggles after initHeader is called twice', () => {
    initHeader();
    initHeader();
    const toggle = document.querySelector<HTMLElement>('#menuToggle');
    const nav = document.querySelector<HTMLElement>('#mobileNav');
    Object.defineProperty(nav, 'scrollHeight', { configurable: true, value: 240 });

    toggle?.click();

    expect(nav?.classList.contains('open')).toBe(true);
    expect(toggle?.getAttribute('aria-expanded')).toBe('true');
  });

  it('sets desktop submenu aria-expanded on hover', () => {
    document.body.innerHTML = `
      <header id="siteHeader">
        <nav class="site-nav site-nav--desktop">
          <div class="nav-item nav-item--has-children">
            <a class="nav-link" href="#parent" aria-expanded="false">Parent</a>
            <ul class="sub-menu"><li><a class="nav-link" href="#child">Child</a></li></ul>
          </div>
        </nav>
      </header>
      <button id="menuToggle" aria-expanded="false"></button>
      <nav id="mobileNav"></nav>
    `;

    initHeader();

    const item = document.querySelector<HTMLElement>('.site-nav--desktop .nav-item--has-children');
    const trigger = item?.querySelector(':scope > a');
    expect(trigger?.getAttribute('aria-expanded')).toBe('false');

    item?.dispatchEvent(new Event('mouseenter'));
    expect(trigger?.getAttribute('aria-expanded')).toBe('true');

    item?.dispatchEvent(new Event('mouseleave'));
    expect(trigger?.getAttribute('aria-expanded')).toBe('false');
  });
});
