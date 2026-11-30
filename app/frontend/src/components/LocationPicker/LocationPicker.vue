<script setup>
import { computed, ref } from 'vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

const locations = [
  { city: 'Кропивницький', address: 'вул. Героїв України, 6/13' },
  { city: 'Дніпро', address: 'просп. Богдана Хмельницького, 31Д' },
  { city: 'Полтава', address: 'вул. Зіньківська, 6/1А' },
  { city: 'Суми', address: 'вул. Нижньовоскресенська, 1, ТРЦ «Київ»' },
]

const dialog = ref(null)
const location = ref(locations[0])
const mapUrl = computed(() =>
  'https://www.google.com/maps/search/?api=1&query=' +
  encodeURIComponent(`Crazy Land, ${location.value.city}, ${location.value.address}`),
)

function open() {
  dialog.value.open()
}

function select(center) {
  location.value = center
  dialog.value.close()
}

defineExpose({ open })
</script>

<template>
  <button id="locations" type="button" class="location-trigger" @click="open">
    <span class="location-trigger__pin" aria-hidden="true"></span>
    <span class="location-trigger__details">
      <strong>{{ location.city }}</strong>
      <small>Crazy Land {{ location.city }}</small>
      <small class="location-trigger__address">{{ location.address }}</small>
    </span>
    <span class="location-trigger__more" aria-hidden="true">⋮</span>
  </button>

  <UiDialog ref="dialog" title="Оберіть локацію" title-id="location-title">
    <ul class="location-options">
      <li v-for="center in locations" :key="center.city">
        <button type="button" :aria-pressed="location.city === center.city" @click="select(center)">
          <strong>{{ center.city }}</strong>
          <span>{{ center.address }}</span>
        </button>
      </li>
    </ul>
    <a class="button button--outline" :href="mapUrl">Обрана локація на мапі</a>
  </UiDialog>
</template>

<style scoped src="./LocationPicker.css"></style>
