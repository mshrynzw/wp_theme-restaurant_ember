import { describe, expect, it } from 'vitest';
import {
  EMBER_PARTICLE_RGB_FALLBACK,
  getEmberParticleRgb,
  parseCssColorToRgb,
} from '../../../src/embers';

describe('parseCssColorToRgb', () => {
  it('parses 6-digit hex', () => {
    expect(parseCssColorToRgb('#e2571f')).toEqual({ r: 226, g: 87, b: 31 });
    expect(parseCssColorToRgb('  #ABCDEF  ')).toEqual({ r: 171, g: 205, b: 239 });
  });

  it('parses 3-digit hex', () => {
    expect(parseCssColorToRgb('#abc')).toEqual({ r: 170, g: 187, b: 204 });
  });

  it('parses rgb() values', () => {
    expect(parseCssColorToRgb('rgb(10, 20, 30)')).toEqual({ r: 10, g: 20, b: 30 });
    expect(parseCssColorToRgb('rgba(1, 2, 3, 0.4)')).toEqual({ r: 1, g: 2, b: 3 });
  });

  it('returns null for invalid input', () => {
    expect(parseCssColorToRgb('')).toBeNull();
    expect(parseCssColorToRgb('orange')).toBeNull();
  });
});

describe('getEmberParticleRgb', () => {
  it('falls back to the default ember orange when the CSS variable is empty', () => {
    document.documentElement.style.removeProperty('--color-ember');
    expect(getEmberParticleRgb()).toEqual(EMBER_PARTICLE_RGB_FALLBACK);
  });

  it('reads --color-ember from the document', () => {
    document.documentElement.style.setProperty('--color-ember', '#112233');
    expect(getEmberParticleRgb()).toEqual({ r: 17, g: 34, b: 51 });
    document.documentElement.style.removeProperty('--color-ember');
  });
});
