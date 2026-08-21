import { describe, expect, it } from 'vitest';

import {
  SMOKE_CANVAS_ID,
  computeSmokeLayout,
  ensureSmokeCanvas,
  initSmokeBackground,
  isSmokeBackgroundEnabled,
  isSmokeGuiEnabled,
  smokePlanesCoverFullView,
} from '../../../src/smoke-background';
import {
  DEFAULT_SMOKE_PARAMS,
  clampSmokeParam,
  isSmokeBackgroundEnabledFromTheme,
  mergeSmokeParams,
  resolveSmokeParams,
} from '../../../src/smoke-theme-config';

describe('isSmokeGuiEnabled', () => {
  it('returns true for smoke-gui=1', () => {
    expect(isSmokeGuiEnabled('?smoke-gui=1')).toBe(true);
    expect(isSmokeGuiEnabled('smoke-gui=true')).toBe(true);
  });

  it('returns false when query is absent or other values', () => {
    expect(isSmokeGuiEnabled('')).toBe(false);
    expect(isSmokeGuiEnabled('?smoke-gui=0')).toBe(false);
    expect(isSmokeGuiEnabled('?foo=1')).toBe(false);
  });
});

describe('isSmokeBackgroundEnabledFromTheme', () => {
  it('defaults to true', () => {
    expect(isSmokeBackgroundEnabledFromTheme(undefined)).toBe(true);
    expect(isSmokeBackgroundEnabledFromTheme({})).toBe(true);
  });

  it('respects localized enabled flag (bool and localize strings)', () => {
    expect(isSmokeBackgroundEnabledFromTheme({ enabled: false })).toBe(false);
    expect(isSmokeBackgroundEnabledFromTheme({ enabled: true })).toBe(true);
    expect(isSmokeBackgroundEnabledFromTheme({ enabled: '0' })).toBe(false);
    expect(isSmokeBackgroundEnabledFromTheme({ enabled: '1' })).toBe(true);
    expect(isSmokeBackgroundEnabledFromTheme({ enabled: '' })).toBe(false);
  });

  it('prefers explicit override', () => {
    expect(
      isSmokeBackgroundEnabledFromTheme({ enabled: true }, false),
    ).toBe(false);
    expect(
      isSmokeBackgroundEnabledFromTheme({ enabled: false }, true),
    ).toBe(true);
  });
});

describe('resolveSmokeParams', () => {
  it('uses built-in defaults', () => {
    expect(resolveSmokeParams({}, undefined)).toEqual(DEFAULT_SMOKE_PARAMS);
  });

  it('prefers options over localized strings', () => {
    const resolved = resolveSmokeParams(
      { density: 0.8 },
      { density: '0.3', riseSpeed: '0.5' },
    );

    expect(resolved.density).toBe(0.8);
    expect(resolved.riseSpeed).toBe(0.5);
    expect(resolved.sway).toBe(DEFAULT_SMOKE_PARAMS.sway);
  });

  it('clamps out-of-range localized values', () => {
    expect(clampSmokeParam('density', 99)).toBe(3);
    expect(clampSmokeParam('density', -1)).toBe(0.2);
    expect(resolveSmokeParams({}, { density: '99' }).density).toBe(3);
    expect(clampSmokeParam('opacity', 99)).toBe(1);
    expect(clampSmokeParam('opacity', -0.2)).toBe(0);
    expect(resolveSmokeParams({}, { opacity: '0.4' }).opacity).toBe(0.4);
  });

  it('merges partial updates onto current params', () => {
    const merged = mergeSmokeParams(DEFAULT_SMOKE_PARAMS, { density: 0.9 });
    expect(merged.density).toBe(0.9);
    expect(merged.riseSpeed).toBe(DEFAULT_SMOKE_PARAMS.riseSpeed);
  });
});

describe('isSmokeBackgroundEnabled', () => {
  it('prefers options over localized values', () => {
    expect(isSmokeBackgroundEnabled({ enabled: false }, { enabled: true })).toBe(
      false,
    );
    expect(isSmokeBackgroundEnabled({}, { enabled: false })).toBe(false);
    expect(isSmokeBackgroundEnabled({}, undefined)).toBe(true);
  });
});

describe('ensureSmokeCanvas', () => {
  it('creates a canvas when missing', () => {
    document.body.innerHTML = '<main>content</main>';
    const canvas = ensureSmokeCanvas();

    expect(canvas.id).toBe(SMOKE_CANVAS_ID);
    expect(canvas.getAttribute('aria-hidden')).toBe('true');
    expect(canvas.classList.contains('smoke-bg-canvas')).toBe(true);
    expect(document.body.firstElementChild).toBe(canvas);
  });

  it('reuses an existing canvas', () => {
    document.body.innerHTML = `<canvas id="${SMOKE_CANVAS_ID}" class="smoke-bg-canvas" aria-hidden="true"></canvas>`;
    const existing = document.getElementById(SMOKE_CANVAS_ID);
    const canvas = ensureSmokeCanvas();

    expect(canvas).toBe(existing);
    expect(document.querySelectorAll(`#${SMOKE_CANVAS_ID}`).length).toBe(1);
  });
});

describe('computeSmokeLayout', () => {
  it('covers the full landscape viewport with no side offset', () => {
    const layout = computeSmokeLayout(1920, 1080);

    expect(layout.sideOffset).toBe(0);
    expect(smokePlanesCoverFullView(layout)).toBe(true);
  });

  it('covers the full portrait viewport with no side offset', () => {
    const layout = computeSmokeLayout(390, 844);

    expect(layout.sideOffset).toBe(0);
    expect(smokePlanesCoverFullView(layout)).toBe(true);
  });

  it('does not cover the view when a plane is too narrow or offset', () => {
    expect(
      smokePlanesCoverFullView({
        plumeWidth: 1,
        plumeHeight: 4,
        sideOffset: 2,
        yOffset: 0,
        viewWidth: 4,
        viewHeight: 3,
      }),
    ).toBe(false);
  });
});

describe('initSmokeBackground', () => {
  it('skips initialization when reduced motion is preferred', () => {
    document.body.innerHTML = '';
    const cleanup = initSmokeBackground({ reducedMotion: true });

    expect(cleanup).toBeNull();
    expect(document.getElementById(SMOKE_CANVAS_ID)).toBeNull();
  });

  it('skips initialization when enabled is false', () => {
    document.body.innerHTML = '';
    const cleanup = initSmokeBackground({
      enabled: false,
      reducedMotion: false,
    });

    expect(cleanup).toBeNull();
    expect(document.getElementById(SMOKE_CANVAS_ID)).toBeNull();
  });
});
