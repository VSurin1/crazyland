<script setup>
defineProps({
  section: { type: Object, required: true },
})
</script>

<template>
  <section id="birthday" class="shell birthday" aria-labelledby="birthday-title">
    <div class="birthday__body">
      <p class="section-tag"># Crazy Land</p>
      <h2 id="birthday-title" class="section-heading">
        {{ section.title }}
        <span v-if="section.titleSuffix">{{ section.titleSuffix }}</span>
      </h2>
      <p class="birthday__description">{{ section.description }}</p>
    </div>
    <div v-if="section.image" class="birthday__visual">
      <img :src="section.image" :alt="section.imageAlt ?? ''" loading="lazy" width="1181" height="787">
    </div>
  </section>
</template>

<style scoped src="./BirthdaySection.css"></style>
