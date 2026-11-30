<script setup>
import { computed, ref, watchEffect } from 'vue'

const props = defineProps({
  id: { type: String, required: true },
  error: { type: String, default: '' },
})

const phone = defineModel({ type: String, required: true })
const input = ref(null)
const touched = ref(false)
const validPhone = /^(?:\+380\d{9}|\+(?!380)[1-9]\d{7,14})$/
const display = computed(() => formatPhone(phone.value))
const localError = computed(() => {
  if (!phone.value) return 'Поле є обов’язковим для заповнення.'
  if (!validPhone.test(phone.value)) return 'Введіть повний номер телефону.'
  return ''
})
const error = computed(() => props.error || (touched.value ? localError.value : ''))

watchEffect(() => {
  input.value?.setCustomValidity(phone.value ? localError.value : '')
})

function formatPhone(value) {
  if (!value.startsWith('+380')) return value

  const digits = value.slice(3)
  const area = digits.slice(0, 3)
  const subscriber = [digits.slice(3, 6), digits.slice(6, 8), digits.slice(8)].filter(Boolean).join(' ')
  return subscriber ? `+38 (${area}) ${subscriber}` : `+38 (${area}`
}

function normalizePhone(raw) {
  const trimmed = raw.trimStart()
  const editingMask = trimmed.startsWith('+38 (')
  const digits = (editingMask ? trimmed.slice(5) : trimmed).replace(/\D/g, '')

  if (!editingMask && trimmed.startsWith('+')) {
    return '+' + digits.slice(0, digits.startsWith('380') ? 12 : 15)
  }

  if (!digits) return ''
  if (!editingMask && /^380\d{9}$/.test(digits)) return '+' + digits
  return '+38' + (digits.startsWith('0') ? digits : '0' + digits).slice(0, 10)
}

function caretAfterDigits(value, digitCount) {
  if (digitCount === 0) return value.startsWith('+') ? 1 : 0
  let remaining = digitCount

  for (const match of value.matchAll(/\d/g)) {
    remaining--
    if (remaining === 0) return match.index + 1
  }

  return value.length
}

function updatePhone(element) {
  const raw = element.value
  const caret = element.selectionStart ?? raw.length
  const nextPhone = normalizePhone(raw)
  const nextDisplay = formatPhone(nextPhone)
  const digitsBeforeCaret = raw.slice(0, caret).replace(/\D/g, '').length
  const insertedDigits = Math.max(0, nextPhone.replace(/\D/g, '').length - raw.replace(/\D/g, '').length)

  phone.value = nextPhone

  if (raw !== nextDisplay) {
    element.value = nextDisplay
    const position = caretAfterDigits(nextDisplay, digitsBeforeCaret + insertedDigits)
    element.setSelectionRange(position, position)
  }
}

function deleteAcrossSeparator(event) {
  if (!event.cancelable || !['deleteContentBackward', 'deleteContentForward'].includes(event.inputType)) return

  const element = event.target
  const start = element.selectionStart
  if (start !== element.selectionEnd || !element.value.startsWith('+38 (')) return

  const backward = event.inputType === 'deleteContentBackward'
  if (backward && start === 5) {
    event.preventDefault()
    return
  }

  const step = backward ? -1 : 1
  let index = backward ? start - 1 : start
  if (/\d/.test(element.value.charAt(index))) return

  while (index >= 5 && index < element.value.length && !/\d/.test(element.value.charAt(index))) {
    index += step
  }

  if (index < 5 || index >= element.value.length) return

  event.preventDefault()
  element.setRangeText('', index, index + 1, 'start')
  updatePhone(element)
}

function focus() {
  input.value?.focus()
}

defineExpose({ focus })
</script>

<template>
  <div class="phone-input">
    <input
      :id="id"
      ref="input"
      :value="display"
      type="tel"
      inputmode="tel"
      placeholder="+38 (___) ___ __ __"
      aria-label="Номер телефону"
      autocomplete="tel"
      maxlength="32"
      :aria-invalid="Boolean(error)"
      :aria-describedby="error ? id + '-error' : undefined"
      required
      @beforeinput="deleteAcrossSeparator"
      @input="updatePhone($event.target)"
      @blur="touched = true"
      @invalid.prevent="touched = true"
    />
    <p v-if="error" :id="id + '-error'" class="field-error">{{ error }}</p>
  </div>
</template>
