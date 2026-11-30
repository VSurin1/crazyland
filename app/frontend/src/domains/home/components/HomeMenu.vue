<script setup>
import { ref } from 'vue'
import { siteLinks } from '../homeContent.js'

const dialog = ref(null)

function open() {
  const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth
  document.body.style.setProperty('--home-menu-scrollbar-width', `${scrollbarWidth}px`)
  dialog.value.showModal()
}

function close() {
  dialog.value.close()
}

defineExpose({ open })
</script>

<template>
  <dialog id="home-menu" ref="dialog" class="home-menu" aria-label="Меню Crazy Land" @click.self="close">
    <div class="home-menu__panel">
      <button class="home-menu__close" type="button" aria-label="Закрити меню" autofocus @click="close">
        <span aria-hidden="true"></span>
      </button>

      <nav class="home-menu__links" aria-label="Головна навігація">
        <a v-for="link in siteLinks" :key="link.href" :href="link.href" @click="close">{{ link.title }}</a>
      </nav>
    </div>
  </dialog>
</template>

<style scoped>
:global(html:has(.home-menu[open])) {
  overflow: hidden;
}

:global(body:has(.home-menu[open])) {
  padding-inline-end: var(--home-menu-scrollbar-width, 0px);
}

.home-menu {
  --home-menu-fade-duration: .48s;
  position: fixed;
  inset: 0;
  width: auto;
  max-width: none;
  height: auto;
  max-height: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  overscroll-behavior: contain;
  border: 0;
  background: transparent;
  transition: display var(--home-menu-fade-duration) allow-discrete, overlay var(--home-menu-fade-duration) allow-discrete;
}

.home-menu::backdrop {
  background: transparent;
}

.home-menu::before {
  position: absolute;
  inset: 0;
  background: rgb(0 0 0 / 50%);
  opacity: 0;
  pointer-events: none;
  transition: opacity var(--home-menu-fade-duration) ease-in-out;
  content: '';
}

.home-menu[open]::before {
  opacity: 1;
}

@starting-style {
  .home-menu[open] .home-menu__panel { transform: translateX(100%); }
  .home-menu[open]::before { opacity: 0; }
}

.home-menu__panel {
  position: absolute;
  inset: 0 0 0 auto;
  display: grid;
  width: min(100%, 37.5rem);
  align-content: safe center;
  padding: 5rem clamp(1.5rem, 15vw, 5.5rem) 2.5rem;
  overflow: auto;
  overscroll-behavior: contain;
  scrollbar-width: none;
  background: linear-gradient(125deg, #ffad09, #ffcc38);
  color: #fff;
  transform: translateX(100%);
  transition: transform .24s ease;
}

.home-menu[open] .home-menu__panel {
  transform: translateX(0);
  transition-duration: var(--home-menu-fade-duration);
}

.home-menu__close {
  position: absolute;
  inset: clamp(.75rem, 4%, 2rem) clamp(.75rem, 6%, 2rem) auto auto;
  display: grid;
  width: 2.75rem;
  height: 2.75rem;
  place-items: center;
  padding: 0;
  border: 0;
  background: transparent;
  color: inherit;
  cursor: pointer;
}

.home-menu__close span {
  position: relative;
  width: 1.125rem;
  height: 1.125rem;
}

.home-menu__close span::before,
.home-menu__close span::after {
  position: absolute;
  inset: calc(50% - 1px) 0 auto;
  height: 2px;
  background: currentColor;
  content: '';
}

.home-menu__close span::before { transform: rotate(45deg); }
.home-menu__close span::after { transform: rotate(-45deg); }
.home-menu :focus-visible { outline-color: currentColor; }

.home-menu__links {
  display: grid;
  font: 800 clamp(1.45rem, 5.2vw, 2.125rem)/1.15 var(--display-font);
}

.home-menu__links a {
  display: block;
  padding: .38em 0;
  text-decoration: none;
  text-transform: uppercase;
}

@media (prefers-reduced-motion: reduce) {
  .home-menu,
  .home-menu__panel,
  .home-menu[open] .home-menu__panel,
  .home-menu::before {
    transition: none;
  }
}
</style>
