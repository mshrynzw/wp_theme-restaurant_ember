import './styles/theme.css';
import { initHeader } from './header';
import { initReserveModal } from './reserve-modal';
import { initReveal } from './reveal';
import { initNoren } from './noren';
import { initEmbers } from './embers';
import { initMenuTabs } from './menu-tabs';
import { initNewsDetailModal } from './news-detail-modal';
import { initMenuDetailModal } from './menu-detail-modal';
import { initSearchFilters } from './search-filters';
import { initNewsFilters } from './news-filters';

const ready = (cb: () => void): void => {
  if (document.readyState !== 'loading') {
    cb();
    return;
  }
  document.addEventListener('DOMContentLoaded', cb, { once: true });
};

ready(() => {
  initHeader();
  initReserveModal();
  initReveal();
  initNoren();
  initEmbers();
  initMenuTabs();
  initNewsDetailModal();
  initMenuDetailModal();
  initSearchFilters();
  initNewsFilters();
});
