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

      <button type="submit" class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">
        Login
      </button>

      <p class="mt-4 text-center">
        Belum punya akun? 
        <NuxtLink to="/register" class="text-blue-600 hover:underline">Daftar di sini</NuxtLink>
      </p>

      <p v-if="errorMessage" class="mt-4 text-red-500">{{ errorMessage }}</p>
    </form>
  </div>
</template>

<script setup>
// Impor "Controller" kita
import { useLoginForm } from '~/composables/useLoginForm';

// "View" ini hanya perlu memanggil "Controller"
// dan mengambil state + fungsi yang ia butuhkan.
const { form, errorMessage, handleLogin } = useLoginForm();

// Konfigurasi halaman tetap di sini
definePageMeta({
  layout: 'guest',
  middleware: 'guest'
});
</script>