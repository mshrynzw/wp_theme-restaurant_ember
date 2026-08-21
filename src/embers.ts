/**
 * #embers canvas の簡易パーティクル。
 * 色は CSS 変数 `--color-ember` を参照する。
 */

export type EmberRgb = { r: number; g: number; b: number };

export const EMBER_PARTICLE_RGB_FALLBACK: EmberRgb = { r: 226, g: 87, b: 31 };

/**
 * CSS の hex / rgb() を RGB に変換する。失敗時は null。
 */
export function parseCssColorToRgb(value: string): EmberRgb | null {
  const trimmed = value.trim();
  const short = /^#([0-9a-fA-F]{3})$/.exec(trimmed);
  if (short) {
    const hex = short[1];
    return {
      r: parseInt(hex[0] + hex[0], 16),
      g: parseInt(hex[1] + hex[1], 16),
      b: parseInt(hex[2] + hex[2], 16),
    };
  }

  const long = /^#([0-9a-fA-F]{6})$/.exec(trimmed);
  if (long) {
    const hex = long[1];
    return {
      r: parseInt(hex.slice(0, 2), 16),
      g: parseInt(hex.slice(2, 4), 16),
      b: parseInt(hex.slice(4, 6), 16),
    };
  }

  const rgb = /^rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/.exec(trimmed);
  if (rgb) {
    return {
      r: Number(rgb[1]),
      g: Number(rgb[2]),
      b: Number(rgb[3]),
    };
  }

  return null;
}

/**
 * `--color-ember` から火花色を取得する。未設定時は既定のオレンジ。
 */
export function getEmberParticleRgb(): EmberRgb {
  if (typeof window === 'undefined' || typeof window.getComputedStyle !== 'function') {
    return { ...EMBER_PARTICLE_RGB_FALLBACK };
  }

  const raw = window.getComputedStyle(document.documentElement).getPropertyValue('--color-ember');
  return parseCssColorToRgb(raw) ?? { ...EMBER_PARTICLE_RGB_FALLBACK };
}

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
    const rgb = getEmberParticleRgb();
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    for (const p of particles) {
      p.y += p.vy;
      if (p.y < -10) {
        p.y = canvas.height + 10;
        p.x = Math.random() * canvas.width;
      }
      ctx.beginPath();
      ctx.fillStyle = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${p.a})`;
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
