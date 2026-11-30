<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import BrandMark from './BrandMark.vue'
import offersImage from '../assets/promotions/offers.webp'
import patternImage from '../assets/promotions/party-pattern.webp'
import tariffsImage from '../assets/promotions/tariffs.webp'
import tariffsPattern from '../assets/promotions/tariffs-pattern.webp'
import { phoneNumbers, ticketsUrl } from '../homeContent.js'
import { promotions } from '../promotionContent.js'
import { useHorizontalDrag } from '../composables/useHorizontalDrag.js'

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
            <button v-else class="button button--purple" type="button" @click="details.showModal()">Детальніше</button>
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

    <dialog ref="details" class="home-dialog" aria-labelledby="promotion-details-title">
      <div class="home-dialog__heading">
        <h2 id="promotion-details-title">Умови акцій у Кропивницькому</h2>
        <form method="dialog">
          <button class="button button--outline" type="submit">Закрити</button>
        </form>
      </div>
      <ul class="promotion-details">
        <li v-for="offer in promotions" :key="offer.id">
          <strong>{{ offer.title }} — {{ offer.badge.toLowerCase() }}</strong>
          <p>{{ offer.condition }}. {{ offer.details }}</p>
        </li>
      </ul>
      <a :href="phoneNumbers[0].href">Уточнити умови в кол-центрі</a>
    </dialog>
  </section>
</template>

<style scoped>
.hero {
  --hero-transition: 800ms;
  --hero-transition-easing: ease;
  --hero-padding-top: clamp(3.8rem, 6.1vw, 6.65rem);
  --hero-badge-size: 10.1rem;
  --hero-controls-gap: 1.45rem;
  --hero-controls-size: 2.25rem;
  position: relative;
  display: grid;
  min-height: clamp(39rem, 45vw, 50rem);
  isolation: isolate;
  overflow: hidden;
  background: #655b99;
  color: white;
  touch-action: pan-y pinch-zoom;
}

.hero__backgrounds,
.hero__background {
  position: absolute;
  inset: 0;
}

.hero__backgrounds {
  z-index: -1;
  pointer-events: none;
}

.hero__background {
  background: #655b99 center / cover no-repeat;
}

.hero__background--tariffs {
  background-color: #04adbf;
  opacity: 0;
  transition: opacity var(--hero-transition) var(--hero-transition-easing);
}

.hero__background--tariffs.hero__background--visible {
  opacity: 1;
}

.hero__slide {
  --title-offset: 100px;
  --description-offset: -100px;
  --button-offset: 70px;
  position: relative;
  grid-area: 1 / 1;
  min-width: 0;
  opacity: 0;
  transition: opacity var(--hero-transition) var(--hero-transition-easing);
}

.hero__slide--active {
  opacity: 1;
}

.hero__offers {
  position: absolute;
  top: 2rem;
  right: 2%;
  width: min(43%, 48rem);
  height: calc(100% - 2.25rem);
  object-fit: contain;
  object-position: right center;
}

.hero__slide--tariffs {
  --title-offset: -100px;
  --description-offset: 100px;
  --button-offset: -70px;
}

.hero__offers--tariffs {
  top: 1.65rem;
  right: 2.35%;
  width: min(45%, 50rem);
  height: calc(100% - 3.85rem);
  object-position: right top;
}

.hero__inner,
.hero__navigation {
  width: min(80.5rem, calc(100% - 2rem));
}

.hero__inner {
  padding-top: var(--hero-padding-top);
  padding-bottom: 3rem;
}

.hero__caption {
  padding-top: calc(var(--hero-controls-gap) + var(--hero-controls-size));
}

.hero__navigation {
  position: relative;
  z-index: 1;
  grid-area: 1 / 1;
  align-self: start;
  padding-top: calc(var(--hero-padding-top) + var(--hero-badge-size) + var(--hero-controls-gap));
  pointer-events: none;
}

.hero__inner :deep(.brand-mark--badge) {
  width: var(--hero-badge-size);
  height: var(--hero-badge-size);
  min-height: 0;
}

.hero__inner :deep(.brand-mark__text) {
  font-size: 2.18rem;
}

.hero h1 {
  max-width: 47%;
  margin: 1rem 0 2.35rem;
  font: 900 clamp(2.35rem, 2.6vw, 3.1rem)/1.05 var(--display-font);
  text-transform: uppercase;
}

.hero__slide--tariffs h1 {
  max-width: min(51%, 39rem);
  margin-bottom: .7rem;
  font-size: clamp(2.2rem, 2.45vw, 2.9rem);
}

.hero__caption p {
  max-width: 45%;
  margin: 0 0 1.65rem;
  font-weight: 700;
  text-shadow: 0 1px 3px #075568;
}

.hero__caption h1,
.hero__caption p,
.hero__more {
  transition: transform var(--hero-transition) var(--hero-transition-easing);
}

.hero__caption h1 { transform: translateX(var(--title-offset)); }
.hero__caption p { transform: translateX(var(--description-offset)); }
.hero__more { transform: translateX(var(--button-offset)); }

.hero__slide--active .hero__caption > * {
  transform: translateX(0);
}

.hero__controls { color: white; }

.hero__controls .carousel-control {
  border-color: #ffffffa6;
  pointer-events: auto;
}

.hero__caption .button {
  padding-inline: 1.75rem;
  background: #554789;
  box-shadow: none;
}

.hero__caption .button:hover { background: #453778; }

.promotion-details {
  display: grid;
  gap: .75rem;
  padding: 0;
  list-style: none;
}

.promotion-details li {
  padding-bottom: .7rem;
  border-bottom: 1px solid #e1e4e8;
}

.promotion-details p { margin: .25rem 0 0; }

.hero .home-dialog :focus-visible { outline-color: #7e69cf; }

@media (max-width: 52rem) {
  .hero {
    --hero-padding-top: 1.8rem;
    --hero-badge-size: 6.25rem;
    min-height: auto;
  }

  .hero__background {
    background-size: auto 34rem;
    background-repeat: repeat;
  }

  .hero__inner {
    padding-bottom: 1.6rem;
  }

  .hero__inner :deep(.brand-mark--badge) {
    width: 6rem;
    padding: .65rem;
    border-radius: 1rem;
  }

  .hero__inner :deep(.brand-mark__text) { font-size: 1.25rem; }

  .hero h1,
  .hero__caption p {
    max-width: 100%;
    margin-bottom: 1rem;
  }

  .hero__offers {
    position: static;
    display: block;
    width: min(calc(100% - 2rem), 31rem);
    height: auto;
    margin: 0 auto 1rem;
  }
}

@media (prefers-reduced-motion: reduce) {
  .hero__background--tariffs,
  .hero__slide,
  .hero__caption > * {
    transition: none;
  }
}
</style>
