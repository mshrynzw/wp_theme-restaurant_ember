import * as THREE from 'three';
import GUI from 'lil-gui';

import vertexShader from './shaders/vertexShader.glsl?raw';
import fragmentShader from './shaders/fragmentShader.glsl?raw';
import {
  isSmokeBackgroundEnabledFromTheme,
  mergeSmokeParams,
  resolveSmokeParams,
  type EmberSmokeApi,
  type SmokeParams,
  type SmokeThemeColorsLite,
} from './smoke-theme-config';

export const SMOKE_CANVAS_ID = 'smoke-bg';
export const SMOKE_GUI_QUERY = 'smoke-gui';

export type SmokeBackgroundOptions = {
  /** URL 検索文字列（テスト用）。省略時は location.search */
  search?: string;
  /** reduced-motion 判定（テスト用） */
  reducedMotion?: boolean;
  /** GUI を強制表示（テスト・デバッグ用） */
  forceGui?: boolean;
  /**
   * WebGL 煙の有効フラグ。省略時は localize / 既定 true。
   * false のときは初期化しない。
   */
  enabled?: boolean;
} & Partial<SmokeParams>;

type SmokeParamUniform =
  | 'uDensity'
  | 'uOpacity'
  | 'uRiseSpeed'
  | 'uSway'
  | 'uFadeHeight'
  | 'uBaseWidth'
  | 'uTopWidth'
  | 'uSpreadPower';

const PARAM_TO_UNIFORM: Record<keyof SmokeParams, SmokeParamUniform> = {
  density: 'uDensity',
  opacity: 'uOpacity',
  riseSpeed: 'uRiseSpeed',
  sway: 'uSway',
  fadeHeight: 'uFadeHeight',
  baseWidth: 'uBaseWidth',
  topWidth: 'uTopWidth',
  spreadPower: 'uSpreadPower',
};

export type SmokeLayout = {
  plumeWidth: number;
  plumeHeight: number;
  sideOffset: number;
  yOffset: number;
  viewWidth: number;
  viewHeight: number;
};

export const SMOKE_CAMERA_FOV = 45;
export const SMOKE_CAMERA_Z = 5;

/**
 * 全画面を均一に覆うプレーン配置。左右オフセットすると重なり帯が出るため、
 * 両レイヤーとも中央・ビューポートより一回り大きくする。
 */
export function computeSmokeLayout(
  viewportWidth: number,
  viewportHeight: number,
  cameraFovDeg: number = SMOKE_CAMERA_FOV,
  cameraZ: number = SMOKE_CAMERA_Z,
): SmokeLayout {
  const aspect = viewportWidth / viewportHeight;
  const vFov = (cameraFovDeg * Math.PI) / 180;
  const viewHeight = 2 * Math.tan(vFov / 2) * cameraZ;
  const viewWidth = viewHeight * aspect;

  return {
    plumeHeight: viewHeight * 1.08,
    plumeWidth: viewWidth * 1.08,
    sideOffset: 0,
    yOffset: 0,
    viewWidth,
    viewHeight,
  };
}

/**
 * 1枚のプレーンがビューポート全体を覆うか。
 * sideOffset があっても、左右に欠けがなければ帯は出ない。
 */
export function smokePlanesCoverFullView(layout: SmokeLayout): boolean {
  const halfPlaneW = layout.plumeWidth / 2;
  const halfPlaneH = layout.plumeHeight / 2;
  const viewHalfW = layout.viewWidth / 2;
  const viewHalfH = layout.viewHeight / 2;
  const left = -layout.sideOffset - halfPlaneW;
  const right = -layout.sideOffset + halfPlaneW;
  const bottom = layout.yOffset - halfPlaneH;
  const top = layout.yOffset + halfPlaneH;

  return (
    left <= -viewHalfW &&
    right >= viewHalfW &&
    bottom <= -viewHalfH &&
    top >= viewHalfH
  );
}

/**
 * 煙背景が有効か。options.enabled → localize.enabled → 既定 true。
 */
export function isSmokeBackgroundEnabled(
  options: Pick<SmokeBackgroundOptions, 'enabled'> = {},
  localized: SmokeThemeColorsLite | undefined =
    typeof window !== 'undefined' ? window.emberThemeColors : undefined,
): boolean {
  return isSmokeBackgroundEnabledFromTheme(localized, options.enabled);
}

