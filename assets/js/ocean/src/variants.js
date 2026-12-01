// The three looks of the animated ocean backdrop.
//
// Positions are fractions of the view: x runs 0 (left) to 1 (right),
// y runs 0 (bottom) to 1 (top). "h" is an animal's height as a fraction
// of the view height. "d0" is the scroll depth (0 top of page, 1 bottom)
// at which an animal or a school appears. "dir" 1 swims right, -1 left.
// Colors are sRGB hex.

export const ANIMALS = {
  // file in assets/img/creatures, facing in the artwork, shading mode (0 side view, 1 from above)
  whale:  { file: '1024x310.png', head: 1, mode: 0, swim: 1.6, freq: 0.9 },
  tuna:   { file: '1024x314.png', head: 0, mode: 0, swim: 2.2, freq: 1.6 },
  white:  { file: '1024x317.png', head: 1, mode: 0, swim: 1.4, freq: 1.0 },
  dolphin:{ file: '1024x411.png', head: 1, mode: 0, swim: 2.4, freq: 1.7 },
  reef:   { file: '1024x458.png', head: 0, mode: 0, swim: 1.8, freq: 1.3 },
  orca:   { file: '1024x503.png', head: 1, mode: 0, swim: 1.3, freq: 0.9 },
  manta:  { file: '1024x623.png', head: 0, mode: 1, heading: 180, swim: 0.8, freq: 0.6 },
  turtle: { file: '1024x653.png', head: 1, mode: 1, heading: 60,  swim: 0.6, freq: 0.5 },
};

// skin colors: dark back, lighter belly
const SKIN = {
  surface: { back: 0x0a3058, belly: 0x2f7fb8 },
  reef:    { back: 0x08384a, belly: 0x2a8f96 },
  twilight:{ back: 0x051d42, belly: 0x23619c },
};

function animal(id, h, y, x0, speed, dir, d0, alpha, extra) {
  return Object.assign({ id, h, y, x0, speed, dir, d0, alpha }, extra || {});
}

export const VARIANTS = {
  // Sunlit open water: strong light, bubbles, a pod of dolphins, then a
  // turtle, a ray, a shark, and a whale far below.
  surface: {
    water: { top: 0x2b86c0, mid: 0x1668a3, deep: 0x0b3f73, rays: 1.0, caustics: 1.0, glow: 1.0, floor: 0.0 },
    particles: { bubbles: 1.0, snow: 0.45, plankton: 0.12 },
    fishColor: 0xd6eef8,
    schools: [
      { n: 48, dir: 1,  d0: -0.05, size: 15, color: 0xd6eef8 },
      { n: 36, dir: -1, d0: 0.30, size: 12, color: 0xa9d6ea },
    ],
    animals: [
      animal('dolphin', 0.17, 0.30, 0.15, 0.026, 1, -0.06, 0.92),
      animal('dolphin', 0.13, 0.43, 0.40, 0.024, 1, -0.06, 0.84),
      animal('dolphin', 0.10, 0.20, 0.66, 0.029, 1,  0.03, 0.70, { blur: 1.5 }),
      animal('turtle',  0.19, 0.60, 0.80, 0.010, -1, 0.20, 0.88),
      animal('manta',   0.22, 0.42, 0.20, 0.014, -1, 0.38, 0.80, { blur: 1 }),
      animal('white',   0.21, 0.74, 0.55, 0.018, 1,  0.56, 0.62, { blur: 2 }),
      animal('whale',   0.25, 0.38, 0.30, 0.009, 1,  0.80, 0.86),
    ],
    jelly: 0,
    kelp: 0,
  },

  // A green-teal reef: softer light, kelp at the edges, a seabed, more
  // fish, turtles and a ray.
  reef: {
    water: { top: 0x24958f, mid: 0x0f7389, deep: 0x083f5c, rays: 0.75, caustics: 0.85, glow: 0.6, floor: 1.0 },
    particles: { bubbles: 0.6, snow: 0.7, plankton: 0.08 },
    fishColor: 0xcdf0e6,
    schools: [
      { n: 52, dir: -1, d0: -0.05, size: 13, color: 0xcdf0e6 },
      { n: 40, dir: 1,  d0: 0.18, size: 11, color: 0x9fe0d6 },
      { n: 30, dir: -1, d0: 0.46, size: 14, color: 0xb9e8de },
    ],
    animals: [
      animal('turtle', 0.20, 0.62, 0.30, 0.009, 1, -0.06, 0.9),
      animal('manta',   0.24, 0.36, 0.70, 0.013, -1, 0.14, 0.8, { blur: 1 }),
      animal('tuna',    0.15, 0.78, 0.10, 0.020, -1, 0.10, 0.7, { blur: 1.5 }),
      animal('turtle',  0.15, 0.28, 0.60, 0.011, -1, 0.34, 0.82, { blur: 1 }),
      animal('reef',    0.20, 0.70, 0.45, 0.016, 1,  0.52, 0.72, { blur: 1.5 }),
      animal('dolphin', 0.14, 0.50, 0.05, 0.024, 1,  0.74, 0.7, { blur: 2 }),
    ],
    jelly: 0,
    kelp: 1,
  },

  // Deeper blue: thin light from above, glowing plankton, jellyfish,
  // an orca, a whale and sharks out of the gloom.
  twilight: {
    water: { top: 0x2578c2, mid: 0x114a92, deep: 0x082a5e, rays: 0.5, caustics: 0.3, glow: 0.5, floor: 0.0 },
    particles: { bubbles: 0.3, snow: 0.8, plankton: 1.0 },
    fishColor: 0x9cc6ee,
    schools: [
      { n: 44, dir: 1,  d0: -0.05, size: 12, color: 0x9cc6ee },
      { n: 30, dir: -1, d0: 0.50, size: 10, color: 0x7fb0e0 },
    ],
    animals: [
      animal('orca',    0.20, 0.34, 0.20, 0.014, 1, -0.06, 0.88),
      animal('whale',   0.25, 0.62, 0.65, 0.008, -1, 0.24, 0.8, { blur: 1.5 }),
      animal('white',   0.19, 0.25, 0.40, 0.017, 1,  0.44, 0.62, { blur: 2 }),
      animal('tuna',    0.14, 0.80, 0.10, 0.021, -1, 0.60, 0.55, { blur: 2.5 }),
      animal('reef',    0.17, 0.48, 0.80, 0.015, 1,  0.76, 0.5, { blur: 3 }),
    ],
    jelly: 7,
    kelp: 0,
  },
};

export function skin(name) {
  return SKIN[name] || SKIN.surface;
}
