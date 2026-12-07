// GLSL for the ocean backdrop. Plain strings so they read top to bottom.

export const waterVert = /* glsl */ `
varying vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position.xy, 0.0, 1.0);
}
`;

// A full-screen water column: a color ramp that sinks deeper as the
// visitor scrolls, drifting murk, a pool of daylight on the surface with
// a fan of shafts under it, a net of caustics near the surface, and (for
// the reef) a soft seabed.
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
vec2 hash2(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * vec3(0.1031, 0.1030, 0.0973));
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.xx + p3.yz) * p3.zy);
}
float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  f = f * f * (3.0 - 2.0 * f);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), f.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), f.x), f.y);
}
float fbm2(vec2 p) {
  return 0.6 * noise(p) + 0.4 * noise(mat2(0.8, 0.6, -0.6, 0.8) * p * 2.03 + 7.7);
}

// How far a point is from the border between the two nearest cells of a
// slowly moving cell pattern. It falls to zero on the borders, and that
// is where the light of a caustic net collects.
float cellEdge(vec2 p, float t) {
  vec2 n = floor(p);
  vec2 f = fract(p);
  float near = 9.0;
  float next = 9.0;
  for (int j = -1; j <= 1; j++) {
    for (int i = -1; i <= 1; i++) {
      vec2 g = vec2(float(i), float(j));
      vec2 o = 0.5 + 0.42 * sin(t + 6.2832 * hash2(n + g));
      vec2 r = g + o - f;
      float d = dot(r, r);
      if (d < near) { next = near; near = d; }
      else if (d < next) { next = d; }
    }
  }
  return sqrt(next) - sqrt(near);
}

// A net of light: two cell patterns at different sizes, bent by a slow
// warp so the lines curve the way ripples bend them.
float caustic(vec2 p, float t) {
  vec2 w = p + 0.42 * vec2(sin(p.y * 1.7 + t * 0.55), cos(p.x * 1.9 - t * 0.45));
  float a = cellEdge(w * 1.2, t * 0.8);
  float b = cellEdge(w * 2.3 + 4.7, t * 1.05 + 1.7);
  return 0.62 * exp(-a * 7.0) + 0.38 * exp(-b * 9.0);
}

void main() {
  vec2 uv = vUv;
  float aspect = uRes.x / uRes.y;
  vec2 p = vec2(uv.x * aspect, uv.y);
  float t = uTime;
  // how much daylight is left this far down the page
  float lit = 1.0 - uDepth * 0.75;

  // the water column: scrolling moves the view one step deeper
  float k = clamp((1.0 - uv.y) * 0.9 + uDepth * 0.95, 0.0, 1.0);
  vec3 col = mix(uTop, uMid, smoothstep(0.0, 0.62, k));
  col = mix(col, uDeep, smoothstep(0.5, 1.0, k));

  // drifting murk gives the water a body
  float murk = fbm2(p * 1.9 + vec2(t * 0.012, -t * 0.008));
  col *= 0.92 + 0.16 * murk;

  // The sun sits just above the top edge. Its light spreads as a wide,
  // flat pool on the surface, a little brighter when the surface is calm.
  vec2 sp = uv - vec2(0.5, 1.06);
  sp.x *= aspect;
  float dist = length(sp);
  vec2 pp = vec2(sp.x * 0.8, sp.y * 1.5);
  float pool = exp(-dot(pp, pp) * 3.2);
  pool *= 0.9 + 0.1 * sin(t * 0.6 + sin(t * 0.23) * 2.0);
  col += uGlow * pool * lit * vec3(0.26, 0.36, 0.34);

  // shafts of light fan down and outward from the sun, wide and soft
  float ang = atan(sp.x, -sp.y);
  float shaft = 0.62 * noise(vec2(ang * 8.0 + t * 0.035, t * 0.11))
              + 0.38 * noise(vec2(ang * 19.0 - t * 0.05, 4.0 + t * 0.08));
  shaft = smoothstep(0.40, 0.80, shaft);
  col += uRays * shaft * exp(-dist * 1.2) * lit * 0.20 * vec3(0.74, 0.95, 1.0);

  // caustics: a net of light on the underside of the surface, strongest
  // under the sun and gone by mid depth. Skipped in the lower part of
  // the view, where none of it would show.
  if (uv.y > 0.2) {
    float net = caustic(p * 5.5, t);
    col += uCaustics * net * (0.25 + 0.75 * pool) * smoothstep(0.2, 0.95, uv.y) * lit * 0.34 * vec3(0.72, 0.96, 1.0);
  }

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
uniform vec3 uRim;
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
  // daylight catches the top edge of the body: where there is body here
  // and open water just above it
  float rim = smoothstep(0.25, 0.9, a - mask(vUv + vec2(0.0, uTexel.y * 10.0)));
  body = mix(body, uRim, rim * 0.6);
  float rip = 0.5 + 0.5 * sin(vUv.x * 16.0 + uTime * 1.1 + uSeed) * sin(vUv.y * 7.0 - uTime * 0.7 + uSeed);
  body *= 0.90 + 0.16 * rip;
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
