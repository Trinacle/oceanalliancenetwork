// GLSL for the ocean backdrop. Plain strings so they read top to bottom.

export const waterVert = /* glsl */ `
varying vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position.xy, 0.0, 1.0);
}
`;

// A full-screen water column: a color ramp that sinks deeper as the
// visitor scrolls, drifting murk, a sun glow, light shafts, caustics
// near the surface, and (for the reef) a soft seabed.
export const waterFrag = /* glsl */ `
uniform vec2 uRes;
uniform float uTime;
uniform float uDepth;
uniform vec3 uTop;
uniform vec3 uMid;
uniform vec3 uDeep;
uniform float uRays;
uniform float uCaustics;
uniform float uGlow;
uniform float uFloor;
varying vec2 vUv;

float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}
float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  f = f * f * (3.0 - 2.0 * f);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), f.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), f.x), f.y);
}
float fbm3(vec2 p) {
  float v = 0.0;
  float a = 0.55;
  for (int i = 0; i < 3; i++) {
    v += a * noise(p);
    p = mat2(0.8, 0.6, -0.6, 0.8) * p * 2.02 + 11.5;
    a *= 0.5;
  }
  return v;
}
float fbm2(vec2 p) {
  return 0.6 * noise(p) + 0.4 * noise(mat2(0.8, 0.6, -0.6, 0.8) * p * 2.03 + 7.7);
}

void main() {
  vec2 uv = vUv;
  float aspect = uRes.x / uRes.y;
  vec2 p = vec2(uv.x * aspect, uv.y);
  float t = uTime;

  // the water column: scrolling moves the view one step deeper
  float k = clamp((1.0 - uv.y) * 0.9 + uDepth * 0.95, 0.0, 1.0);
  vec3 col = mix(uTop, uMid, smoothstep(0.0, 0.62, k));
  col = mix(col, uDeep, smoothstep(0.5, 1.0, k));

  // drifting murk gives the water a body
  float murk = fbm3(p * 1.9 + vec2(t * 0.012, -t * 0.008));
  col *= 0.90 + 0.20 * murk;

  // the sun above the surface, shimmering a little
  vec2 sp = uv - vec2(0.5, 1.16);
  sp.x *= aspect;
  float glow = exp(-dot(sp, sp) * 4.5);
  glow *= 0.85 + 0.15 * sin(t * 0.6 + sin(t * 0.23) * 2.0);
  col += uGlow * glow * (1.0 - uDepth * 0.8) * vec3(0.30, 0.36, 0.34);

  // the underside of the surface: a pale wavy band along the top edge
  float band = smoothstep(0.9, 1.0, uv.y + 0.015 * sin(p.x * 9.0 + t * 0.8) + 0.01 * sin(p.x * 23.0 - t * 1.3));
  col += (1.0 - uDepth) * band * 0.12 * vec3(0.8, 1.0, 1.0);

  // soft shafts of light coming down through the surface: broad and
  // blurred, leaning slightly outward, swaying slowly, gone by mid depth
  float lean = (uv.x - 0.5) * (1.0 - uv.y) * 0.35;
  float sx = (uv.x + lean) * aspect * 2.2 + 0.3 * sin(t * 0.05);
  float shaft = fbm2(vec2(sx + t * 0.008, t * 0.03));
  float shaft2 = fbm2(vec2(sx * 1.7 + 4.3 - t * 0.01, t * 0.026));
  shaft = smoothstep(0.38, 0.82, shaft * 0.7 + shaft2 * 0.3);
  float fall = pow(smoothstep(0.0, 1.0, uv.y), 1.6) * (1.0 - uDepth * 0.75);
  col += uRays * shaft * fall * 0.13 * vec3(0.78, 0.96, 1.0);

  // caustics: a net of light that fades with depth
  vec2 q = p * 2.4 + vec2(fbm2(p * 1.1 + t * 0.03), fbm2(p * 1.1 - t * 0.025 + 7.0)) * 0.9;
  float c1 = noise(q + vec2(t * 0.05, -t * 0.04));
  float c2 = noise(q * 1.27 - vec2(t * 0.045, -t * 0.05));
  float caust = pow(max(1.0 - abs(c1 - c2) * 3.2, 0.0), 6.0);
  col += uCaustics * caust * smoothstep(0.1, 1.0, uv.y) * (1.0 - uDepth * 0.9) * 0.30 * vec3(0.7, 0.95, 1.0);

  // a soft seabed for the reef
  float fl = smoothstep(0.14, 0.0, uv.y + 0.06 * murk - 0.02);
  col = mix(col, uDeep * 0.62, fl * uFloor);

  // the edges sit a touch deeper, so text near the sides stays readable
  float side = smoothstep(0.0, 0.22, uv.x) * smoothstep(1.0, 0.78, uv.x);
  col *= 0.88 + 0.12 * side;

  // fine grain stops banding in the big soft gradients
  col += (hash(gl_FragCoord.xy + fract(t)) - 0.5) / 160.0;

  gl_FragColor = vec4(col, 1.0);
}
`;

