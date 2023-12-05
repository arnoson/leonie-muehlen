const goBackOnClose = location.hash === '#back'
// Remove the hash
history.replaceState(null, '', ' ')

document.querySelector('.close')?.addEventListener('click', (e) => {
  if (goBackOnClose) {
    e.preventDefault()
    history.back()
  }
})
