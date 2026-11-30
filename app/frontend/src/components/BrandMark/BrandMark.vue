<script setup>
defineProps({
  badge: Boolean,
})
</script>

<template>
  <span class="brand-mark" :class="{ 'brand-mark--badge': badge }" aria-hidden="true">
    <span class="brand-mark__smile"><i></i></span>
    <span v-if="badge" class="brand-mark__text">
      <span><b>C</b><b>R</b><b>A</b><b>Z</b><b>Y</b></span>
      <small>LAND</small>
    </span>
  </span>
</template>

<style scoped src="./BrandMark.css"></style>