// Drifting specks: bubbles that rise (cell 0), marine snow that sinks
// (cell 1), glowing plankton (cell 2). Positions live in 0..1 and wrap.
export const particleVert = /* glsl */ `
attribute float aKind;
attribute float aSeed;
attribute float aSize;
attribute float aLayer;
uniform float uTime;
uniform float uDepth;
uniform float uDpr;
uniform float uBubble;
uniform float uSnow;
uniform float uPlankton;
varying float vCell;
varying float vAlpha;
void main() {
  float t = uTime;
  float s = aSeed;
  vec2 p = position.xy;
  if (aKind < 0.5) {
    p.y = fract(p.y + t * (0.018 + 0.05 * fract(s * 7.31)));
    p.x += sin(t * (0.5 + s) + s * 21.0) * 0.012;
  } else if (aKind < 1.5) {
    p.y = fract(p.y - t * 0.004 * (0.4 + s));
    p.x += sin(t * 0.17 + s * 31.0) * 0.012;
  } else {
    p.y = fract(p.y + t * 0.003 * (s - 0.5));
    p.x = fract(p.x + t * 0.004 * (s - 0.5));
  }
  // nearer specks slide a little as the view sinks
  p.y = fract(p.y + uDepth * aLayer * 0.22);
  float twinkle = aKind > 1.5
    ? 0.5 + 0.5 * sin(t * (1.5 + s * 2.5) + s * 43.0)
    : 0.8 + 0.2 * sin(t * 1.3 + s * 17.0);
  float byDepth = aKind < 0.5 ? (1.0 - smoothstep(0.0, 0.55, uDepth))
    : aKind < 1.5 ? (0.4 + 0.6 * uDepth)
    : smoothstep(0.2, 0.85, uDepth);
  float strength = aKind < 0.5 ? uBubble : aKind < 1.5 ? uSnow : uPlankton;
  vCell = aKind;
  vAlpha = twinkle * byDepth * strength;
  gl_Position = vec4(p.x * 2.0 - 1.0, p.y * 2.0 - 1.0, 0.0, 1.0);
  gl_PointSize = aSize * uDpr;
}
`;

export const particleFrag = /* glsl */ `
uniform sampler2D uMap;
uniform vec3 uColor;
varying float vCell;
varying float vAlpha;
void main() {
  vec4 c = texture2D(uMap, vec2((vCell + gl_PointCoord.x) * 0.25, gl_PointCoord.y));
  gl_FragColor = vec4(c.rgb * uColor, c.a * vAlpha);
}
`;

// A school of small fish. Each fish follows a leader that swims across
// the view and wraps around. The sprite has three tail positions.
export const fishVert = /* glsl */ `
attribute vec2 aOff;
attribute float aPhase;
attribute float aSize;
attribute float aDir;
attribute float aSchool;
attribute float aReveal;
uniform float uTime;
uniform float uDepth;
uniform float uDpr;
varying float vFrame;
varying float vFlip;
varying float vAlpha;
varying float vShade;
void main() {
  float t = uTime;
  float s = aSchool;
  float lead = fract(t * (0.016 + 0.004 * s) + s * 0.37);
  float lx = aDir > 0.0 ? (-0.25 + lead * 1.5) : (1.25 - lead * 1.5);
  float ly = 0.3 + 0.25 * s + sin(t * 0.21 + s * 2.3) * 0.07;
  float spread = 1.0 + 0.25 * sin(t * 0.37 + s);
  vec2 p = vec2(lx, ly) + aOff * spread * vec2(0.16, 0.09);
  p += 0.008 * vec2(sin(t * 1.7 + aPhase), cos(t * 1.3 + aPhase * 1.7));
  vFrame = floor(mod(t * 6.0 + aPhase, 3.0));
  vFlip = aDir > 0.0 ? 0.0 : 1.0;
  vShade = 0.72 + 0.28 * fract(aPhase * 0.37);
  vAlpha = smoothstep(aReveal, aReveal + 0.12, uDepth);
  gl_Position = vec4(p.x * 2.0 - 1.0, p.y * 2.0 - 1.0, 0.0, 1.0);
  gl_PointSize = aSize * uDpr * (1.0 + 0.12 * sin(t + aPhase));
}
`;

