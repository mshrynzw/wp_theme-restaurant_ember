/**
 * お品書きカテゴリタブ（.cat-tab[data-cat]）。
 */
export function initMenuTabs(): void {
  const tabs = document.querySelectorAll<HTMLElement>('.cat-tab[data-cat]');
  if (tabs.length === 0) {
    return;
  }

  const panels = document.querySelectorAll<HTMLElement>('[data-menu-panel]');

  const activate = (cat: string): void => {
    tabs.forEach((tab) => {
      const active = tab.dataset.cat === cat;
      tab.classList.toggle('active', active);
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
    });
    panels.forEach((panel) => {
      const show = panel.dataset.menuPanel === cat || panel.dataset.menuPanel === 'all';
      panel.hidden = !show;
      panel.classList.toggle('active', show);
    });
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const cat = tab.dataset.cat;
      if (!cat) {
        return;
      }
      activate(cat);
    });
  });
}
