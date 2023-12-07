const goBackOnClose = location.hash === '#back'
history.replaceState(null, '', ' ') // Remove the hash

if (goBackOnClose) {
  document.querySelector('.close')?.addEventListener('click', (e) => {
    e.preventDefault()
    history.back()
  })
}
