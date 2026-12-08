import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
  plugins: [vue()],
  base: './',
  publicDir: 'resources/static',
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
      '@scss': fileURLToPath(new URL('./resources/scss', import.meta.url)),
    },
  },
  build: {
    outDir: 'public/build',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        app: fileURLToPath(new URL('./resources/js/app.js', import.meta.url)),
        style: fileURLToPath(new URL('./resources/scss/app.scss', import.meta.url)),
      },
    },
  },
});