// @ts-check
import { defineConfig } from 'astro/config';
import tailwindcss from '@tailwindcss/vite';

// Testversion für neu.deinreifenprofi.de: `npm run build:test` → Ordner dist-test/
const staging = process.env.STAGING === '1';

export default defineConfig({
  site: staging ? 'https://neu.deinreifenprofi.de' : 'https://deinreifenprofi.de',
  outDir: staging ? './dist-test' : './dist',
  // Static HTML output — uploaded to NameHero (cPanel/Apache) via FTP or File Manager.
  output: 'static',
  build: { format: 'directory' },
  vite: { plugins: [tailwindcss()] },
});
