// Ocean Alliance Network: the animated ocean backdrop (Three.js).
//
// The page starts on the CSS photo. Once the page is idle, the loader
// (assets/js/ocean/loader.js) imports this bundle and calls start().
// The scene is a fixed view of open water: light from above, drifting
// specks, schools of fish and large animals that appear one by one as
// the visitor scrolls. If WebGL is missing nothing here runs and the
// CSS photo simply stays.
import * as THREE from 'three';
import { VARIANTS, ANIMALS, skin } from './variants.js';
import * as SH from './shaders.js';
import { particleAtlas, fishAtlas, jellyAtlas, kelpBlade } from './sprites.js';

const FRAME_MS = 33;                       // about 30 frames a second is plenty for a backdrop
const X_MIN = -0.45;
const X_MAX = 1.45;

// a tiny seeded generator, so the layout is the same on every load
function rng(seed) {
  let s = seed >>> 0;
  return () => {
    s = (s * 1664525 + 1013904223) >>> 0;
    return s / 4294967296;
  };
}
function smooth(a, b, x) {
  const t = Math.min(1, Math.max(0, (x - a) / (b - a)));
  return t * t * (3 - 2 * t);
}
const wrapX = (x) => ((((x - X_MIN) % (X_MAX - X_MIN)) + (X_MAX - X_MIN)) % (X_MAX - X_MIN)) + X_MIN;
const hex = (n) => new THREE.Color(n);

