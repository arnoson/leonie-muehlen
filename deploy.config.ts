import { defineDeployConfig } from '@very-simple/deploy'
import { config } from 'dotenv'

config({ path: `.env.${process.env.NODE_ENV}` })

export default defineDeployConfig({
  host: process.env.FTP_HOST!,
  user: process.env.FTP_USER!,
  password: process.env.FTP_PASSWORD!,
  parallel: 5,
  source: './',
  destination: './',
  dryRun: true,
  exclude: [
    'node_modules/',
    '^src/',
    '^public/media/',
    // '^content/',
    '^storage/',
    '^storage/cache/',
    '^storage/sessions/',
    'robots.txt',
  ],
  excludeGlob: ['.*', '.*/'],
  include: ['.htaccess', '.vite'],
})
