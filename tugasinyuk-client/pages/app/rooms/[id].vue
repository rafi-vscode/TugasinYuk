<template>
  <div class="min-h-screen bg-[#F8FAFC] flex flex-col font-sans text-slate-600">
    
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 px-8 py-4 flex justify-between items-center sticky top-0 z-30">
      <div>
        <h1 class="text-2xl font-bold text-slate-800 flex items-center gap-3">
          🏠 {{ room?.name || 'Loading...' }}
          <span class="text-xs font-mono bg-slate-800 text-white px-3 py-1 rounded-full shadow-sm tracking-wider">
            {{ room?.code || '...' }}
          </span>
        </h1>
        <p class="text-sm text-slate-400 mt-1">{{ room?.description || 'Ruang kolaborasi tim' }}</p>
      </div>

      <div class="flex items-center gap-4">
        <div v-if="amIOwner" class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-bold border border-purple-200 shadow-sm">
          👑 Admin Mode
        </div>
        <div v-else class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold border border-blue-200 shadow-sm">
          👋 Member Mode
        </div>

        <div class="flex items-center -space-x-2 overflow-hidden py-1">
          <div v-for="member in room?.members" :key="member.id" 
               class="inline-block h-8 w-8 rounded-full ring-2 ring-white bg-indigo-500 flex items-center justify-center text-white text-xs font-bold"
               :title="member.name">
            {{ member.name.charAt(0).toUpperCase() }}
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1 p-8 overflow-x-auto">
      
<div v-if="amIOwner" class="mb-10 max-w-2xl mx-auto text-center">
  <button 
    @click="showCreateTaskModal = true"
    class="bg-slate-800 text-white px-6 py-3 rounded-2xl shadow-lg hover:bg-black hover:scale-105 transition-all flex items-center gap-2 mx-auto font-medium text-lg">
    <span>➕ Buat Tugas Baru</span>
  </button>
  <p class="text-slate-400 text-sm mt-2">Upload materi, video, atau PDF untuk anggota tim.</p>
</div>
      
      <div v-else class="mb-8 text-center">
        <span class="bg-white px-4 py-2 rounded-full text-slate-400 text-sm shadow-sm border border-slate-100">
          👆 Geser kartu untuk update status pekerjaan PRIBADI Anda
        </span>
      </div>

      <div v-if="isLoading" class="flex flex-col items-center justify-center py-20 gap-4">
        <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
        <p class="text-slate-400">Menyiapkan papan kerja...</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-6 min-w-[1000px] md:min-w-0 pb-10 items-start">
        
        <div v-for="status in statuses" :key="status.key"
          @dragover.prevent 
          @drop="onDrop($event, status.key)"
          :class="status.bgClass"
          class="rounded-3xl p-5 min-h-[500px] transition-colors duration-300">
          
          <div class="flex items-center justify-between mb-6 px-2">
            <h2 :class="status.textClass" class="font-bold uppercase tracking-widest text-xs flex items-center gap-2">
              <span :class="status.dotClass" class="w-2 h-2 rounded-full"></span> {{ status.label }}
            </h2>
            <span class="bg-white/50 px-2 py-1 rounded-md text-xs font-mono font-bold text-slate-500">
              {{ filterTasksByStatus(status.key).length }}
            </span>
          </div>

          <div class="space-y-4">
            <div v-for="task in filterTasksByStatus(status.key)" :key="task.id"
                 draggable="true" 
                 @dragstart="onDragStart($event, task)"

                 @click="openTaskDetail(task.id)"
                 class="bg-white p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-200 cursor-grab active:cursor-grabbing group border border-slate-100 relative overflow-hidden">
              
              <div v-if="status.key === 'done'" class="absolute inset-0 bg-green-50/30 pointer-events-none"></div>

              <div class="relative z-10">
                <p class="text-slate-700 font-medium leading-relaxed" 
                   :class="{'line-through text-slate-400': status.key === 'done'}">
                  {{ task.title }}
                </p>
                
<div class="mt-4 flex justify-between items-center">
  
  <div class="flex items-center gap-2">
    <div class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center text-[10px] text-slate-500 font-bold border border-slate-200">
      {{ task.creator?.name?.charAt(0) || '?' }}
    </div>
    <span class="text-[10px] text-slate-400">
        Oleh: {{ task.creator?.name }}
    </span>
  </div>
  
  <button 
    v-if="amIOwner" 
    @click.stop="deleteTask(task.id)" 
    class="text-slate-300 hover:text-red-500 transition-all transform hover:scale-110 p-1"
    title="Hapus tugas (Hanya Admin)"
  >
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="3 6 5 6 21 6"></polyline>
        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
        <line x1="10" y1="11" x2="10" y2="17"></line>
        <line x1="14" y1="11" x2="14" y2="17"></line>
      </svg>
  </button>

