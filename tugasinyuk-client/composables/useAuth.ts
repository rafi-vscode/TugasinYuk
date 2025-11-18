// composables/useAuth.ts

import { ref, computed } from 'vue'

// --- HELPERS (Kode Anda sudah bagus) ---
// (Tidak ada 'useState' di sini lagi)

const getToken = (): string | null => {
  if (process.client) {
    return localStorage.getItem("token");
  }
  return null;
};

const setToken = (token: string) => {
  if (process.client) {
    localStorage.setItem("token", token);
  }
};

const removeToken = () => {
  if (process.client) {
    localStorage.removeItem("token");
  }
};

// --- COMPOSABLE UTAMA ---
export const useAuth = () => {
  // --- STATE GLOBAL ---
  // 'user' sekarang dipanggil DI DALAM fungsi. Ini solusinya.
  const user = useState('user', () => null)

  const config = useRuntimeConfig();
  const API_BASE_URL = config.public.apiBaseUrl;

  // Computed property untuk mengecek status login
  const isLoggedIn = computed(() => !!user.value);

  // ===========================
  // REGISTER
  // ===========================
  const register = async (formData: any) => {
    try {
      const response = await $fetch<{ user: any, token: string }>("/register", {
        method: "POST",
        baseURL: API_BASE_URL,
        body: formData,
        headers: { 'Accept': 'application/json' }
      });

      if (response.token) {
        setToken(response.token); // Simpan token
        user.value = response.user; // <-- PENTING: Simpan user ke state
      }
      
      return response.user;
    } catch (error) {
      console.error("[useAuth] register error:", error);
      throw error;
    }
  };

  // ===========================
  // LOGIN
  // ===========================
  const login = async (formData: any) => {
    try {
      const response = await $fetch<{ user: any, token: string }>("/login", {
        method: "POST",
        baseURL: API_BASE_URL,
        body: formData,
        headers: { 'Accept': 'application/json' }
      });

      if (response.token) {
        setToken(response.token); // Simpan token
        user.value = response.user; // <-- PENTING: Simpan user ke state
      }

      return response.user;
    } catch (error) {
      console.error("[useAuth] login error:", error);
      throw error;
    }
  };

  // ===========================
  // FETCH USER
  // ===========================
  const fetchUser = async () => {
    const token = getToken();
    if (!token) {
      return null; // Tidak ada token, tidak perlu fetch
    }

    try {
      const data = await $fetch("/user", {
        method: "GET",
        baseURL: API_BASE_URL,
        headers: {
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`
        }
      });
      
      user.value = data; // <-- PENTING: Simpan user ke state
      return data;
    } catch (error) {
      console.error("[useAuth] fetchUser error:", error);
      removeToken(); // Token tidak valid, hapus saja
      user.value = null; // Set state user ke null
      return null;
    }
  };

  // ===========================
  // LOGOUT (Fungsi Baru)
  // ===========================
  const logout = async () => {
    const token = getToken();
    if (token) {
      try {
        // Beri tahu backend untuk menghapus token (best practice)
        await $fetch("/logout", {
          method: "POST",
          baseURL: API_BASE_URL,
          headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
          }
        });
      } catch (error) {
        console.error("[useAuth] logout error:", error);
      }
    }
    
    // Hapus data di sisi frontend
    removeToken();
    user.value = null;
    
    // Arahkan ke halaman login
    await navigateTo('/login');
  };

  // Expose state dan fungsi
  return { 
    user,        // Data user (state global)
    isLoggedIn,  // Status login (computed)
    register, 
    login, 
    fetchUser,
    logout       // <-- Expose fungsi logout
  };
};