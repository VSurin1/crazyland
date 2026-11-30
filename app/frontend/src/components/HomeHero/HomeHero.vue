<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import BrandMark from '../BrandMark/BrandMark.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'
import offersImage from '../../assets/promotions/offers.webp'
import patternImage from '../../assets/promotions/party-pattern.webp'
import tariffsImage from '../../assets/promotions/tariffs.webp'
import tariffsPattern from '../../assets/promotions/tariffs-pattern.webp'
import { phoneNumbers, ticketsUrl } from '../../content/homeContent.js'
import { promotions } from '../../content/promotionContent.js'
import { useHorizontalDrag } from '../../composables/useHorizontalDrag.js'

const slides = [
  {
    title: 'Crazyакції',
    background: patternImage,
    image: offersImage,
    alt: 'Акційні пропозиції: безкоштовний вхід та знижки для дітей. Умови відкриваються кнопкою «Детальніше».',
    width: 759,
    height: 764,
  },
  {
    title: 'Сімейний розважальний центр Crazy Land',
    description: 'Завітайте до місця сімейного відпочинку й CrazyЕмоцій',
    background: tariffsPattern,
    image: tariffsImage,
    alt: 'Тарифи з 1 до 30 листопада 2026 року. Безліміт — 500 грн, дорослий квиток 16+ — 300 грн, вхід з 19:30 — 250 грн. Ціни діють у будні та вихідні.',
    width: 799,
    height: 742,
    href: ticketsUrl,
  },
]

const autoplayDelay = 5000
const index = ref(0)
const details = ref(null)
const hero = ref(null)
let autoplayTimer

function stopAutoplay() {
  window.clearTimeout(autoplayTimer)
}

function scheduleAutoplay(delay = autoplayDelay) {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

  autoplayTimer = window.setTimeout(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

    index.value = (index.value + 1) % slides.length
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
    if (slides[position]) selectSlide(position)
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
        :key="slide.background"
        class="hero__background"
        :class="{ 'hero__background--tariffs': position === 1, 'hero__background--visible': index === position }"
        :style="{ backgroundImage: `url(${slide.background})` }"
      ></div>
    </div>

    <div
      v-for="(slide, position) in slides"
      :key="slide.title"
      class="hero__slide"
      :class="{ 'hero__slide--active': index === position, 'hero__slide--tariffs': position === 1 }"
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
            <button v-else class="button button--purple" type="button" @click="details.open()">Детальніше</button>
          </div>
        </div>
      </div>

      <img
        class="hero__offers"
        :class="{ 'hero__offers--tariffs': position === 1 }"
        :src="slide.image"
        :alt="slide.alt"
        :width="slide.width"
        :height="slide.height"
        :fetchpriority="position === 0 ? 'high' : 'auto'"
      >
    </div>

    <div class="shell hero__navigation">
      <div class="carousel-controls hero__controls" role="group" aria-label="Промопропозиції">
        <button class="carousel-control" type="button" aria-label="Попередня пропозиція" :disabled="index === 0" @click="selectSlide(index - 1)">‹</button>
        <span aria-live="polite">{{ index + 1 }} / {{ slides.length }}</span>
        <button class="carousel-control" type="button" aria-label="Наступна пропозиція" :disabled="index === slides.length - 1" @click="selectSlide(index + 1)">›</button>
      </div>
    </div>

    <UiDialog ref="details" title="Умови акцій у Кропивницькому" title-id="promotion-details-title">
      <ul class="promotion-details">
        <li v-for="offer in promotions" :key="offer.id">
          <strong>{{ offer.title }} — {{ offer.badge.toLowerCase() }}</strong>
          <p>{{ offer.condition }}. {{ offer.details }}</p>
        </li>
      </ul>
      <a :href="phoneNumbers[0].href">Уточнити умови в кол-центрі</a>
    </UiDialog>
  </section>
</template>

<style scoped src="./HomeHero.css"></style>
