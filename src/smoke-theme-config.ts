/**
 * WebGL 煙背景の theme_mod 連携（Three.js 非依存）。
 * OFF 時に main が smoke-background チャンクを読まないために分離する。
 */

export type SmokeParams = {
  density: number;
  opacity: number;
  riseSpeed: number;
  sway: number;
  fadeHeight: number;
  baseWidth: number;
  topWidth: number;
  spreadPower: number;
};

export const SMOKE_PARAM_KEYS: Array<keyof SmokeParams> = [
  'density',
  'opacity',
  'riseSpeed',
  'sway',
  'fadeHeight',
  'baseWidth',
  'topWidth',
  'spreadPower',
];

export const DEFAULT_SMOKE_PARAMS: SmokeParams = {
  density: 0.55,
  opacity: 0.5,
  riseSpeed: 0.17,
  sway: 0.1,
  fadeHeight: 0.25,
  baseWidth: 0.0005,
  topWidth: 1.8,
  spreadPower: 0.2,
};

export const SMOKE_PARAM_RANGES: Record<
  keyof SmokeParams,
  { min: number; max: number }
> = {
  density: { min: 0.2, max: 3 },
  opacity: { min: 0, max: 1 },
  riseSpeed: { min: 0.05, max: 1 },
  sway: { min: 0, max: 0.8 },
  fadeHeight: { min: 0.2, max: 0.95 },
  baseWidth: { min: 0.00001, max: 0.6 },
  topWidth: { min: 0.4, max: 2 },
  spreadPower: { min: 0.2, max: 2.5 },
};

export type SmokeThemeColorsLite = {
  /**
   * wp_localize_script 経由では '1' / '0'（または true のとき '1'、false のとき ''）になりやすい。
   */
  enabled?: boolean | string | number;
} & {
  [K in keyof SmokeParams]?: string | number;
};

export type SmokeParamInput = Partial<{
  [K in keyof SmokeParams]: string | number;
}>;

export type EmberSmokeApi = {
  setParams: (partial: SmokeParamInput) => void;
  getParams: () => SmokeParams;
};

declare global {
  interface Window {
    emberThemeColors?: SmokeThemeColorsLite;
    __emberSmoke?: EmberSmokeApi;
  }
}

/**
 * localize の enabled 値を解釈する。未指定時は null（呼び出し側で既定 ON）。
 */
export function parseSmokeBackgroundEnabledFlag(
  value: boolean | string | number | undefined | null,
): boolean | null {
  if (typeof value === 'boolean') {
    return value;
  }
  if (typeof value === 'number') {
    return value !== 0;
  }
  if (typeof value === 'string') {
    const normalized = value.trim().toLowerCase();
    if (
      normalized === '0' ||
      normalized === 'false' ||
      normalized === 'off' ||
      normalized === 'no' ||
      normalized === ''
    ) {
      return false;
    }
    if (
      normalized === '1' ||
      normalized === 'true' ||
      normalized === 'on' ||
      normalized === 'yes'
    ) {
      return true;
    }
  }
  return null;
}

/**
 * localize / 明示オプションから煙背景の有効可否を解決する。既定は ON。
 */
export function isSmokeBackgroundEnabledFromTheme(
  localized: SmokeThemeColorsLite | undefined =
    typeof window !== 'undefined' ? window.emberThemeColors : undefined,
  enabledOverride?: boolean,
): boolean {
  if (typeof enabledOverride === 'boolean') {
    return enabledOverride;
  }
  const parsed = parseSmokeBackgroundEnabledFlag(localized?.enabled);
  if (parsed !== null) {
    return parsed;
  }
  return true;
}

export function parseSmokeParamNumber(
  value: string | number | undefined | null,
): number | null {
  if (typeof value === 'number' && Number.isFinite(value)) {
    return value;
  }
  if (typeof value === 'string' && value.trim() !== '') {
    const parsed = Number.parseFloat(value);
    if (Number.isFinite(parsed)) {
      return parsed;
    }
  }
  return null;
}

export function clampSmokeParam(key: keyof SmokeParams, value: number): number {
  const range = SMOKE_PARAM_RANGES[key];
  return Math.min(range.max, Math.max(range.min, value));
}

/**
 * options → localize → 既定値の順で煙パラメータを解決し、範囲内に収める。
 */
export function resolveSmokeParams(
  options: Partial<SmokeParams> = {},
  localized: SmokeThemeColorsLite | undefined =
    typeof window !== 'undefined' ? window.emberThemeColors : undefined,
): SmokeParams {
  const resolved: SmokeParams = { ...DEFAULT_SMOKE_PARAMS };
  for (const key of SMOKE_PARAM_KEYS) {
    const raw = options[key] ?? localized?.[key];
    const parsed = parseSmokeParamNumber(raw);
    if (parsed !== null) {
      resolved[key] = clampSmokeParam(key, parsed);
    }
  }
  return resolved;
}

export function mergeSmokeParams(
  current: SmokeParams,
  partial: SmokeParamInput,
): SmokeParams {
  const merged: SmokeParams = { ...current };
  for (const key of SMOKE_PARAM_KEYS) {
    const raw = partial[key];
    if (raw === undefined) {
      continue;
    }
    const parsed = parseSmokeParamNumber(raw);
    if (parsed !== null) {
      merged[key] = clampSmokeParam(key, parsed);
    }
  }
  return merged;
}
