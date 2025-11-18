// middleware/auth.ts

export default defineNuxtRouteMiddleware((to, from) => {
  // Ambil status login
  const { isLoggedIn } = useAuth()

  // Cek apakah user BELUM login
  if (!isLoggedIn.value) {

    // Jika belum login, paksa kembali ke halaman login
    return navigateTo('/login')
  }

  // Jika sudah login, biarkan dia masuk ke halaman /app
})