const referrer = new URL(document.referrer)
const cameFromSameHost = referrer.hostname === location.hostname
const cameFromHome = cameFromSameHost && referrer.pathname === '/'
const cameFromList = cameFromSameHost && referrer.pathname === '/liste'

if (cameFromHome || cameFromList) {
  document.querySelector('.close')?.addEventListener('click', (e) => {
    e.preventDefault()
    history.back()
  })
}
