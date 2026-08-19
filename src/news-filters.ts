/**
 * お知らせ一覧のカテゴリ／タグ／キーワード絞り込みとページネーション。
 * UI 参照（3_news）と同じくクライアント側で処理する。
 */
const PER_PAGE = 12;

type NewsFilterState = {
  cats: Set<string>;
  tags: Set<string>;
  keyword: string;
  page: number;
};

function splitCsv(value: string): string[] {
  return value
    .split(',')
    .map((item) => item.trim())
    .filter(Boolean);
}

function matchesCard(card: HTMLElement, state: NewsFilterState): boolean {
  const catSlugs = splitCsv(card.dataset.newsCatSlug ?? '');
  const tags = splitCsv(card.dataset.newsTags ?? '');
  const haystack = [
    card.dataset.newsTitle ?? '',
    card.dataset.newsDesc ?? '',
    card.dataset.newsCat ?? '',
    tags.join(' '),
  ]
    .join(' ')
    .toLowerCase();

  if (state.cats.size > 0 && !catSlugs.some((slug) => state.cats.has(slug))) {
    return false;
  }
  if (state.tags.size > 0 && !tags.some((t) => state.tags.has(t))) {
    return false;
  }
  if (state.keyword !== '' && !haystack.includes(state.keyword.toLowerCase())) {
    return false;
  }
  return true;
}

function renderPagination(
  root: HTMLElement,
  totalPages: number,
  page: number,
  onPage: (next: number) => void
): void {
  root.innerHTML = '';
  if (totalPages <= 1) {
    return;
  }

  const addBtn = (label: string, target: number, opts: { active?: boolean; disabled?: boolean } = {}): void => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'page-btn';
    btn.textContent = label;
    if (opts.active) {
      btn.classList.add('active');
      btn.setAttribute('aria-current', 'page');
    }
    if (opts.disabled) {
      btn.disabled = true;
    } else {
      btn.addEventListener('click', () => onPage(target));
    }
    root.appendChild(btn);
  };

  addBtn('‹', Math.max(1, page - 1), { disabled: page <= 1 });
  for (let i = 1; i <= totalPages; i += 1) {
    addBtn(String(i), i, { active: i === page });
  }
  addBtn('›', Math.min(totalPages, page + 1), { disabled: page >= totalPages });
}

export function initNewsFilters(): void {
  const root = document.querySelector<HTMLElement>('[data-news-filters]');
  const grid = document.querySelector<HTMLElement>('[data-news-grid]');
  if (!root || !grid) {
    return;
  }

  const empty = document.querySelector<HTMLElement>('[data-news-empty]');
  const pagination = document.querySelector<HTMLElement>('[data-news-pagination]');
  const cards = Array.from(grid.querySelectorAll<HTMLElement>('[data-news-open]'));
  const keywordInput = root.querySelector<HTMLInputElement>('#newsKeywordInput');
  const resetBtn = root.querySelector<HTMLButtonElement>('#newsResetBtn');
  const toggle = root.querySelector<HTMLElement>('#newsFilterToggle');
  const body = root.querySelector<HTMLElement>('#newsFilterBody');
  const toggleIcon = root.querySelector<HTMLElement>('#newsFilterToggleIcon');

  const state: NewsFilterState = {
    cats: new Set(),
    tags: new Set(),
    keyword: '',
    page: 1,
  };

  const render = (): void => {
    const matched = cards.filter((card) => matchesCard(card, state));
    const totalPages = Math.max(1, Math.ceil(matched.length / PER_PAGE));
    if (state.page > totalPages) {
      state.page = totalPages;
    }
    const start = (state.page - 1) * PER_PAGE;
    const pageItems = new Set(matched.slice(start, start + PER_PAGE));

    cards.forEach((card) => {
      card.hidden = !pageItems.has(card);
    });

    if (empty) {
      empty.classList.toggle('hidden', matched.length > 0);
    }
    if (pagination) {
      renderPagination(pagination, matched.length === 0 ? 0 : totalPages, state.page, (next) => {
        state.page = next;
        render();
        grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }
  };

  root.querySelectorAll<HTMLElement>('.filter-chip[data-type][data-value]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const type = chip.dataset.type;
      const value = chip.dataset.value ?? '';
      if (!value || (type !== 'cat' && type !== 'tag')) {
        return;
      }
      const set = type === 'cat' ? state.cats : state.tags;
      if (set.has(value)) {
        set.delete(value);
        chip.classList.remove('selected');
      } else {
        set.add(value);
        chip.classList.add('selected');
      }
      state.page = 1;
      render();
    });
  });

  keywordInput?.addEventListener('input', () => {
    state.keyword = (keywordInput.value ?? '').trim();
    state.page = 1;
    render();
  });

  resetBtn?.addEventListener('click', () => {
    state.cats.clear();
    state.tags.clear();
    state.keyword = '';
    state.page = 1;
    if (keywordInput) {
      keywordInput.value = '';
    }
    root.querySelectorAll('.filter-chip.selected').forEach((chip) => chip.classList.remove('selected'));
    render();
  });

  if (toggle && body) {
    toggle.addEventListener('click', () => {
      const open = body.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (toggleIcon) {
        toggleIcon.style.transform = open ? 'rotate(0deg)' : 'rotate(90deg)';
      }
    });
  }

  render();
}
