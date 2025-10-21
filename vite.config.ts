import postcssFluid from '@lehoczky/postcss-fluid'
import { globSync } from 'node:fs'
import { resolve } from 'node:path'
import postcssCustomMedia from 'postcss-custom-media'
import { defineConfig } from 'vite'
import kirby from 'vite-plugin-kirby'
import templateSugar from 'vite-plugin-kirby-template-sugar'
import { FontaineTransform } from 'fontaine'
import postcssGlobalData from '@csstools/postcss-global-data'

const input = globSync([
  'site/scripts/index.ts',
  'site/templates/*.{ts,css}',
]).map((path) => resolve(process.cwd(), path))

export default defineConfig(({ mode }) => ({
  root: 'site',

  server: { cors: { origin: 'https://leonie-muehlen.ddev.site' } },

  base: mode === 'development' ? '/' : '/dist/',
  resolve: { alias: { '~': resolve(process.cwd(), './site') } },
  publicDir: false,

  css: {
    devSourcemap: true,
    postcss: {
      plugins: [
        postcssGlobalData({ files: ['site/styles/media.css'] }),
        postcssCustomMedia(),
        postcssFluid({ min: '20rem', max: '75rem' }),
      ],
    },
  },

  build: {
    outDir: resolve(process.cwd(), 'public/dist'),
    emptyOutDir: true,
    rollupOptions: { input },
  },

  plugins: [
    kirby({ watch: false }),
    templateSugar('**/*.kirby', { outDir: 'compiled' }),
    FontaineTransform.vite({
      fallbacks: [
        'BlinkMacSystemFont',
        'Segoe UI',
        'Helvetica Neue',
        'Arial',
        'Noto Sans',
      ],
    }),
  ],
}))
