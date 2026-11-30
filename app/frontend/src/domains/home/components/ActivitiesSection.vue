<script setup>
import ActivityCard from './ActivityCard.vue'
import HomeCarousel from './HomeCarousel.vue'
import { activities } from '../homeContent.js'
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

<style scoped>
.activities {
  --activities-gutter: max(1.875rem, (100% - 80.625rem) / 2);
  padding-top: 5rem;
  background: linear-gradient(#f8f9fa calc(100% - 7.5rem), #fff 0);
}

.activities__intro {
  margin-inline: var(--activities-gutter);
}

.activities .section-tag {
  margin-bottom: .8125rem;
  color: #84c743;
}

.activities .section-heading {
  position: relative;
  top: -.25rem;
  font-size: 2.875rem;
  line-height: 1.045;
  transform: scaleX(.935);
  transform-origin: left;
}

.activities .section-heading mark {
  position: relative;
  isolation: isolate;
  padding: 0 .32em 0 .25em;
  margin-inline-start: -.17em;
  background: none;
}

.activities .section-heading mark::before {
  position: absolute;
  z-index: -1;
  inset-inline: 0;
  top: calc(50% + .1em);
  height: 1.304em;
  transform: translateY(-50%);
  background: #84c74333;
  content: '';
}

.activities__description {
  max-width: 32.5rem;
  margin: 1.125rem 0 2.5rem;
  color: var(--muted);
  font-weight: 550;
}

.activities__carousel {
  --activities-visible: 1.1;
  --carousel-gap: .625rem;
  --carousel-bottom: 1.5rem;
  margin-inline-start: var(--activities-gutter);
}

.activities__carousel :deep(.home-carousel__track) {
  padding-top: 0;
}

.activities__carousel :deep(.carousel-controls) {
  width: 8.75rem;
  justify-content: space-between;
  gap: .25rem;
  margin-top: .375rem;
  font-size: 1.5rem;
  font-weight: 750;
}

.activities__carousel :deep(.carousel-control) {
  width: 2.1875rem;
  min-width: 2.1875rem;
  min-height: 2.1875rem;
}

.activities__carousel :deep(.carousel-controls span) {
  word-spacing: -.17em;
}

@media (min-width: 650px) {
  .activities__carousel { --activities-visible: 2.1; }
}

@media (min-width: 991px) {
  .activities__carousel {
    --activities-visible: 3.5;
    --carousel-gap: 1.875rem;
  }
}

@media (max-width: 48rem) {
  .activities {
    padding-top: 3.75rem;
  }

  .activities .section-heading {
    font-size: 2rem;
  }

  .activities__description {
    font-size: .875rem;
  }

  .activities__carousel :deep(.carousel-controls) {
    margin-inline: auto;
  }
}
</style>
