<script setup>
import { computed, nextTick, onMounted, ref } from 'vue'
import { getAccount, logIn, logOut, registerAccount, requestPasswordReset, resetPassword } from '../../api/accountApi.js'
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
const recoveryInput = ref(null)
const account = ref(null)
const mode = ref('login')
const registering = computed(() => mode.value === 'register')
const recovering = computed(() => mode.value === 'recover')
const resetting = computed(() => mode.value === 'reset')
const recoveryForm = computed(() => recovering.value || resetting.value)
const passwordVisible = ref(false)
const phone = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const resetToken = ref('')
const recoveryEmail = ref('')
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
  if (resetting.value) return 'Створення нового пароля'
  if (recovering.value) return 'Відновлення паролю'
  if (account.value) return 'Особистий кабінет'
  return registering.value ? 'Реєстрація' : 'Вхід в особистий кабінет'
})

async function open(resetLink = null) {
  reset()
  if (resetLink) {
    mode.value = 'reset'
    resetToken.value = resetLink.token
    recoveryEmail.value = resetLink.email
  }
  dialog.value.open()
  loading.value = true
  try {
    account.value = await getAccount()
  } catch {
    showMessage('Не вдалося перевірити сеанс. Спробуйте ще раз.')
  } finally {
    loading.value = false
  }

  if (resetting.value) {
    await nextTick()
    recoveryInput.value?.focus()
  }
}

onMounted(() => {
  const prefix = '#reset-password?'
  if (!window.location.hash.startsWith(prefix)) return

  const params = new URLSearchParams(window.location.hash.slice(prefix.length))
  const token = params.get('token')
  const email = params.get('email')
  window.history.replaceState(window.history.state, '', window.location.pathname + window.location.search)

  if (token && email) open({ token, email })
})

function close() {
  dialog.value.close()
}

function reset() {
  mode.value = 'login'
  phone.value = ''
  password.value = ''
  passwordConfirmation.value = ''
  resetToken.value = ''
  recoveryEmail.value = ''
  name.value = ''
  email.value = ''
  city.value = ''
  location.value = ''
  consent.value = false
  passwordVisible.value = false
  errors.value = {}
  showMessage('')
}

async function changeMode(nextMode) {
  mode.value = nextMode
  password.value = ''
  passwordConfirmation.value = ''
  resetToken.value = ''
  passwordVisible.value = false
  errors.value = {}
  showMessage('')

  if (registering.value && !location.value) {
    const selected = props.locations.find((center) => center.code === props.defaultLocation) ?? props.locations[0]
    city.value = selected?.city ?? ''
    location.value = selected?.code ?? ''
  }

  await nextTick()
  if (recovering.value) {
    recoveryInput.value?.focus()
  } else {
    phoneInput.value?.focus()
  }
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

async function submitRecovery() {
  if (submitting.value) return

  submitting.value = true
  errors.value = {}
  showMessage('')

  try {
    if (resetting.value) {
      await resetPassword({
        email: recoveryEmail.value,
        token: resetToken.value,
        password: password.value,
        password_confirmation: passwordConfirmation.value,
      })
      await changeMode('login')
      showMessage('Пароль змінено. Тепер ви можете увійти з новим паролем.')
    } else {
      await requestPasswordReset(recoveryEmail.value)
      showMessage('Якщо ця адреса зареєстрована, на неї надійде лист із посиланням для відновлення пароля.')
    }
  } catch (error) {
    showError(error)
    if (resetting.value && errors.value.token) showMessage(errors.value.token[0])
  } finally {
    submitting.value = false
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
    :class="{ 'cart-login--recovery': recoveryForm }"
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
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" :stroke-width="recoveryForm ? 3.5 : 2" stroke-linecap="round">
          <path d="m6 6 12 12M18 6 6 18" />
        </svg>
      </button>
    </div>

    <p v-if="loading" class="cart-login__form" role="status">Завантаження…</p>
    <div v-else-if="account && !recoveryForm" class="cart-login__form">
      <p class="cart-login__greeting">{{ account.name }}</p>
      <button class="button button--purple cart-login__submit" type="button" :disabled="submitting" @click="signOut">
        Вийти
      </button>
      <p v-if="message" class="cart-login__help cart-login__help--visible" role="status">{{ message }}</p>
    </div>
    <form
      v-else-if="recoveryForm"
      key="recovery"
      class="cart-login__form cart-login__recovery"
      aria-describedby="cart-login-recovery-instructions"
      @submit.prevent="submitRecovery"
    >
      <p id="cart-login-recovery-instructions" class="cart-login__recovery-instructions">
        {{ recovering
          ? 'Введіть email, який ви вказали при реєстрації. Ми надішлемо посилання для відновлення пароля.'
          : 'Введіть і підтвердьте новий пароль для свого облікового запису.' }}
      </p>
      <div class="cart-login__fields">
        <div v-if="recovering">
          <input
            ref="recoveryInput"
            v-model.trim="recoveryEmail"
            type="email"
            autocomplete="email"
            placeholder="Введіть email"
            aria-label="Введіть email"
            :aria-invalid="Boolean(errors.email)"
            :aria-describedby="errors.email ? 'cart-login-recovery-email-error' : undefined"
            maxlength="255"
            required
            @input="delete errors.email; showMessage('')"
          />
          <p v-if="errors.email" id="cart-login-recovery-email-error" class="field-error">{{ errors.email[0] }}</p>
        </div>
        <template v-else>
          <input
            ref="recoveryInput"
            v-model="password"
            type="password"
            autocomplete="new-password"
            :placeholder="`Новий пароль (від ${minimumPasswordLength} символів)`"
            aria-label="Новий пароль"
            :aria-invalid="Boolean(errors.password)"
            :aria-describedby="errors.password ? 'cart-login-reset-error' : undefined"
            :minlength="minimumPasswordLength"
            maxlength="72"
            required
          />
          <input
            v-model="passwordConfirmation"
            type="password"
            autocomplete="new-password"
            placeholder="Повторіть новий пароль"
            aria-label="Повторіть новий пароль"
            :minlength="minimumPasswordLength"
            maxlength="72"
            required
          />
          <p v-if="errors.password" id="cart-login-reset-error" class="field-error">{{ errors.password[0] }}</p>
        </template>
      </div>
      <button class="button button--purple cart-login__submit" type="submit" :disabled="submitting">
        {{ submitting ? 'Зачекайте…' : recovering ? 'Надіслати посилання' : 'Зберегти пароль' }}
      </button>
      <div v-if="resetting && (errors.token || errors.email)" class="cart-login__links">
        <button type="button" @click="changeMode('recover')">Запросити нове посилання</button>
      </div>
      <p class="cart-login__help" :class="{ 'cart-login__help--visible': message }">
        <span role="status">{{ message }}</span>
      </p>
    </form>
    <form v-else key="credentials" class="cart-login__form" @submit.prevent="authenticate">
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
        <button type="button" :disabled="submitting" @click="changeMode(registering ? 'login' : 'register')">
          {{ registering ? 'Вхід' : 'Реєстрація' }}
        </button>
        <button
          v-if="!registering"
          type="button"
          :disabled="submitting"
          @click="changeMode('recover')"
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
