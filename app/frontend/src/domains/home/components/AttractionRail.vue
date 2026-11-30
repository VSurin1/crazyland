<script setup>
import { computed } from 'vue'
import HomeCarousel from './HomeCarousel.vue'
import adultHead from '../assets/adult-head.svg'
import adultLabel from '../assets/adult-label.svg'
import kidsHead from '../assets/kids-head.svg'
import kidsLabel from '../assets/kids-label.svg'
import toddlerHead from '../assets/toddler-head.svg'
import toddlerLabel from '../assets/toddler-label.svg'

const props = defineProps({
  group: { type: Object, required: true },
})

const artworkByTheme = {
  orange: { head: toddlerHead, label: toddlerLabel },
  pink: { head: kidsHead, label: kidsLabel },
  blue: { head: adultHead, label: adultLabel },
}
const artwork = computed(() => artworkByTheme[props.group.theme])
</script>

<template>
  <section class="attraction-rail" :class="`attraction-rail--${group.theme}`" :aria-label="group.name">
    <div class="attraction-rail__intro">
      <h3>
        <img :src="artwork.label" :alt="group.name">
      </h3>
      <p class="attraction-rail__age">Від <strong>{{ group.ageRange }}</strong> років</p>
      <p class="attraction-rail__note">{{ group.note }}</p>
    </div>

    <HomeCarousel
      :label="`Атракціони: ${group.label}`"
      :autoplay-delay="group.autoplayDelay"
      :reduced-motion-duration="480"
      :rewind="group.rewind"
    >
      <div class="attraction-rail__mascot" aria-hidden="true">
        <img :src="artwork.head" alt="">
      </div>
      <a v-for="activity in group.activities" :key="activity.href" class="attraction-car" :href="activity.href">
        <div class="attraction-car__media">
          <img :src="activity.image" alt="" loading="lazy" width="410" height="300">
        </div>
        <span class="attraction-car__title">{{ activity.title }}</span>
      </a>
    </HomeCarousel>
  </section>
</template>

<style scoped>
.attraction-rail--pink {
  --rail-color: #c660a1;
  --rail-bg: #faf2f7;
  --illustrated-label-width: 19.375rem;
  --illustrated-label-top: -1.25rem;
  --illustrated-label-left: -2.5rem;
  --illustrated-intro-gap: .3125rem;
  --illustrated-mascot-width: 25.5rem;
  --illustrated-mascot-top: 2.3125rem;
  --illustrated-mascot-left: 2.75rem;
  --illustrated-card-height: 26.3125rem;
  --illustrated-card-top: 2.625rem;
  --illustrated-card-inline: 2.1875rem;
  --illustrated-frame: url('../assets/kids-card.svg');
  --illustrated-divider: url('../assets/kids-divider.png');
  --illustrated-controls-offset: 1.6875rem;
  --carousel-gap: .875rem;
}

.attraction-rail--orange {
  --rail-color: #f7a51e;
  --rail-bg: #fdf6eb;
  --illustrated-mascot-width: 24.6875rem;
  --illustrated-frame: url('../assets/toddler-card.svg');
  --illustrated-divider: url('../assets/toddler-divider.png');
  --carousel-gap: .75rem;
}

.attraction-rail--blue {
  --rail-color: #03b6cd;
  --rail-bg: #ebf9fb;
  --illustrated-label-width: 23.6875rem;
  --illustrated-label-top: -4.5rem;
  --illustrated-label-left: -3.5625rem;
  --illustrated-intro-width: 10.9375rem;
  --illustrated-mascot-width: 24.125rem;
  --illustrated-mascot-top: 4.875rem;
  --illustrated-mascot-left: 1.125rem;
  --illustrated-card-top: .8125rem;
  --illustrated-card-inline: .9375rem;
  --illustrated-frame: url('../assets/adult-card.svg');
  --illustrated-divider: url('../assets/adult-divider.png');
  --illustrated-controls-offset: 3.1875rem;
  --carousel-gap: .875rem;
}

