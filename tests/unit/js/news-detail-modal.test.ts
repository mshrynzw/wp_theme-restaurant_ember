import { beforeEach, describe, expect, it } from 'vitest';
import { initNewsDetailModal } from '../../../src/news-detail-modal';

describe('initNewsDetailModal', () => {
  beforeEach(() => {
    document.body.innerHTML = `
      <article
        data-news-open
        data-news-title="7月の休業日"
        data-news-cat="お知らせ,イベント,お品書き"
        data-news-cat-slug="news,event,menu"
        data-news-cat-class="cat-news,cat-event,cat-menu"
        data-news-desc="休業のお知らせです。"
        data-news-img="/news.webp"
        data-news-tags="休業日,日程"
        data-news-tag-slug="holiday,schedule"
        data-news-created="2026年08月10日 13:13"
        data-news-updated="2026年08月19日 11:13"
        data-news-author="高橋 隼人"
        data-news-url="/july-holiday/"
      ></article>
      <div data-news-modal data-search-home="https://example.test/">
        <h3 data-news-modal-title></h3>
        <span data-news-modal-created></span>
        <span data-news-modal-updated></span>
        <span data-news-modal-author></span>
        <span data-news-modal-cats></span>
        <span data-news-modal-tags></span>
        <p data-news-modal-desc></p>
        <img data-news-modal-img alt="" />
        <a data-news-modal-link href="#"></a>
        <button type="button" data-news-close>close</button>
      </div>
    `;
  });

  it('fills modal fields including every category pill', () => {
    initNewsDetailModal();
    document.querySelector<HTMLElement>('[data-news-open]')?.click();

    const backdrop = document.querySelector('[data-news-modal]');
    expect(backdrop?.classList.contains('open')).toBe(true);
    expect(document.querySelector('[data-news-modal-title]')?.textContent).toBe('7月の休業日');
    expect(document.querySelector('[data-news-modal-desc]')?.textContent).toBe('休業のお知らせです。');
    expect(document.querySelector('[data-news-modal-created]')?.textContent).toBe('2026年08月10日 13:13');
    expect(document.querySelector('[data-news-modal-author]')?.textContent).toBe('高橋 隼人');

    const catPills = Array.from(document.querySelectorAll('[data-news-modal-cats] .cat-pill'));
    expect(catPills.map((el) => el.textContent)).toEqual(['お知らせ', 'イベント', 'お品書き']);
    expect(catPills[0]?.className).toContain('cat-news');
    expect(catPills[1]?.className).toContain('cat-event');
    expect(catPills[2]?.className).toContain('cat-menu');
    expect(catPills.map((el) => el.tagName)).toEqual(['A', 'A', 'A']);
    expect(catPills[1]?.getAttribute('href')).toBe('https://example.test/?s=&cat=event');
    const tagPills = Array.from(document.querySelectorAll('[data-news-modal-tags] .hash-pill'));
    expect(tagPills).toHaveLength(2);
    expect(tagPills.map((el) => el.textContent)).toEqual(['#休業日', '#日程']);
    expect(tagPills[0]?.getAttribute('href')).toBe('https://example.test/?s=&tag=holiday');
    expect(document.querySelector<HTMLAnchorElement>('[data-news-modal-link]')?.getAttribute('href')).toBe(
      '/july-holiday/'
    );
  });

  it('closes on close button', () => {
    initNewsDetailModal();
    document.querySelector<HTMLElement>('[data-news-open]')?.click();
    document.querySelector<HTMLElement>('[data-news-close]')?.click();
    expect(document.querySelector('[data-news-modal]')?.classList.contains('open')).toBe(false);
  });

  it('opens from a title anchor and ignores the news list link', () => {
    document.body.innerHTML = `
      <a
        href="/july-holiday/"
        data-news-open
        data-news-title="7月の休業日"
        data-news-cat="お知らせ"
        data-news-cat-slug="news"
        data-news-cat-class="cat-news"
        data-news-desc="休業のお知らせです。"
        data-news-img="/news.webp"
        data-news-tags="休業日"
        data-news-tag-slug="holiday"
        data-news-created="2026年08月10日 13:13"
        data-news-updated="2026年08月19日 11:13"
        data-news-author="高橋 隼人"
        data-news-url="/july-holiday/"
      >7月の休業日</a>
      <a href="#news-list" class="btn-outline">お知らせ一覧</a>
      <div data-news-modal data-search-home="https://example.test/">
        <h3 data-news-modal-title></h3>
        <span data-news-modal-created></span>
        <span data-news-modal-updated></span>
        <span data-news-modal-author></span>
        <span data-news-modal-cats></span>
        <span data-news-modal-tags></span>
        <p data-news-modal-desc></p>
        <img data-news-modal-img alt="" />
        <a data-news-modal-link href="#"></a>
        <button type="button" data-news-close>close</button>
      </div>
    `;

    initNewsDetailModal();
    const titleLink = document.querySelector<HTMLAnchorElement>('[data-news-open]');
    const titleClick = new MouseEvent('click', { bubbles: true, cancelable: true });
    titleLink?.dispatchEvent(titleClick);
    expect(titleClick.defaultPrevented).toBe(true);
    expect(document.querySelector('[data-news-modal]')?.classList.contains('open')).toBe(true);
    expect(document.querySelector('[data-news-modal-title]')?.textContent).toBe('7月の休業日');

    document.querySelector<HTMLElement>('[data-news-close]')?.click();
    expect(document.querySelector('[data-news-modal]')?.classList.contains('open')).toBe(false);

    const listClick = new MouseEvent('click', { bubbles: true, cancelable: true });
    document.querySelector<HTMLAnchorElement>('.btn-outline')?.dispatchEvent(listClick);
    expect(listClick.defaultPrevented).toBe(false);
    expect(document.querySelector('[data-news-modal]')?.classList.contains('open')).toBe(false);
  });
});
