<template>
  <div>
    <h1 class="text-3xl font-bold text-blue-600">
      Dashboard TugasinYuk
    </h1>
    <p class="mt-4" v-if="user">
      Selamat datang kembali, <span class="font-semibold">{{ user.name }}</span>!
    </p>

    <div class="mt-8 p-6 bg-white rounded-lg shadow-md">
      <h2 class="text-2xl font-semibold mb-4">📝 Tugas Pribadi Saya</h2>

      <form @submit.prevent="handleAddTask" class="flex gap-2 mb-4">
        <input 
          v-model="newTaskTitle"
          type="text" 
          placeholder="Tulis tugas baru..." 
          class="flex-grow px-3 py-2 border rounded"
        />
        <button 
          type="submit" 
          class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
        >
          Tambah
        </button>
      </form>

      <p v-if="loading">Memuat tugas...</p>
      <ul v-else-if="tasks.length > 0" class="space-y-3">
        <li 
          v-for="task in tasks" 
          :key="task.id" 
          class="flex items-center justify-between p-3 bg-gray-50 rounded"
        >
          <div class="flex items-center">
            <input 
              type="checkbox" 
              :checked="task.is_completed"
              @change="() => toggleTask(task)"
              class="h-5 w-5 mr-3 text-blue-600"
            />
            <span :class="{ 'line-through text-gray-400': task.is_completed }">
              {{ task.title }}
            </span>
          </div>
          <button 
            @click="() => deleteTask(task.id)"
            class="px-2 py-1 text-red-500 hover:text-red-700 text-sm"
          >
            Hapus
          </button>
        </li>
      </ul>
      <p v-else class="text-gray-500">Anda belum memiliki tugas pribadi.</p>
    </div>

    <div class="mt-8 p-6 bg-white rounded-lg shadow-md">
      <h2 class="text-2xl font-semibold mb-4">📚 Kelas Saya</h2>
      <p class="text-gray-500">(Fitur daftar kelas/room akan muncul di sini)</p>
    </div>

  </div>
</template>

<script setup>
// --- "View" ini hanya perlu 2 baris logika ---

// 1. Ambil "Controller"
import { usePersonalTasksController } from '~/composables/usePersonalTasksController';

// 2. Ambil semua state & fungsi yang diperlukan
const { 
  tasks, 
  loading, 
  newTaskTitle, 
  handleAddTask, 
  toggleTask, 
  deleteTask 
} = usePersonalTasksController();


// --- Logika otentikasi (wajib ada) ---
const { user } = useAuth();
definePageMeta({
  middleware: 'auth'
});
</script>