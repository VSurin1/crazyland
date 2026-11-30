<script setup>
import { computed, nextTick, ref } from 'vue'
import { getAccount, logIn, logOut, registerAccount } from '../../api/accountApi.js'
import BrandMark from '../BrandMark/BrandMark.vue'
import RegistrationFields from '../RegistrationFields/RegistrationFields.vue'
import PhoneInput from '../ui/PhoneInput/PhoneInput.vue'
import UiDialog from '../ui/UiDialog/UiDialog.vue'

const props = defineProps({
  officialSite: { type: String, default: null },
  privacyPolicy: { type: String, default: null },
  locations: { type: Array, required: true },
  defaultLocation: { type: String, default: null },
})

const minimumPasswordLength = 4
const dialog = ref(null)
const phoneInput = ref(null)
const account = ref(null)
const registering = ref(false)
const passwordVisible = ref(false)
const phone = ref('')
const password = ref('')
const name = ref('')
const email = ref('')
const city = ref('')
const location = ref('')
const consent = ref(false)
const loading = ref(false)
const submitting = ref(false)
const errors = ref({})
const message = ref('')
const externalHelp = ref(false)
const title = computed(() => {
  if (account.value) return 'Особистий кабінет'
  return registering.value ? 'Реєстрація' : 'Вхід в особистий кабінет'
})

async function open() {
  reset()
  dialog.value.open()
  loading.value = true
  try {
    account.value = await getAccount()
  } catch {
    showMessage('Не вдалося перевірити сеанс. Спробуйте ще раз.')
  } finally {
    loading.value = false
  }
}

function close() {
  dialog.value.close()
}

function reset() {
  registering.value = false
  phone.value = ''
  password.value = ''
  name.value = ''
  email.value = ''
  city.value = ''
  location.value = ''
  consent.value = false
  passwordVisible.value = false
  errors.value = {}
  showMessage('')
}

async function changeMode(isRegistration) {
  registering.value = isRegistration
  password.value = ''
  passwordVisible.value = false
  errors.value = {}
  showMessage('')

  if (isRegistration && !location.value) {
    const selected = props.locations.find((center) => center.code === props.defaultLocation) ?? props.locations[0]
    city.value = selected?.city ?? ''
    location.value = selected?.code ?? ''
  }

  await nextTick()
  phoneInput.value?.focus()
}

function showMessage(text, linkToOfficial = false) {
  message.value = text
  externalHelp.value = linkToOfficial
}

function showError(error) {
  errors.value = error.fields ?? {}
  if (error.status === 422 && Object.keys(errors.value).length) {
    showMessage('Перевірте виділені поля.')
  } else if (error.status === 429) {
    showMessage('Забагато спроб. Спробуйте за хвилину.')
  } else {
    showMessage('Не вдалося виконати запит. Спробуйте ще раз.')
  }
}

async function authenticate() {
  if (submitting.value) return

  submitting.value = true
  errors.value = {}
  showMessage('')

  try {
    const credentials = { phone: phone.value, password: password.value }
    account.value = registering.value
      ? await registerAccount({
        ...credentials,
        name: name.value,
        email: email.value,
        location: location.value,
        privacy_accepted: consent.value,
      })
      : await logIn(credentials)
    reset()
  } catch (error) {
    showError(error)
  } finally {
    submitting.value = false
  }
}

