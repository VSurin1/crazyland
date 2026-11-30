<script setup>
import { ref } from 'vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

defineProps({
  siteLinks: { type: Array, required: true },
})

const dialog = ref(null)

function open() {
  const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth
  document.body.style.setProperty('--home-menu-scrollbar-width', `${scrollbarWidth}px`)
  dialog.value.open()
}

function close() {
  dialog.value.close()
}

defineExpose({ open })
</script>

<template>
  <UiDialog id="home-menu" ref="dialog" class="home-menu" aria-label="Меню Crazy Land" @click.self="close">
    <div class="home-menu__panel">
      <button class="home-menu__close" type="button" aria-label="Закрити меню" autofocus @click="close">
        <span aria-hidden="true"></span>
      </button>

      <nav class="home-menu__links" aria-label="Головна навігація">
        <a v-for="link in siteLinks" :key="link.code" :href="link.href" @click="close">{{ link.title }}</a>
      </nav>
    </div>
  </UiDialog>
</template>

<style scoped src="./HomeMenu.css"></style>
