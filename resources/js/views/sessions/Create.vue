<template>
  <div class="w-full py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">Create New Session</h1>
      <p class="text-gray-600 mt-1">Buat sesi perkuliahan baru untuk kelas Anda</p>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6 card">
      <div v-if="error" class="rounded-md bg-red-50 p-4">
        <p class="text-sm text-red-800">{{ error }}</p>
      </div>

      <!-- Class Selection -->
      <div class="space-y-4">
        <h2 class="text-lg font-semibold text-gray-900">Class Information</h2>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Class Name *</label>
          <select v-model="form.class_id" required class="input-field">
            <option value="">Select existing class or create new</option>
            <option v-for="cls in classes" :key="cls.id" :value="cls.id">
              {{ cls.class_name }} ({{ cls.class_code }})
            </option>
            <option value="new">+ Create New Class</option>
          </select>
        </div>

        <!-- New Class Form -->
        <div v-if="form.class_id === 'new'" class="space-y-4 p-4 bg-gray-50 rounded-lg">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Class Code *</label>
            <input v-model="newClass.class_code" type="text" required
              class="input-field" placeholder="e.g., UNIV236007" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Class Name *</label>
            <input v-model="newClass.class_name" type="text" required
              class="input-field" placeholder="e.g., Pemrograman Web A" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea v-model="newClass.description" rows="2"
              class="input-field" placeholder="Deskripsi kelas (opsional)"></textarea>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Session Name *</label>
          <input v-model="form.session_name" type="text" required
            class="input-field" placeholder="e.g., Pertemuan 1, Pertemuan 2" />
          <p class="mt-1 text-sm text-gray-500">Nama sesi untuk pertemuan ini</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
          <textarea v-model="form.description" rows="3"
            class="input-field" placeholder="Deskripsi sesi (opsional)"></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
          <input v-model="form.location" type="text"
            class="input-field" placeholder="e.g., Ruang 301" />
        </div>
      </div>

      <!-- Time Settings -->
      <div class="space-y-4 border-t pt-6">
        <h2 class="text-lg font-semibold text-gray-900">Time Settings</h2>

        <div class="flex items-center gap-2 mb-4">
          <input id="no-time-limit" v-model="form.no_time_limit" type="checkbox"
            class="h-4 w-4 text-blue-600 border-gray-300 rounded" />
          <label for="no-time-limit" class="text-sm font-medium text-gray-700">
            Tanpa batas waktu
          </label>
        </div>

        <div v-if="!form.no_time_limit" class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Start Time *</label>
            <input v-model="form.start_at" type="datetime-local" required class="input-field" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">End Time *</label>
            <input v-model="form.end_at" type="datetime-local" required class="input-field" />
          </div>
        </div>
        <div v-else>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Start Time *</label>
            <input v-model="form.start_at" type="datetime-local" required class="input-field" />
          </div>
        </div>
      </div>

      <!-- QR Settings -->
      <div class="space-y-4 border-t pt-6">
        <h2 class="text-lg font-semibold text-gray-900">QR Code Settings</h2>
        <p class="text-sm text-gray-600">Pilih metode validasi (bisa lebih dari satu)</p>

        <div class="space-y-3">
          <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" value="static" v-model="selectedQrModes"
              class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded" />
            <div class="flex-1">
              <div class="font-medium text-gray-900">Static - QR tidak berubah</div>
              <div class="text-sm text-gray-600">QR code tetap sama</div>
            </div>
          </label>

          <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" value="dynamic" v-model="selectedQrModes"
              class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded" />
            <div class="flex-1">
              <div class="font-medium text-gray-900">Dynamic - QR refresh otomatis</div>
            </div>
          </label>

          <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" value="location" v-model="selectedQrModes"
              class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded" />
            <div class="flex-1">
              <div class="font-medium text-gray-900">Location - Butuh GPS</div>
            </div>
          </label>

          <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" value="wifi" v-model="selectedQrModes"
              class="mt-1 h-4 w-4 text-blue-600 border-gray-300 rounded" />
            <div class="flex-1">
              <div class="font-medium text-gray-900">WiFi - Butuh WiFi tertentu</div>
            </div>
          </label>
        </div>

        <!-- Dynamic QR Settings -->
        <div v-if="selectedQrModes.includes('dynamic')" class="p-4 bg-blue-50 rounded-lg">
          <label class="block text-sm font-medium text-gray-700 mb-2">Refresh Interval (seconds)</label>
          <input v-model.number="form.qr_refresh_interval" type="number" min="30" max="300"
            class="input-field" />
        </div>

        <!-- Location Settings -->
        <div v-if="selectedQrModes.includes('location')" class="p-4 bg-green-50 rounded-lg space-y-4">
          <h3 class="text-md font-medium text-gray-900">Location Settings</h3>

          <div class="flex gap-2">
            <button type="button" @click="getCurrentLocation" :disabled="loadingLocation"
              class="btn-primary">
              {{ loadingLocation ? '📍 Getting...' : '📍 Get Device Location' }}
            </button>
            <button type="button" @click="showManualLocation = !showManualLocation"
              class="btn-outline">
              Manual Input
            </button>
          </div>

          <div v-if="showManualLocation || form.location_lat" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Latitude *</label>
              <input v-model.number="form.location_lat" type="number" step="0.0000001" required
                class="input-field" placeholder="-6.2088" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Longitude *</label>
              <input v-model.number="form.location_lng" type="number" step="0.0000001" required
                class="input-field" placeholder="106.8456" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Radius (meters) *</label>
              <input v-model.number="form.location_radius" type="number" min="10" max="1000" required
                class="input-field" placeholder="50" />
            </div>
          </div>
        </div>

        <!-- WiFi Settings -->
        <div v-if="selectedQrModes.includes('wifi')" class="p-4 bg-purple-50 rounded-lg space-y-4">
          <h3 class="text-md font-medium text-gray-900">WiFi Settings</h3>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Allowed WiFi SSIDs *</label>
            <div class="space-y-2">
              <div v-for="(ssid, index) in form.allowed_wifi_ssids" :key="index" class="flex gap-2">
                <input v-model="form.allowed_wifi_ssids[index]" type="text" required
                  class="flex-1 input-field" placeholder="e.g., UNIV-WiFi" />
                <button type="button" @click="removeWifiSSID(index)"
                  class="btn-danger">Remove</button>
              </div>
            </div>
            <button type="button" @click="addWifiSSID"
              class="mt-2 text-sm text-blue-600 hover:text-blue-700 font-medium">+ Add WiFi</button>
          </div>
        </div>
      </div>

      <div class="flex gap-4 pt-6">
        <button type="submit" :disabled="loading"
          class="flex-1 btn-primary disabled:opacity-50">
          {{ loading ? 'Creating...' : 'Create Session' }}
        </button>
        <router-link to="/sessions"
          class="py-2 px-6 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium text-center">
          Cancel
        </router-link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();

