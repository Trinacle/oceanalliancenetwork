// Sprites drawn on a canvas at start-up, so the scene needs no extra
// image files for fish, jellyfish, kelp and specks. Everything is drawn
// white and tinted in its shader.
import * as THREE from 'three';

function canvas(w, h) {
  const c = document.createElement('canvas');
  c.width = w;
  c.height = h;
  return [c, c.getContext('2d')];
}

function texture(c) {
  const t = new THREE.CanvasTexture(c);
  t.colorSpace = THREE.NoColorSpace;
  t.minFilter = THREE.LinearFilter;
  t.magFilter = THREE.LinearFilter;
  t.generateMipmaps = false;
  return t;
}

// 256x64, four cells: bubble, marine snow, soft glow, bright spark.
export function particleAtlas() {
  const [c, g] = canvas(256, 64);
  const cells = [0, 64, 128, 192];
  cells.forEach((ox, cell) => {
    g.save();
    g.translate(ox, 0);
    let grad;
    if (cell === 0) {
      grad = g.createRadialGradient(32, 32, 13, 32, 32, 23);
      grad.addColorStop(0, 'rgba(255,255,255,0.02)');
      grad.addColorStop(0.72, 'rgba(255,255,255,0.10)');
      grad.addColorStop(0.9, 'rgba(255,255,255,0.80)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.fillStyle = grad;
      g.beginPath();
      g.arc(32, 32, 23, 0, Math.PI * 2);
      g.fill();
      grad = g.createRadialGradient(24, 23, 0, 24, 23, 9);
      grad.addColorStop(0, 'rgba(255,255,255,0.95)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.fillStyle = grad;
      g.beginPath();
      g.arc(24, 23, 9, 0, Math.PI * 2);
      g.fill();
    } else if (cell === 1) {
      grad = g.createRadialGradient(32, 32, 0, 32, 32, 16);
      grad.addColorStop(0, 'rgba(255,255,255,0.9)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.fillStyle = grad;
      g.beginPath();
      g.arc(32, 32, 16, 0, Math.PI * 2);
      g.fill();
    } else if (cell === 2) {
      grad = g.createRadialGradient(32, 32, 0, 32, 32, 31);
      grad.addColorStop(0, 'rgba(255,255,255,1)');
      grad.addColorStop(0.22, 'rgba(255,255,255,0.5)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.fillStyle = grad;
      g.beginPath();
      g.arc(32, 32, 31, 0, Math.PI * 2);
      g.fill();
    } else {
      grad = g.createRadialGradient(32, 32, 0, 32, 32, 15);
      grad.addColorStop(0, 'rgba(255,255,255,1)');
      grad.addColorStop(0.18, 'rgba(255,255,255,0.9)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.fillStyle = grad;
      g.beginPath();
      g.arc(32, 32, 15, 0, Math.PI * 2);
      g.fill();
    }
    g.restore();
  });
  return texture(c);
}

// 96x32, three tail positions. The fish faces right.
export function fishAtlas() {
  const [c, g] = canvas(96, 32);
  const wag = [-4, 0, 4];
  wag.forEach((wag2, f) => {
    g.save();
    g.translate(f * 32, 0);
    g.fillStyle = '#fff';
    // body
    g.beginPath();
    g.moveTo(30, 16);
    g.bezierCurveTo(26, 6, 15, 7, 11, 16);
    g.bezierCurveTo(15, 25, 26, 26, 30, 16);
    g.closePath();
    g.fill();
    // dorsal and pelvic fins
    g.beginPath();
    g.moveTo(13, 10.5);
    g.quadraticCurveTo(17, 2, 22, 9.5);
    g.closePath();
    g.fill();
    g.beginPath();
    g.moveTo(14, 21);
    g.quadraticCurveTo(17, 27, 21, 21.5);
    g.closePath();
    g.fill();
    // forked tail
    g.beginPath();
    g.moveTo(12, 16);
    g.lineTo(2, 9 + wag2);
    g.lineTo(5.5, 16 + wag2 * 0.4);
    g.lineTo(2, 23 + wag2);
    g.closePath();
    g.fill();
    g.restore();
  });
  return texture(c);
}

// 512x128, four frames of a pulsing bell with tentacles.
export function jellyAtlas() {
  const [c, g] = canvas(512, 128);
  g.lineCap = 'round';
  for (let f = 0; f < 4; f++) {
    const pulse = Math.sin((f / 4) * Math.PI * 2);
    const cx = f * 128 + 64;
    const w = 44 * (1 - 0.12 * pulse);
    const h = 34 * (1 + 0.14 * pulse);
    const rim = 18 + h;
    const wave = (f / 4) * Math.PI * 2;
    // long thin tentacles
    for (let i = 0; i < 7; i++) {
      const x0 = cx + (i / 6 - 0.5) * w * 1.5;
      const grad = g.createLinearGradient(0, rim, 0, rim + 72);
      grad.addColorStop(0, 'rgba(255,255,255,0.6)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.strokeStyle = grad;
      g.lineWidth = 1.4;
      g.beginPath();
      g.moveTo(x0, rim - 2);
      for (let s = 1; s <= 5; s++) g.lineTo(x0 + Math.sin(wave + i + s * 0.8) * 2.4 * s, rim - 2 + s * 15);
      g.stroke();
    }
    // two frilly oral arms
    for (let i = 0; i < 2; i++) {
      const x0 = cx + (i - 0.5) * w * 0.6;
      const grad = g.createLinearGradient(0, rim, 0, rim + 70);
      grad.addColorStop(0, 'rgba(255,255,255,0.4)');
      grad.addColorStop(1, 'rgba(255,255,255,0)');
      g.strokeStyle = grad;
      g.lineWidth = 5;
      g.beginPath();
      g.moveTo(x0, rim - 4);
      for (let s = 1; s <= 4; s++) g.lineTo(x0 + Math.sin(wave + i * 2 + s * 1.3) * 3 * s, rim - 4 + s * 17);
      g.stroke();
    }
    // the bell
    const grad = g.createRadialGradient(cx, rim - h * 0.5, 2, cx, rim - h * 0.45, w * 0.78);
    grad.addColorStop(0, 'rgba(255,255,255,0.95)');
    grad.addColorStop(0.5, 'rgba(255,255,255,0.55)');
    grad.addColorStop(1, 'rgba(255,255,255,0)');
    g.fillStyle = grad;
    g.beginPath();
    g.ellipse(cx, rim, w, h, 0, Math.PI, Math.PI * 2);
    g.quadraticCurveTo(cx + w * 0.5, rim + 7, cx, rim + 2);
    g.quadraticCurveTo(cx - w * 0.5, rim + 7, cx - w, rim);
    g.closePath();
    g.fill();
    // rim light
    g.strokeStyle = 'rgba(255,255,255,0.7)';
    g.lineWidth = 2;
    g.beginPath();
    g.ellipse(cx, rim, w * 0.96, h * 0.96, 0, Math.PI * 1.08, Math.PI * 1.92);
    g.stroke();
  }
  return texture(c);
}

// 128x512, one kelp blade. Brightness in the texture shapes the blade:
// light along the middle, darker toward the edges.
export function kelpBlade(seed) {
  const [c, g] = canvas(128, 512);
  const pts = [];
  for (let i = 0; i <= 24; i++) {
    const v = i / 24;
    const y = 512 - v * 500;
    const x = 64 + Math.sin(v * 5.2 + seed * 3.1) * (10 + 40 * v);
    const half = 24 * (1 - v * 0.72) * (1 + 0.16 * Math.sin(v * 11 + seed));
    pts.push([x, y, half, v]);
  }
  g.beginPath();
  g.moveTo(pts[0][0] - pts[0][2], pts[0][1]);
  pts.forEach((p) => g.lineTo(p[0] - p[2], p[1]));
  pts.slice().reverse().forEach((p) => g.lineTo(p[0] + p[2], p[1]));
  g.closePath();
  g.fillStyle = 'rgba(255,255,255,1)';
  g.fill();
  g.save();
  g.clip();
  // one row at a time, so the shading follows the curve of the blade
  // without the steps that show when whole segments are shaded at once
  for (let y = 0; y < 512; y++) {
    const f = Math.min(23.999, Math.max(0, ((512 - y) / 500) * 24));
    const i = Math.floor(f);
    const m = f - i;
    const a = pts[i];
    const b = pts[i + 1];
    const x = a[0] + (b[0] - a[0]) * m;
    const half = a[2] + (b[2] - a[2]) * m;
    const grad = g.createLinearGradient(x - half, 0, x + half, 0);
    grad.addColorStop(0, 'rgba(0,0,0,0.5)');
    grad.addColorStop(0.45, 'rgba(0,0,0,0)');
    grad.addColorStop(0.6, 'rgba(255,255,255,0.25)');
    grad.addColorStop(1, 'rgba(0,0,0,0.5)');
    g.fillStyle = grad;
    g.fillRect(0, y, 128, 1);
  }
  // a few gas blisters along the blade
  g.fillStyle = 'rgba(0,0,0,0.25)';
  for (let i = 2; i < pts.length - 2; i += 3) {
    g.beginPath();
    g.ellipse(pts[i][0] + pts[i][2] * 0.3, pts[i][1], 3.2, 2.2, 0, 0, Math.PI * 2);
    g.fill();
  }
  g.restore();
  return texture(c);
}
