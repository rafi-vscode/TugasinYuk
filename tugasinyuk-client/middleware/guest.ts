// middleware/guest.ts

export default defineNuxtRouteMiddleware((to, from) => {
  // Ambil state user dan status login
  const { isLoggedIn, user } = useAuth()

  // Cek apakah user sudah login
  if (isLoggedIn.value) {

    // Jika sudah login, cek rolenya
    if (user.value?.role === 'admin') {
       // Jika admin, lempar ke dashboard admin
       return navigateTo('/admin')
    } else {
       // Jika user biasa, lempar ke dashboard user
       return navigateTo('/app')
    }
  }

  // Jika belum login, biarkan dia tetap di halaman (login/register)
})