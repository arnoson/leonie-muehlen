const isFromList = location.hash === '#from-list'
history.replaceState(null, '', ' ') // Remove the hash

if (isFromList) {
  document.querySelector('.close')?.setAttribute('href', '/liste')
}
