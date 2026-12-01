// Builds assets/js/ocean/ocean.bundle.min.js from the files in src/.
//
// Three.js is fetched straight from the npm registry and checked against
// the registry's own integrity hash before anything is bundled, so the
// vendored code has a known origin. Only the parts of Three.js this scene
// uses end up in the bundle.
//
// Usage (from anywhere):  node assets/js/ocean/build.mjs
// Needs Node 18 or newer and network access. esbuild is run through npx.
import { execFileSync, execSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { mkdtempSync, readFileSync, rmSync, statSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const THREE_VERSION = '0.187.0';
const ESBUILD_VERSION = '0.28.2';

const here = dirname(fileURLToPath(import.meta.url));
const entry = join(here, 'src', 'index.js');
const out = join(here, 'ocean.bundle.min.js');
const work = mkdtempSync(join(tmpdir(), 'oan-three-'));

try {
  const meta = await (await fetch(`https://registry.npmjs.org/three/${THREE_VERSION}`)).json();
  const tarball = Buffer.from(await (await fetch(meta.dist.tarball)).arrayBuffer());
  const digest = 'sha512-' + createHash('sha512').update(tarball).digest('base64');
  if (digest !== meta.dist.integrity) {
    throw new Error(`three@${THREE_VERSION}: the tarball does not match the registry integrity hash, stopped.`);
  }
  writeFileSync(join(work, 'three.tgz'), tarball);
  execFileSync('tar', ['-xzf', 'three.tgz', 'package/build/three.module.js', 'package/build/three.core.js'], { cwd: work });
  const three = join(work, 'package', 'build', 'three.module.js').replace(/\\/g, '/');

  // Through a shell, because npx is a .cmd shim on Windows.
  const q = (s) => `"${s}"`;
  execSync(
    ['npx', '--yes', `esbuild@${ESBUILD_VERSION}`, q(entry),
      '--bundle', '--minify', '--format=esm', '--target=es2020', '--legal-comments=inline',
      `--alias:three=${q(three)}`, `--outfile=${q(out)}`].join(' '),
    { stdio: 'inherit' }
  );

  const kb = (n) => (n / 1024).toFixed(1) + ' KB';
  console.log(`built ${out}`);
  console.log(`three@${THREE_VERSION} verified (sha512 matched the registry)`);
  console.log(`bundle: ${kb(statSync(out).size)} raw, ${kb(readFileSync(out).length)} on disk`);
} finally {
  rmSync(work, { recursive: true, force: true });
}
