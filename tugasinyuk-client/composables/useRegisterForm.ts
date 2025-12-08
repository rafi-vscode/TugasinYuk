// composables/useRegisterForm.ts
import { ref } from 'vue';
// HAPUS baris ini karena file-nya sudah tidak ada:
// import { useAuth } from "~/composables/useAuth"; 

export const useRegisterForm = () => {
  // Ambil fungsi login dari modul baru untuk auto-login setelah daftar
  const { login } = useSanctumAuth();
  
  const form = ref({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
  });
  
  const isLoading = ref(false);
  const errorMessage = ref('');

  const handleRegister = async () => {
    isLoading.value = true;
    errorMessage.value = '';

    try {
        // 1. Request ke API Register Laravel
        // Karena modul sanctum hanya mengurus login/user, register kita fetch manual
        // Pastikan URL ini sesuai dengan routes/api.php Anda
        await $fetch('http://localhost:8000/api/register', {
            method: 'POST',
            body: form.value,
            headers: {
                'Accept': 'application/json'
            }
        });

        // 2. Auto Login setelah Register Sukses
        // Kita gunakan kredensial yang baru dibuat untuk langsung masuk
        await login({
            email: form.value.email,
            password: form.value.password
        });

    } catch (error: any) {
        console.error('Register error:', error);
        errorMessage.value = error.response?._data?.message || 'Gagal Mendaftar.';
    } finally {
        isLoading.value = false;
    }
  };

  return {
    form,
    isLoading,
    errorMessage,
    handleRegister
  };
}