<template>
  <div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow-sm">
      <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="text-xl font-bold text-gray-800">
          TugasinYuk (App)
        </div>

        <div class="flex items-center space-x-4">
          <span v-if="user" class="text-gray-700">
            Halo, {{ user.name }}
          </span>
          <button 
            @click="handleLogout" 
            class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
          >
            Logout
          </button>
        </div>
      </nav>
    </header>

    <main class="container mx-auto p-6">
      <slot />
    </main>
  </div>
</template>

<script setup>
const { user, logout } = useAuth();

const handleLogout = async () => {
  await logout();
};
</script>