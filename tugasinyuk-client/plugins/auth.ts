// plugins/auth.ts
export default defineNuxtPlugin(async (nuxtApp) => {
  const { fetchUser } = useAuth()

  // Ini akan mengambil token dari localStorage,
  // mem-validasinya ke API, dan mengisi state 'user'
  await fetchUser()
})