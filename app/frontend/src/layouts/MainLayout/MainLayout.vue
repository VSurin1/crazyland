<script setup>
import HomeFooter from '../../components/HomeFooter/HomeFooter.vue'
import HomeHeader from '../../components/HomeHeader/HomeHeader.vue'
</script>

<template>
  <a class="skip-link" href="#main-content">До основного вмісту</a>
  <HomeHeader />

  <main id="main-content">
    <slot />
  </main>

  <HomeFooter />
</template>

<style scoped src="./MainLayout.css"></style>
