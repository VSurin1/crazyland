<script setup>
import { computed } from 'vue'
import HomeCarousel from '../HomeCarousel/HomeCarousel.vue'
import adultHead from '../../assets/adult-head.svg'
import adultLabel from '../../assets/adult-label.svg'
import kidsHead from '../../assets/kids-head.svg'
import kidsLabel from '../../assets/kids-label.svg'
import toddlerHead from '../../assets/toddler-head.svg'
import toddlerLabel from '../../assets/toddler-label.svg'

const props = defineProps({
  group: { type: Object, required: true },
})

const artworkByTheme = {
  orange: { head: toddlerHead, label: toddlerLabel },
  pink: { head: kidsHead, label: kidsLabel },
  blue: { head: adultHead, label: adultLabel },
}
const artwork = computed(() => artworkByTheme[props.group.theme])
const ageRange = computed(() => `${props.group.minimumAge}–${props.group.maximumAge}`)
</script>

<template>
  <section class="attraction-rail" :class="`attraction-rail--${group.theme}`" :aria-label="group.name">
    <div class="attraction-rail__intro">
      <h3>
        <img v-if="artwork" :src="artwork.label" :alt="group.name">
        <span v-else>{{ group.name }}</span>
      </h3>
      <p class="attraction-rail__age">Від <strong>{{ ageRange }}</strong> років</p>
      <p class="attraction-rail__note">{{ group.note }}</p>
    </div>

    <HomeCarousel
      :label="`Атракціони: ${ageRange} років`"
      :autoplay-delay="group.autoplayDelay"
      :reduced-motion-duration="480"
      rewind
    >
      <div v-if="artwork" class="attraction-rail__mascot" aria-hidden="true">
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

<style scoped src="./AttractionRail.css"></style>
