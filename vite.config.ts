import { resolve } from 'node:path'
import { defineConfig } from 'vite'
import kirby from 'vite-plugin-kirby'

export default defineConfig(({ mode }) => ({
  base: mode === 'development' ? '/' : '/dist/',

  build: {
    outDir: resolve(process.cwd(), 'public/dist'),
    emptyOutDir: true,
    rollupOptions: {
      input: resolve(process.cwd(), 'site/pages/shared/script.ts'),
    },
  },

  plugins: [kirby({ watch: ['site/**/*.php'] })],
}))
