<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <form @submit.prevent="handleRegister" class="p-8 bg-white rounded shadow-md w-96">
      <h1 class="text-2xl font-bold mb-4">Daftar TugasinYuk</h1>

      <div class="mb-4">
        <label class="block mb-2">Nama Lengkap</label>
        <input v-model="form.name" type="text" class="w-full px-3 py-2 border rounded" required />
      </div>

      <div class="mb-4">
        <label class="block mb-2">Email</label>
        <input v-model="form.email" type="email" class="w-full px-3 py-2 border rounded" required />
      </div>

      <div class="mb-4">
        <label class="block mb-2">Password</label>
        <input v-model="form.password" type="password" class="w-full px-3 py-2 border rounded" required />
      </div>

      <div class="mb-4">
        <label class="block mb-2">Konfirmasi Password</label>
        <input v-model="form.password_confirmation" type="password" class="w-full px-3 py-2 border rounded" required />
      </div>

      <button type="submit" :disabled="isLoading" class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700 disabled:bg-gray-400">
        {{ isLoading ? 'Mendaftar...' : 'Daftar' }}
      </button>

      <p class="mt-4 text-center text-sm">
        Sudah punya akun? <NuxtLink to="/login" class="text-blue-600 hover:underline">Login di sini</NuxtLink>
      </p>

      <p v-if="errorMessage" class="mt-4 text-center text-red-500 text-sm">{{ errorMessage }}</p>
    </form>
  </div>
</template>

<script setup lang="ts">
const client = useSanctumClient(); 

definePageMeta({
  layout: 'guest',
  sanctum: {
    guestOnly: true 
  }
});

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const errorMessage = ref('');
const isLoading = ref(false);

const handleRegister = async () => {
  isLoading.value = true;
  errorMessage.value = '';

  try {
    // 1. Minta Cookie
    await client('/sanctum/csrf-cookie'); 

    // 2. Register
    console.log("Mengirim data register...", form.value);
    await client('/register', {
      method: 'POST',
      body: form.value,
    });

    // 3. JIKA SUKSES -> Alert & Pindah ke Login (JANGAN LOGIN OTOMATIS)
    alert('Registrasi Berhasil! Silakan Login dengan email & password Anda.');
    return navigateTo('/login');

  } catch (e: any) {
    console.error("Register Error:", e);
    // Tampilkan error validasi jika ada
    const responseErrors = e.response?._data?.errors;
    if (responseErrors) {
        errorMessage.value = Object.values(responseErrors).flat()[0] as string;
    } else {
        errorMessage.value = e.response?._data?.message || "Gagal Mendaftar.";
    }
  } finally {
    isLoading.value = false;
  }
};
</script>