.attraction-rail {
  --illustrated-card-width: 20.75rem;
  --carousel-bottom: 1rem;
  position: relative;
  isolation: isolate;
  display: grid;
  grid-template-columns: var(--illustrated-intro-width, 11.125rem) minmax(0, 1fr);
  align-items: center;
  gap: var(--illustrated-intro-gap, .0625rem);
  margin: 0 0 1.8rem max(clamp(.75rem, 3vw, 3rem), (100% - 107.375rem) / 2);
  padding: 3.75rem 0 1.875rem clamp(1.5rem, 4.55vw, 5.375rem);
}

.attraction-rail::before {
  position: absolute;
  z-index: -1;
  inset: 0;
  max-width: 94.6875rem;
  border-radius: 18.75rem;
  background: var(--rail-bg);
  content: '';
}

.attraction-rail__intro {
  align-self: center;
  margin-top: -2.25rem;
}

.attraction-rail__intro h3 {
  position: absolute;
  margin: 0;
  inset: var(--illustrated-label-top, -3.5rem) auto auto var(--illustrated-label-left, -1rem);
  width: var(--illustrated-label-width, 16.9375rem);
  pointer-events: none;
}

.attraction-rail__intro h3 img {
  display: block;
  width: 100%;
}

.attraction-rail__mascot {
  position: relative;
  z-index: 1;
  flex: 0 0 var(--illustrated-mascot-width);
  align-self: start;
  pointer-events: none;
}

.attraction-rail__mascot img {
  display: block;
  width: 100%;
  margin: var(--illustrated-mascot-top, 0) 0 0 var(--illustrated-mascot-left, 2.8125rem);
}

.attraction-rail__age {
  display: flex;
  align-items: center;
  gap: .35rem;
  margin: 0 0 .55rem;
  color: var(--ink);
  font: 850 1.2rem var(--display-font);
}

.attraction-rail__age strong {
  padding: .5rem .9375rem;
  border-radius: 2em;
  background: var(--rail-color);
  color: #fff;
  font-size: 1.6em;
  line-height: 1;
  white-space: nowrap;
}

.attraction-rail__note {
  max-width: 9.75rem;
  margin: 0;
  font-size: .6875rem;
  font-weight: 650;
  line-height: 1.3;
}

.attraction-rail--blue .attraction-rail__age strong {
  padding-inline: .75rem;
  font-size: 1.5em;
}

.attraction-rail--blue .attraction-rail__note {
  max-width: 11.125rem;
  font-size: .65rem;
  line-height: 1.05;
}

.attraction-car {
  position: relative;
  display: block;
  flex: 0 0 var(--illustrated-card-width);
  height: var(--illustrated-card-height, 23.8125rem);
  padding: var(--illustrated-card-top, 1.09375rem) var(--illustrated-card-inline, 1.1875rem) 0;
  text-align: center;
  text-decoration: none;
}

.attraction-car::before,
.attraction-car::after {
  position: absolute;
  z-index: 1;
  pointer-events: none;
  content: '';
}

.attraction-car::after {
  inset: 0;
  background: var(--illustrated-frame) center / 100% 100% no-repeat;
}

.attraction-rail--orange .attraction-car img {
  border-radius: 4.8125rem 4.8125rem 0 0;
}

.attraction-rail--pink .attraction-car__media {
  mask: url('../assets/kids-photo-mask.svg') center / 100% 100% no-repeat;
}

.attraction-rail--pink .attraction-car img {
  width: 124%;
  max-height: 15rem;
  margin-inline-start: -12%;
  border-radius: 0;
}

.attraction-car__title {
  position: relative;
  z-index: 2;
  display: block;
  margin-top: 1rem;
  color: #1f2a37;
  font-size: 1.125rem;
  font-weight: 750;
}