async function signOut() {
  if (submitting.value) return

  submitting.value = true
  showMessage('')
  try {
    await logOut()
    account.value = null
    reset()
  } catch (error) {
    showError(error)
  } finally {
    submitting.value = false
  }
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
        <h2 id="cart-login-title">{{ title }}</h2>
      </div>
      <button class="cart-login__icon cart-login__close" type="button" aria-label="Закрити" autofocus @click="close">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="m6 6 12 12M18 6 6 18" />
        </svg>
      </button>
    </div>

    <p v-if="loading" class="cart-login__form" role="status">Завантаження…</p>
    <div v-else-if="account" class="cart-login__form">
      <p class="cart-login__greeting">{{ account.name }}</p>
      <button class="button button--purple cart-login__submit" type="button" :disabled="submitting" @click="signOut">
        Вийти
      </button>
      <p v-if="message" class="cart-login__help cart-login__help--visible" role="status">{{ message }}</p>
    </div>
    <form v-else class="cart-login__form" @submit.prevent="authenticate">
      <div class="cart-login__fields">
        <PhoneInput
          id="cart-login-phone"
          :key="registering"
          ref="phoneInput"
          v-model="phone"
          :error="errors.phone?.[0]"
          @update:model-value="delete errors.phone"
        />
        <RegistrationFields
          v-if="registering"
          v-model:name="name"
          v-model:email="email"
          v-model:city="city"
          v-model:location="location"
          :locations="locations"
          :errors="errors"
        />
        <div>
          <div class="cart-login__password">
            <input
              id="cart-login-password"
              v-model="password"
              :type="passwordVisible ? 'text' : 'password'"
              :placeholder="registering ? `Пароль (від ${minimumPasswordLength} символів)` : 'Пароль'"
              aria-label="Пароль"
              :autocomplete="registering ? 'new-password' : 'current-password'"
              :minlength="registering ? minimumPasswordLength : undefined"
              maxlength="72"
              :aria-invalid="Boolean(errors.password)"
              :aria-describedby="errors.password ? 'cart-login-password-error' : undefined"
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
          <p v-if="errors.password" id="cart-login-password-error" class="field-error">{{ errors.password[0] }}</p>
        </div>

        <div v-if="registering">
          <div class="cart-login__consent">
            <input
              id="registration-consent"
              v-model="consent"
              type="checkbox"
              :aria-invalid="Boolean(errors.privacy_accepted)"
              :aria-describedby="errors.privacy_accepted ? 'registration-consent-error' : undefined"
              required
            />
            <div>
              <label for="registration-consent">Ознайомився з</label>
              <a v-if="privacyPolicy" :href="privacyPolicy" target="_blank" rel="noopener noreferrer">
                політикою конфіденційності
              </a>
              <label v-else for="registration-consent"> політикою конфіденційності</label>
            </div>
          </div>
          <p v-if="errors.privacy_accepted" id="registration-consent-error" class="field-error">{{ errors.privacy_accepted[0] }}</p>
        </div>
      </div>

      <div class="cart-login__links">
        <button type="button" :disabled="submitting" @click="changeMode(!registering)">
          {{ registering ? 'Вхід' : 'Реєстрація' }}
        </button>
        <button
          v-if="!registering"
          type="button"
          @click="showMessage('Для відновлення доступу зверніться до Crazy Land.', true)"
        >Забули пароль?</button>
      </div>

      <button
        class="button button--purple cart-login__submit"
        type="submit"
        :disabled="submitting || (registering && (!locations.length || !privacyPolicy))"
      >{{ submitting ? 'Зачекайте…' : registering ? 'Зареєструватися' : 'Вхід' }}</button>

      <div v-if="!registering" class="cart-login__providers">
        <button
          type="button"
          aria-label="Вхід через Facebook"
          @click="showMessage('Вхід через Facebook доступний на офіційному сайті.', true)"
        >
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
            <path d="M14 22v-9h3l.5-3H14V8c0-.9.3-1.5 1.6-1.5H18V3.2c-.4-.1-1.5-.2-2.8-.2C12.4 3 10 4.7 10 7.8V10H7v3h3v9z" />
          </svg>
        </button>
        <button
          type="button"
          aria-label="Вхід через Google"
          @click="showMessage('Вхід через Google доступний на офіційному сайті.', true)"
        >
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21.6 12.2c0-.7-.1-1.4-.2-2H12v3.9h5.4a4.6 4.6 0 0 1-2 3A6 6 0 1 1 12 6c1.5 0 2.8.5 3.8 1.5l2.9-2.9A10 10 0 1 0 12 22c5.7 0 9.6-4 9.6-9.8Z" />
          </svg>
        </button>
      </div>

      <p v-if="registering && !locations.length" class="field-error">Наразі немає доступних центрів розваг.</p>
      <p v-else-if="registering && !privacyPolicy" class="field-error">Політика конфіденційності наразі недоступна.</p>
      <p class="cart-login__help" :class="{ 'cart-login__help--visible': message }">
        <span role="status">{{ message }}</span>
        <a v-if="externalHelp && officialSite" :href="officialSite">Перейти на crazyland.ua</a>
      </p>
    </form>
  </UiDialog>
</template>

<style scoped src="./CartLoginDialog.css"></style>
