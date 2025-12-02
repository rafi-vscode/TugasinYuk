// composables/useRoomsController.ts
import { ref, onMounted } from 'vue'
import { useApi } from '~/composables/useApi'

// Kita definisikan bentuk data Room agar rapi
interface Room {
  id: number;
  name: string;
  invite_code: string;
  owner_id: number;
}

export const useRoomsController = () => {
  const api = useApi();

  // --- STATE (Data) ---
  const rooms = ref<Room[]>([]); // Daftar kelas saya
  const isLoading = ref(false);  // Loading status
  
  // State untuk Form
  const joinCode = ref('');      // Input kode kelas
  const newRoomName = ref('');   // Input nama kelas baru

  // --- 1. AMBIL DAFTAR KELAS ---
  const fetchRooms = async () => {
    try {
      // Panggil GET /api/rooms
      const response = await api<Room[]>('/api/rooms');
      rooms.value = response;
    } catch (error) {
      console.error("Gagal mengambil kelas:", error);
    }
  };

  // --- 2. GABUNG KELAS ---
  const handleJoinRoom = async () => {
    if (!joinCode.value) return;
    
    isLoading.value = true;
    try {
      // Panggil POST /api/rooms/join
      await api('/api/rooms/join', {
        method: 'POST',
        body: { code: joinCode.value }
      });
      
      alert('Berhasil bergabung!');
      joinCode.value = ''; // Kosongkan input
      await fetchRooms();  // Refresh daftar kelas
      
    } catch (error: any) {
      alert(error.data?.message || 'Gagal bergabung.');
    } finally {
      isLoading.value = false;
    }
  };

  // --- 3. BUAT KELAS BARU ---
  const handleCreateRoom = async () => {
    if (!newRoomName.value) return;

    isLoading.value = true;
    try {
      // Panggil POST /api/rooms
      await api('/api/rooms', {
        method: 'POST',
        body: { name: newRoomName.value }
      });

      alert('Kelas berhasil dibuat!');
      newRoomName.value = ''; // Kosongkan input
      await fetchRooms();     // Refresh daftar kelas
      
    } catch (error: any) {
      alert(error.data?.message || 'Gagal membuat kelas.');
    } finally {
      isLoading.value = false;
    }
  };

  // Otomatis ambil daftar kelas saat halaman dibuka
  onMounted(() => {
    fetchRooms();
  });

  return {
    rooms,
    joinCode,
    newRoomName,
    isLoading,
    handleJoinRoom,
    handleCreateRoom
  };
}