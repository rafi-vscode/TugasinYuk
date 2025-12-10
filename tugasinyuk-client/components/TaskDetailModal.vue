<template>
  <div v-if="show" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="close"></div>

    <div class="bg-white rounded-2xl w-full max-w-6xl h-[90vh] shadow-2xl relative z-10 flex overflow-hidden ring-1 ring-slate-900/5">
      
      <div class="flex-1 flex flex-col h-full bg-white overflow-y-auto custom-scrollbar">
        
        <div class="p-8 border-b border-slate-100 sticky top-0 bg-white/95 backdrop-blur z-20">
          <div class="flex items-start justify-between gap-4">
            <div>
              <h2 class="text-3xl font-bold text-slate-800 leading-tight">{{ task?.title }}</h2>
              <div class="flex items-center gap-3 mt-3 text-sm">
                <span class="flex items-center gap-1 text-slate-500 font-medium">
                  <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-xs border border-slate-200">
                    {{ task?.creator?.name?.charAt(0) || 'A' }}
                  </span>
                  {{ task?.creator?.name }}
                </span>
                <span class="text-slate-300">•</span>
                <span class="text-slate-500">{{ formatDate(task?.created_at) }}</span>
              </div>
            </div>
            
            <div v-if="task?.deadline" class="flex flex-col items-end">
              <span class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tenggat Waktu</span>
              <span class="text-red-600 font-bold bg-red-50 px-3 py-1 rounded-lg border border-red-100">
                {{ formatDate(task.deadline) }}
              </span>
            </div>
          </div>
        </div>

        <div class="p-8 space-y-8">
          
          <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed">
            <p v-if="task?.description">{{ task.description }}</p>
            <p v-else class="text-slate-400 italic">Tidak ada instruksi tambahan.</p>
          </div>

          <div v-if="task?.material_url" class="space-y-3">
             <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide flex items-center gap-2">
                📂 Materi Pembelajaran
             </h3>
             <a :href="getFileUrl(task.material_url)" target="_blank" 
                class="group flex items-center p-4 rounded-xl border border-slate-200 hover:border-blue-400 hover:bg-blue-50/50 transition-all cursor-pointer bg-slate-50">
                <div class="w-12 h-12 rounded-lg bg-white flex items-center justify-center shadow-sm text-2xl group-hover:scale-110 transition-transform">
                   {{ getFileIcon(task.material_type) }}
                </div>
                <div class="ml-4">
                   <p class="font-bold text-slate-700 group-hover:text-blue-700 transition-colors">Lampiran Materi</p>
                   <p class="text-xs text-slate-500 uppercase">{{ task.material_type || 'FILE' }}</p>
                </div>
                <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity text-blue-600 font-bold text-sm">
                   Buka ↗
                </div>
             </a>
          </div>

          <div class="pt-8 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
               💬 Komentar Kelas <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full text-xs">{{ comments.length }}</span>
            </h3>
            
            <div class="space-y-4 mb-4 max-h-[300px] overflow-y-auto pr-2">
               <div v-for="chat in comments" :key="chat.id" class="flex gap-3">
                  <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0">
                     {{ chat.user.name.charAt(0) }}
                  </div>
                  <div>
                     <div class="bg-slate-50 px-4 py-2 rounded-2xl rounded-tl-none border border-slate-100 text-sm text-slate-700">
                        <span class="font-bold text-slate-900 text-xs block mb-1">{{ chat.user.name }}</span>
                        {{ chat.message }}
                     </div>
                     <span class="text-[10px] text-slate-400 ml-2">{{ formatDate(chat.created_at) }}</span>
                  </div>
               </div>
            </div>

            <form @submit.prevent="sendComment" class="relative">
               <input v-model="newComment" type="text" placeholder="Tambahkan komentar kelas..." 
                      class="w-full pl-4 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-full text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all">
               <button type="submit" class="absolute right-2 top-1.5 p-1.5 bg-indigo-600 text-white rounded-full hover:bg-indigo-700 transition shadow-sm">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
               </button>
            </form>
          </div>

        </div>
      </div>

      <div class="w-[350px] bg-slate-50 border-l border-slate-200 flex flex-col shadow-xl z-30">
        
        <div class="p-6 flex-1 overflow-y-auto">
          <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white">
              <h3 class="font-bold text-slate-800 text-lg">Tugas Anda</h3>
              <span v-if="mySubmission" class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Diserahkan</span>
              <span v-else class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded">Ditugaskan</span>
            </div>

            <div v-if="mySubmission" class="p-5 text-center">
               <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 text-3xl animate-bounce">
                  🎉
               </div>
               <p class="text-slate-800 font-bold mb-1">Hore! Sudah Selesai</p>
               <p class="text-slate-500 text-xs mb-6">Dikumpulkan pada {{ formatDate(mySubmission.updated_at) }}</p>

               <div class="text-left space-y-3">
                  <div v-if="mySubmission.file_url" class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-3 group hover:border-indigo-300 transition-colors">
                     <div class="text-2xl">📄</div>
                     <div class="overflow-hidden">
                        <p class="text-sm font-bold text-slate-700 truncate">File Tugas Saya</p>
                        <a :href="getFileUrl(mySubmission.file_url)" target="_blank" class="text-xs text-indigo-600 font-bold hover:underline">Download / Lihat</a>
                     </div>
                  </div>

                  <div v-if="mySubmission.link_url" class="p-3 bg-slate-50 border border-slate-200 rounded-xl flex items-center gap-3 group hover:border-indigo-300 transition-colors">
                     <div class="text-2xl">🔗</div>
                     <div class="overflow-hidden">
                        <p class="text-sm font-bold text-slate-700 truncate">Link Tautan</p>
                        <a :href="mySubmission.link_url" target="_blank" class="text-xs text-indigo-600 font-bold hover:underline truncate block">{{ mySubmission.link_url }}</a>
                     </div>
                  </div>
               </div>

