<template>
  <div>
    <h1 class="text-3xl font-bold text-red-600">
      Dashboard ADMIN
    </h1>
    <p>Halaman ini hanya untuk admin.</p>
  </div>
</template>

<script setup>
// Terapkan middleware 'admin' (yang akan kita buat)
definePageMeta({
  middleware: 'admin'
});
</script>