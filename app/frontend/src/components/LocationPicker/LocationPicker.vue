<script setup>
import { computed, ref } from 'vue'
import BrandMark from '../BrandMark/BrandMark.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

const props = defineProps({
  locations: { type: Array, required: true },
  defaultLocation: { type: String, default: null },
})

const dialog = ref(null)
const selectedCode = ref(null)
const location = computed(() => props.locations.find(({ code }) => code === (selectedCode.value ?? props.defaultLocation))
  ?? props.locations[0])

function open() {
  dialog.value.open()
}

function close() {
  dialog.value.close()
}

function select(center) {
  selectedCode.value = center.code
  close()
}

function mapUrl({ city, address }) {
  return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(`Crazy Land, ${city}, ${address}`)
}

defineExpose({ open })
</script>

<template>
  <button
    v-if="location"
    id="locations"
    type="button"
    class="location-trigger"
    aria-haspopup="dialog"
    aria-controls="location-dialog"
    @click="open"
  >
    <span class="location-pin location-trigger__pin" aria-hidden="true"></span>
    <span class="location-trigger__details">
      <strong>{{ location.city }}<span class="location-trigger__more" aria-hidden="true">⋮</span></strong>
      <small>Crazy Land {{ location.city }}</small>
      <small class="location-trigger__address">({{ location.address }})</small>
    </span>
  </button>

  <UiDialog id="location-dialog" ref="dialog" class="location-dialog" title-id="location-title" @click.self="close">
    <div class="location-dialog__content">
      <div class="location-dialog__heading">
        <BrandMark class="location-dialog__mark" />
        <div>
          <span class="location-dialog__brand" aria-hidden="true">CRAZYLAND</span>
          <h2 id="location-title" tabindex="-1" autofocus>Вибір центру розваг</h2>
        </div>
      </div>

      <button class="location-dialog__close" type="button" aria-label="Закрити" @click="close">
        <span aria-hidden="true">×</span>
      </button>

      <ul class="location-options">
        <li v-for="center in locations" :key="center.code" class="location-option">
          <span class="location-pin" aria-hidden="true"></span>
          <div>
            <h3>{{ center.city }}</h3>
            <p><a :href="mapUrl(center)" :aria-label="`${center.address} — на мапі`">{{ center.address }}</a></p>
            <button
              class="button button--purple location-option__choose"
              type="button"
              :aria-label="`Обрати центр у місті ${center.city}`"
              @click="select(center)"
            >Обрати</button>
          </div>
        </li>
      </ul>
    </div>
  </UiDialog>
</template>

<style scoped src="./LocationPicker.css"></style>
