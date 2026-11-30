<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { useHorizontalDrag } from '../composables/useHorizontalDrag.js'

const props = defineProps({
  label: { type: String, required: true },
  autoplayDelay: { type: Number, default: 0 },
  reducedMotionDuration: { type: Number, default: 0 },
  rewind: { type: Boolean, default: false },
})

const transitionDuration = 800
const swipeThreshold = 40
const track = ref(null)
const position = ref(0)
const stops = ref([0])
const destinationIndex = ref(null)
const currentIndex = computed(() => Math.min(destinationIndex.value ?? position.value, stops.value.length - 1))
let resizeObserver
let visibilityObserver
let motionPreference
let visible = false
let autoplayStopped = false
let autoplayTimer
let animationFrame
let dragStart
let edgeTouch

function syncPosition() {
  if (destinationIndex.value !== null) return

  const left = track.value.scrollLeft
  position.value = stops.value.reduce((closest, stop, index) =>
    Math.abs(stop - left) < Math.abs(stops.value[closest] - left) ? index : closest,
  0)
}

function scheduleAutoplay() {
  window.clearTimeout(autoplayTimer)
  if (!props.autoplayDelay || autoplayStopped || !visible || motionPreference.matches || stops.value.length < 2) return

  autoplayTimer = window.setTimeout(() => {
    moveTo((position.value + 1) % stops.value.length)
  }, props.autoplayDelay)
}

function stopAutoplay() {
  autoplayStopped = true
  window.clearTimeout(autoplayTimer)
}

function cancelAnimation() {
  window.cancelAnimationFrame(animationFrame)
  animationFrame = undefined
  destinationIndex.value = null
}

function measure() {
  const element = track.value
  const maximum = element.scrollWidth - element.clientWidth
  const first = element.firstElementChild?.getBoundingClientRect().left ?? 0
  stops.value = [...new Set([
    0,
    ...Array.from(element.children, (child) =>
      Math.min(maximum, child.getBoundingClientRect().left - first),
    ),
    maximum,
  ])].sort((a, b) => a - b)
  syncPosition()
  if (destinationIndex.value === null) scheduleAutoplay()
}

function moveTo(index) {
  if (stops.value[index] === undefined) return

  const element = track.value
  const start = element.scrollLeft
  const duration = motionPreference.matches ? props.reducedMotionDuration : transitionDuration
  cancelAnimation()

  function finish() {
    cancelAnimation()
    element.scrollLeft = stops.value[index] ?? stops.value.at(-1)
    element.style.scrollSnapType = ''
    syncPosition()
    scheduleAutoplay()
  }

  element.style.scrollSnapType = 'none'
  if (!duration || Math.abs(start - stops.value[index]) < .5) {
    finish()
    return
  }

  destinationIndex.value = index
  const startedAt = performance.now()

  function animate(now) {
    const progress = Math.min((now - startedAt) / duration, 1)
    if (progress === 1) {
      finish()
      return
    }

    const easedProgress = progress * progress * (3 - 2 * progress)
    const destination = stops.value[index] ?? stops.value.at(-1)
    element.scrollLeft = start + (destination - start) * easedProgress
    animationFrame = window.requestAnimationFrame(animate)
  }

  animationFrame = window.requestAnimationFrame(animate)
}

function moveFrom(index, offset) {
  const lastIndex = stops.value.length - 1
  const nextIndex = index + offset
  const destination = props.rewind && nextIndex > lastIndex ? 0 : Math.max(0, Math.min(lastIndex, nextIndex))
  moveTo(destination)
}

function move(offset) {
  stopAutoplay()
  moveFrom(currentIndex.value, offset)
}

function startNativeScroll(event) {
  stopAutoplay()
  if (event.type === 'pointerdown' && event.pointerType === 'mouse') return

  cancelAnimation()
  track.value.style.scrollSnapType = ''
  syncPosition()
}

function startEdgeSwipe(event) {
  const atEnd = Math.abs(track.value.scrollLeft - stops.value.at(-1)) <= 1
  edgeTouch = props.rewind && stops.value.length > 1 && atEnd && event.touches.length === 1
    ? event.touches[0]
    : undefined
}

function cancelEdgeSwipe() {
  edgeTouch = undefined
}

function finishEdgeSwipe(event) {
  const start = edgeTouch
  cancelEdgeSwipe()
  if (!start) return

  const end = Array.from(event.changedTouches).find(touch => touch.identifier === start.identifier)
  if (!end) return

  const distance = start.clientX - end.clientX
  if (distance >= swipeThreshold && distance > Math.abs(start.clientY - end.clientY)) moveTo(0)
}

const drag = useHorizontalDrag({
  mouseOnly: true,
  onMove(delta) {
    const element = track.value
    if (dragStart === undefined) {
      cancelAnimation()
      syncPosition()
      dragStart = { left: element.scrollLeft, index: position.value }
      element.style.scrollSnapType = 'none'
    }
    element.scrollLeft = dragStart.left - delta
  },
  onEnd(delta) {
    const { index } = dragStart
    dragStart = undefined
    const offset = Math.abs(delta) >= swipeThreshold ? -Math.sign(delta) : 0
    moveFrom(index, offset)
  },
})

onMounted(() => {
  motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)')
  motionPreference.addEventListener('change', scheduleAutoplay)

  resizeObserver = new ResizeObserver(measure)
  resizeObserver.observe(track.value)
  if (props.autoplayDelay) {
    visibilityObserver = new IntersectionObserver(([entry]) => {
      visible = entry.intersectionRatio >= .25
      scheduleAutoplay()
    }, { threshold: .25 })
    visibilityObserver.observe(track.value)
  }
  measure()
})

onUnmounted(() => {
  window.clearTimeout(autoplayTimer)
  cancelAnimation()
  motionPreference?.removeEventListener('change', scheduleAutoplay)
  resizeObserver?.disconnect()
  visibilityObserver?.disconnect()
})
</script>

<template>
  <div class="home-carousel" role="group" :aria-label="label" @focusin="stopAutoplay">
    <div
      ref="track"
      class="home-carousel__track"
      v-on="drag"
      @scroll.passive="syncPosition"
      @pointerdown.passive="startNativeScroll"
      @wheel.passive="startNativeScroll"
      @touchstart.passive="startEdgeSwipe"
      @touchend.passive="finishEdgeSwipe"
      @touchcancel.passive="cancelEdgeSwipe"
    >
      <slot />
    </div>
    <div v-if="stops.length > 1" class="carousel-controls">
      <button class="carousel-control" type="button" aria-label="Попередні" :disabled="currentIndex === 0" @click="move(-1)">‹</button>
      <span>{{ currentIndex + 1 }} / {{ stops.length }}</span>
      <button class="carousel-control" type="button" aria-label="Наступні" :disabled="!rewind && currentIndex >= stops.length - 1" @click="move(1)">›</button>
    </div>
  </div>
</template>

<style scoped>
.home-carousel {
  min-width: 0;
}

.home-carousel__track {
  position: relative;
  display: flex;
  gap: var(--carousel-gap, 1.25rem);
  padding-block: .25rem var(--carousel-bottom, .25rem);
  overflow-x: auto;
  overscroll-behavior-inline: contain;
  scrollbar-width: none;
  scroll-snap-type: x mandatory;
  user-select: none;
}

.home-carousel__track > :deep(*) {
  scroll-snap-align: start;
}

.home-carousel__track::-webkit-scrollbar {
  display: none;
}

.home-carousel :deep(.carousel-controls) {
  margin-top: 1.4rem;
}
</style>