// assetUri is the theme's assets/img folder, with a trailing slash.
export function start(canvas, name, assetUri) {
  const v = VARIANTS[name] || VARIANTS.surface;
  THREE.ColorManagement.enabled = false;

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ canvas, antialias: false, alpha: false, depth: false, stencil: false, powerPreference: 'low-power' });
  } catch (err) {
    return false;
  }
  if (!renderer.getContext()) return false;
  renderer.outputColorSpace = THREE.LinearSRGBColorSpace;
  renderer.setClearColor(v.water.deep, 1);

  const small = Math.min(window.innerWidth, window.innerHeight) < 640;
  // on a phone screen the large animals are scaled down so they fit the narrow view
  const animalScale = small ? 0.62 : 1;
  // Cap the pixel count too, so the water shader stays light on big, dense screens.
  const MAX_PIXELS = 2200000;
  const ratioCap = () => Math.min(window.devicePixelRatio || 1, small ? 1.25 : 1.5, Math.sqrt(MAX_PIXELS / Math.max(1, window.innerWidth * window.innerHeight)));
  let dpr = ratioCap();
  renderer.setPixelRatio(dpr);

  const scene = new THREE.Scene();
  const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, -1, 1);
  let aspect = 1;
  const wx = (x) => -aspect + x * 2 * aspect;   // 0..1 across the view to world units
  const wy = (y) => -1 + y * 2;                 // 0 bottom .. 1 top

  // ---- water -------------------------------------------------------------
  const w = v.water;
  const waterUniforms = {
    uRes: { value: new THREE.Vector2(1, 1) },
    uTime: { value: 0 },
    uDepth: { value: 0 },
    uTop: { value: hex(w.top) },
    uMid: { value: hex(w.mid) },
    uDeep: { value: hex(w.deep) },
    uRays: { value: w.rays },
    uCaustics: { value: w.caustics },
    uGlow: { value: w.glow },
    uFloor: { value: w.floor },
  };
  const water = new THREE.Mesh(
    new THREE.PlaneGeometry(2, 2),
    new THREE.ShaderMaterial({ uniforms: waterUniforms, vertexShader: SH.waterVert, fragmentShader: SH.waterFrag, depthTest: false, depthWrite: false })
  );
  water.frustumCulled = false;
  water.renderOrder = 0;
  scene.add(water);

  // ---- specks ------------------------------------------------------------
  const speckTex = particleAtlas();
  const rand = rng(20261201);
  const speckCount = small ? 170 : 420;
  const uniformsOf = () => ({ uTime: { value: 0 }, uDepth: { value: 0 }, uDpr: { value: dpr }, uBubble: { value: v.particles.bubbles }, uSnow: { value: v.particles.snow }, uPlankton: { value: v.particles.plankton } });
  const pointMats = [];

  function makeSpecks(count, kinds, sizes, order, blending, color) {
    const pos = new Float32Array(count * 3);
    const kind = new Float32Array(count);
    const seed = new Float32Array(count);
    const size = new Float32Array(count);
    const layer = new Float32Array(count);
    for (let i = 0; i < count; i++) {
      pos[i * 3] = rand();
      pos[i * 3 + 1] = rand();
      const pick = rand();
      const k = pick < kinds[0][0] ? kinds[0][1] : kinds[1][1];
      kind[i] = k;
      seed[i] = rand();
      size[i] = sizes[k][0] + rand() * (sizes[k][1] - sizes[k][0]);
      layer[i] = rand();
    }
    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
    geo.setAttribute('aKind', new THREE.BufferAttribute(kind, 1));
    geo.setAttribute('aSeed', new THREE.BufferAttribute(seed, 1));
    geo.setAttribute('aSize', new THREE.BufferAttribute(size, 1));
    geo.setAttribute('aLayer', new THREE.BufferAttribute(layer, 1));
    const mat = new THREE.ShaderMaterial({ uniforms: uniformsOf(), vertexShader: SH.particleVert, fragmentShader: SH.particleFrag, transparent: true, depthTest: false, depthWrite: false, blending });
    mat.uniforms.uMap = { value: speckTex };
    mat.uniforms.uColor = { value: hex(color) };
    pointMats.push(mat);
    const pts = new THREE.Points(geo, mat);
    pts.frustumCulled = false;
    pts.renderOrder = order;
    scene.add(pts);
    return mat;
  }
  // bubbles and snow blend normally, glowing plankton adds light.
  // sizes are listed per kind (the first two kinds are not used by the glow cloud)
  const softSpecks = makeSpecks(Math.round(speckCount * 0.7), [[0.6, 0], [1, 1]], [[4, 16], [2, 5], [0, 0], [0, 0]], 3, THREE.NormalBlending, 0xffffff);
  const glowSpecks = makeSpecks(speckCount - Math.round(speckCount * 0.7), [[0.7, 2], [1, 3]], [[0, 0], [0, 0], [3, 9], [5, 13]], 4, THREE.AdditiveBlending, name === 'twilight' ? 0xbfe9ff : 0xdff6ff);

  // ---- schools of fish ---------------------------------------------------
  const fishTex = fishAtlas();
  const schools = v.schools.map((s, si) => {
    const n = small ? Math.round(s.n * 0.6) : s.n;
    const off = new Float32Array(n * 2);
    const phase = new Float32Array(n);
    const size = new Float32Array(n);
    for (let i = 0; i < n; i++) {
      const r = Math.sqrt(rand()) * (rand() < 0.12 ? 1.5 : 1);
      const a = rand() * Math.PI * 2;
      off[i * 2] = Math.cos(a) * r;
      off[i * 2 + 1] = Math.sin(a) * r;
      phase[i] = rand() * 3;
      size[i] = s.size * (0.75 + rand() * 0.5);
    }
    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(new Float32Array(n * 3), 3));
    geo.setAttribute('aOff', new THREE.BufferAttribute(off, 2));
    geo.setAttribute('aPhase', new THREE.BufferAttribute(phase, 1));
    geo.setAttribute('aSize', new THREE.BufferAttribute(size, 1));
    geo.setAttribute('aDir', new THREE.BufferAttribute(new Float32Array(n).fill(s.dir), 1));
    geo.setAttribute('aSchool', new THREE.BufferAttribute(new Float32Array(n).fill(si), 1));
    geo.setAttribute('aReveal', new THREE.BufferAttribute(new Float32Array(n).fill(s.d0), 1));
    const mat = new THREE.ShaderMaterial({ uniforms: { uTime: { value: 0 }, uDepth: { value: 0 }, uDpr: { value: dpr }, uMap: { value: fishTex }, uColor: { value: hex(s.color) } }, vertexShader: SH.fishVert, fragmentShader: SH.fishFrag, transparent: true, depthTest: false, depthWrite: false });
    const pts = new THREE.Points(geo, mat);
    pts.frustumCulled = false;
    pts.renderOrder = 5;
    scene.add(pts);
    pointMats.push(mat);
    return mat;
  });

  // ---- large animals -----------------------------------------------------
  const animals = [];
  const loader = new THREE.TextureLoader();
  const plane = new THREE.PlaneGeometry(1, 1, 28, 4);
  const tone = skin(name in VARIANTS ? name : 'surface');

  v.animals.forEach((a, i) => {
    const def = ANIMALS[a.id];
    loader.loadAsync(assetUri + 'creatures/' + def.file).then((tex) => {
      tex.colorSpace = THREE.NoColorSpace;
      tex.minFilter = THREE.LinearMipmapLinearFilter;
      tex.magFilter = THREE.LinearFilter;
      tex.generateMipmaps = true;
      const mat = new THREE.ShaderMaterial({
        uniforms: {
          uMap: { value: tex }, uBack: { value: hex(tone.back) }, uBelly: { value: hex(tone.belly) }, uRim: { value: hex(tone.rim) },
          uAlpha: { value: 0 }, uTime: { value: 0 }, uMode: { value: def.mode }, uBlur: { value: a.blur || 0 },
          uSeed: { value: rand() * 10 }, uTexel: { value: new THREE.Vector2(1 / tex.image.width, 1 / tex.image.height) },
          uSwim: { value: 0.014 * def.swim }, uFreq: { value: def.freq }, uPhase: { value: rand() * Math.PI * 2 }, uHead: { value: def.head },
        },
        vertexShader: SH.animalVert, fragmentShader: SH.animalFrag, transparent: true, depthTest: false, depthWrite: false,
      });
      const mesh = new THREE.Mesh(plane, mat);
      mesh.frustumCulled = false;
      mesh.renderOrder = (a.blur || 0) > 1 ? 6 : 12;
      scene.add(mesh);
      animals.push({ a, def, mesh, mat, aspect: tex.image.width / tex.image.height, phase: rand() * Math.PI * 2 });
    }).catch(() => {});
  });

  // ---- jellyfish (deep water only) ---------------------------------------
  const jellies = [];
  if (v.jelly) {
    const tex = jellyAtlas();
    for (let i = 0; i < v.jelly; i++) {
      const mat = new THREE.ShaderMaterial({ uniforms: { uMap: { value: tex }, uColor: { value: hex(i % 3 === 0 ? 0xffa3d9 : 0x86e4ff) }, uAlpha: { value: 0 }, uTime: { value: 0 }, uPhase: { value: rand() * 4 } }, vertexShader: SH.jellyVert, fragmentShader: SH.jellyFrag, transparent: true, depthTest: false, depthWrite: false, blending: THREE.AdditiveBlending });
      const mesh = new THREE.Mesh(new THREE.PlaneGeometry(1, 1, 8, 8), mat);
      mesh.frustumCulled = false;
      mesh.renderOrder = 14;
      scene.add(mesh);
      jellies.push({ mesh, mat, x: 0.06 + rand() * 0.88, y: rand(), h: 0.09 + rand() * 0.06, speed: 0.004 + rand() * 0.008, d0: 0.3 + rand() * 0.45, alpha: 0.5 + rand() * 0.2 });
    }
  }

  // ---- kelp at the edges (reef only) -------------------------------------
  const kelp = [];
  if (v.kelp) {
    const rows = [
      { xs: [0.0, 0.05, 0.12, 0.88, 0.95, 1.0], base: 0x0d5a48, tip: 0x35a085, alpha: 0.5, sway: 0.05, order: 1, tall: 0.85, wide: 1.2 },
      { xs: [0.03, 0.09, 0.91, 0.97], base: 0x073a2e, tip: 0x1f7d5f, alpha: 0.9, sway: 0.08, order: 13, tall: 0.7, wide: 1 },
    ];
    // on a phone the dark front row would sit under the text, so only the faint back row is drawn
    const used = small ? rows.slice(0, 1) : rows;
    used.forEach((row, ri) => row.xs.forEach((x, i) => {
      const h = row.tall * (0.5 + rand() * 0.5);
      const mat = new THREE.ShaderMaterial({ uniforms: { uMap: { value: kelpBlade(ri * 7 + i) }, uBase: { value: hex(row.base) }, uTip: { value: hex(row.tip) }, uAlpha: { value: row.alpha }, uTime: { value: 0 }, uPhase: { value: rand() * 6 }, uSway: { value: row.sway } }, vertexShader: SH.kelpVert, fragmentShader: SH.kelpFrag, transparent: true, depthTest: false, depthWrite: false });
      const mesh = new THREE.Mesh(new THREE.PlaneGeometry(1, 1, 1, 16), mat);
      mesh.frustumCulled = false;
      mesh.renderOrder = row.order;
      mesh.rotation.z = (rand() - 0.5) * 0.12;
      scene.add(mesh);
      kelp.push({ mesh, mat, x, h, wide: row.wide });
    }));
  }

  // ---- size and position -------------------------------------------------
  function layout() {
    const width = window.innerWidth;
    const height = window.innerHeight;
    aspect = width / Math.max(1, height);
    dpr = ratioCap();
    renderer.setPixelRatio(dpr);
    renderer.setSize(width, height, false);
    pointMats.forEach((m) => { m.uniforms.uDpr.value = dpr; });
    camera.left = -aspect;
    camera.right = aspect;
    camera.updateProjectionMatrix();
    waterUniforms.uRes.value.set(width, height);
    animals.forEach((an) => {
      const hgt = an.a.h * animalScale;
      an.mesh.scale.set(hgt * 2 * an.aspect * (an.flip ? -1 : 1), hgt * 2, 1);
    });
    kelp.forEach((k) => {
      k.mesh.scale.set(k.h * 0.27 * k.wide, k.h * 2, 1);
      k.mesh.position.x = wx(k.x);
    });
  }

  // ---- the loop ----------------------------------------------------------
  let depth = 0;
  let shown = false;
  let raf = 0;
  let last = 0;
  const t0 = performance.now();

  function targetDepth() {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    return max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
  }

  function frame(now) {
    raf = requestAnimationFrame(frame);
    if (now - last < FRAME_MS) return;
    const dt = Math.min(0.1, (now - last) / 1000);
    last = now;
    const t = (now - t0) / 1000;
    depth += (targetDepth() - depth) * Math.min(1, dt * 4);
    const fade = Math.min(1, t / 1.5);

    waterUniforms.uTime.value = t;
    waterUniforms.uDepth.value = depth;
    [softSpecks, glowSpecks, ...schools].forEach((m) => { m.uniforms.uTime.value = t; m.uniforms.uDepth.value = depth; });

    animals.forEach((an) => {
      const a = an.a;
      const side = an.def.mode === 0;
      an.flip = side && ((an.def.head === 1 && a.dir < 0) || (an.def.head === 0 && a.dir > 0));
      const x = wrapX(a.x0 + a.dir * a.speed * t);
      const y = a.y + 0.014 * Math.sin(t * 0.45 + an.phase) + depth * 0.05;
      an.mesh.position.set(wx(x), wy(y), 0);
      const hgt = a.h * animalScale;
      an.mesh.scale.set(hgt * 2 * an.aspect * (an.flip ? -1 : 1), hgt * 2, 1);
      const travel = a.dir > 0 ? 0 : Math.PI;
      const base = side ? 0 : travel - (an.def.heading * Math.PI) / 180;
      an.mesh.rotation.z = base + 0.035 * Math.sin(t * 0.3 + an.phase) * (an.flip ? -1 : 1);
      an.mat.uniforms.uTime.value = t;
      an.mat.uniforms.uAlpha.value = a.alpha * smooth(a.d0, a.d0 + 0.1, depth) * fade;
    });

    jellies.forEach((j) => {
      const y = ((j.y + t * j.speed) % 1.3) - 0.15;
      j.mesh.position.set(wx(j.x + 0.02 * Math.sin(t * 0.2 + j.mat.uniforms.uPhase.value)), wy(y), 0);
      j.mesh.scale.set(j.h * 2 * animalScale, j.h * 2 * animalScale, 1);
      j.mesh.rotation.z = 0.22 * Math.sin(t * 0.17 + j.mat.uniforms.uPhase.value);
      j.mat.uniforms.uTime.value = t;
      j.mat.uniforms.uAlpha.value = j.alpha * smooth(j.d0, j.d0 + 0.12, depth) * fade;
    });

    kelp.forEach((k) => {
      k.mesh.position.y = -1 + k.h + depth * 0.04;
      k.mat.uniforms.uTime.value = t;
    });

    try {
      renderer.render(scene, camera);
    } catch (err) {
      stop();
      return;
    }
    if (!shown) {
      shown = true;
      const bg = document.getElementById('ocean-bg');
      if (bg) bg.classList.add('has-webgl');
      document.body.classList.add('has-webgl');
    }
  }

  function play() {
    if (raf || document.hidden) return;
    last = 0;
    raf = requestAnimationFrame(frame);
  }
  function pause() {
    if (!raf) return;
    cancelAnimationFrame(raf);
    raf = 0;
  }
  function stop() {
    pause();
    removeListeners();
    const bg = document.getElementById('ocean-bg');
    if (bg) bg.classList.remove('has-webgl');
    document.body.classList.remove('has-webgl');
    try { renderer.dispose(); } catch (err) { /* already gone */ }
  }

  let resizeTimer = 0;
  const onResize = () => { clearTimeout(resizeTimer); resizeTimer = setTimeout(layout, 150); };
  const onVisibility = () => (document.hidden ? pause() : play());
  const onLost = (e) => { e.preventDefault(); stop(); };
  function removeListeners() {
    window.removeEventListener('resize', onResize);
    document.removeEventListener('visibilitychange', onVisibility);
    canvas.removeEventListener('webglcontextlost', onLost);
  }
  window.addEventListener('resize', onResize);
  document.addEventListener('visibilitychange', onVisibility);
  canvas.addEventListener('webglcontextlost', onLost);

  layout();
  play();
  return true;
}
