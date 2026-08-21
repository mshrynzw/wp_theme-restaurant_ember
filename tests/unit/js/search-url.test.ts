import { describe, expect, it } from 'vitest';
import { buildSearchFilterUrl, createSearchFilterPill } from '../../../src/search-url';

describe('buildSearchFilterUrl', () => {
  it('always includes an empty s query so search.php is used', () => {
    expect(buildSearchFilterUrl('https://example.test/')).toBe('https://example.test/?s=');
  });

  it('appends a category slug', () => {
    expect(buildSearchFilterUrl('https://example.test/', { cat: 'event' })).toBe(
      'https://example.test/?s=&cat=event'
    );
  });

  it('appends a tag slug', () => {
    expect(buildSearchFilterUrl('https://example.test/', { tag: 'kyuugyoubi' })).toBe(
      'https://example.test/?s=&tag=kyuugyoubi'
    );
  });

  it('builds a relative URL when home is a path', () => {
    expect(buildSearchFilterUrl('/', { cat: 'otsumami' })).toBe('/?s=&cat=otsumami');
  });
});

describe('createSearchFilterPill', () => {
  it('creates an anchor when href is present', () => {
    const el = createSearchFilterPill('cat-pill', 'イベント', 'https://example.test/?s=&cat=event');
    expect(el.tagName).toBe('A');
    expect(el).toBeInstanceOf(HTMLAnchorElement);
    expect(el.textContent).toBe('イベント');
    expect(el.getAttribute('href')).toBe('https://example.test/?s=&cat=event');
  });

  it('creates a span when href is empty', () => {
    const el = createSearchFilterPill('hash-pill', '#休業日', '');
    expect(el.tagName).toBe('SPAN');
    expect(el.textContent).toBe('#休業日');
    expect(el.getAttribute('href')).toBeNull();
  });
});
