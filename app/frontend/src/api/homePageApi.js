export async function getHomePage() {
  const response = await fetch('/api/home', {
    headers: { Accept: 'application/json' },
  })

  if (!response.ok) {
    throw new Error(`Failed to load the home page (${response.status})`)
  }

  const { data } = await response.json()
  return data
}
