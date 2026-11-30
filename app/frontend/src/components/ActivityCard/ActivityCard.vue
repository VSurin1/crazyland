<script setup>
defineProps({
  activity: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <article class="activity-card">
    <a :href="activity.href">
      <img :src="activity.image" alt="" loading="lazy" width="437" height="352">
      <div class="activity-card__body">
        <h3>{{ activity.title }}</h3>
        <p>{{ activity.description }}</p>
        <span class="activity-card__arrow" aria-hidden="true"></span>
      </div>
    </a>
  </article>
</template>

<style scoped src="./ActivityCard.css"></style>
