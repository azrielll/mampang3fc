import fs from 'node:fs';
import path from 'node:path';

const src = path.resolve(process.cwd(), 'node_modules/@fortawesome/fontawesome-free/webfonts');
const dest = path.resolve(process.cwd(), 'public/build/webfonts');

if (!fs.existsSync(src)) {
    console.warn('[copy-webfonts] Source not found:', src);
    process.exit(0);
}

fs.mkdirSync(dest, { recursive: true });
fs.cpSync(src, dest, { recursive: true });

const files = fs.readdirSync(dest);
console.log(`[copy-webfonts] Copied ${files.length} font files to public/build/webfonts`);
