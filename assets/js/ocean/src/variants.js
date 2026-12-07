// The three looks of the animated ocean backdrop.
//
// Positions are fractions of the view: x runs 0 (left) to 1 (right),
// y runs 0 (bottom) to 1 (top). "h" is an animal's height as a fraction
// of the view height. "d0" is the scroll depth (0 top of page, 1 bottom)
// at which an animal or a school appears. "dir" 1 swims right, -1 left.
// Colors are sRGB hex.
//
// Keep it calm. The backdrop sits behind text, and a section that shows
// it can be a short strip, so animals stay small and few.

export const ANIMALS = {
  // file in assets/img/creatures, which end is the head in the artwork,
  // shading mode (0 side view, 1 seen from above) and, for the ones seen
  // from above, the angle the head points to (0 is right, 180 is left)
  whale:  { file: '1024x310.png', head: 1, mode: 0, swim: 1.6, freq: 0.9 },
  tuna:   { file: '1024x314.png', head: 0, mode: 0, swim: 2.2, freq: 1.6 },
  white:  { file: '1024x317.png', head: 1, mode: 0, swim: 1.4, freq: 1.0 },
  dolphin:{ file: '1024x411.png', head: 1, mode: 0, swim: 2.4, freq: 1.7 },
  reef:   { file: '1024x458.png', head: 0, mode: 0, swim: 1.8, freq: 1.3 },
  orca:   { file: '1024x503.png', head: 1, mode: 0, swim: 1.3, freq: 0.9 },
  manta:  { file: '1024x623.png', head: 0, mode: 1, heading: 180, swim: 0.8, freq: 0.6 },
  turtle: { file: '1024x653.png', head: 1, mode: 1, heading: 0,   swim: 0.6, freq: 0.5 },
};

// skin colors: a dark body against the lit water, a slightly lighter
// belly, and the daylight that catches the top edge
const SKIN = {
  surface: { back: 0x08294c, belly: 0x14507e, rim: 0x8fd0ee },
  reef:    { back: 0x062c3c, belly: 0x0f5468, rim: 0x7fd8c8 },
  twilight:{ back: 0x040f28, belly: 0x0e2f60, rim: 0x5a9ad8 },
};

function animal(id, h, y, x0, speed, dir, d0, alpha, extra) {
  return Object.assign({ id, h, y, x0, speed, dir, d0, alpha }, extra || {});
}

export const VARIANTS = {
  // Sunlit open water: soft light from above, a few bubbles, two
  // dolphins, then a turtle, a ray, and a whale far below.
  surface: {
    water: { top: 0x2b86c0, mid: 0x1668a3, deep: 0x0b3f73, rays: 1.0, caustics: 0.55, glow: 0.8, floor: 0.0 },
    particles: { bubbles: 0.5, snow: 0.25, plankton: 0.06 },
    schools: [
      { n: 34, dir: 1,  d0: -0.05, size: 15, color: 0x0d3f6b },
      { n: 22, dir: -1, d0: 0.34, size: 13, color: 0x16527f },
    ],
    animals: [
      animal('dolphin', 0.13, 0.30, 0.15, 0.022, 1,  -0.06, 0.8),
      animal('dolphin', 0.10, 0.41, 0.45, 0.021, 1,  -0.03, 0.7),
      animal('turtle',  0.13, 0.60, 0.80, 0.009, -1, 0.22, 0.75),
      animal('manta',   0.15, 0.40, 0.20, 0.012, -1, 0.42, 0.65, { blur: 1 }),
      animal('whale',   0.18, 0.36, 0.30, 0.008, 1,  0.80, 0.75),
    ],
    jelly: 0,
    kelp: 0,
  },

  // A green-teal reef: gentler light, pale kelp at the edges, a seabed.
  reef: {
    water: { top: 0x24958f, mid: 0x0f7389, deep: 0x083f5c, rays: 0.7, caustics: 0.5, glow: 0.5, floor: 1.0 },
    particles: { bubbles: 0.3, snow: 0.4, plankton: 0.04 },
    schools: [
      { n: 34, dir: -1, d0: -0.05, size: 14, color: 0x0b4653 },
      { n: 24, dir: 1,  d0: 0.30, size: 12, color: 0x11596a },
    ],
    animals: [
      animal('turtle',  0.13, 0.62, 0.30, 0.009, 1,  -0.06, 0.8),
      animal('manta',   0.15, 0.36, 0.70, 0.012, -1, 0.16, 0.65, { blur: 1 }),
      animal('tuna',    0.11, 0.78, 0.10, 0.018, -1, 0.45, 0.6, { blur: 1.5 }),
      animal('dolphin', 0.11, 0.50, 0.05, 0.022, 1,  0.74, 0.6, { blur: 2 }),
    ],
    jelly: 0,
    kelp: 1,
  },

  // Deeper blue: thin light, glowing plankton, small jellyfish, an orca
  // and a whale out of the gloom.
  twilight: {
    water: { top: 0x2578c2, mid: 0x114a92, deep: 0x082a5e, rays: 0.55, caustics: 0.2, glow: 0.4, floor: 0.0 },
    particles: { bubbles: 0.15, snow: 0.5, plankton: 0.8 },
    schools: [
      { n: 26, dir: 1, d0: -0.05, size: 11, color: 0x9cc6ee },
    ],
    animals: [
      animal('orca',  0.14, 0.34, 0.20, 0.012, 1,  -0.06, 0.8),
      animal('whale', 0.17, 0.62, 0.65, 0.007, -1, 0.26, 0.7, { blur: 1 }),
      animal('white', 0.12, 0.25, 0.40, 0.015, 1,  0.50, 0.5, { blur: 2 }),
    ],
    jelly: 5,
    kelp: 0,
  },
};

export function skin(name) {
  return SKIN[name] || SKIN.surface;
}
