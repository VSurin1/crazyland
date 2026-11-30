<script setup>
import ActivitiesSection from '../components/ActivitiesSection.vue'
import AttractionRail from '../components/AttractionRail.vue'
import BirthdaySection from '../components/BirthdaySection.vue'
import HomeFooter from '../components/HomeFooter.vue'
import HomeHeader from '../components/HomeHeader.vue'
import HomeHero from '../components/HomeHero.vue'
import { ageGroups } from '../homeContent.js'
import './home.css'
</script>

<template>
  <a class="skip-link" href="#main-content">До основного вмісту</a>
  <HomeHeader />

  <main id="main-content">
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
  </main>

  <HomeFooter />
</template>
