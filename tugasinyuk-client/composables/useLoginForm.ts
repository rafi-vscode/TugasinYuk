// composables/useLoginForm.ts
import { ref } from 'vue'
import { useAuth } from '~/composables/useAuth'

// Ini adalah "Controller" kita
export const useLoginForm = () => {
  // Ambil "Model" (useAuth)
  const { login, user } = useAuth()

  // State yang dibutuhkan oleh View
  const form = ref({
    email: '',
    password: '',
  })
  const errorMessage = ref('')

  // Fungsi yang akan dipanggil oleh View
  const handleLogin = async () => {
    errorMessage.value = ''

    try {
      // 1. Panggil "Model"
      await login(form.value)

      // 2. Tentukan logika redirect berdasarkan data dari "Model"
      if (user.value) {
        if (user.value.role === 'admin') {
          await navigateTo('/admin')
        } else {
          await navigateTo('/app')
        }
      } else {
        errorMessage.value = 'Gagal memverifikasi data pengguna.'
      }

    } catch (error) {
      console.error('Gagal login:', error)
      errorMessage.value = 'Email atau password salah.'
    }
  }

  // "Controller" ini memberikan data (state) dan fungsi (methods) ke "View"
  return {
    form,
    errorMessage,
    handleLogin,
  }
}