<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="$emit('close')"></div>
    
    <div class="bg-white rounded-xl w-full max-w-lg p-6 relative z-10 shadow-2xl">
      <h3 class="text-xl font-bold text-slate-800 mb-4">✨ Buat Tugas Baru</h3>
      
      <form @submit.prevent="submit" class="space-y-4">
        
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Judul Tugas</label>
          <input v-model="form.title" type="text" class="w-full border rounded-lg p-2" placeholder="Contoh: Modul 1 - Matematika" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi / Instruksi</label>
          <textarea v-model="form.description" rows="3" class="w-full border rounded-lg p-2" placeholder="Jelaskan apa yang harus dikerjakan..."></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">📅 Deadline</label>
            <input v-model="form.deadline" type="datetime-local" class="w-full border rounded-lg p-2 text-sm">
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">📂 Materi (PDF/Video/Img)</label>
            <input type="file" @change="handleFile" class="w-full text-sm text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          </div>
        </div>

        <div class="flex justify-end gap-2 pt-4 border-t">
          <button type="button" @click="$emit('close')" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
          <button type="submit" :disabled="isLoading" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-400 flex items-center gap-2">
            <span v-if="isLoading" class="animate-spin h-4 w-4 border-2 border-white border-t-transparent rounded-full"></span>
            {{ isLoading ? 'Mengupload...' : 'Buat Tugas' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps(['show', 'roomId']);
const emit = defineEmits(['close', 'success']);
const client = useSanctumClient();

const isLoading = ref(false);
const form = ref({
  title: '',
  description: '',
  deadline: '',
  material: null as File | null
});

const handleFile = (event: any) => {
  form.value.material = event.target.files[0];
};

const submit = async () => {
  if (!form.value.title) return;
  isLoading.value = true;

  try {
    // Gunakan FormData karena ada upload file
    const formData = new FormData();
    formData.append('title', form.value.title);
    if (form.value.description) formData.append('description', form.value.description);
    if (form.value.deadline) formData.append('deadline', form.value.deadline);
    if (form.value.material) formData.append('material', form.value.material);

    await client(`/api/rooms/${props.roomId}/tasks`, {
      method: 'POST',
      body: formData
    });

    // Reset Form
    form.value = { title: '', description: '', deadline: '', material: null };
    emit('success');
    emit('close');
    alert('Tugas berhasil dibuat!');
  } catch (error) {
    console.error(error);
    alert('Gagal membuat tugas.');
  } finally {
    isLoading.value = false;
  }
};
</script>