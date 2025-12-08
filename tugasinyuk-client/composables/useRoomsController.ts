// composables/useRoomsController.ts
import { ref, onMounted } from 'vue'

export const useRoomsController = () => {
  // GANTI useApi() DENGAN useSanctumClient()
  // Client ini otomatis mengurus token & session
  const client = useSanctumClient(); 
  
  const rooms = ref([]); 
  const isLoading = ref(false);
  const joinCode = ref('');
  const newRoomName = ref('');

  const fetchRooms = async () => {
    try {
      // Panggil endpoint /api/rooms
      // Client ini otomatis pakai BaseURL dari nuxt.config.ts
      const response = await client('/api/rooms'); 
      rooms.value = response;
    } catch (error) {
      console.error("Gagal ambil room:", error);
    }
  };

  const handleJoinRoom = async () => {
    if (!joinCode.value) return;
    isLoading.value = true;
    try {
      await client('/api/rooms/join', {
        method: 'POST',
        body: { code: joinCode.value }
      });
      alert('Berhasil bergabung!');
      joinCode.value = '';
      await fetchRooms();
    } catch (error: any) {
      alert(error.response?._data?.message || 'Gagal bergabung.');
    } finally {
      isLoading.value = false;
    }
  };

  const handleCreateRoom = async () => {
    if (!newRoomName.value) return;
    isLoading.value = true;
    try {
      await client('/api/rooms', {
        method: 'POST',
        body: { name: newRoomName.value }
      });
      alert('Ruang berhasil dibuat!');
      newRoomName.value = '';
      await fetchRooms();
    } catch (error: any) {
      alert(error.response?._data?.message || 'Gagal membuat ruang.');
    } finally {
      isLoading.value = false;
    }
  };

  onMounted(() => {
    fetchRooms();
  });

  return {
    rooms, joinCode, newRoomName, isLoading,
    handleJoinRoom, handleCreateRoom
  };
}