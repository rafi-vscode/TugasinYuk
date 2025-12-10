<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="$emit('close')"></div>
    
    <div class="bg-white rounded-2xl w-full max-w-md p-6 relative z-10 shadow-2xl overflow-hidden">
      <h3 class="text-xl font-bold text-slate-800 mb-6 text-center">Edit Profil</h3>
      
      <form @submit.prevent="saveProfile" class="space-y-4">
        
        <div class="flex flex-col items-center mb-6">
          <div class="relative group cursor-pointer" @click="$refs.fileInput.click()">
            <img 
              :src="previewUrl || getAvatarUrl(user?.avatar_url)" 
              class="w-24 h-24 rounded-full object-cover border-4 border-slate-100 group-hover:border-indigo-200 transition-colors"
            />
            <div class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
              <span class="text-white text-xs font-bold">Ubah</span>
            </div>
          </div>
          <input ref="fileInput" type="file" class="hidden" @change="handleFile" accept="image/*">
          <p class="text-xs text-slate-400 mt-2">Klik foto untuk mengganti</p>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label>
          <input v-model="form.name" type="text" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email</label>
          <input v-model="form.email" type="email" class="w-full border rounded-lg p-2.5 text-sm bg-slate-50">
        </div>

        <div class="pt-4 border-t border-slate-100">
          <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ganti Password (Opsional)</label>
          <input v-model="form.password" type="password" placeholder="Password Baru" class="w-full border rounded-lg p-2.5 text-sm mb-2">
          <input v-model="form.password_confirmation" type="password" placeholder="Konfirmasi Password" class="w-full border rounded-lg p-2.5 text-sm">
        </div>

        <div class="flex gap-3 pt-4">
          <button type="button" @click="$emit('close')" class="flex-1 py-2.5 text-slate-600 font-bold hover:bg-slate-50 rounded-xl">Batal</button>
          <button type="submit" :disabled="isLoading" class="flex-1 py-2.5 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-200">
            {{ isLoading ? 'Menyimpan...' : 'Simpan Perubahan' }}
          </button>
        </div>

      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
const props = defineProps(['show']);
const emit = defineEmits(['close', 'refresh']); // Emit refresh untuk update data user di navbar
const { user, refreshIdentity } = useSanctumAuth(); // Gunakan refreshIdentity bawaan Sanctum
const client = useSanctumClient();

const isLoading = ref(false);
const fileInput = ref(null);
const previewUrl = ref(null);

const form = ref({
  name: user.value?.name || '',
  email: user.value?.email || '',
  password: '',
  password_confirmation: '',
  avatar: null
});

// Helper URL Avatar
const getAvatarUrl = (path) => {
  if (!path) return `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name)}&background=random`;
  return `http://localhost:8000/storage/${path}`;
};

const handleFile = (e) => {
  const file = e.target.files[0];
  if (file) {
    form.value.avatar = file;
    previewUrl.value = URL.createObjectURL(file);
  }
};

const saveProfile = async () => {
  isLoading.value = true;
  try {
    const formData = new FormData();
    formData.append('name', form.value.name);
    formData.append('email', form.value.email);
    if (form.value.password) {
      formData.append('password', form.value.password);
      formData.append('password_confirmation', form.value.password_confirmation);
    }
    if (form.value.avatar) {
      formData.append('avatar', form.value.avatar);
    }
    // Trick method spoofing karena HTML Form cuma support POST
    formData.append('_method', 'POST'); 

    await client('/api/profile', {
      method: 'POST',
      body: formData
    });

    // Refresh Data User di Nuxt (PENTING)
    await refreshIdentity();
    
    alert('Profil berhasil diupdate!');
    emit('close');
  } catch (error) {
    console.error(error);
    alert('Gagal update profil. Cek inputan.');
  } finally {
    isLoading.value = false;
  }
};
</script>