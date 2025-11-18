<template>
  <div class="flex items-center justify-center min-h-screen bg-gray-100">
    <form @submit.prevent="handleRegister" class="p-8 bg-white rounded shadow-md w-96">
      <h1 class="text-2xl font-bold mb-4">Registrasi TugasinYuk</h1>

      <div class="mb-4">
        <label for="name" class="block mb-2">Nama</label>
        <input 
          v-model="form.name" 
          type="text" 
          id="name" 
          class="w-full px-3 py-2 border rounded"
          required
        />
      </div>

      <div class="mb-4">
        <label for="email" class="block mb-2">Email</label>
        <input 
          v-model="form.email" 
          type="email" 
          id="email" 
          class="w-full px-3 py-2 border rounded"
          required
        />
      </div>

      <div class="mb-4">
        <label for="password" class="block mb-2">Password</label>
        <input 
          v-model="form.password" 
          type="password" 
          id="password" 
          class="w-full px-3 py-2 border rounded"
          required
        />
      </div>

      <div class="mb-6">
        <label for="password_confirmation" class="block mb-2">Konfirmasi Password</label>
        <input 
          v-model="form.password_confirmation" 
          type="password" 
          id="password_confirmation" 
          class="w-full px-3 py-2 border rounded"
          required
        />
      </div>

      <button
        type="submit"
        class="w-full px-4 py-2 text-white bg-green-600 rounded hover:bg-green-700"
      >
        Register
      </button>

      <p v-if="errorMessage" class="mt-4 text-red-500">
        {{ errorMessage }}
      </p>

      <p class="mt-4 text-center">
        Sudah punya akun?
        <NuxtLink to="/login" class="text-blue-600 hover:underline">Login di sini</NuxtLink>
      </p>
    </form>
  </div>
</template>

<script setup>
// 1. Impor "Controller" kita
import { useRegisterForm } from '~/composables/useRegisterForm';

// 2. Panggil "Controller" untuk mendapatkan state dan fungsi
const { form, errorMessage, handleRegister } = useRegisterForm();

// 3. Konfigurasi halaman
definePageMeta({
  layout: 'guest',
  middleware: 'guest' // Tambahkan middleware 'guest'
});
</script>