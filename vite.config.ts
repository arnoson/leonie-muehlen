import postcssFluid from '@lehoczky/postcss-fluid'
import { resolve } from 'node:path'
import postcssCustomMedia from 'postcss-custom-media'
import postcssNesting from 'postcss-nesting'
import { defineConfig } from 'vite'
import kirby from 'vite-plugin-kirby'
import templateSugar from 'vite-plugin-kirby-template-sugar'

const entries = [
  'site/scripts/index.ts', // imports `index.css`
  'site/templates/project.css',
  'site/templates/project.ts',
  'site/templates/home.css',
  'site/templates/list.css',
  'site/templates/default.css',
]

export default defineConfig(({ mode }) => ({
  root: 'site',

  base: mode === 'development' ? '/' : '/dist/',
  resolve: { alias: { '~': resolve(process.cwd(), './site') } },
  publicDir: false,

  css: {
    devSourcemap: true,
    postcss: {
      plugins: [
        postcssNesting(),
        postcssCustomMedia(),
        postcssFluid({ min: '20rem', max: '75rem' }),
      ],
    },
  },

  build: {
    outDir: resolve(process.cwd(), 'public/dist'),
    emptyOutDir: true,
    rollupOptions: { input: entries },
  },

  plugins: [
    kirby({ watch: false }),
    templateSugar('**/*.kirby', { outDir: 'compiled' }),
  ],
}))
