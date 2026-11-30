<script setup>
import ActivitiesSection from '../../components/ActivitiesSection/ActivitiesSection.vue'
import AttractionRail from '../../components/AttractionRail/AttractionRail.vue'
import BirthdaySection from '../../components/BirthdaySection/BirthdaySection.vue'
import HomeHero from '../../components/HomeHero/HomeHero.vue'
import MainLayout from '../../layouts/MainLayout/MainLayout.vue'
import { ageGroups } from '../../content/homeContent.js'
</script>

<template>
  <MainLayout>
    <HomeHero />

    <BirthdaySection />

    <ActivitiesSection />

    <section id="unlimited" class="unlimited" aria-labelledby="unlimited-title">
      <div class="shell unlimited__intro">
        <div class="unlimited__heading">
          <p class="section-tag"># Crazy Land</p>
          <h2 id="unlimited-title" class="section-heading">Безлімітні розваги</h2>
        </div>
        <p class="unlimited__description">Безлімітні CrazyPозваги - розваги які входять у вартість квитка.</p>
      </div>
      <div class="unlimited__rails">
        <AttractionRail v-for="group in ageGroups" :key="group.label" :group="group" />
      </div>
    </section>
  </MainLayout>
</template>

<style scoped src="./HomePage.css"></style>
