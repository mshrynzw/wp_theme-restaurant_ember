/**
 * ヘッダー: scrolled クラスとモバイルナビ開閉。
 * DOM が無いページでは何もしない。
 */
export function initHeader(): void {
  const header = document.querySelector<HTMLElement>('#siteHeader');
  const toggle = document.querySelector<HTMLElement>('#menuToggle');
  const mobileNav = document.querySelector<HTMLElement>('#mobileNav');

  if (header) {
    const onScroll = (): void => {
      header.classList.toggle('scrolled', window.scrollY > 24);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  if (toggle && mobileNav && toggle.dataset.emberBound !== '1') {
    toggle.dataset.emberBound = '1';

    const setOpen = (open: boolean): void => {
      mobileNav.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
      // Tailwind の max-h-0（utilities）より強いインライン指定で開閉する。
      mobileNav.style.maxHeight = open ? `${mobileNav.scrollHeight}px` : '0px';
    };

    toggle.addEventListener('click', (event: MouseEvent) => {
      event.preventDefault();
      event.stopPropagation();
      setOpen(!mobileNav.classList.contains('open'));
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setOpen(false));
    });
  }

  initNavDropdowns();
}

function initNavDropdowns(): void {
  const items = document.querySelectorAll<HTMLElement>('.nav-item--has-children');

  items.forEach((item) => {
    const trigger = item.querySelector<HTMLElement>('a.nav-link');
    if (!trigger || trigger.parentElement !== item) {
      return;
    }

    if (item.closest('#mobileNav')) {
      trigger.setAttribute('aria-expanded', 'true');
      return;
    }

    if (item.dataset.emberDropdownBound === '1') {
      return;
    }
    item.dataset.emberDropdownBound = '1';

    const setExpanded = (open: boolean): void => {
      trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    item.addEventListener('mouseenter', () => {
      setExpanded(true);
    });
    item.addEventListener('mouseleave', () => {
      setExpanded(false);
    });
    item.addEventListener('focusin', () => {
      setExpanded(true);
    });
    item.addEventListener('focusout', (event: FocusEvent) => {
      const next = event.relatedTarget;
      if (next instanceof Node && item.contains(next)) {
        return;
      }
      setExpanded(false);
    });
  });
}
