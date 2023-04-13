function resize() {
  var minColumns = 28
  var columnWidth = 30

  var root = document.documentElement
  var rem = parseFloat(getComputedStyle(root).fontSize)
  var width = document.body.clientWidth - 1 // - rem
  var columns = Math.max(minColumns, Math.floor(width / columnWidth))
  var cellSize = Math.floor(width / columns)

  root.style.setProperty('--columns', `${columns}`)
  root.style.setProperty('--cell-size', `${cellSize}px`)
}

window.addEventListener('resize', resize)
resize()
