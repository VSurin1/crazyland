<script setup>
import HomeFooter from '../../components/HomeFooter/HomeFooter.vue'
import HomeHeader from '../../components/HomeHeader/HomeHeader.vue'

defineProps({
  links: { type: Object, required: true },
  locations: { type: Array, required: true },
  defaultLocation: { type: String, default: null },
  searchEntries: { type: Array, required: true },
})
</script>

<template>
  <a class="skip-link" href="#main-content">До основного вмісту</a>
  <HomeHeader
    :navigation="links.navigation"
    :official-site="links.standalone.official?.href"
    :privacy-policy="links.legal.find(({ code }) => code === 'privacy-policy')?.href"
    :locations="locations"
    :default-location="defaultLocation"
    :search-entries="searchEntries"
  />

  <main id="main-content">
    <slot />
  </main>

  <HomeFooter
    :legal-links="links.legal"
    :social-links="links.social"
    :work="links.standalone.work"
    :developer="links.standalone.developer"
  />
</template>

<style scoped src="./MainLayout.css"></style>