/**
 * `?smoke-gui=1` があるとき lil-gui を表示する。
 * Ctrl+Shift+G でもトグル可能（init 内で登録）。
 */
export function isSmokeGuiEnabled(
  search = typeof window !== 'undefined' ? window.location.search : '',
): boolean {
  const params = new URLSearchParams(
    search.startsWith('?') ? search : `?${search}`,
  );
  const raw = params.get(SMOKE_GUI_QUERY);
  return raw === '1' || raw === 'true';
}

export function prefersReducedMotion(): boolean {
  return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/** 既存 canvas を返すか、なければ生成して body 先頭へ挿入する。 */
export function ensureSmokeCanvas(doc: Document = document): HTMLCanvasElement {
  const existing = doc.getElementById(SMOKE_CANVAS_ID);
  if (existing instanceof HTMLCanvasElement) {
    return existing;
  }

  const canvas = doc.createElement('canvas');
  canvas.id = SMOKE_CANVAS_ID;
  canvas.setAttribute('aria-hidden', 'true');
  canvas.className = 'smoke-bg-canvas';
  doc.body.prepend(canvas);
  return canvas;
}

const createSmokeMaterial = (seed: number, params: SmokeParams): THREE.ShaderMaterial =>
  new THREE.ShaderMaterial({
    vertexShader,
    fragmentShader,
    transparent: true,
    depthWrite: false,
    blending: THREE.NormalBlending,
    side: THREE.DoubleSide,
    uniforms: {
      uTime: { value: 0 },
      uSeed: { value: seed },
      uDensity: { value: params.density },
      uOpacity: { value: params.opacity },
      uRiseSpeed: { value: params.riseSpeed },
      uSway: { value: params.sway },
      uFadeHeight: { value: params.fadeHeight },
      uBaseWidth: { value: params.baseWidth },
      uTopWidth: { value: params.topWidth },
      uSpreadPower: { value: params.spreadPower },
    },
  });

/**
 * 全画面 WebGL 煙背景を初期化する。
 * @returns クリーンアップ関数。初期化しなかった場合は null。
 */
export function initSmokeBackground(
  options: SmokeBackgroundOptions = {},
): (() => void) | null {
  if (typeof window === 'undefined' || typeof document === 'undefined') {
    return null;
  }

  if (!isSmokeBackgroundEnabled(options)) {
    return null;
  }

  const reducedMotion = options.reducedMotion ?? prefersReducedMotion();
  if (reducedMotion) {
    return null;
  }

  const canvas = ensureSmokeCanvas();
  const search = options.search ?? window.location.search;
  let guiVisible = options.forceGui ?? isSmokeGuiEnabled(search);

  const gui = new GUI({ width: 300, title: 'Smoke Background' });
  gui.show(guiVisible);

  let renderer: THREE.WebGLRenderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas,
      antialias: true,
      alpha: true,
    });
  } catch {
    gui.destroy();
    return null;
  }

  const scene = new THREE.Scene();
  const sizes = {
    width: window.innerWidth,
    height: window.innerHeight,
  };

  const camera = new THREE.PerspectiveCamera(
    45,
    sizes.width / sizes.height,
    0.1,
    100,
  );
  camera.position.set(0, 0, 5);
  scene.add(camera);

  renderer.setSize(sizes.width, sizes.height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.setClearColor(0x000000, 0);

  const smokeParams: SmokeParams = resolveSmokeParams(options);
  const leftMaterial = createSmokeMaterial(1.7, smokeParams);
  const rightMaterial = createSmokeMaterial(4.3, smokeParams);

  const planeGeometry = new THREE.PlaneGeometry(1, 1, 1, 1);
  const leftSmoke = new THREE.Mesh(planeGeometry, leftMaterial);
  const rightSmoke = new THREE.Mesh(planeGeometry, rightMaterial);
  scene.add(leftSmoke);
  scene.add(rightSmoke);

  const layoutSmokes = (): void => {
    const layout = computeSmokeLayout(
      sizes.width,
      sizes.height,
      camera.fov,
      camera.position.z,
    );

    leftSmoke.scale.set(layout.plumeWidth, layout.plumeHeight, 1);
    rightSmoke.scale.set(layout.plumeWidth, layout.plumeHeight, 1);
    leftSmoke.position.set(-layout.sideOffset, layout.yOffset, 0);
    rightSmoke.position.set(layout.sideOffset, layout.yOffset, 0);
  };
  layoutSmokes();

  const syncBoth = (key: SmokeParamUniform, value: number): void => {
    leftMaterial.uniforms[key].value = value;
    rightMaterial.uniforms[key].value = value;
  };

  const applyParams = (next: SmokeParams): void => {
    Object.assign(smokeParams, next);
    (Object.keys(PARAM_TO_UNIFORM) as Array<keyof SmokeParams>).forEach((key) => {
      syncBoth(PARAM_TO_UNIFORM[key], next[key]);
    });
  };

  const smokeApi: EmberSmokeApi = {
    setParams: (partial) => {
      applyParams(mergeSmokeParams(smokeParams, partial));
    },
    getParams: () => ({ ...smokeParams }),
  };
  window.__emberSmoke = smokeApi;

  gui
    .add(smokeParams, 'density', 0.2, 3, 0.01)
    .name('密度')
    .onChange((value: number) => syncBoth('uDensity', value));
  gui
    .add(smokeParams, 'opacity', 0, 1, 0.01)
    .name('濃さ（不透明度）')
    .onChange((value: number) => syncBoth('uOpacity', value));
  gui
    .add(smokeParams, 'riseSpeed', 0.05, 1, 0.01)
    .name('上昇速度')
    .onChange((value: number) => syncBoth('uRiseSpeed', value));
  gui
    .add(smokeParams, 'sway', 0, 0.8, 0.01)
    .name('揺れ')
    .onChange((value: number) => syncBoth('uSway', value));
  gui
    .add(smokeParams, 'fadeHeight', 0.2, 0.95, 0.01)
    .name('上部フェード')
    .onChange((value: number) => syncBoth('uFadeHeight', value));
  gui
    .add(smokeParams, 'baseWidth', 0.00001, 0.6, 0.00001)
    .name('下の幅')
    .onChange((value: number) => syncBoth('uBaseWidth', value));
  gui
    .add(smokeParams, 'topWidth', 0.4, 2.0, 0.01)
    .name('上の幅')
    .onChange((value: number) => syncBoth('uTopWidth', value));
  gui
    .add(smokeParams, 'spreadPower', 0.2, 2.5, 0.01)
    .name('広がり曲線')
    .onChange((value: number) => syncBoth('uSpreadPower', value));

  const clock = new THREE.Clock();
  let rafId = 0;

  const animate = (): void => {
    const elapsed = clock.getElapsedTime();
    leftMaterial.uniforms.uTime.value = elapsed;
    rightMaterial.uniforms.uTime.value = elapsed;
    renderer.render(scene, camera);
    rafId = window.requestAnimationFrame(animate);
  };
  animate();

  const handleResize = (): void => {
    sizes.width = window.innerWidth;
    sizes.height = window.innerHeight;

    camera.aspect = sizes.width / sizes.height;
    camera.updateProjectionMatrix();

    renderer.setSize(sizes.width, sizes.height);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    layoutSmokes();
  };

  const handleGuiToggle = (event: KeyboardEvent): void => {
    if (
      !(
        event.ctrlKey &&
        event.shiftKey &&
        (event.key === 'G' || event.key === 'g')
      )
    ) {
      return;
    }
    event.preventDefault();
    guiVisible = !guiVisible;
    gui.show(guiVisible);
  };

  window.addEventListener('resize', handleResize);
  window.addEventListener('keydown', handleGuiToggle);

  return () => {
    window.removeEventListener('resize', handleResize);
    window.removeEventListener('keydown', handleGuiToggle);
    window.cancelAnimationFrame(rafId);
    if (window.__emberSmoke === smokeApi) {
      delete window.__emberSmoke;
    }
    scene.remove(leftSmoke);
    scene.remove(rightSmoke);
    planeGeometry.dispose();
    leftMaterial.dispose();
    rightMaterial.dispose();
    renderer.dispose();
    gui.destroy();
  };
}
