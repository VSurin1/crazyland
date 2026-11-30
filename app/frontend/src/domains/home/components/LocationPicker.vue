<script setup>
import { computed, ref } from 'vue'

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
  dialog.value.showModal()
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

  <dialog ref="dialog" class="home-dialog" aria-labelledby="location-title">
    <div class="home-dialog__heading">
      <h2 id="location-title">Оберіть локацію</h2>
      <form method="dialog">
        <button class="button button--outline" type="submit">Закрити</button>
      </form>
    </div>
    <ul class="location-options">
      <li v-for="center in locations" :key="center.city">
        <button type="button" :aria-pressed="location.city === center.city" @click="select(center)">
          <strong>{{ center.city }}</strong>
          <span>{{ center.address }}</span>
        </button>
      </li>
    </ul>
    <a class="button button--outline" :href="mapUrl">Обрана локація на мапі</a>
  </dialog>
</template>

<style scoped>
.location-trigger {
  display: flex;
  min-width: 0;
  align-items: start;
  gap: .65rem;
  padding: .35rem 0;
  border: 0;
  background: transparent;
  color: inherit;
  font: inherit;
  text-align: left;
  cursor: pointer;
}

.location-trigger strong {
  display: block;
  font: 850 1.17rem/1.06 var(--display-font);
}

.location-trigger small {
  display: block;
  font-size: .74rem;
  font-weight: 650;
  line-height: 1.2;
}

.location-trigger .location-trigger__address {
  color: #697487;
  font-size: .68rem;
}

.location-trigger__pin {
  display: grid;
  flex: none;
  width: .95rem;
  height: .95rem;
  margin-top: .05rem;
  place-items: center;
  transform: rotate(-45deg);
  border: 2px solid #e89221;
  border-radius: 50% 50% 50% 15%;
}

.location-trigger__pin::after {
  width: .3rem;
  height: .3rem;
  border: 1px solid #e89221;
  border-radius: 50%;
  content: '';
}

.location-trigger__more {
  color: #727d8b;
  line-height: 1.1;
}

.location-options {
  display: grid;
  gap: .55rem;
  margin: 0 0 1rem;
  padding: 0;
  list-style: none;
}

.location-options button {
  display: grid;
  width: 100%;
  gap: .15rem;
  padding: .7rem .9rem;
  border: 1px solid #e1e4e8;
  border-radius: .65rem;
  background: white;
  color: inherit;
  font: inherit;
  text-align: left;
  cursor: pointer;
}

.location-options button[aria-pressed='true'],
.location-options button:hover {
  border-color: var(--purple);
  background: #f5f2fc;
}

@media (max-width: 39rem) {
  .location-trigger {
    gap: .35rem;
  }

  .location-trigger strong {
    overflow: hidden;
    font-size: .98rem;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .location-trigger__details {
    min-width: 0;
  }

  .location-trigger small,
  .location-trigger__more {
    display: none;
  }
}
</style>
