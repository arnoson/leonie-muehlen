import { mountComponents } from '@very-simple/components'
import '~/styles/index.css'
import { lazyLoad } from 'unlazy'

import.meta.glob('~/(templates|snippets|layouts)/**/*.(ts|css)', {
  eager: true,
})

mountComponents()
lazyLoad()
