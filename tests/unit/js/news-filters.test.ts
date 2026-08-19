import { beforeEach, describe, expect, it } from 'vitest';
import { initNewsFilters } from '../../../src/news-filters';

describe('initNewsFilters', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <div data-news-grid>
        <article data-news-open data-news-cat-slug="news,event" data-news-tags="休業日,日程" data-news-title="7月の休業日" data-news-desc="休業" data-news-cat="お知らせ,イベント"></article>
        <article data-news-open data-news-cat-slug="event" data-news-tags="特別価格" data-news-title="イベント" data-news-desc="祭り" data-news-cat="イベント"></article>
        <article data-news-open data-news-cat-slug="blog" data-news-tags="夏" data-news-title="今日のひとこと" data-news-desc="日記" data-news-cat="ブログ"></article>
      </div>
      <p data-news-empty class="hidden"></p>
      <div data-news-pagination></div>
      <div data-news-filters>
        <button type="button" id="newsFilterToggle" aria-expanded="true" aria-controls="newsFilterBody">
          <span id="newsFilterToggleIcon"></span>
        </button>
        <div id="newsFilterBody" class="filter-body open"></div>
        <button type="button" class="filter-chip" data-type="cat" data-value="news">お知らせ</button>
        <button type="button" class="filter-chip" data-type="cat" data-value="event">イベント</button>
        <button type="button" class="filter-chip" data-type="tag" data-value="特別価格">#特別価格</button>
        <input id="newsKeywordInput" />
        <button type="button" id="newsResetBtn">リセット</button>
      </div>
    `;
  });

  it('filters cards by category chip', () => {
    initNewsFilters();
    document.querySelector<HTMLElement>('[data-type="cat"][data-value="news"]')?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('[data-news-open]'));
    expect(cards[0]?.hidden).toBe(false);
    expect(cards[1]?.hidden).toBe(true);
    expect(cards[2]?.hidden).toBe(true);
  });

  it('shows a card when any of its categories is selected', () => {
    initNewsFilters();
    document.querySelector<HTMLElement>('[data-type="cat"][data-value="event"]')?.click();

    const cards = Array.from(document.querySelectorAll<HTMLElement>('[data-news-open]'));
    expect(cards[0]?.hidden).toBe(false);
    expect(cards[1]?.hidden).toBe(false);
    expect(cards[2]?.hidden).toBe(true);
  });

  it('filters cards by keyword and resets', () => {
    initNewsFilters();
    const input = document.querySelector<HTMLInputElement>('#newsKeywordInput');
    if (!input) {
      throw new Error('missing input');
    }
    input.value = '日記';
    input.dispatchEvent(new Event('input'));

    const cards = Array.from(document.querySelectorAll<HTMLElement>('[data-news-open]'));
    expect(cards[0]?.hidden).toBe(true);
    expect(cards[2]?.hidden).toBe(false);

    document.querySelector<HTMLElement>('#newsResetBtn')?.click();
    expect(cards.every((card) => !card.hidden)).toBe(true);
  });
});
