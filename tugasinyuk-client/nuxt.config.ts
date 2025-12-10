// nuxt.config.ts
export default defineNuxtConfig({

  ssr: false,
  modules: [
    '@nuxtjs/tailwindcss',
    'nuxt-auth-sanctum' // Aktifkan modulnya
  ],

  sanctum: {
    // URL Backend Laravel
    baseUrl: 'http://localhost:8000', 
    
    // Settingan Endpoint (Sesuai dengan routes/api.php Anda)
    endpoints: {
      csrf: '/sanctum/csrf-cookie', // Endpoint "Salaman"
      login: '/api/login',          // Endpoint Login
      logout: '/api/logout',        // Endpoint Logout
      user: '/api/user',            // Endpoint User Data
    },

    // Redirect Otomatis
    redirect: {
      onLogin: '/app',      // Sukses login -> ke Dashboard
      onLogout: '/login',   // Sukses logout -> ke Login
      onAuthOnly: '/login', // Belum login coba buka dashboard -> tendang ke Login
      onGuestOnly: '/app',  // Sudah login coba buka login -> tendang ke Dashboard
    },
    
    // Konfigurasi Cookie
    globalMiddleware: {
        enabled: true,
    },
  },
  
  // Hapus runtimeConfig manual jika ada, biar tidak bentrok
  devtools: { enabled: true },
})