<script setup>
import { computed, ref } from 'vue'
import { getHomePage } from '../../api/homePageApi.js'
import ActivitiesSection from '../../components/ActivitiesSection/ActivitiesSection.vue'
import AttractionRail from '../../components/AttractionRail/AttractionRail.vue'
import BirthdaySection from '../../components/BirthdaySection/BirthdaySection.vue'
import HomeHero from '../../components/HomeHero/HomeHero.vue'
import MainLayout from '../../layouts/MainLayout/MainLayout.vue'

const page = ref(null)
const failed = ref(false)
const searchEntries = computed(() => {
  const { sections, activities, ageGroups, links, locations } = page.value
  const entries = []

  if (sections.birthday) {
    const { title, titleSuffix } = sections.birthday
    entries.push({ title: [title, titleSuffix].filter(Boolean).join(' '), href: '#birthday' })
  }
  if (sections.locations && locations.length) {
    entries.push({ title: sections.locations.title, href: '#locations' })
  }

  return [
    ...entries,
    ...activities,
    ...ageGroups.flatMap((group) => group.activities.map((activity) => ({
      ...activity,
      context: `${group.minimumAge}–${group.maximumAge} років`,
    }))),
    ...links.navigation,
  ]
})

async function loadPage() {
  failed.value = false

  try {
    page.value = await getHomePage()
  } catch {
    failed.value = true
  }
}

loadPage()
</script>

<template>
  <MainLayout
    v-if="page"
    :links="page.links"
    :locations="page.locations"
    :default-location="page.defaultLocation"
    :search-entries="searchEntries"
  >
    <HomeHero
      v-if="page.slides.length"
      :slides="page.slides"
      :promotions="page.promotions"
      :promotion-title="page.sections.promotions?.title"
      :contact="page.phones[0]"
    />

    <BirthdaySection v-if="page.sections.birthday" :section="page.sections.birthday" />

    <ActivitiesSection
      v-if="page.sections.activities"
      :section="page.sections.activities"
      :activities="page.activities"
    />

    <section v-if="page.sections.unlimited" id="unlimited" class="unlimited" aria-labelledby="unlimited-title">
      <div class="shell unlimited__intro">
        <div class="unlimited__heading">
          <p class="section-tag"># Crazy Land</p>
          <h2 id="unlimited-title" class="section-heading">{{ page.sections.unlimited.title }}</h2>
        </div>
        <p class="unlimited__description">{{ page.sections.unlimited.description }}</p>
      </div>
      <div class="unlimited__rails">
        <AttractionRail v-for="group in page.ageGroups" :key="group.code" :group="group" />
      </div>
    </section>
  </MainLayout>

  <main v-else-if="failed" id="main-content" class="shell home-status">
    <p role="alert">Не вдалося завантажити головну сторінку.</p>
    <button class="button button--purple" type="button" @click="loadPage">Спробувати ще раз</button>
  </main>
</template>

<style scoped src="./HomePage.css"></style>
