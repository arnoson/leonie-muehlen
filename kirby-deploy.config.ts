import { defineConfig } from 'kirby-deploy'
import { config } from 'dotenv'

config({ path: `.env.${process.env.NODE_ENV}` })

export default defineConfig({
  host: process.env.FTP_HOST!,
  user: process.env.FTP_USER!,
  password: process.env.FTP_PASSWORD!,
  token: process.env.TOKEN!,
  url: process.env.URL!,
  exclude: ['robots.txt'],
  folderStructure: 'public',
  lftpFlags: ['--no-perms'],
})
