<script setup>
import { ref } from 'vue'

defineProps({
  title: String,
  titleId: String,
})

const dialog = ref(null)

function open() {
  dialog.value.showModal()
}

function close() {
  dialog.value.close()
}

defineExpose({ open, close })
</script>

<template>
  <dialog ref="dialog" :class="{ 'ui-dialog': title }" :aria-labelledby="titleId">
    <div v-if="title" class="ui-dialog__heading">
      <h2 :id="titleId">{{ title }}</h2>
      <form method="dialog">
        <button class="button button--outline" type="submit">Закрити</button>
      </form>
    </div>
    <slot />
  </dialog>
</template>

<style scoped src="./UiDialog.css"></style>
