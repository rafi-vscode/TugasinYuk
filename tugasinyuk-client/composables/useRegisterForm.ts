// composables/useRegisterForm.ts
import { ref } from 'vue'
import { useAuth } from '~/composables/useAuth'

// Ini adalah "Controller" untuk halaman registrasi
export const useRegisterForm = () => {
  // 1. Ambil "Model" (useAuth)
  const { register } = useAuth()

  // 2. State yang dibutuhkan oleh View
  const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
  })
  const errorMessage = ref('')

  // 3. Fungsi yang akan dipanggil oleh View
  const handleRegister = async () => {
    errorMessage.value = ''

    try {
      // Panggil "Model"
      await register(form.value)

      // Jika registrasi berhasil, 'useAuth' akan otomatis login
      // dan mengisi state user. Karena user baru pasti 'user',
      // kita langsung arahkan ke dashboard user.
      await navigateTo('/app')

    } catch (error) {
      console.error('Register error:', error)
      // Tangani error validasi dari Laravel (jika ada)
      if (error.data && error.data.errors) {
        // Ambil pesan error pertama (misal: "email already taken")
        const errors = Object.values(error.data.errors)
        errorMessage.value = errors[0][0] || 'Registrasi gagal.'
      } else {
        errorMessage.value = 'Registrasi gagal. Cek kembali data Anda.'
      }
    }
  }

  // 4. Berikan state dan fungsi ke "View"
  return {
    form,
    errorMessage,
    handleRegister,
  }
}