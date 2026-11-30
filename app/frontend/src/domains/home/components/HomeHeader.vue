<script setup>
import { ref } from 'vue'
import BrandMark from './BrandMark.vue'
import HomeMenu from './HomeMenu.vue'
import HomeSearch from './HomeSearch.vue'
import LocationPicker from './LocationPicker.vue'
import { officialSite, ticketsUrl } from '../homeContent.js'

const menu = ref(null)
const locations = ref(null)
const ticketAccount = ref(null)
const accountAction = ref('profile')

function openTicketAccount(action) {
  accountAction.value = action
  ticketAccount.value.showModal()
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

    <dialog ref="ticketAccount" class="home-dialog" aria-labelledby="ticket-account-title">
      <div class="home-dialog__heading">
        <h2 id="ticket-account-title">{{ accountAction === 'cart' ? 'Кошик' : 'Особистий кабінет' }}</h2>
        <form method="dialog">
          <button class="button button--outline" type="submit">Закрити</button>
        </form>
      </div>
      <p v-if="accountAction === 'cart'">Оберіть квитки на офіційному сайті Crazy Land. Кошик доступний у його шапці.</p>
      <p v-else>На офіційному сайті Crazy Land натисніть значок профілю, щоб увійти.</p>
      <a class="button button--purple" :href="accountAction === 'cart' ? ticketsUrl : officialSite">
        {{ accountAction === 'cart' ? 'До квитків' : 'На офіційний сайт' }}
      </a>
    </dialog>

    <HomeMenu ref="menu" />
  </header>
</template>

<style scoped>
.site-header {
  background: #fff;
}

.site-header__inner,
.site-header__identity,
.site-header__actions {
  display: flex;
  align-items: center;
}

.site-header__inner {
  width: min(80.5rem, calc(100% - 2rem));
  min-height: 6.25rem;
  justify-content: space-between;
  gap: 1rem;
}

.site-header__identity {
  gap: clamp(1rem, 3.6vw, 3.8rem);
}

.site-header__actions {
  gap: clamp(.35rem, 1.4vw, 1.4rem);
}

.header-icon {
  display: grid;
  flex: none;
  width: 3rem;
  height: 3rem;
  place-items: center;
  padding: 0;
  border: 0;
  border-radius: .8rem;
  background: #f4f5f6;
  color: inherit;
  cursor: pointer;
}

.header-icon:hover { background: #e8eaef; }

.header-cart span,
.header-profile span {
  position: relative;
  display: block;
  width: 1.65rem;
  height: 1.65rem;
}

.header-cart span::before {
  position: absolute;
  inset: .3rem .03rem .58rem .23rem;
  transform: skewX(-12deg);
  border: 2px solid currentColor;
  border-radius: .04rem .04rem .15rem .15rem;
  content: '';
}

.header-cart span::after {
  position: absolute;
  top: .08rem;
  left: -.02rem;
  width: .35rem;
  height: .15rem;
  background: currentColor;
  content: '';
}

.header-cart i {
  position: absolute;
  bottom: .13rem;
  left: .32rem;
  width: .26rem;
  height: .26rem;
  border-radius: 50%;
  background: currentColor;
  box-shadow: .85rem 0 currentColor;
}

.header-profile { border-radius: 50%; }

.header-profile span::before {
  position: absolute;
  top: .03rem;
  left: .45rem;
  width: .73rem;
  height: .73rem;
  border: 2px solid currentColor;
  border-radius: 50%;
  content: '';
}

.header-profile span::after {
  position: absolute;
  inset: .93rem .12rem .04rem;
  border: 2px solid currentColor;
  border-bottom: 0;
  border-radius: 1rem 1rem 0 0;
  content: '';
}

.header-menu {
  display: grid;
  flex: none;
  width: 2.75rem;
  height: 2.75rem;
  place-items: center;
  padding: 0;
  border: 0;
  border-radius: .65rem;
  background: transparent;
  color: var(--muted);
  cursor: pointer;
}

.header-menu:hover {
  background: #f2f3f5;
}

.header-menu span {
  position: relative;
  width: 1.625rem;
  height: 1.625rem;
  background: linear-gradient(currentColor, currentColor) right center / 72% 4px no-repeat;
}

.header-menu span::before,
.header-menu span::after {
  position: absolute;
  right: 0;
  left: 0;
  height: 4px;
  background: currentColor;
  content: '';
}

.header-menu span::before { top: 0; }
.header-menu span::after { bottom: 0; }

.header-ticket__short {
  display: none;
}

@media (max-width: 39rem) {
  .site-header__inner {
    min-height: 4.4rem;
    gap: .45rem;
  }

  .site-header__identity {
    min-width: 0;
    gap: .55rem;
  }

  .site-header__identity .brand {
    flex: none;
    zoom: .65;
  }

  .site-header__actions {
    flex: none;
    gap: .15rem;
  }

  .header-menu {
    width: 2.1rem;
  }

  .header-icon {
    width: 2.05rem;
    height: 2.05rem;
  }

  .header-icon span { scale: .78; }

  .site-header__actions :deep(.search-trigger) {
    width: 2rem;
  }

  .header-ticket {
    padding-inline: .6rem;
  }

  .header-ticket__short {
    display: inline;
  }

  .header-ticket__full {
    display: none;
  }
}

@media (max-width: 22rem) {
  .site-header__identity :deep(.location-trigger__pin) {
    display: none;
  }

  .site-header__actions { gap: .08rem; }

  .header-icon { width: 1.8rem; }
}
</style>
