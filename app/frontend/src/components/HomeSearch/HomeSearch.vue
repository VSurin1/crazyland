<script setup>
import { computed, ref } from 'vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

const props = defineProps({
  entries: { type: Array, required: true },
})
const emit = defineEmits(['choose-location'])

const dialog = ref(null)
const query = ref('')
const results = computed(() => {
  const terms = query.value.trim().toLocaleLowerCase('uk').split(/\s+/)
  if (!terms[0]) return []

  return props.entries.filter(({ title, description = '' }) => {
    const text = `${title} ${description}`.toLocaleLowerCase('uk')
    return terms.every((term) => text.includes(term))
  })
})

function follow(entry, event) {
  dialog.value.close()
  if (entry.href === '#locations') {
    event.preventDefault()
    emit('choose-location')
  }
}

function openSearch() {
  query.value = ''
  dialog.value.open()
}
</script>

<template>
  <button class="button search-trigger" type="button" @click="openSearch">
    <svg class="search-icon" aria-hidden="true" width="27" height="27" viewBox="0 0 27 27" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
      <circle cx="11.5" cy="11.5" r="8" />
      <path d="m17.2 17.2 6 6" />
    </svg>
    <span class="visually-hidden">Пошук</span>
  </button>

  <UiDialog ref="dialog" class="search-dialog" title-id="search-title">
    <div class="search-dialog__heading">
      <h2 id="search-title">Пошук у Crazy Land</h2>
      <form method="dialog">
        <button class="button button--outline" type="submit">Закрити</button>
      </form>
    </div>

    <label class="visually-hidden" for="home-search">Назва розваги або розділу</label>
    <input id="home-search" v-model="query" type="search" placeholder="Наприклад, батут" autofocus>

    <p v-if="query.trim() && !results.length" role="status">Нічого не знайдено.</p>
    <ul v-if="results.length" class="search-dialog__results">
      <li v-for="entry in results" :key="entry.href + entry.title">
        <a :href="entry.href" @click="follow(entry, $event)">
          {{ entry.title }}
          <small v-if="entry.context">{{ entry.context }}</small>
        </a>
      </li>
    </ul>
  </UiDialog>
</template>

<style scoped src="./HomeSearch.css"></style>
