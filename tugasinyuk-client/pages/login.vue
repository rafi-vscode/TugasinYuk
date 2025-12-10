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

      <p class="mt-4 text-center text-sm">
        Belum punya akun? 
        <NuxtLink to="/register" class="text-blue-600 hover:underline">Daftar di sini</NuxtLink>
      </p>

      <p v-if="errorMessage" class="mt-4 text-center text-red-500 text-sm">{{ errorMessage }}</p>
    </form>
  </div>
</template>

<script setup lang="ts">
// 1. Definisikan Interface User agar TypeScript tahu ada kolom 'role'
interface User {
  id: number;
  name: string;
  email: string;
  role: string; // <-- Ini penting!
}

const { login } = useSanctumAuth();
const user = useSanctumUser<User>(); // Gunakan tipe data User
const client = useSanctumClient(); // Diperlukan untuk CSRF Cookie

definePageMeta({
  layout: 'guest',
  sanctum: {
    guestOnly: true 
  }
});

const form = ref({
  email: '',
  password: '',
});

const errorMessage = ref('');
const isLoading = ref(false);

const handleLogin = async () => {
  isLoading.value = true;
  errorMessage.value = '';
  
  try {
    // 2. Minta Token CSRF Baru (Wajib untuk mencegah Error 419)
    await client('/sanctum/csrf-cookie');

    // 3. Proses Login
    await login(form.value);
    
    // 4. LOGIKA REDIRECT BERDASARKAN ROLE
    // Kita cek data user yang baru saja login (yang dikirim balik oleh AuthController)
    if (user.value?.role === 'admin') {
        // SKENARIO A: Jika ADMIN -> Lempar ke URL Laravel (Backend)
        // Pastikan port 8000 atau sesuaikan dengan port Laravel kamu
        console.log('User adalah Admin, redirect ke Laravel...');
        window.location.href = 'http://localhost:8000/admin'; 
    } else {
        // SKENARIO B: Jika USER -> Masuk ke Dashboard Nuxt
        console.log('User adalah Member, masuk ke Dashboard...');
        return navigateTo('/app');
    }

  } catch (e: any) {
    console.error(e);
    errorMessage.value = e.response?._data?.message || "Login Gagal / Error 419";
  } finally {
    isLoading.value = false;
  }
};
</script>