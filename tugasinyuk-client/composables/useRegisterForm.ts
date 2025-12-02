// composables/useRegisterForm.ts
import { ref } from 'vue'
import { useAuth } from '~/composables/useAuth'

export const useRegisterForm = () => {
  const { register } = useAuth()

  const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
  })

  const errorMessage = ref('')

  const handleRegister = async () => {
    errorMessage.value = ''

    try {
      await register(form.value)
      await navigateTo('/app')

    } catch (error: unknown) {
      console.error('Register error:', error)

      const err: any = error
      const validationErrors = err?.response?.data?.errors

      if (validationErrors) {
        const errorsArray = Object.values(
          validationErrors as Record<string, string[]>
        )

        const firstError =
          errorsArray?.[0]?.[0] || 'Registrasi gagal.'

        errorMessage.value = firstError
      } else {
        errorMessage.value = 'Registrasi gagal. Cek kembali data Anda.'
      }
    }
  }

  return {
    form,
    errorMessage,
    handleRegister,
  }
}
