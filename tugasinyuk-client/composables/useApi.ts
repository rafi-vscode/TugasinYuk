// composables/useApi.ts

// Helper untuk mengambil token dari localStorage
// (Kita letakkan di sini agar bisa dipakai di file lain jika perlu)
export const getToken = (): string | null => {
  if (process.client) {
    return localStorage.getItem("token");
  }
  return null;
};

/**
 * Ini adalah "Model" API kita.
 * Ini adalah wrapper $fetch yang OTOMATIS menambahkan token
 * ke setiap request.
 */
export const useApi = () => {
  const config = useRuntimeConfig();
  const API_BASE_URL = config.public.apiBaseUrl;
  const { logout } = useAuth(); // Ambil fungsi logout

  const apiFetch = $fetch.create({
    baseURL: API_BASE_URL,

    // Dijalankan SEBELUM setiap request
    onRequest({ request, options }) {
      const token = getToken();
      if (token) {
        options.headers = options.headers || {};
        // Tambahkan header Authorization
        options.headers.Authorization = `Bearer ${token}`;
        options.headers.Accept = 'application/json';
      }
    },

    // Dijalankan JIKA terjadi error
    async onResponseError({ response }) {
      // Jika error 401 (Unauthorized), berarti token tidak valid
      if (response.status === 401) {
        console.error("Token tidak valid atau kedaluwarsa. Melakukan logout...");
        // Paksa logout
        await logout();
      }
    }
  });

  // Kembalikan instance $fetch yang sudah dimodifikasi
  return apiFetch;
}