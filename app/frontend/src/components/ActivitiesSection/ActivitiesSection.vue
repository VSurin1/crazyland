<script setup>
import ActivityCard from '../ActivityCard/ActivityCard.vue'
import HomeCarousel from '../HomeCarousel/HomeCarousel.vue'
import { activities } from '../../content/homeContent.js'
</script>

<template>
  <section id="activities" class="activities" aria-labelledby="activities-title">
    <div class="activities__intro">
      <p class="section-tag"># Crazy Land</p>
      <h2 id="activities-title" class="section-heading">Види <mark>розваг</mark></h2>
      <p class="activities__description">Безлімітні атракціони, шоу-програми, майстер-класи, квести і супергерої чекають на вас у Crazy Land.</p>
    </div>
    <HomeCarousel
      class="activities__carousel"
      label="Види розваг"
      :autoplay-delay="5000"
      :reduced-motion-duration="480"
    >
      <ActivityCard v-for="activity in activities" :key="activity.title" :activity="activity" />
    </HomeCarousel>
  </section>
</template>

<style scoped src="./ActivitiesSection.css"></style>
