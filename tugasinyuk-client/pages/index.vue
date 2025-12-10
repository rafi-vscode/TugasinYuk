<template>
  <div>
    <AppPreloader />
    <header class="fixed w-full bg-white shadow-sm z-10">
      <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="text-2xl font-bold text-gray-800">
          TugasinYuk
        </div>

        <div class="space-x-4">
          <NuxtLink 
            to="/login" 
            class="px-5 py-2 text-gray-700 hover:text-blue-600 transition-colors"
          >
            Login
          </NuxtLink>
          <NuxtLink 
            to="/register" 
            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
          >
            Registrasi
          </NuxtLink>
        </div>
      </nav>
    </header>

    <main class="pt-32 pb-20"> <section class="container mx-auto px-6 text-center">
        <h1 class="text-5xl font-extrabold text-gray-900 mb-6">
          Semua tugas, semua grup, dalam satu tempat.
        </h1>
        <p class="text-xl text-gray-600 mb-10 max-w-3xl mx-auto">
          TugasinYuk adalah cara termudah bagi mahasiswa untuk mengelola tugas pribadi dan berkolaborasi dalam tugas kelompok, semuanya dalam satu aplikasi.
        </p>

        <NuxtLink 
          to="/register" 
          class="px-8 py-4 bg-blue-600 text-white text-lg font-semibold rounded-lg hover:bg-blue-700 transition-colors"
        >
          Mulai Gratis Sekarang
        </NuxtLink>
      </section>
    </main>

    <section class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Fitur Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

          <div class="p-6 bg-gray-50 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-2">Kolaborasi via Room</h3>
            <p class="text-gray-600">Buat 'Room' untuk setiap mata kuliah atau kelompok belajar. Undang teman dan kelola tugas bersama.</p>
          </div>

          <div class="p-6 bg-gray-50 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-2">Pelacakan Progres Pribadi</h3>
            <p class="text-gray-600">Setiap anggota bisa menandai tugas "selesai" untuk dirinya sendiri tanpa mengganggu progres orang lain.</p>
          </div>

          <div class="p-6 bg-gray-50 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-2">Pengingat Deadline</h3>
            <p class="text-gray-600">Dapatkan notifikasi otomatis H-1 atau H-2 sebelum deadline tugas agar tidak ada yang terlewat.</p>
          </div>

        </div>
      </div>
    </section>

    <footer class="py-8 bg-gray-800 text-gray-400 text-center">
      <div class="container mx-auto px-6">
        <p>&copy; {{ new Date().getFullYear() }} TugasinYuk. Semua hak cipta dilindungi.</p>
      </div>
    </footer>

  </div>
</template>

<script setup lang="ts">
// Memberitahu Nuxt untuk menggunakan layout 'guest'
// DAN memberitahu Sanctum Module bahwa halaman ini harus dikecualikan dari penguncian
definePageMeta({
  layout: 'guest',
  sanctum: {
    excluded: true // PENTING: Membuat halaman ini bisa diakses publik
  }
});
</script>