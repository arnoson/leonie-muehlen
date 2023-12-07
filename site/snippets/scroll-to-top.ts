import { defineOptions, registerComponent } from '@very-simple/components'

const options = defineOptions({ props: { visible: false } })

export default registerComponent('scroll-to-top', options, ({ props }) => {
  window.addEventListener(
    'scroll',
    () => (props.visible = window.scrollY > window.innerHeight * 0.75),
    { passive: true },
  )
})
