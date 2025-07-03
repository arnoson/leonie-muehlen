import { defineOptions, registerComponent } from '@very-simple/components'

const decodeRoti = (str: string) =>
  str.replace(/[a-zA-Z]/g, (c: any) =>
    String.fromCharCode(
      (c <= 'Z' ? 90 : 122) >= (c = c.charCodeAt(0) + 13) ? c : c - 26,
    ),
  )

const options = defineOptions({ props: { mailto: String } })

export default registerComponent('mailto', options, ({ el, props }) => {
  if (!props.mailto) return

  const email = decodeRoti(props.mailto)
  el.innerHTML = email
  el.removeAttribute('data-mailto')
  el.setAttribute('href', `mailto:${email}`)
})
