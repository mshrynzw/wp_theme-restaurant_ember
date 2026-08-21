/**
 * 検索結果ページのフィルタ付き URL。
 * 空の `s` を付けて search.php に載せる。該当（type）は付けない。
 */
export function buildSearchFilterUrl(
  homeUrl: string,
  filters: { cat?: string; tag?: string } = {}
): string {
  const base = homeUrl.trim() === '' ? '/' : homeUrl;
  const url = new URL(base, 'https://example.invalid/');
  url.searchParams.set('s', '');

  const cat = (filters.cat ?? '').trim();
  const tag = (filters.tag ?? '').trim();
  if (cat !== '') {
    url.searchParams.set('cat', cat);
  }
  if (tag !== '') {
    url.searchParams.set('tag', tag);
  }

  if (!/^[a-z][a-z0-9+.-]*:/i.test(base)) {
    return `${url.pathname}${url.search}`;
  }
  return url.toString();
}

export function createSearchFilterPill(className: string, label: string, href: string): HTMLElement {
  const el = document.createElement(href !== '' ? 'a' : 'span');
  el.className = className;
  el.textContent = label;
  if (el instanceof HTMLAnchorElement) {
    el.setAttribute('href', href);
  }
  return el;
}