<button 
   class="mt-6 text-xs text-slate-400 hover:text-red-500 underline w-full text-center" 
   @click="cancelSubmission"
   :disabled="isSubmitting"
>
   {{ isSubmitting ? 'Memproses...' : 'Batalkan Pengumpulan' }}
</button>
            </div>

            <div v-else class="p-5 space-y-4">
              <form @submit.prevent="submitWork">
                <div class="group relative border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:bg-indigo-50 hover:border-indigo-400 transition-colors cursor-pointer mb-4">
                   <input type="file" @change="handleFile" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
                   <div v-if="formSubmit.file" class="text-indigo-600 font-bold text-sm truncate px-2">
                      {{ formSubmit.file.name }}
                   </div>
                   <div v-else>
                      <div class="text-3xl mb-2 text-slate-300 group-hover:text-indigo-400">☁️</div>
                      <p class="text-sm font-bold text-slate-600">Upload File</p>
                      <p class="text-[10px] text-slate-400">PDF, Word, Gambar</p>
                   </div>
                </div>

                <div class="mb-4">
                   <label class="text-xs font-bold text-slate-500 uppercase mb-1 block">Atau Link (Drive/Youtube)</label>
                   <div class="flex items-center border rounded-lg overflow-hidden focus-within:ring-2 ring-indigo-500/20">
                      <span class="bg-slate-100 px-3 py-2 text-slate-500">🔗</span>
                      <input v-model="formSubmit.link_url" type="url" placeholder="https://..." class="w-full py-2 px-2 text-sm outline-none">
                   </div>
                </div>

                <div class="mb-4">
                   <input v-model="formSubmit.notes" type="text" placeholder="Catatan pribadi (Opsional)..." class="w-full border-b border-slate-200 py-2 text-sm focus:border-indigo-500 outline-none bg-transparent">
                </div>

                <button type="submit" :disabled="isSubmitting" 
                   class="w-full bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                   {{ isSubmitting ? 'Mengirim...' : 'Simpan Tugas' }}
                </button>
              </form>
            </div>
          </div>
        </div>
        
        <div class="p-4 bg-white border-t border-slate-200 text-center text-[10px] text-slate-400">
           TugasinYuk LMS • Deadline Hanyalah Ilusi
        </div>
      </div>

      <button @click="close" class="absolute top-4 right-4 z-50 bg-white/50 backdrop-blur p-2 rounded-full hover:bg-red-500 hover:text-white transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>

    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps(['show', 'taskId']);
