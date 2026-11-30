<script setup>
import { computed, ref } from 'vue'
import BrandMark from '../BrandMark/BrandMark.vue'
import CartLoginDialog from '../CartLoginDialog/CartLoginDialog.vue'
import HomeMenu from '../HomeMenu/HomeMenu.vue'
import HomeSearch from '../HomeSearch/HomeSearch.vue'
import LocationPicker from '../LocationPicker/LocationPicker.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

const props = defineProps({
  navigation: { type: Array, required: true },
  officialSite: { type: String, default: null },
  locations: { type: Array, required: true },
  defaultLocation: { type: String, default: null },
  searchEntries: { type: Array, required: true },
})

const tickets = computed(() => props.navigation.find(({ code }) => code === 'tickets'))

const menu = ref(null)
const locationPicker = ref(null)
const cartLogin = ref(null)
const ticketAccount = ref(null)
</script>

<template>
  <header id="top" class="site-header">
    <div class="shell site-header__inner">
      <div class="site-header__identity">
        <a class="brand" href="#top" aria-label="Crazy Land — на початок"><BrandMark /></a>
        <LocationPicker ref="locationPicker" :locations="locations" :default-location="defaultLocation" />
      </div>

      <div class="site-header__actions">
        <HomeSearch :entries="searchEntries" @choose-location="locationPicker.open()" />
        <a v-if="tickets" class="button button--purple header-ticket" :href="tickets.href">
          <span class="header-ticket__full">Купити квиток</span>
          <span class="header-ticket__short">Квитки</span>
        </a>
        <button
          class="header-icon header-cart"
          type="button"
          aria-label="Кошик"
          aria-haspopup="dialog"
          aria-controls="cart-login"
          @click="cartLogin.open()"
        >
          <svg aria-hidden="true" width="31" height="28" viewBox="0 0 31 28" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1.5 1.5h3l2.3 18.3a2 2 0 0 0 2 1.8h14.7M5.1 6.5h24l-2.8 10.3-19.6 1.4" />
            <circle cx="10" cy="24.2" r="2.5" />
            <circle cx="23.3" cy="24.2" r="2.5" />
          </svg>
        </button>
        <button class="header-icon header-profile" type="button" aria-label="Особистий кабінет" @click="ticketAccount.open()">
          <svg aria-hidden="true" width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
            <circle cx="14" cy="7.5" r="6" />
            <path d="M3.5 25.5a10.7 10.7 0 0 1 21 0" />
          </svg>
        </button>
        <button
          class="header-menu"
          type="button"
          aria-label="Відкрити меню"
          aria-haspopup="dialog"
          aria-controls="home-menu"
          @click="menu.open()"
        >
          <svg aria-hidden="true" width="26" height="25" viewBox="0 0 26 25" fill="none" stroke="currentColor" stroke-width="4">
            <path d="M0 2h26M7 12.5h19M0 23h26" />
          </svg>
        </button>
      </div>
    </div>

    <CartLoginDialog ref="cartLogin" :official-site="officialSite" />

    <UiDialog ref="ticketAccount" title="Особистий кабінет" title-id="ticket-account-title">
      <p>На офіційному сайті Crazy Land натисніть значок профілю, щоб увійти.</p>
      <a v-if="officialSite" class="button button--purple" :href="officialSite">На офіційний сайт</a>
    </UiDialog>

    <HomeMenu ref="menu" :site-links="navigation" />
  </header>
</template>

<style scoped src="./HomeHeader.css"></style>
