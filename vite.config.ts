import { resolve } from 'node:path'
import { defineConfig } from 'vite'
import kirby from 'vite-plugin-kirby'
import templateSugar from 'vite-plugin-kirby-template-sugar'

export default defineConfig(({ mode }) => ({
  root: 'src',

  base: mode === 'development' ? '/' : '/dist/',

  build: {
    outDir: resolve(process.cwd(), 'public/dist'),
    emptyOutDir: true,
    rollupOptions: {
      input: resolve(process.cwd(), 'src/index.ts'),
    },
  },

  plugins: [kirby({ watch: false }), templateSugar('**/*.kirby')],
}))