export const fishFrag = /* glsl */ `
uniform sampler2D uMap;
uniform vec3 uColor;
varying float vFrame;
varying float vFlip;
varying float vAlpha;
varying float vShade;
void main() {
  float fx = mix(gl_PointCoord.x, 1.0 - gl_PointCoord.x, vFlip);
  float a = texture2D(uMap, vec2((vFrame + fx) / 3.0, gl_PointCoord.y)).a;
  if (a < 0.02 || vAlpha < 0.01) discard;
  gl_FragColor = vec4(uColor * vShade, a * vAlpha * 0.9);
}
`;

// A large animal from a silhouette. The body bends gently toward the
// tail, and light ripples across it. "uMode" 0 is a side view (dark
// back, light belly), 1 is a view from above (dark center, light edges).
export const animalVert = /* glsl */ `
uniform float uTime;
uniform float uSwim;
uniform float uFreq;
uniform float uPhase;
uniform float uHead;
varying vec2 vUv;
void main() {
  vUv = uv;
  vec3 pos = position;
  float tail = abs(uv.x - uHead);
  pos.x += sin(uTime * uFreq - tail * 4.5 + uPhase) * uSwim * tail * tail;
  pos.y += sin(uTime * uFreq * 0.5 - tail * 3.0 + uPhase) * uSwim * 0.35 * tail;
  gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
}
`;

export const animalFrag = /* glsl */ `
uniform sampler2D uMap;
uniform vec3 uBack;
uniform vec3 uBelly;
uniform float uAlpha;
uniform float uTime;
uniform float uMode;
uniform float uBlur;
uniform float uSeed;
uniform vec2 uTexel;
varying vec2 vUv;
float mask(vec2 uv) { return texture2D(uMap, uv).a; }
void main() {
  vec2 o = uTexel * uBlur;
  float a = mask(vUv) * 4.0;
  a += mask(vUv + vec2(o.x, 0.0)) + mask(vUv - vec2(o.x, 0.0)) + mask(vUv + vec2(0.0, o.y)) + mask(vUv - vec2(0.0, o.y));
  a += (mask(vUv + o) + mask(vUv - o) + mask(vUv + vec2(o.x, -o.y)) + mask(vUv + vec2(-o.x, o.y))) * 0.5;
  a /= 10.0;
  if (a < 0.01 || uAlpha < 0.01) discard;
  float g = uMode < 0.5 ? smoothstep(0.2, 0.95, vUv.y) : smoothstep(0.12, 0.62, distance(vUv, vec2(0.5)));
  vec3 body = uMode < 0.5 ? mix(uBelly, uBack, g) : mix(uBack, uBelly, g);
  float rip = 0.5 + 0.5 * sin(vUv.x * 16.0 + uTime * 1.1 + uSeed) * sin(vUv.y * 7.0 - uTime * 0.7 + uSeed);
  body *= 0.86 + 0.24 * rip;
  gl_FragColor = vec4(body, a * uAlpha);
}
`;

// A jellyfish: a four-frame sprite that pulses, swaying as it rises.
export const jellyVert = /* glsl */ `
uniform float uTime;
uniform float uPhase;
varying vec2 vUv;
varying float vFrame;
void main() {
  vUv = uv;
  vFrame = floor(mod(uTime * 1.4 + uPhase, 4.0));
  vec3 pos = position;
  pos.x += sin(uTime * 0.6 + uPhase + uv.y * 2.0) * 0.03 * (1.0 - uv.y);
  gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
}
`;

export const jellyFrag = /* glsl */ `
uniform sampler2D uMap;
uniform vec3 uColor;
uniform float uAlpha;
varying vec2 vUv;
varying float vFrame;
void main() {
  vec4 c = texture2D(uMap, vec2((vFrame + vUv.x) * 0.25, vUv.y));
  if (c.a * uAlpha < 0.01) discard;
  gl_FragColor = vec4(uColor * c.rgb * c.a, c.a * uAlpha);
}
`;

// Kelp: a blade anchored at the bottom that sways more toward the tip.
export const kelpVert = /* glsl */ `
uniform float uTime;
uniform float uPhase;
uniform float uSway;
varying vec2 vUv;
void main() {
  vUv = uv;
  vec3 pos = position;
  float b = uv.y * uv.y;
  pos.x += (sin(uTime * 0.5 + uPhase + uv.y * 2.2) + 0.4 * sin(uTime * 1.3 + uPhase * 2.0 + uv.y * 4.0)) * uSway * b;
  gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
}
`;

export const kelpFrag = /* glsl */ `
uniform sampler2D uMap;
uniform vec3 uBase;
uniform vec3 uTip;
uniform float uAlpha;
varying vec2 vUv;
void main() {
  vec4 c = texture2D(uMap, vUv);
  float a = c.a * uAlpha;
  if (a < 0.01) discard;
  // brightness baked into the blade shapes it (dark edges, light middle)
  gl_FragColor = vec4(mix(uBase, uTip, vUv.y) * (0.62 + 0.55 * c.r), a);
}
`;