const classes = ref([]);
const selectedQrModes = ref(['static']);
const showManualLocation = ref(false);
const loadingLocation = ref(false);

const form = ref({
  class_id: '',
  session_name: '',
  title: '',
  description: '',
  course_code: '',
  location: '',
  start_at: '',
  end_at: '',
  no_time_limit: false,
  qr_mode: 'static',
  qr_refresh_interval: 60,
  location_lat: null,
  location_lng: null,
  location_radius: 50,
  allowed_wifi_ssids: [],
});

const newClass = ref({
  class_code: '',
  class_name: '',
  description: '',
});

const loading = ref(false);
const error = ref('');

watch(selectedQrModes, (modes) => {
  if (modes.length === 0) {
    form.value.qr_mode = 'static';
    selectedQrModes.value = ['static'];
  } else if (modes.length === 1) {
    form.value.qr_mode = modes[0];
  } else {
    form.value.qr_mode = 'combined';
  }

  if (modes.includes('wifi') && form.value.allowed_wifi_ssids.length === 0) {
    form.value.allowed_wifi_ssids.push('');
  }
});

watch(() => form.value.no_time_limit, (noLimit) => {
  if (noLimit) form.value.end_at = '';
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

const getCurrentLocation = () => {
  if (!navigator.geolocation) {
    error.value = 'Geolocation not supported';
    return;
  }

  loadingLocation.value = true;
  navigator.geolocation.getCurrentPosition(
    (position) => {
      form.value.location_lat = position.coords.latitude;
      form.value.location_lng = position.coords.longitude;
      loadingLocation.value = false;
      showManualLocation.value = true;
    },
    (err) => {
      error.value = 'Unable to get location: ' + err.message;
      loadingLocation.value = false;
    }
  );
};

const addWifiSSID = () => {
  form.value.allowed_wifi_ssids.push('');
};

const removeWifiSSID = (index) => {
  form.value.allowed_wifi_ssids.splice(index, 1);
};

const handleSubmit = async () => {
  try {
    loading.value = true;
    error.value = '';

    let classId = form.value.class_id;
    if (classId === 'new') {
      const classResponse = await axios.post('/api/classes', newClass.value);
      classId = classResponse.data.id;
      await fetchClasses();
    }

    const sessionData = {
      class_id: classId,
      session_name: form.value.session_name,
      title: form.value.title || form.value.session_name,
      description: form.value.description,
      course_code: form.value.course_code,
      location: form.value.location,
      start_at: form.value.start_at,
      end_at: form.value.no_time_limit ? null : form.value.end_at,
      no_time_limit: form.value.no_time_limit,
      qr_mode: form.value.qr_mode,
      qr_refresh_interval: form.value.qr_refresh_interval,
      location_lat: form.value.location_lat,
      location_lng: form.value.location_lng,
      location_radius: form.value.location_radius,
      allowed_wifi_ssids: form.value.allowed_wifi_ssids.filter(s => s.trim() !== ''),
    };

    const response = await axios.post('/api/sessions', sessionData);
    router.push({ name: 'sessions.show', params: { id: response.data.data.id } });
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to create session';
    console.error('Error:', err);
  } finally {
    loading.value = false;
  }
};
</script>
