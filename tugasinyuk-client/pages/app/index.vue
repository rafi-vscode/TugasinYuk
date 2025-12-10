<template>
  <div class="p-6 max-w-7xl mx-auto">
    
    <div class="mb-10 mt-4">
      <h1 class="text-3xl font-bold text-slate-800">Dashboard</h1>
      <p class="text-slate-500 mt-1">Selamat datang kembali, <span class="font-bold text-indigo-600">{{ user?.name }}</span>! Mau produktif apa hari ini?</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
      
      <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
        
        <h2 class="text-xl font-bold mb-2 text-slate-800 flex items-center gap-2">
          🔑 Gabung Ruang
        </h2>
        <p class="text-sm text-slate-500 mb-6">Punya kode kelas? Masukkan di sini untuk masuk.</p>
        
        <form @submit.prevent="handleJoinRoom" class="flex gap-3">
          <input v-model="joinCode" type="text" placeholder="Kode Ruang (Cth: X9kL2)" 
            class="flex-grow px-4 py-3 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm" required />
          <button type="submit" :disabled="isLoading"
            class="px-6 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-black disabled:bg-slate-400 transition-colors shadow-lg shadow-slate-200">
            {{ isLoading ? '...' : 'Gabung' }}
          </button>
        </form>
      </div>

      <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow relative overflow-hidden group">
        <div class="absolute top-0 right-0 w-24 h-24 bg-green-50 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

        <h2 class="text-xl font-bold mb-2 text-slate-800 flex items-center gap-2">
          🚀 Buat Ruang Baru
        </h2>
        <p class="text-sm text-slate-500 mb-6">Bikin ruang kolaborasi untuk tim atau kelasmu.</p>
        
        <form @submit.prevent="handleCreateRoom" class="flex gap-3">
          <input v-model="newRoomName" type="text" placeholder="Nama Ruang (Misal: Project A)" 
            class="flex-grow px-4 py-3 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-green-500/20 focus:border-green-500 transition-all text-sm" required />
          <button type="submit" :disabled="isLoading"
            class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 disabled:bg-indigo-300 transition-colors shadow-lg shadow-indigo-200">
            {{ isLoading ? '...' : 'Buat' }}
          </button>
        </form>
      </div>
    </div>

    <div>
      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
          📚 Ruang Saya
        </h2>
        <button @click="fetchRooms" class="text-sm text-indigo-600 hover:underline">🔄 Refresh</button>
      </div>
      
      <div v-if="rooms.length === 0 && !isLoading" class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-10 text-center">
        <div class="text-4xl mb-4">📭</div>
        <p class="text-slate-600 font-medium">Belum ada ruangan.</p>
        <p class="text-sm text-slate-400">Silakan buat atau gabung ruang di atas.</p>
      </div>

      <div v-else-if="isLoading && rooms.length === 0" class="text-center py-10 text-slate-400">
        Memuat ruangan...
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="room in rooms" 
          :key="room.id"
          class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-slate-100 flex flex-col justify-between group"
        >
          <div>
            <div class="flex justify-between items-start mb-4">
              <div class="w-10 h-10 rounded-lg flex items-center justify-center text-lg font-bold text-white shadow-sm"
                   :class="getRandomColor(room.id)">
                {{ room.name.charAt(0).toUpperCase() }}
              </div>
              
              <span v-if="room.owner_id === user?.id" class="bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-wider">
                👑 Pemilik
              </span>
              <span v-else class="bg-slate-100 text-slate-600 border border-slate-200 text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-wider">
                👋 Anggota
              </span>
            </div>
            
            <h3 class="text-lg font-bold text-slate-800 mb-1 truncate group-hover:text-indigo-600 transition-colors">{{ room.name }}</h3>
            <p class="text-xs text-slate-400 font-mono mb-6 bg-slate-50 inline-block px-2 py-1 rounded">
              KODE: {{ room.code }}
            </p>
          </div>

          <NuxtLink 
            :to="`/app/rooms/${room.id}`"
            class="block w-full text-center px-4 py-2.5 bg-slate-50 text-slate-600 font-bold text-sm rounded-xl hover:bg-slate-800 hover:text-white transition-all"
          >
            Masuk Ruang →
          </NuxtLink>

        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
// --- LOGIC (Digabung disini agar tidak error) ---
const client = useSanctumClient();
const user = useSanctumUser<any>();

const rooms = ref<any[]>([]);
const joinCode = ref('');
const newRoomName = ref('');
const isLoading = ref(false);

// Helper warna acak untuk icon ruangan
const getRandomColor = (id: number) => {
  const colors = ['bg-red-500', 'bg-blue-500', 'bg-green-500', 'bg-yellow-500', 'bg-purple-500', 'bg-pink-500'];
  return colors[id % colors.length];
};

const fetchRooms = async () => {
  isLoading.value = true;
  try {
    const response: any = await client('/api/rooms'); // Pastikan endpoint ini benar di backend
    rooms.value = response.data || response;
  } catch (error) {
    console.error("Gagal ambil room", error);
  } finally {
    isLoading.value = false;
  }
};

const handleCreateRoom = async () => {
  if (!newRoomName.value.trim()) return;
  isLoading.value = true;
  try {
    await client('/api/rooms', {
      method: 'POST',
      body: { name: newRoomName.value }
    });
    newRoomName.value = '';
    await fetchRooms();
    alert('Ruang berhasil dibuat!');
  } catch (error) {
    alert('Gagal membuat ruang.');
  } finally {
    isLoading.value = false;
  }
};

const handleJoinRoom = async () => {
  if (!joinCode.value.trim()) return;
  isLoading.value = true;
  try {
    await client('/api/rooms/join', {
      method: 'POST',
      body: { code: joinCode.value }
    });
    joinCode.value = '';
    await fetchRooms();
    alert('Berhasil bergabung ke ruang!');
  } catch (error: any) {
    alert(error.response?._data?.message || 'Kode ruang tidak ditemukan.');
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchRooms();
});
</script>