/**
 * 暖簾ディバイダ: 交差時に .split を付与。
 */
export function initNoren(): void {
  const items = document.querySelectorAll<HTMLElement>('.noren');
  if (items.length === 0) {
    return;
  }

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
    items.forEach((el) => el.classList.add('split'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          return;
        }
        entry.target.classList.add('split');
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.35 },
  );

  items.forEach((el) => observer.observe(el));
}
