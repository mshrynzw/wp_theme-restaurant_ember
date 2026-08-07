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

  if (!toggle || !mobileNav) {
    return;
  }

  const setOpen = (open: boolean): void => {
    mobileNav.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  };

  toggle.addEventListener('click', () => {
    setOpen(!mobileNav.classList.contains('open'));
  });

  mobileNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });
}