.attraction-car::before {
  inset: 0 -2.125rem 0 auto;
  width: 3.75rem;
  background: var(--illustrated-divider) center / contain no-repeat;
}

.attraction-car:last-child::before {
  content: none;
}

.attraction-car img {
  display: block;
  width: 100%;
  height: auto;
  aspect-ratio: 4 / 3;
  object-fit: cover;
}

.attraction-rail--blue .attraction-car img {
  max-height: 14.375rem;
  aspect-ratio: auto;
  border-radius: .3125rem .3125rem 0 0;
}

.attraction-rail :deep(.carousel-controls) {
  justify-content: center;
  width: min(var(--illustrated-card-width), calc(100% - var(--illustrated-mascot-width)));
  min-width: 8rem;
  margin-inline-start: min(calc(var(--illustrated-mascot-width) + var(--illustrated-controls-offset, 2.625rem)), calc(100% - 8rem));
  margin-top: .85rem;
}

.attraction-rail :deep(.home-carousel__track) {
  padding-top: 0;
}

@media (max-width: 65rem) {
  .attraction-rail--pink {
    --illustrated-label-width: 14.625rem;
    --illustrated-mobile-label-left: calc(50% - .3125rem);
    --illustrated-mobile-label-top: -.25rem;
    --illustrated-mobile-label-angle: 36deg;
    --illustrated-mobile-gap: 2.625rem;
    --illustrated-mascot-top: 5.3125rem;
    --illustrated-mascot-left: 2.75rem;
    --illustrated-card-height: 20.625rem;
    --illustrated-card-top: 2.0625rem;
    --illustrated-card-inline: 1.6875rem;
  }

  .attraction-rail--orange {
    --illustrated-label-width: 12.5625rem;
    --illustrated-mascot-top: 1.375rem;
    --illustrated-mascot-left: 2rem;
    --illustrated-card-height: 18.625rem;
    --illustrated-card-top: .875rem;
    --illustrated-card-inline: .9375rem;
  }

  .attraction-rail--blue {
    --illustrated-mobile-gap: 2.125rem;
    --illustrated-mascot-top: 4.875rem;
    --illustrated-card-height: 18.625rem;
    --illustrated-card-inline: .6875rem;
  }

  .attraction-rail {
    --illustrated-card-width: 16.25rem;
    --illustrated-mascot-width: var(--illustrated-card-width);
    grid-template-columns: minmax(0, 1fr);
    gap: var(--illustrated-mobile-gap, 1.875rem);
    margin-inline: 0;
    padding: 7rem 0 1.875rem;
  }

  .attraction-rail::before {
    inset-inline-end: 0;
    border-radius: 18.75rem 0 0 18.75rem;
  }

  .attraction-rail__intro {
    display: flex;
    flex-direction: column;
    width: 11.125rem;
    justify-self: center;
    margin-top: 0;
    padding: 0;
  }

  .attraction-rail__intro h3 {
    inset: var(--illustrated-mobile-label-top, -.75rem) auto auto var(--illustrated-mobile-label-left, 50%);
    transform: translateX(-50%) rotate(var(--illustrated-mobile-label-angle, 32deg));
  }

  .attraction-rail--blue .attraction-rail__intro h3 {
    inset: -1rem auto auto calc(50% - 1.8125rem);
    width: min(16.875rem, 69.25vw);
    transform: rotate(36deg) translateX(-50%);
  }

  .attraction-rail--blue .attraction-car img {
    max-height: 12rem;
  }

  .attraction-rail--pink .attraction-car img {
    max-height: 12.25rem;
  }

  .attraction-rail--orange .attraction-car img {
    border-start-start-radius: 3.75rem;
    border-start-end-radius: 3.75rem;
  }

  .attraction-car__title {
    margin-top: .75rem;
    font-size: .875rem;
  }

  .attraction-rail :deep(.carousel-controls) {
    width: auto;
    margin: .85rem 0 0;
  }
}
</style>
