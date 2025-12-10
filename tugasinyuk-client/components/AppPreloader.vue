<template>
  <div 
    v-if="show"
    class="fixed inset-0 bg-white z-[9999] flex flex-col items-center justify-center transition-opacity duration-700 ease-out"
    :class="{ 'opacity-0': fadeOut }"
  >
    <img 
      :src="logoImage" 
      alt="Logo TugasinYuk" 
      class="w-74 h-74 object-contain mb-4 pixar-drop" 
    />
    
    <p class="text-blue-600 text-sm font-bold tracking-widest animate-pulse">
      MEMUAT APLIKASI...
    </p>
  </div>
</template>

<script setup lang="ts">
import logoImage from '~/assets/logo.png';

const show = ref(true);
const fadeOut = ref(false);

onMounted(() => {
  // Waktu tunggu total sebelum mulai menghilang (misal 2.5 detik)
  // Sesuaikan agar animasinya sempat selesai
  setTimeout(() => {
    fadeOut.value = true;
    setTimeout(() => {
      show.value = false;
    }, 700);
  }, 2500); 
});
</script>

<style scoped>
/* Class untuk menerapkan animasi */
.pixar-drop {
  /* Nama animasi, durasi, jenis kecepatan, dan 'forwards' agar berhenti di frame terakhir */
  animation: drop-squash-settle 1.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
  /* Mulai dalam keadaan transparan */
  opacity: 0; 
}

/* Definisi Keyframes (Gerakannya) */
@keyframes drop-squash-settle {
  0% {
    opacity: 0;
    /* Mulai dari jauh di atas layar dan agak kecil */
    transform: translateY(-100vh) scale(0.5); 
  }
  
  /* Tahap 1: Jatuh menghantam tanah & Tergencet (Squash) */
  60% {
    opacity: 1;
    /* Posisi sedikit di bawah titik tengah (efek menekan lantai) */
    /* Scale(1.2, 0.8) artinya melebar ke samping, memendek ke bawah (gepeng) */
    transform: translateY(30px) scale(1.2, 0.8); 
  }

  /* Tahap 2: Mantul ke atas (Rebound) */
  80% {
    /* Posisi sedikit di atas titik tengah */
    /* Scale(0.95, 1.05) artinya agak lonjong ke atas (efek melar saat terbang) */
    transform: translateY(-20px) scale(0.95, 1.05);
  }

  /* Tahap 3: Mendarat dan Diam (Settle) */
  100% {
    opacity: 1;
    /* Kembali ke posisi normal dan ukuran normal */
    transform: translateY(0) scale(1); 
  }
}
</style>