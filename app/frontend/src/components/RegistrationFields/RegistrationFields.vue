<script setup>
import { computed } from 'vue'

const props = defineProps({
  locations: { type: Array, required: true },
  errors: { type: Object, required: true },
})

const name = defineModel('name', { type: String, required: true })
const email = defineModel('email', { type: String, required: true })
const city = defineModel('city', { type: String, required: true })
const location = defineModel('location', { type: String, required: true })

const cities = computed(() => [...new Set(props.locations.map((center) => center.city))])
const centers = computed(() => props.locations.filter((center) => center.city === city.value))

function selectCity(event) {
  const selectedCity = event.target.value
  const matchingCenters = props.locations.filter((center) => center.city === selectedCity)

  city.value = selectedCity
  location.value = matchingCenters.length === 1 ? matchingCenters[0].code : ''
}
</script>

<template>
  <div class="registration-fields">
    <div>
      <input
        v-model="name"
        placeholder="Ім’я та прізвище"
        aria-label="Ім’я та прізвище"
        autocomplete="name"
        maxlength="255"
        :aria-invalid="Boolean(errors.name)"
        :aria-describedby="errors.name ? 'registration-name-error' : undefined"
        required
      />
      <p v-if="errors.name" id="registration-name-error" class="field-error">{{ errors.name[0] }}</p>
    </div>
    <div>
      <input
        v-model="email"
        type="email"
        placeholder="Електронна пошта"
        aria-label="Електронна пошта"
        autocomplete="email"
        maxlength="255"
        :aria-invalid="Boolean(errors.email)"
        :aria-describedby="errors.email ? 'registration-email-error' : undefined"
        required
      />
      <p v-if="errors.email" id="registration-email-error" class="field-error">{{ errors.email[0] }}</p>
    </div>
    <div>
      <select :value="city" aria-label="Місто" required @change="selectCity">
        <option value="" disabled>Оберіть місто</option>
        <option v-for="option in cities" :key="option" :value="option">{{ option }}</option>
      </select>
    </div>
    <div>
      <select
        v-model="location"
        aria-label="Центр розваг"
        :aria-invalid="Boolean(errors.location)"
        :aria-describedby="errors.location ? 'registration-location-error' : undefined"
        required
        :disabled="!city"
      >
        <option value="" disabled>Оберіть центр розваг</option>
        <option v-for="center in centers" :key="center.code" :value="center.code">
          Crazy Land {{ center.city }}, {{ center.address }}
        </option>
      </select>
      <p v-if="errors.location" id="registration-location-error" class="field-error">{{ errors.location[0] }}</p>
    </div>
  </div>
</template>

<style scoped src="./RegistrationFields.css"></style>
