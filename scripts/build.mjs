// Production build: creates a ready-to-upload copy of the theme in
// dist/<theme-folder>/ with minified CSS and only the files WordPress needs.
//
//   npm run build
//   cd dist && zip -r perfum-theme.zip perfum-theme
//
// Then upload the zip to wp-content/themes on the server and extract it.

import {
  cpSync,
  existsSync,
  mkdirSync,
  readdirSync,
  readFileSync,
  rmSync,
  statSync,
  writeFileSync,
} from 'node:fs';
import { basename, dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import * as sass from 'sass';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..');

// Name of the theme folder on the server. Defaults to this project's folder
// name; override with: THEME_DIR=my-theme npm run build
const THEME_DIR = process.env.THEME_DIR || basename(ROOT);
const OUT = join(ROOT, 'dist', THEME_DIR);

// Only what WordPress needs at runtime. Everything else (src, node_modules,
// package files, source maps, .git, scripts) stays out of production.
const INCLUDE = [
  'style.css',
  'theme.json',
  'functions.php',
  'screenshot.png',
  'templates',
  'parts',
  'patterns',
  'styles',
  'languages',
  'assets',
];

// The development CSS is skipped: the minified one is compiled straight
// into the output folder below.
const DEV_CSS_DIR = join(ROOT, 'assets', 'css');

// 1. Clean the previous build of this theme.
rmSync(OUT, { recursive: true, force: true });
mkdirSync(OUT, { recursive: true });

// 2. Copy the runtime files.
for (const entry of INCLUDE) {
  const from = join(ROOT, entry);

  if (!existsSync(from)) {
    continue;
  }

  cpSync(from, join(OUT, entry), {
    recursive: true,
    filter: (path) => path !== DEV_CSS_DIR && !path.endsWith('.map'),
  });
}

// 3. Compile the minified CSS into the output folder.
const { css } = sass.compile(join(ROOT, 'src', 'scss', 'main.scss'), {
  style: 'compressed',
  sourceMap: false,
});

mkdirSync(join(OUT, 'assets', 'css'), { recursive: true });
writeFileSync(join(OUT, 'assets', 'css', 'main.css'), css);

// 4. Sanity checks: fail loudly instead of shipping a broken theme.
const required = ['style.css', 'theme.json', 'functions.php', 'assets/css/main.css'];
const missing = required.filter((file) => !existsSync(join(OUT, file)));

if (missing.length > 0) {
  console.error(`Build failed. Missing in ${OUT}: ${missing.join(', ')}`);
  process.exit(1);
}

if (!readFileSync(join(OUT, 'style.css'), 'utf8').includes('Theme Name:')) {
  console.error('Build failed. style.css has no "Theme Name:" header.');
  process.exit(1);
}

// 5. Summary.
function walk(dir) {
  return readdirSync(dir, { withFileTypes: true }).flatMap((item) => {
    const path = join(dir, item.name);
    return item.isDirectory() ? walk(path) : [path];
  });
}

const files = walk(OUT);
const bytes = files.reduce((total, file) => total + statSync(file).size, 0);
const kb = (value) => `${(value / 1024).toFixed(1)} KB`;

console.log(`Production build ready: dist/${THEME_DIR}`);
console.log(`  ${files.length} files, ${kb(bytes)} (CSS: ${kb(Buffer.byteLength(css))})`);
console.log('');
console.log('Next:');
console.log(`  cd dist && zip -r ${THEME_DIR}.zip ${THEME_DIR}`);
console.log('  Upload the zip to wp-content/themes on the server and extract it.');