const emit = defineEmits(['close', 'refresh']);
const client = useSanctumClient();

const task = ref<any>(null);
const mySubmission = ref<any>(null);
const comments = ref<any[]>([]);
const newComment = ref('');
const isSubmitting = ref(false);

const formSubmit = ref({
  file: null as File | null,
  link_url: '',
  notes: ''
});

// Utilities
const formatDate = (dateString: string) => {
  if (!dateString) return '-';
  return new Date(dateString).toLocaleDateString('id-ID', { 
    day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' 
  });
};

const getFileUrl = (path: string) => {
  if (!path) return '#';
  if (path.startsWith('http')) return path;
  return `http://localhost:8000/storage/${path}`;
};

const getFileIcon = (type: string) => {
  if (!type) return '📄';
  if (type.includes('pdf')) return '📕';
  if (type.includes('word') || type.includes('doc')) return '📝';
  if (type.includes('image') || type.includes('jpg') || type.includes('png')) return '🖼️';
  if (type.includes('video') || type.includes('mp4')) return '🎬';
  return '📁';
};

// Data Loading
watch(() => props.show, async (isOpen) => {
  if (isOpen && props.taskId) {
    console.log("Membuka task ID:", props.taskId); // Cek di console browser
    task.value = null; // Reset dulu biar loading
    await loadDetails(props.taskId);
  }
});

const loadDetails = async (id: number) => {
  try {
    const res: any = await client(`/api/tasks/${id}/details`);
    task.value = res.task;
    mySubmission.value = res.my_submission;
    comments.value = res.task.comments || [];
  } catch (e) { console.error(e); }
};

// Submission Logic
const handleFile = (e: any) => {
  formSubmit.value.file = e.target.files[0];
};

const submitWork = async () => {
  isSubmitting.value = true;
  try {
    const formData = new FormData();
    if (formSubmit.value.file) formData.append('file', formSubmit.value.file);
    if (formSubmit.value.link_url) formData.append('link_url', formSubmit.value.link_url);
    if (formSubmit.value.notes) formData.append('notes', formSubmit.value.notes);
    
    await client(`/api/tasks/${props.taskId}/submit`, {
      method: 'POST',
      body: formData
    });
    
    await loadDetails(props.taskId); // Refresh tampilan agar berubah jadi "Arsip"
    emit('refresh'); // Refresh kanban di luar
  } catch (e) {
    alert('Gagal mengirim tugas. Pastikan ukuran file < 10MB');
  } finally {
    isSubmitting.value = false;
  }
};

const sendComment = async () => {
  if (!newComment.value.trim()) return;
  try {
    const res: any = await client(`/api/tasks/${props.taskId}/comments`, {
      method: 'POST',
      body: { message: newComment.value }
    });
    comments.value.unshift(res); // Tambah chat ke atas
    newComment.value = '';
  } catch (e) { console.error(e); }
};

const cancelSubmission = async () => {
  if (!confirm('Yakin ingin membatalkan pengumpulan? File Anda akan dihapus permanen.')) return;

  isSubmitting.value = true;
  try {
    await client(`/api/tasks/${props.taskId}/submit`, {
      method: 'DELETE',
    });

    alert('Pengumpulan dibatalkan. Silakan upload ulang jika perlu.');
    await loadDetails(props.taskId); // Refresh agar form upload muncul lagi
    emit('refresh'); // Refresh kanban agar status berubah jadi biru (in progress)
  } catch (e) {
    console.error(e);
    alert('Gagal membatalkan pengumpulan.');
  } finally {
    isSubmitting.value = false;
  }
};

const close = () => {
  emit('close');
};
</script>

<style scoped>
/* Custom Scrollbar agar lebih cantik */
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f5f9; 
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1; 
  border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #94a3b8; 
}
</style>