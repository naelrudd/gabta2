<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <router-link to="/dashboard" class="text-xl font-bold text-blue-600">GABTA</router-link>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Submit Absensi</h1>

        <form @submit.prevent="handleSubmit" class="bg-white shadow-sm rounded-lg p-6 space-y-6">
          <div v-if="success" class="bg-green-50 border border-green-400 text-green-700 px-4 py-3 rounded">
            Absensi berhasil dicatat!
          </div>

          <div v-if="error" class="bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ error }}
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Session ID</label>
            <input
              v-model="form.session_id"
              type="number"
              required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">QR Token</label>
            <input
              v-model="form.qr_token"
              type="text"
              required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            />
          </div>

          <div class="flex justify-end space-x-3">
            <router-link
              to="/dashboard"
              class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"
            >
              Batal
            </router-link>
            <button
              type="submit"
              :disabled="loading"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
            >
              {{ loading ? 'Loading...' : 'Submit Absensi' }}
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useAttendanceStore } from '@/stores/attendance';

const attendanceStore = useAttendanceStore();

const form = ref({
  session_id: '',
  qr_token: '',
  source: 'qr',
});

const loading = ref(false);
const error = ref('');
const success = ref(false);

const handleSubmit = async () => {
  loading.value = true;
  error.value = '';
  success.value = false;

  try {
    await attendanceStore.submitAttendance(form.value);
    success.value = true;
    form.value = { session_id: '', qr_token: '', source: 'qr' };
  } catch (err) {
    error.value = err.response?.data?.message || 'Gagal submit absensi';
  } finally {
    loading.value = false;
  }
};
</script>
