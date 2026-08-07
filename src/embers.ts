/**
 * #embers canvas の簡易パーティクル。
 * 本格描画は UI 参照のスクリプトを移植して拡充する。
 */
export function initEmbers(): void {
  const canvas = document.querySelector<HTMLCanvasElement>('#embers');
  if (!canvas) {
    return;
  }

  const ctx = canvas.getContext('2d');
  if (!ctx) {
    return;
  }

  let raf = 0;
  let running = true;

  const resize = (): void => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  };

  resize();
  window.addEventListener('resize', resize, { passive: true });

  type Particle = { x: number; y: number; r: number; vy: number; a: number };
  const particles: Particle[] = Array.from({ length: 40 }, () => ({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    r: Math.random() * 1.8 + 0.4,
    vy: -(Math.random() * 0.4 + 0.15),
    a: Math.random() * 0.5 + 0.15,
  }));

  const tick = (): void => {
    if (!running) {
      return;
    }
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (const p of particles) {
      p.y += p.vy;
      if (p.y < -10) {
        p.y = canvas.height + 10;
        p.x = Math.random() * canvas.width;
      }
      ctx.beginPath();
      ctx.fillStyle = `rgba(226, 87, 31, ${p.a})`;
      ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fill();
    }
    raf = window.requestAnimationFrame(tick);
  };

  document.addEventListener('visibilitychange', () => {
    running = document.visibilityState === 'visible';
    if (running) {
      raf = window.requestAnimationFrame(tick);
    } else {
      window.cancelAnimationFrame(raf);
    }
  });

  raf = window.requestAnimationFrame(tick);
}
