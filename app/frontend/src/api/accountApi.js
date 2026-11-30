const accountPath = '/api/account'

async function requestAccount(path = '', options = {}) {
  const response = await fetch(accountPath + path, {
    ...options,
    headers: {
      Accept: 'application/json',
      'Accept-Language': document.documentElement.lang,
      ...options.headers,
    },
  })

  if (response.status === 204) return null

  const payload = await response.json()

  if (!response.ok) {
    const error = new Error('Account request failed')
    error.status = response.status
    error.fields = payload.errors
    throw error
  }

  return payload.data
}

export function getAccount() {
  return requestAccount()
}

async function changeAccount(path, data, retry = true) {
  const token = document.cookie.split('; ').find((cookie) => cookie.startsWith('XSRF-TOKEN='))
  const headers = { 'Content-Type': 'application/json' }

  if (token) headers['X-XSRF-TOKEN'] = decodeURIComponent(token.slice('XSRF-TOKEN='.length))

  try {
    return await requestAccount(path, { method: 'POST', headers, body: JSON.stringify(data) })
  } catch (error) {
    if (retry && error.status === 419) {
      await getAccount()
      return changeAccount(path, data, false)
    }

    throw error
  }
}

export function registerAccount(data) {
  return changeAccount('/register', data)
}

export function logIn(data) {
  return changeAccount('/login', data)
}

export function logOut() {
  return changeAccount('/logout')
}

export function requestPasswordReset(email) {
  return changeAccount('/forgot-password', { email })
}

export function resetPassword(data) {
  return changeAccount('/reset-password', data)
}
