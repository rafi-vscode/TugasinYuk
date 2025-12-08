<template>
  <div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm">
      <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="text-xl font-bold text-gray-800">
          TugasinYuk
        </div>

      </nav>
    </header>

    <main class="container mx-auto p-6">
      <slot />
    </main>
  </div>
</template>

<script setup lang="ts">
// --- KODE LAMA (HAPUS/GANTI) ---
// const { user, logout } = useAuth(); // <--- INI BIANG KEROKNYA (Sudah tidak ada file-nya)

// --- KODE BARU (PAKAI MODUL) ---
const user = useSanctumUser(); // Ambil data user dari modul
const { logout } = useSanctumAuth(); // Ambil fungsi logout dari modul

const handleLogout = async () => {
  await logout();
  // Tidak perlu redirect manual, nuxt.config.ts yang urus
}
</script>
