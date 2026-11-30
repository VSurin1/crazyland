<script setup>
import { ref } from 'vue'
import BrandMark from '../BrandMark/BrandMark.vue'
import HomeMenu from '../HomeMenu/HomeMenu.vue'
import HomeSearch from '../HomeSearch/HomeSearch.vue'
import LocationPicker from '../LocationPicker/LocationPicker.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'
import { officialSite, ticketsUrl } from '../../content/homeContent.js'

const menu = ref(null)
const locations = ref(null)
const ticketAccount = ref(null)
const accountAction = ref('profile')

function openTicketAccount(action) {
  accountAction.value = action
  ticketAccount.value.open()
}
</script>

<template>
  <header id="top" class="site-header">
    <div class="shell site-header__inner">
      <div class="site-header__identity">
        <a class="brand" href="#top" aria-label="Crazy Land — на початок"><BrandMark /></a>
        <LocationPicker ref="locations" />
      </div>

      <div class="site-header__actions">
        <HomeSearch @choose-location="locations.open()" />
        <a class="button button--purple header-ticket" :href="ticketsUrl">
          <span class="header-ticket__full">Купити квиток</span>
          <span class="header-ticket__short">Квитки</span>
        </a>
        <button class="header-icon header-cart" type="button" aria-label="Кошик" @click="openTicketAccount('cart')">
          <span aria-hidden="true"><i></i></span>
        </button>
        <button class="header-icon header-profile" type="button" aria-label="Особистий кабінет" @click="openTicketAccount('profile')">
          <span aria-hidden="true"></span>
        </button>
        <button
          class="header-menu"
          type="button"
          aria-label="Відкрити меню"
          aria-haspopup="dialog"
          aria-controls="home-menu"
          @click="menu.open()"
        >
          <span aria-hidden="true"></span>
        </button>
      </div>
    </div>

    <UiDialog
      ref="ticketAccount"
      :title="accountAction === 'cart' ? 'Кошик' : 'Особистий кабінет'"
      title-id="ticket-account-title"
    >
      <p v-if="accountAction === 'cart'">Оберіть квитки на офіційному сайті Crazy Land. Кошик доступний у його шапці.</p>
      <p v-else>На офіційному сайті Crazy Land натисніть значок профілю, щоб увійти.</p>
      <a class="button button--purple" :href="accountAction === 'cart' ? ticketsUrl : officialSite">
        {{ accountAction === 'cart' ? 'До квитків' : 'На офіційний сайт' }}
      </a>
    </UiDialog>

    <HomeMenu ref="menu" />
  </header>
</template>

<style scoped src="./HomeHeader.css"></style>
