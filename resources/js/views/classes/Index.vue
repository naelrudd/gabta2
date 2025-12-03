<template>
  <div class="w-full py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">My Classes</h1>
        <p class="text-gray-600 mt-1">Kelola kelas dan sesi perkuliahan Anda</p>
      </div>
      <button @click="showCreateModal = true" class="btn-primary">
        + Create Class
      </button>
    </div>

    <!-- Classes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="classItem in classes"
        :key="classItem.id"
        class="card cursor-pointer hover:shadow-lg transition-shadow"
        @click="toggleClass(classItem.id)"
      >
        <div class="flex justify-between items-start mb-3">
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-gray-900">{{ classItem.class_name }}</h3>
            <p class="text-sm text-gray-600">{{ classItem.class_code }}</p>
          </div>
          <div class="flex gap-2">
            <button @click.stop="editClass(classItem)" class="text-blue-600 hover:text-blue-700">
              ✏️
            </button>
            <button @click.stop="deleteClass(classItem.id)" class="text-red-600 hover:text-red-700">
              🗑️
            </button>
          </div>
        </div>
        <p v-if="classItem.description" class="text-sm text-gray-600 mb-3">
          {{ classItem.description }}
        </p>
        <div class="flex items-center justify-between text-sm">
          <span class="text-gray-600">{{ classItem.sessions_count || 0 }} sessions</span>
          <span class="text-blue-600">{{ expandedClass === classItem.id ? '▲' : '▼' }}</span>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="classes.length === 0" class="text-center py-12">
      <p class="text-gray-500 mb-4">Belum ada kelas yang dibuat</p>
      <button @click="showCreateModal = true" class="btn-primary">
        + Create Your First Class
      </button>
    </div>

    <!-- Expanded Class Sessions -->
    <div v-if="expandedClass && expandedClassData" class="mt-6">
      <div class="card">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold text-gray-900">
            Sessions - {{ expandedClassData.class_name }}
          </h2>
          <router-link :to="{ name: 'sessions.create', query: { class_id: expandedClass } }" class="btn-primary">
            + New Session
          </router-link>
        </div>

        <div v-if="classSessions.length > 0" class="space-y-3">
          <div
            v-for="session in classSessions"
            :key="session.id"
            class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer"
            @click="$router.push({ name: 'sessions.show', params: { id: session.id } })"
          >
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="font-medium text-gray-900">{{ session.session_name || session.title }}</h3>
                <p class="text-sm text-gray-600 mt-1">{{ session.description }}</p>
                <div class="flex gap-4 mt-2 text-sm text-gray-500">
                  <span>📍 {{ session.location || 'No location' }}</span>
                  <span>📅 {{ formatDate(session.start_at) }}</span>
                  <span v-if="!session.no_time_limit">⏰ {{ formatTime(session.start_at) }} - {{ formatTime(session.end_at) }}</span>
                  <span v-else class="text-green-600">♾️ No time limit</span>
                </div>
              </div>
              <span
                :class="[
                  'px-3 py-1 rounded-full text-xs font-medium',
                  getSessionStatusClass(session)
                ]"
              >
                {{ getSessionStatus(session) }}
              </span>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500">
          Belum ada sesi untuk kelas ini
        </div>
      </div>
    </div>

    <!-- Create/Edit Class Modal -->
    <div v-if="showCreateModal || editingClass" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-lg p-6 max-w-md w-full">
        <h2 class="text-xl font-semibold mb-4">{{ editingClass ? 'Edit Class' : 'Create New Class' }}</h2>

        <form @submit.prevent="saveClass" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Class Code *</label>
            <input v-model="classForm.class_code" type="text" required
              class="input-field" placeholder="e.g., UNIV236007" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Class Name *</label>
            <input v-model="classForm.class_name" type="text" required
              class="input-field" placeholder="e.g., Pemrograman Web A" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea v-model="classForm.description" rows="3"
              class="input-field" placeholder="Deskripsi kelas (opsional)"></textarea>
          </div>

          <div v-if="error" class="rounded-md bg-red-50 p-3">
            <p class="text-sm text-red-800">{{ error }}</p>
          </div>

          <div class="flex gap-3">
            <button type="submit" :disabled="loading" class="flex-1 btn-primary disabled:opacity-50">
              {{ loading ? 'Saving...' : (editingClass ? 'Update' : 'Create') }}
            </button>
            <button type="button" @click="closeModal" class="px-6 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium">
              Cancel
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();

const classes = ref([]);
const expandedClass = ref(null);
const classSessions = ref([]);
const showCreateModal = ref(false);
const editingClass = ref(null);
const loading = ref(false);
const error = ref('');

const classForm = ref({
  class_code: '',
  class_name: '',
  description: '',
});

const expandedClassData = computed(() => {
  return classes.value.find(c => c.id === expandedClass.value);
});

onMounted(async () => {
  await fetchClasses();
});

const fetchClasses = async () => {
  try {
    const response = await axios.get('/api/classes');
    classes.value = response.data;
  } catch (err) {
    console.error('Failed to fetch classes:', err);
  }
};

const toggleClass = async (classId) => {
  if (expandedClass.value === classId) {
    expandedClass.value = null;
    classSessions.value = [];
  } else {
    expandedClass.value = classId;
    await fetchClassSessions(classId);
  }
};

const fetchClassSessions = async (classId) => {
  try {
    const response = await axios.get(`/api/classes/${classId}`);
    classSessions.value = response.data.sessions || [];
  } catch (err) {
    console.error('Failed to fetch sessions:', err);
  }
};

const editClass = (classItem) => {
  editingClass.value = classItem;
  classForm.value = {
    class_code: classItem.class_code,
    class_name: classItem.class_name,
    description: classItem.description || '',
  };
};

const closeModal = () => {
  showCreateModal.value = false;
  editingClass.value = null;
  classForm.value = { class_code: '', class_name: '', description: '' };
  error.value = '';
};

const saveClass = async () => {
  try {
    loading.value = true;
    error.value = '';

    if (editingClass.value) {
      await axios.put(`/api/classes/${editingClass.value.id}`, classForm.value);
    } else {
      await axios.post('/api/classes', classForm.value);
    }

    await fetchClasses();
    closeModal();
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to save class';
  } finally {
    loading.value = false;
  }
};

const deleteClass = async (classId) => {
  if (!confirm('Are you sure you want to delete this class? All sessions will also be deleted.')) {
    return;
  }

  try {
    await axios.delete(`/api/classes/${classId}`);
    await fetchClasses();
    if (expandedClass.value === classId) {
      expandedClass.value = null;
      classSessions.value = [];
    }
  } catch (err) {
    alert('Failed to delete class: ' + (err.response?.data?.message || err.message));
  }
};

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
};

const formatTime = (dateString) => {
  return new Date(dateString).toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
  });
};

const getSessionStatus = (session) => {
  const now = new Date();
  const start = new Date(session.start_at);
  const end = session.end_at ? new Date(session.end_at) : null;

  if (session.no_time_limit && now >= start) {
    return 'Active';
  }

  if (end && now < start) {
    return 'Upcoming';
  }

  if (end && now >= start && now <= end) {
    return 'Active';
  }

  return 'Ended';
};

const getSessionStatusClass = (session) => {
  const status = getSessionStatus(session);
  if (status === 'Active') return 'bg-green-100 text-green-800';
  if (status === 'Upcoming') return 'bg-blue-100 text-blue-800';
  return 'bg-gray-100 text-gray-800';
};
</script>
