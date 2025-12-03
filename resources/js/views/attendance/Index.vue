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

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Riwayat Absensi</h1>

        <div v-if="loading" class="text-center py-8">Loading...</div>

        <div v-else class="bg-white shadow overflow-hidden sm:rounded-md">
          <ul class="divide-y divide-gray-200">
            <li v-for="attendance in attendances" :key="attendance.id" class="p-4">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-medium text-gray-900">{{ attendance.session?.title }}</h3>
                  <p class="text-sm text-gray-500">
                    {{ formatDate(attendance.checkin_at) }} - {{ formatTime(attendance.checkin_at) }}
                  </p>
                </div>
                <div>
                  <span
                    :class="[
                      'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium',
                      attendance.status === 'present' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
                    ]"
                  >
                    {{ attendance.status === 'present' ? 'Hadir' : 'Terlambat' }}
                  </span>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useAuthStore } from '@/stores/auth';
import { useAttendanceStore } from '@/stores/attendance';

const authStore = useAuthStore();
const attendanceStore = useAttendanceStore();

const attendances = ref([]);
const loading = ref(true);

onMounted(async () => {
  try {
    const response = await attendanceStore.fetchUserAttendances(authStore.user.id);
    attendances.value = response.data;
  } catch (error) {
    console.error('Failed to fetch attendances:', error);
  } finally {
    loading.value = false;
  }
});

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  });
};

const formatTime = (date) => {
  return new Date(date).toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
  });
};
</script>
