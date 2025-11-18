// composables/usePersonalTasksController.ts
import { ref, onMounted } from 'vue' // <-- Tambahkan onMounted
import { useApi } from '~/composables/useApi'

// Definisikan tipe data Task
interface Task {
  id: number;
  title: string;
  is_completed: boolean;
}

// Ini adalah "Controller" kita
export const usePersonalTasksController = () => {
  // Ambil "Model" API kita
  const api = useApi();

  // --- STATE ---
  const tasks = ref<Task[]>([]);
  const loading = ref(false);
  const newTaskTitle = ref(''); // <-- DIPINDAHKAN DARI VIEW

  // --- FUNGSI INTERNAL ---

  // 1. Ambil semua tugas
  const fetchTasks = async () => {
    loading.value = true;
    try {
      const response = await api<Task[]>('/api/personal-tasks');
      tasks.value = response;
    } catch (error) {
      console.error("Gagal mengambil tugas:", error);
    } finally {
      loading.value = false;
    }
  };

  // 4. Hapus tugas
  const deleteTask = async (taskId: number) => {
    try {
      await api(`/api/personal-tasks/${taskId}`, {
        method: 'DELETE'
      });
      tasks.value = tasks.value.filter(t => t.id !== taskId);
    } catch (error) {
      console.error("Gagal menghapus tugas:", error);
    }
  };

  // --- FUNGSI YANG DIBERIKAN KE VIEW ---

  // 2. Tambah tugas baru (yang dipanggil dari form)
  const handleAddTask = async () => {
    if (!newTaskTitle.value.trim()) return; // Jangan tambah jika kosong

    try {
      const newTask = await api<Task>('/api/personal-tasks', {
        method: 'POST',
        body: { title: newTaskTitle.value } // Ambil dari state lokal
      });
      tasks.value.unshift(newTask);
      newTaskTitle.value = ''; // Kosongkan input
    } catch (error) {
      console.error("Gagal menambah tugas:", error);
    }
  };

  // 3. Update tugas (tandai selesai/belum)
  const toggleTask = async (task: Task) => {
    try {
      const updatedTask = await api<Task>(`/api/personal-tasks/${task.id}`, {
        method: 'PUT',
        body: { is_completed: !task.is_completed }
      });
      task.is_completed = updatedTask.is_completed;
    } catch (error) {
      console.error("Gagal update tugas:", error);
    }
  };

  // --- LOGIKA SAAT HALAMAN DIBUKA ---
  // Panggil 'fetchTasks' saat controller ini pertama kali digunakan
  onMounted(() => { // <-- DIPINDAHKAN DARI VIEW
    fetchTasks();
  });

  // Berikan state dan fungsi ini ke "View"
  return {
    tasks,
    loading,
    newTaskTitle,  // <-- Berikan state form ke View
    handleAddTask, // <-- Berikan fungsi submit ke View
    toggleTask,
    deleteTask
  };
}