export function useHorizontalDrag({ onMove, onEnd, mouseOnly = false }) {
  let gesture
  let suppressClick = false

  function start(event) {
    if (!event.isPrimary || event.button !== 0 || (mouseOnly && event.pointerType !== 'mouse')) return
    if (event.target.closest('button, input, textarea, select, dialog')) return

    suppressClick = false
    gesture = { id: event.pointerId, x: event.clientX, y: event.clientY, dragging: false }
  }

  function move(event) {
    if (gesture?.id !== event.pointerId) return

    const delta = event.clientX - gesture.x
    if (!gesture.dragging) {
      const vertical = Math.abs(event.clientY - gesture.y)
      if (vertical > 8 && vertical > Math.abs(delta)) {
        gesture = undefined
        return
      }
      if (Math.abs(delta) < 8 || Math.abs(delta) <= vertical) return

      gesture.dragging = true
      suppressClick = true
      event.currentTarget.setPointerCapture(event.pointerId)
    }

    onMove?.(delta)
  }

  function finish(event) {
    if (gesture?.id !== event.pointerId) return

    const { dragging, x } = gesture
    gesture = undefined
    if (dragging) onEnd(event.type === 'pointerup' ? event.clientX - x : 0)
  }

  function leave() {
    if (!gesture?.dragging) gesture = undefined
  }

  function click(event) {
    if (!suppressClick || event.detail === 0) return

    suppressClick = false
    event.preventDefault()
    event.stopPropagation()
  }

  return {
    pointerdown: start,
    pointermove: move,
    pointerup: finish,
    pointercancel: finish,
    lostpointercapture: finish,
    pointerleave: leave,
    dragstart: (event) => event.preventDefault(),
    clickCapture: click,
  }
}
