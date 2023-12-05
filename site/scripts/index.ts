import { mountComponents } from '@very-simple/components'
import '~/styles/index.css'
import { lazyLoad } from 'unlazy'

import.meta.glob('~/{snippets,layouts}/**/*.(ts|css)', {
  eager: true,
})

mountComponents()
lazyLoad()
// window.setTimeout(lazyLoad, 1000)

let scrollStart: number | null
let prevScroll = 0
window.addEventListener(
  'scroll',
  () => {
    let showHeader = false
    const currentScroll = window.scrollY
    const isScrollStart = scrollStart === null

    if (isScrollStart) {
      scrollStart = currentScroll
    } else {
      const isScrollUp = currentScroll < prevScroll
      if (isScrollUp) {
        const scrollDistance = scrollStart! - currentScroll
        const showMenuScrollRange = window.innerHeight * 0.75
        showHeader = currentScroll > 0 && scrollDistance < showMenuScrollRange
      } else {
        // Reset if we are changing directions (not scrolling up anymore).
        scrollStart = null
      }
    }

    document.body.dataset.showHeader = `${showHeader}`
    prevScroll = currentScroll
  },
  { passive: true },
)
