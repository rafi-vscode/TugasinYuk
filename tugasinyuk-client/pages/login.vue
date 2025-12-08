<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <form @submit.prevent="handleLogin" class="p-8 bg-white rounded shadow-md w-96">
      <h1 class="text-2xl font-bold mb-4">Login TugasinYuk</h1>

      <div class="mb-4">
        <label for="email" class="block mb-2">Email</label>
        <input v-model="form.email" type="email" id="email" class="w-full px-3 py-2 border rounded" required />
      </div>

      <div class="mb-4">
        <label for="password" class="block mb-2">Password</label>
        <input v-model="form.password" type="password" id="password" class="w-full px-3 py-2 border rounded" required />
      </div>

      <button type="submit" :disabled="isLoading" class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700 disabled:bg-gray-400">
        {{ isLoading ? 'Loading...' : 'Login' }}
      </button>

      <p v-if="errorMessage" class="mt-4 text-center text-red-500 text-sm">{{ errorMessage }}</p>
    </form>
  </div>
</template>

<script setup lang="ts">
// Import otomatis (tidak perlu import manual)
const { login } = useSanctumAuth();
// PERBAIKAN 1: Jangan pakai kurung kurawal { } untuk user
const user = useSanctumUser(); 

const form = ref({
  email: '',
  password: '',
});

// PERBAIKAN 2: Samakan nama variabel dengan template (errorMessage)
const errorMessage = ref('');
const isLoading = ref(false);

const handleLogin = async () => {
  isLoading.value = true;
  errorMessage.value = ''; // Reset error
  
  try {
    // Modul otomatis handle CSRF & Login
    await login(form.value);
    // Redirect ke /app otomatis terjadi jika sukses (settingan nuxt.config)
    
  } catch (e: any) {
    console.error(e);
    // Tangkap pesan error dari Laravel jika ada
    errorMessage.value = e.response?._data?.message || "Login Gagal / Error 419";
  } finally {
    isLoading.value = false;
  }
};
</script>