</div>
              </div>
            </div>
            
            <div v-if="filterTasksByStatus(status.key).length === 0" 
                 class="text-center py-8 border-2 border-dashed border-slate-200 rounded-xl opacity-50">
              <p class="text-xs text-slate-400 font-medium">Kosong</p>
            </div>
          </div>

        </div>

      </div>
</main> 
<CreateTaskModal 
  :show="showCreateTaskModal" 
  :room-id="roomId"
  @close="showCreateTaskModal = false"
  @success="fetchData"
/>
<TaskDetailModal 
      :show="showDetailModal" 
      :task-id="selectedTaskId" 
      @close="showDetailModal = false" 
      @refresh="fetchData"
    />

  </div>
</template>


<script setup lang="ts">
// --- CONFIG STATUS ---
const statuses = [
  { key: 'todo', label: 'To Do', bgClass: 'bg-slate-100', textClass: 'text-slate-500', dotClass: 'bg-slate-400' },
  { key: 'in_progress', label: 'Sedang Dikerjakan', bgClass: 'bg-blue-50', textClass: 'text-blue-500', dotClass: 'bg-blue-500 animate-pulse' },
  { key: 'done', label: 'Selesai', bgClass: 'bg-green-50', textClass: 'text-green-600', dotClass: 'bg-green-500' }
];

const showCreateTaskModal = ref(false);
const route = useRoute();
const client = useSanctumClient();
const user = useSanctumUser<any>();

const roomId = route.params.id;
const room = ref<any>(null);
const tasks = ref<any[]>([]);
const newTaskTitle = ref('');
const isLoading = ref(true);

const amIOwner = computed(() => user.value?.id === room.value?.owner_id);

// --- FETCH DATA ---
const fetchData = async () => {
  try {
    const roomRes: any = await client(`/api/rooms/${roomId}`);
    room.value = roomRes.data;

    // Backend akan mengembalikan field 'my_status' untuk setiap tugas
    const tasksRes: any = await client(`/api/rooms/${roomId}/tasks`);
    tasks.value = tasksRes.data;
  } catch (error) {
    console.error("Gagal ambil data:", error);
    navigateTo('/app');
  } finally {
    isLoading.value = false;
  }
};

// --- HELPER FILTER ---
// Kita filter berdasarkan 'my_status' (Status Personal), bukan status global
const filterTasksByStatus = (statusKey: string) => {
  return tasks.value.filter(t => t.my_status === statusKey);
};

// --- ACTIONS ---
const submitTask = async () => {
  if (!newTaskTitle.value.trim()) return;
  
  try {
    await client(`/api/rooms/${roomId}/tasks`, {
      method: 'POST',
      body: { title: newTaskTitle.value }
    });
    newTaskTitle.value = '';
    await fetchData(); // Refresh data agar semua user dapat update
  } catch (error) {
    alert("Gagal membuat tugas");
  }
};

const deleteTask = async (taskId: number) => {
    if (!confirm("Hapus tugas ini untuk semua orang?")) return;
    try {
        await client(`/api/tasks/${taskId}`, { method: 'DELETE' });
        tasks.value = tasks.value.filter(t => t.id !== taskId);
    } catch (e) { alert('Gagal hapus'); }
};

// --- DRAG & DROP LOGIC ---
const onDragStart = (event: DragEvent, task: any) => {
  if (event.dataTransfer) {
    event.dataTransfer.dropEffect = 'move';
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('taskId', task.id.toString());
  }
};

const onDrop = async (event: DragEvent, newStatus: string) => {
  const taskId = event.dataTransfer?.getData('taskId');
  if (!taskId) return;

  const taskIndex = tasks.value.findIndex(t => t.id == taskId);
  if (taskIndex !== -1) {
    const oldStatus = tasks.value[taskIndex].my_status;
    if (oldStatus === newStatus) return;
    
    // 1. Optimistic UI Update (Ubah tampilan dulu biar cepat)
    tasks.value[taskIndex].my_status = newStatus;

    try {
      // 2. Kirim ke Endpoint STATUS PRIBADI (/status)
      await client(`/api/tasks/${taskId}/status`, {
        method: 'PUT',
        body: { status: newStatus }
      });
    } catch (error) {
      // Kalau gagal, kembalikan ke posisi asal
      tasks.value[taskIndex].my_status = oldStatus;
      console.error("Gagal update status:", error);
      alert("Gagal menyimpan perubahan status");
    }
  }
};

// State untuk Modal
const showDetailModal = ref(false);
const selectedTaskId = ref<number | null>(null);

// Function Buka Modal
const openTaskDetail = (taskId: number) => {
  selectedTaskId.value = taskId;
  showDetailModal.value = true;
};

onMounted(() => {
  fetchData();
});
</script>