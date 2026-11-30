<script setup>
import { computed, ref } from 'vue'
import { searchEntries } from '../homeContent.js'

const emit = defineEmits(['choose-location'])

const dialog = ref(null)
const query = ref('')
const results = computed(() => {
  const terms = query.value.trim().toLocaleLowerCase('uk').split(/\s+/)
  if (!terms[0]) return []

  return searchEntries.filter(({ title, description = '' }) => {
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
  dialog.value.showModal()
}
</script>

<template>
  <button class="button button--outline search-trigger" type="button" @click="openSearch">
    <span class="search-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Пошук</span>
  </button>

  <dialog ref="dialog" class="search-dialog" aria-labelledby="search-title">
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
  </dialog>
</template>

<style scoped>
.search-trigger {
  width: 3rem;
  padding: 0;
  flex: none;
  border-color: transparent;
}

.search-icon {
  position: relative;
  display: inline-block;
  width: .85rem;
  height: .85rem;
  margin: 0 .14rem .14rem 0;
  border: 2px solid currentColor;
  border-radius: 50%;
}

.search-icon::after {
  position: absolute;
  top: .62rem;
  left: .54rem;
  width: .45rem;
  height: 2px;
  transform: rotate(45deg);
  background: currentColor;
  content: '';
}

.search-dialog {
  width: min(33rem, calc(100% - 2rem));
  max-height: calc(100% - 2rem);
  padding: clamp(1rem, 4vw, 1.75rem);
  border: 0;
  border-radius: 1.5rem;
  background: #fff;
  color: var(--ink);
}

.search-dialog::backdrop {
  background: #24114599;
}

.search-dialog__heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: .6rem;
  margin-bottom: 1rem;
}

.search-dialog h2 {
  margin: 0;
  font-size: clamp(1.15rem, 4vw, 1.55rem);
  line-height: 1.1;
}

.search-dialog input {
  width: 100%;
  min-height: 3rem;
  padding: .65rem .85rem;
  border: 1px solid #25164057;
  border-radius: .75rem;
  color: inherit;
  font: inherit;
}

.search-dialog__results {
  margin: 1rem 0 0;
  padding: 0;
  list-style: none;
}

.search-dialog__results a {
  display: flex;
  min-height: 2.75rem;
  align-items: center;
  justify-content: space-between;
  gap: .5rem;
  padding: .35rem .55rem;
  border-radius: .4rem;
}

.search-dialog__results a:hover {
  background: #f0e9ff;
}

.search-dialog__results small {
  flex: none;
  color: var(--muted);
  font-size: .875rem;
}
</style>
