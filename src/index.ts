import { mountComponents } from '@very-simple/components'
import links from '@very-simple/links'
import Loadeer from 'loadeer'
import '../styles/index.scss'

import.meta.glob('../**/*.ts', { eager: true })
import.meta.glob('../**/*.scss', { eager: true })

const scrollPositions = new Map<string, number>()
const loadeer = new Loadeer()

const init = () => {
  document.scrollingElement!.scrollTop =
    scrollPositions.get(window.location.pathname) ?? 0

  loadeer.observe()
  mountComponents()

  const meta = document.querySelector<HTMLMetaElement>("meta[name='template']")
  document.body.dataset.template = meta!.content

  document.body.querySelectorAll<HTMLLinkElement>('a').forEach((link) => {
    const { href } = link
    const isInternal = new URL(href).host === window.location.host
    if (!isInternal) return

    link.addEventListener('click', (event) => {
      event.preventDefault()
      links.visit(href, { useCache: true })
    })
  })

  const map = (
    value: number,
    inMin: number,
    inMax: number,
    outMin: number,
    outMax: number
  ) => ((value - inMin) * (outMax - outMin)) / (inMax - inMin) + outMin

  // window.addEventListener('scroll', () => {
  //   document.querySelectorAll<HTMLElement>('.project-image').forEach((el) => {
  //     const { top } = el.getBoundingClientRect()
  //     el.style.filter = `brightness(${map(
  //       Math.max(0, Math.min(top, 100)),
  //       0,
  //       100,
  //       20,
  //       1
  //     )})`
  //   })
  // })
}

links.on('visit', init)
links.on('before-visit', () => {
  scrollPositions.set(
    window.location.pathname,
    document.scrollingElement!.scrollTop
  )
})
links.start()
init()
