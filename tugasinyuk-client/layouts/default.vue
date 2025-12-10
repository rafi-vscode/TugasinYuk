<template>
  <div class="min-h-screen bg-[#F8FAFC] font-sans text-slate-600">
    
    <nav class="bg-white border-b border-slate-200 px-6 py-3 sticky top-0 z-40 shadow-sm flex justify-between items-center">
      
      <NuxtLink to="/app" class="flex items-center gap-2 group">
        <img src="~/assets/logo1.png" class="w-8 h-8 object-contain group-hover:scale-110 transition-transform" />
        <span class="font-bold text-xl text-slate-800 tracking-tight">Tugasin<span class="text-indigo-600">Yuk</span></span>
      </NuxtLink>

      <div class="relative" ref="dropdownRef">
        <button @click="toggleDropdown" class="flex items-center gap-3 hover:bg-slate-50 px-2 py-1 rounded-full transition-colors">
          <div class="text-right hidden md:block">
            <p class="text-sm font-bold text-slate-700">{{ user?.name }}</p>
            <p class="text-[10px] text-slate-400 capitalize">{{ user?.role || 'Member' }}</p>
          </div>
          <img 
            :src="userAvatar" 
            class="w-10 h-10 rounded-full border border-slate-200 object-cover shadow-sm"
          />
        </button>

        <div v-if="isDropdownOpen" class="absolute right-0 top-14 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 overflow-hidden animate-fade-in-down">
          <div class="px-4 py-2 border-b border-slate-50 mb-1 md:hidden">
            <p class="font-bold text-slate-800">{{ user?.name }}</p>
          </div>
          
          <button @click="openEditProfile" class="w-full text-left px-4 py-2 text-sm text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition flex items-center gap-2">
            ✏️ Edit Profil
          </button>
          
          <button @click="handleLogout" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition flex items-center gap-2">
            🚪 Logout
          </button>
        </div>
      </div>
    </nav>

    <slot />

    <EditProfileModal :show="showEditModal" @close="showEditModal = false" />

  </div>
</template>

<script setup lang="ts">
import { onClickOutside } from '@vueuse/core'; // Optional: Kalau mau auto close saat klik luar

const { user, logout } = useSanctumAuth();
const router = useRouter();

const isDropdownOpen = ref(false);
const showEditModal = ref(false);
const dropdownRef = ref(null);

// Tutup dropdown kalau klik di luar (Manual logic kalo ga ada vueuse)
onMounted(() => {
  document.addEventListener('click', (e) => {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
      isDropdownOpen.value = false;
    }
  });
});

const userAvatar = computed(() => {
  if (user.value?.avatar_url) {
    return `http://localhost:8000/storage/${user.value.avatar_url}`;
  }
  return `https://ui-avatars.com/api/?name=${encodeURIComponent(user.value?.name || 'User')}&background=random&color=fff`;
});

const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value;
};

const openEditProfile = () => {
  isDropdownOpen.value = false;
  showEditModal.value = true;
};

const handleLogout = async () => {
  if(confirm('Yakin ingin keluar?')) {
    await logout();
    // Redirect otomatis ditangani sanctum config, tapi bisa dipaksa:
    // router.push('/login');
  }
};
</script>

<style>
/* Animasi Dropdown Halus */
.animate-fade-in-down {
  animation: fadeInDown 0.2s ease-out;
}
@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
