<template>
  <div class="max-w-4xl mx-auto py-8 px-4">
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-900">Edit Session</h1>
    </div>

    <form @submit.prevent="handleSubmit" class="space-y-6 bg-white p-6 rounded-lg shadow">
      <div v-if="error" class="rounded-md bg-red-50 p-4">
        <p class="text-sm text-red-800">{{ error }}</p>
      </div>

      <!-- Basic Info -->
      <div class="space-y-4">
        <h2 class="text-lg font-semibold">Session Information</h2>

        <div>
          <label class="block text-sm font-medium text-gray-700">Title</label>
          <input v-model="form.title" type="text" required
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Course Code</label>
          <input v-model="form.course_code" type="text" required
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Description</label>
          <textarea v-model="form.description" rows="3"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Location</label>
          <input v-model="form.location" type="text"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Start Time</label>
            <input v-model="form.start_at" type="datetime-local" required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">End Time</label>
            <input v-model="form.end_at" type="datetime-local" required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
          </div>
        </div>
      </div>

      <!-- QR Settings -->
      <div class="space-y-4 border-t pt-6">
        <h2 class="text-lg font-semibold">QR Code Settings</h2>

        <div>
          <label class="block text-sm font-medium text-gray-700">QR Mode</label>
          <select v-model="form.qr_mode" required
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
            <option value="static">Static - QR tidak berubah</option>
            <option value="dynamic">Dynamic - QR refresh otomatis</option>
            <option value="location">Location - Butuh GPS</option>
            <option value="wifi">WiFi - Butuh koneksi WiFi tertentu</option>
            <option value="combined">Combined - Kombinasi semua</option>
          </select>
        </div>

        <!-- Dynamic QR Settings -->
        <div v-if="['dynamic', 'combined'].includes(form.qr_mode)">
          <label class="block text-sm font-medium text-gray-700">QR Refresh Interval (seconds)</label>
          <input v-model.number="form.qr_refresh_interval" type="number" min="30" max="300"
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
          <p class="mt-1 text-sm text-gray-500">QR akan refresh setiap {{ form.qr_refresh_interval }} detik</p>
        </div>

        <!-- Location Settings -->
        <div v-if="['location', 'combined'].includes(form.qr_mode)" class="space-y-4">
          <h3 class="text-md font-medium">Location Settings</h3>
          <div class="grid grid-cols-3 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Latitude</label>
              <input v-model.number="form.location_lat" type="number" step="0.0000001"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="-6.2088" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Longitude</label>
              <input v-model.number="form.location_lng" type="number" step="0.0000001"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="106.8456" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Radius (meters)</label>
              <input v-model.number="form.location_radius" type="number" min="10" max="1000"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>
          </div>
          <button type="button" @click="getCurrentLocation"
            class="text-sm text-indigo-600 hover:text-indigo-500">
            📍 Use My Current Location
          </button>
        </div>

        <!-- WiFi Settings -->
        <div v-if="['wifi', 'combined'].includes(form.qr_mode)" class="space-y-4">
          <h3 class="text-md font-medium">WiFi Settings</h3>
          <div>
            <label class="block text-sm font-medium text-gray-700">Allowed WiFi SSIDs</label>
            <div class="space-y-2">
              <div v-for="(ssid, index) in form.allowed_wifi_ssids" :key="index" class="flex gap-2">
                <input v-model="form.allowed_wifi_ssids[index]" type="text"
                  class="flex-1 px-3 py-2 border border-gray-300 rounded-md" placeholder="WiFi Name" />
                <button type="button" @click="removeWifiSSID(index)"
                  class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">Remove</button>
              </div>
            </div>
            <button type="button" @click="addWifiSSID"
              class="mt-2 text-sm text-indigo-600 hover:text-indigo-500">+ Add WiFi SSID</button>
          </div>
        </div>
      </div>

      <div class="flex gap-4">
        <button type="submit" :disabled="loading"
          class="flex-1 py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md disabled:opacity-50">
          {{ loading ? 'Saving...' : 'Save Changes' }}
        </button>
        <router-link to="/sessions"
          class="py-2 px-4 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md text-center">
          Cancel
        </router-link>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const route = useRoute();

const form = ref({
  title: '',
  description: '',
  course_code: '',
  location: '',
  start_at: '',
  end_at: '',
  qr_mode: 'static',
  qr_refresh_interval: 60,
  location_lat: null,
  location_lng: null,
  location_radius: 50,
  allowed_wifi_ssids: [],
});

const loading = ref(false);
const error = ref('');

onMounted(async () => {
  try {
    const response = await axios.get(`/api/sessions/${route.params.id}`);
    const session = response.data.data;

    form.value = {
      title: session.title,
      description: session.description || '',
      course_code: session.course_code || '',
      location: session.location || '',
      start_at: new Date(session.start_at).toISOString().slice(0, 16),
      end_at: new Date(session.end_at).toISOString().slice(0, 16),
      qr_mode: session.qr_mode || 'static',
      qr_refresh_interval: session.qr_refresh_interval || 60,
      location_lat: session.location_lat,
      location_lng: session.location_lng,
      location_radius: session.location_radius || 50,
      allowed_wifi_ssids: session.allowed_wifi_ssids || [],
    };
  } catch (err) {
    error.value = 'Failed to load session';
  }
});

const getCurrentLocation = () => {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        form.value.location_lat = position.coords.latitude;
        form.value.location_lng = position.coords.longitude;
      },
      () => {
        error.value = 'Unable to get location';
      }
    );
  }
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

    await axios.put(`/api/sessions/${route.params.id}`, form.value);
    router.push({ name: 'sessions.show', params: { id: route.params.id } });
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to update session';
  } finally {
    loading.value = false;
  }
};
</script>
