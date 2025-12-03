<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <router-link to="/dashboard" class="text-xl font-bold text-blue-600">GABTA</router-link>
          </div>
          <div class="flex items-center">
            <button @click="handleLogout" class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700">
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 py-6 sm:px-0">
        <div class="flex justify-between items-center mb-6">
          <h1 class="text-3xl font-bold text-gray-900">Daftar Sesi</h1>
          <div class="flex gap-3">
            <select v-model="sortBy" @change="sortSessions" class="px-4 py-2 border border-gray-300 rounded-md">
              <option value="newest">Terbaru</option>
              <option value="oldest">Terlama</option>
              <option value="upcoming">Akan Datang</option>
              <option value="active">Sedang Aktif</option>
            </select>
            <router-link
              v-if="authStore.canManageSessions"
              to="/sessions/create"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
            >
              Buat Sesi Baru
            </router-link>
          </div>
        </div>

        <div v-if="loading" class="text-center py-8">Loading...</div>

        <div v-else class="bg-white shadow overflow-hidden sm:rounded-md">
          <ul class="divide-y divide-gray-200">
            <li v-for="session in sessions" :key="session.id">
              <router-link
                :to="`/sessions/${session.id}`"
                class="block hover:bg-gray-50 p-4"
              >
                <div class="flex items-center justify-between">
                  <div>
                    <h3 class="text-lg font-medium text-gray-900">{{ session.title }}</h3>
                    <p class="text-sm text-gray-500">{{ session.course_code }} - {{ session.location }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                      {{ formatDate(session.start_at) }} - {{ formatTime(session.end_at) }}
                    </p>
                  </div>
                  <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                      View Details
                    </span>
                  </div>
                </div>
              </router-link>
            </li>
          </ul>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { useSessionStore } from '@/stores/session';

const router = useRouter();
const authStore = useAuthStore();
const sessionStore = useSessionStore();

const sessions = ref([]);
const loading = ref(true);
const sortBy = ref('newest');

onMounted(async () => {
  try {
    const response = await sessionStore.fetchSessions();
    sessions.value = response.data;
    sortSessions();
  } catch (error) {
    console.error('Failed to fetch sessions:', error);
  } finally {
    loading.value = false;
  }
});

const sortSessions = () => {
  const now = new Date();

  sessions.value.sort((a, b) => {
    if (sortBy.value === 'newest') {
      return new Date(b.start_at) - new Date(a.start_at);
    } else if (sortBy.value === 'oldest') {
      return new Date(a.start_at) - new Date(b.start_at);
    } else if (sortBy.value === 'upcoming') {
      const aStart = new Date(a.start_at);
      const bStart = new Date(b.start_at);
      if (aStart > now && bStart > now) {
        return aStart - bStart;
      }
      return aStart > now ? -1 : 1;
    } else if (sortBy.value === 'active') {
      const aActive = isActive(a);
      const bActive = isActive(b);
      if (aActive === bActive) return new Date(b.start_at) - new Date(a.start_at);
      return bActive - aActive;
    }
    return 0;
  });
};

const isActive = (session) => {
  const now = new Date();
  const start = new Date(session.start_at);
  const end = session.end_at ? new Date(session.end_at) : null;
  return (session.no_time_limit && now >= start) || (end && now >= start && now <= end);
};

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

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};
</script>
