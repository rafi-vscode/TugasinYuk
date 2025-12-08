<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <div>
        <h1 class="text-3xl font-bold text-blue-600">Dashboard</h1>
        <p class="mt-1 text-gray-600" v-if="user">
          Halo, <span class="font-semibold">{{ user.name }}</span>!
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      
      <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
        <h2 class="text-xl font-bold mb-2 text-gray-800">🔑 Gabung Ruang</h2>
        <p class="text-sm text-gray-500 mb-4">Masukkan kode unik ruang yang ingin kamu ikuti.</p>
        
        <form @submit.prevent="handleJoinRoom" class="flex gap-2">
          <input 
            v-model="joinCode"
            type="text" 
            placeholder="Kode Ruang (Contoh: aX9kL2)" 
            class="flex-grow px-4 py-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-300"
            required
          />
          <button 
            type="submit" 
            :disabled="isLoading"
            class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 disabled:bg-gray-400"
          >
            {{ isLoading ? '...' : 'Gabung' }}
          </button>
        </form>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
        <h2 class="text-xl font-bold mb-2 text-gray-800">🏫 Buat Ruang Baru</h2>
        <p class="text-sm text-gray-500 mb-4">Buat ruang untuk projek atau kelasmu.</p>
        
        <form @submit.prevent="handleCreateRoom" class="flex gap-2">
          <input 
            v-model="newRoomName"
            type="text" 
            placeholder="Nama Ruang (Misal: PBO A)" 
            class="flex-grow px-4 py-2 border rounded-lg outline-none focus:ring-2 focus:ring-green-300"
            required
          />
          <button 
            type="submit" 
            :disabled="isLoading"
            class="px-4 py-2 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 disabled:bg-gray-400"
          >
            {{ isLoading ? '...' : 'Buat' }}
          </button>
        </form>
      </div>

    </div>

    <div class="mt-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-4">📚 Ruang Saya</h2>
      
      <div v-if="rooms.length === 0" class="bg-white p-8 rounded-lg shadow-sm text-center border border-dashed border-gray-300">
        <p class="text-gray-500 mb-2">Anda belum mengikuti ruang apapun.</p>
        <p class="text-sm text-gray-400">Silakan buat atau gabung ruang di atas.</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div 
          v-for="room in rooms" 
          :key="room.id"
          class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition cursor-pointer border border-gray-100"
        >
          <div class="flex justify-between items-start mb-4">
            <h3 class="text-lg font-bold text-gray-800 truncate">{{ room.name }}</h3>
            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
              {{ room.owner_id === user.id ? 'Pemilik' : 'Member' }}
            </span>
          </div>
          
          <div class="text-sm text-gray-500 mb-4">
            <p>Kode: <span class="font-mono bg-gray-100 px-1 rounded">{{ room.invite_code }}</span></p>
          </div>

          <button class="w-full mt-2 px-4 py-2 border border-blue-600 text-blue-600 rounded hover:bg-blue-50">
            Masuk Ruang →
          </button>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { useRoomsController } from '~/composables/useRoomsController';

// 1. Ambil Controller (Sekarang sudah aman karena file diatas sudah diperbaiki)
const { 
  rooms, 
  joinCode, 
  newRoomName,
  isLoading, 
  handleJoinRoom, 
  handleCreateRoom 
} = useRoomsController();

// 2. Auth Logic (VERSI BARU)
// JANGAN pakai useAuth() lagi!
const user = useSanctumUser(); 

// 3. Middleware (HAPUS DEFINEPAGEMETA)
// definePageMeta({ middleware: 'auth' }) <-- HAPUS BARIS INI
// Modul otomatis sudah menjaga halaman ini.
</script>