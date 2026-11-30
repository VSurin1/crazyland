<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import BrandMark from '../BrandMark/BrandMark.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'
import { useHorizontalDrag } from '../../composables/useHorizontalDrag.js'

const props = defineProps({
  slides: { type: Array, required: true },
  promotions: { type: Array, required: true },
  promotionTitle: { type: String, default: null },
  contact: { type: Object, default: null },
})

const autoplayDelay = 5000
const index = ref(0)
const details = ref(null)
const hero = ref(null)
let autoplayTimer

function stopAutoplay() {
  window.clearTimeout(autoplayTimer)
}

function scheduleAutoplay(delay = autoplayDelay) {
  if (props.slides.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

  autoplayTimer = window.setTimeout(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    index.value = (index.value + 1) % props.slides.length
    const transitionDuration = Number.parseFloat(getComputedStyle(hero.value).getPropertyValue('--hero-transition'))
    scheduleAutoplay(autoplayDelay + transitionDuration)
  }, delay)
}

function selectSlide(position) {
  stopAutoplay()
  index.value = position
}

const drag = useHorizontalDrag({
  onEnd(delta) {
    if (Math.abs(delta) < 40) return

    const position = index.value - Math.sign(delta)
    if (props.slides[position]) selectSlide(position)
  },
})

onMounted(() => scheduleAutoplay())
onUnmounted(stopAutoplay)
</script>

<template>
  <section
    ref="hero"
    class="hero"
    :aria-labelledby="`hero-title-${index}`"
    v-on="drag"
    @focusin="stopAutoplay"
  >
    <div class="hero__backgrounds" aria-hidden="true">
      <div
        v-for="(slide, position) in slides"
        :key="slide.code"
        class="hero__background"
        :class="{ 'hero__background--tariffs': slide.code === 'tariffs', 'hero__background--visible': index === position }"
        :style="{ backgroundImage: `url(${slide.background})` }"
      ></div>
    </div>

    <div
      v-for="(slide, position) in slides"
      :key="slide.code"
      class="hero__slide"
      :class="{ 'hero__slide--active': index === position, 'hero__slide--tariffs': slide.code === 'tariffs' }"
      :inert="index !== position"
      :aria-hidden="index !== position"
    >
      <div class="shell hero__inner">
        <BrandMark badge />
        <div class="hero__caption">
          <h1 :id="`hero-title-${position}`">{{ slide.title }}</h1>
          <p v-if="slide.description">{{ slide.description }}</p>
          <div class="hero__more">
            <a v-if="slide.href" class="button button--purple" :href="slide.href">Детальніше</a>
            <button v-else-if="promotionTitle && promotions.length" class="button button--purple" type="button" @click="details.open()">Детальніше</button>
          </div>
        </div>
      </div>

      <img
        class="hero__offers"
        :class="{ 'hero__offers--tariffs': slide.code === 'tariffs' }"
        :src="slide.image"
        :alt="slide.alt"
        :width="slide.width"
        :height="slide.height"
        :fetchpriority="position === 0 ? 'high' : 'auto'"
      >
    </div>

    <div v-if="slides.length > 1" class="shell hero__navigation">
      <div class="carousel-controls hero__controls" role="group" aria-label="Промопропозиції">
        <button class="carousel-control" type="button" aria-label="Попередня пропозиція" :disabled="index === 0" @click="selectSlide(index - 1)">‹</button>
        <span aria-live="polite">{{ index + 1 }} / {{ slides.length }}</span>
        <button class="carousel-control" type="button" aria-label="Наступна пропозиція" :disabled="index === slides.length - 1" @click="selectSlide(index + 1)">›</button>
      </div>
    </div>

    <UiDialog ref="details" :title="promotionTitle" title-id="promotion-details-title">
      <ul class="promotion-details">
        <li v-for="offer in promotions" :key="offer.code">
          <strong>{{ offer.title }} — {{ offer.badge.toLowerCase() }}</strong>
          <p>{{ offer.condition }}. {{ offer.details }}</p>
        </li>
      </ul>
      <a v-if="contact" :href="contact.href">Уточнити умови в кол-центрі</a>
    </UiDialog>
  </section>
</template>

<style scoped src="./HomeHero.css"></style>
