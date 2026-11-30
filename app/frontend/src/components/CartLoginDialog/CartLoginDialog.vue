<script setup>
import { ref } from 'vue'
import BrandMark from '../BrandMark/BrandMark.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

defineProps({
  officialSite: { type: String, default: null },
})

const dialog = ref(null)
const form = ref(null)
const passwordVisible = ref(false)
const message = ref('')

function open() {
  dialog.value.open()
}

function close() {
  dialog.value.close()
}

function reset() {
  form.value.reset()
  passwordVisible.value = false
  message.value = ''
}

function signIn() {
  form.value.reset()
  passwordVisible.value = false
  message.value = 'Щоб увійти, відкрийте особистий кабінет на офіційному сайті.'
}

defineExpose({ open })
</script>

<template>
  <UiDialog
    id="cart-login"
    ref="dialog"
    class="cart-login"
    title-id="cart-login-title"
    @click.self="close"
    @close="reset"
  >
    <div class="cart-login__heading">
      <BrandMark class="cart-login__mark" />
      <div>
        <span class="cart-login__brand" aria-hidden="true">CRAZYLAND</span>
        <h2 id="cart-login-title">Вхід в особистий кабінет</h2>
      </div>
      <button class="cart-login__icon cart-login__close" type="button" aria-label="Закрити" autofocus @click="close">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="m6 6 12 12M18 6 6 18" />
        </svg>
      </button>
    </div>

    <form ref="form" class="cart-login__form" autocomplete="off" @submit.prevent="signIn">
      <div class="cart-login__fields">
        <input id="cart-login-phone" type="tel" placeholder="Номер телефону" aria-label="Номер телефону" required />
        <div class="cart-login__password">
          <input
            id="cart-login-password"
            :type="passwordVisible ? 'text' : 'password'"
            placeholder="Пароль"
            aria-label="Пароль"
            required
          />
          <button
            class="cart-login__icon"
            type="button"
            :aria-label="passwordVisible ? 'Приховати пароль' : 'Показати пароль'"
            aria-controls="cart-login-password"
            @click="passwordVisible = !passwordVisible"
          >
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
              <circle cx="12" cy="12" r="3" />
              <path v-if="!passwordVisible" d="m2 22 20-20" />
            </svg>
          </button>
        </div>
      </div>

      <div class="cart-login__links">
        <button type="button" @click="message = 'Для реєстрації відкрийте особистий кабінет на офіційному сайті.'">Реєстрація</button>
        <button type="button" @click="message = 'Відновити пароль можна в особистому кабінеті на офіційному сайті.'">Забули пароль?</button>
      </div>

      <button class="button button--purple cart-login__submit" type="submit">Вхід</button>

      <div class="cart-login__providers">
        <button
          type="button"
          aria-label="Вхід через Facebook"
          @click="message = 'Вхід через Facebook доступний на офіційному сайті.'"
        >
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
            <path d="M14 22v-9h3l.5-3H14V8c0-.9.3-1.5 1.6-1.5H18V3.2c-.4-.1-1.5-.2-2.8-.2C12.4 3 10 4.7 10 7.8V10H7v3h3v9z" />
          </svg>
        </button>
        <button
          type="button"
          aria-label="Вхід через Google"
          @click="message = 'Вхід через Google доступний на офіційному сайті.'"
        >
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21.6 12.2c0-.7-.1-1.4-.2-2H12v3.9h5.4a4.6 4.6 0 0 1-2 3A6 6 0 1 1 12 6c1.5 0 2.8.5 3.8 1.5l2.9-2.9A10 10 0 1 0 12 22c5.7 0 9.6-4 9.6-9.8Z" />
          </svg>
        </button>
      </div>

      <p class="cart-login__help" :class="{ 'cart-login__help--visible': message }">
        <span role="status">{{ message }}</span>
        <a v-if="message && officialSite" :href="officialSite">Перейти на crazyland.ua</a>
      </p>
    </form>
  </UiDialog>
</template>

<style scoped src="./CartLoginDialog.css"></style>
