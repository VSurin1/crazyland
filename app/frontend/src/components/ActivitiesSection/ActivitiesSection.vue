<script setup>
import ActivityCard from '../ActivityCard/ActivityCard.vue'
import HomeCarousel from '../HomeCarousel/HomeCarousel.vue'

defineProps({
  section: { type: Object, required: true },
  activities: { type: Array, required: true },
})
</script>

<template>
  <section id="activities" class="activities" aria-labelledby="activities-title">
    <div class="activities__intro">
      <p class="section-tag"># Crazy Land</p>
      <h2 id="activities-title" class="section-heading">{{ section.title }} <mark v-if="section.titleSuffix">{{ section.titleSuffix }}</mark></h2>
      <p class="activities__description">{{ section.description }}</p>
    </div>
    <HomeCarousel
      class="activities__carousel"
      :label="[section.title, section.titleSuffix].filter(Boolean).join(' ')"
      :autoplay-delay="5000"
      :reduced-motion-duration="480"
    >
      <ActivityCard v-for="activity in activities" :key="activity.code" :activity="activity" />
    </HomeCarousel>
  </section>
</template>

<style scoped src="./ActivitiesSection.css"></style>
