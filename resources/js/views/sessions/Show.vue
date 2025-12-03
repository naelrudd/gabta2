<template>
  <div class="w-full py-8 px-4 sm:px-6 lg:px-8">
    <router-link to="/sessions" class="text-blue-600 hover:text-blue-700 mb-4 inline-flex items-center">
      ← Kembali
    </router-link>

    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-600 border-t-transparent"></div>
      <p class="mt-2 text-gray-600">Loading...</p>
    </div>

    <div v-else-if="session" class="space-y-6">
      <!-- Header -->
      <div class="card">
        <div class="flex justify-between items-start mb-4">
          <div class="flex-1">
            <h1 class="text-3xl font-bold text-gray-900">{{ session.session_name || session.title }}</h1>
            <div class="flex gap-4 mt-4 text-sm text-gray-600">
              <span>📍 {{ session.location || 'No location' }}</span>
              <span>📅 {{ formatDate(session.start_at) }}</span>
              <span v-if="!session.no_time_limit">⏰ {{ formatTime(session.start_at) }} - {{ formatTime(session.end_at) }}</span>
              <span v-else class="text-green-600">♾️ No time limit</span>
            </div>
          </div>
          <span :class="['px-4 py-2 rounded-full text-sm font-medium', getStatusClass()]">
            {{ getStatus() }}
          </span>
        </div>

        <div class="flex gap-2 pt-4 border-t">
          <router-link v-if="canEdit" :to="{ name: 'sessions.edit', params: { id: session.id } }" class="btn-outline">
            Edit Session
          </router-link>
        </div>
      </div>

      <!-- QR Code Section -->
      <div class="flex flex-col gap-6">
        <!-- QR Code Card -->
        <div class="card">
          <h2 class="text-xl font-semibold mb-4 text-center">QR Code Presensi</h2>

          <div class="bg-white border-2 border-gray-200 rounded-lg p-6">
            <div ref="qrCodeContainer" class="flex justify-center mb-4"></div>

            <div class="text-center mb-4">
              <p class="text-sm font-medium text-gray-900 mb-1">Session ID: {{ session.id }}</p>
              <p class="text-xs text-gray-600">QR Mode: {{ session.qr_mode }}</p>

              <div v-if="session.qr_mode === 'dynamic'" class="mt-3 text-xs text-gray-500">
                QR akan refresh otomatis setiap {{ session.qr_refresh_interval }} detik
                <div class="mt-2 text-sm font-medium text-blue-600">
                  Next refresh in: {{ countdown }}s
                </div>
              </div>
            </div>

            <div v-if="session.description" class="mb-4 p-3 bg-gray-50 rounded-lg text-center">
              <p class="text-sm text-gray-600">{{ session.description }}</p>
            </div>

            <div class="flex gap-2">
              <button @click="openQRNewTab" class="flex-1 btn-primary">
                🔍 Open in New Tab
              </button>
              <button v-if="session.qr_mode === 'static'" @click="downloadQR" class="flex-1 btn-outline">
                📥 Download
              </button>
            </div>
          </div>
        </div>

        <!-- Session Info -->
        <div class="card">
          <h2 class="text-xl font-semibold mb-4">Detail Sesi</h2>

          <div class="space-y-4">
            <div v-if="session.class" class="p-3 bg-blue-50 rounded-lg">
              <p class="text-sm text-gray-600">Class</p>
              <p class="font-medium text-gray-900">{{ session.class.class_name }}</p>
              <p class="text-sm text-gray-600">{{ session.class.class_code }}</p>
            </div>

            <div class="p-3 bg-gray-50 rounded-lg">
              <p class="text-sm text-gray-600 mb-2">QR Validation Methods</p>
              <div class="flex flex-wrap gap-2">
                <span v-if="session.qr_mode === 'static' || session.qr_mode === 'combined'"
                  class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                  📱 Static QR
                </span>
                <span v-if="session.qr_mode === 'dynamic' || session.qr_mode === 'combined'"
                  class="px-3 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">
                  🔄 Dynamic QR
                </span>
                <span v-if="session.qr_mode === 'location' || session.qr_mode === 'combined'"
                  class="px-3 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                  📍 Location ({{ session.location_radius }}m radius)
                </span>
                <span v-if="session.qr_mode === 'wifi' || session.qr_mode === 'combined'"
                  class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">
                  📶 WiFi Required
                </span>
              </div>
            </div>

            <div v-if="session.location_lat && session.location_lng" class="p-3 bg-green-50 rounded-lg">
              <p class="text-sm text-gray-600">GPS Location</p>
              <p class="text-xs text-gray-700 mt-1">{{ session.location_lat }}, {{ session.location_lng }}</p>
            </div>

            <div v-if="session.allowed_wifi_ssids && session.allowed_wifi_ssids.length > 0" class="p-3 bg-yellow-50 rounded-lg">
              <p class="text-sm text-gray-600 mb-2">Allowed WiFi Networks</p>
              <div class="space-y-1">
                <p v-for="ssid in session.allowed_wifi_ssids" :key="ssid"
                  class="text-xs bg-white px-2 py-1 rounded">
                  📶 {{ ssid }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="card text-center py-12">
      <p class="text-gray-600">Session not found</p>
      <router-link to="/sessions" class="btn-primary mt-4 inline-block">
        Back to Sessions
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import axios from 'axios';
import QRCode from 'qrcode';

const route = useRoute();
const authStore = useAuthStore();

const session = ref(null);
const loading = ref(true);
const qrCodeContainer = ref(null);
const countdown = ref(0);
let refreshInterval = null;
let countdownInterval = null;

const canEdit = computed(() => {
  return authStore.canManageSessions && session.value?.created_by === authStore.user?.id;
});

onMounted(async () => {
  await fetchSession();
  generateQRCode();

  if (session.value?.qr_mode === 'dynamic') {
    startDynamicRefresh();
  }
});

onUnmounted(() => {
  if (refreshInterval) clearInterval(refreshInterval);
  if (countdownInterval) clearInterval(countdownInterval);
});

const fetchSession = async () => {
  try {
    loading.value = true;
    const response = await axios.get(`/api/sessions/${route.params.id}`);
    session.value = response.data.data;
  } catch (error) {
    console.error('Failed to fetch session:', error);
  } finally {
    loading.value = false;
  }
};

const generateQRCode = async () => {
  if (!session.value || !qrCodeContainer.value) return;

  // Clear existing QR
  qrCodeContainer.value.innerHTML = '';

  // Generate QR data
  const qrData = JSON.stringify({
    session_id: session.value.id,
    token: session.value.qr_token,
    timestamp: Date.now()
  });

  try {
    const canvas = document.createElement('canvas');
    await QRCode.toCanvas(canvas, qrData, {
      width: 280,
      margin: 2,
      color: {
        dark: '#1F2937',
        light: '#FFFFFF'
      }
    });
    qrCodeContainer.value.appendChild(canvas);
  } catch (error) {
    console.error('Failed to generate QR code:', error);
  }
};

const startDynamicRefresh = () => {
  const interval = session.value.qr_refresh_interval || 60;
  countdown.value = interval;

  countdownInterval = setInterval(() => {
    countdown.value--;
    if (countdown.value <= 0) {
      countdown.value = interval;
    }
  }, 1000);

  refreshInterval = setInterval(() => {
    generateQRCode();
  }, interval * 1000);
};

const openQRNewTab = async () => {
  try {
    const qrData = JSON.stringify({
      session_id: session.value.id,
      token: session.value.qr_token,
      timestamp: Date.now()
    });

    const dataUrl = await QRCode.toDataURL(qrData, {
      width: 800,
      margin: 4,
      color: {
        dark: '#000000',
        light: '#FFFFFF'
      }
    });

    const newWindow = window.open('', '_blank');
    if (!newWindow) {
      alert('Please allow pop-ups for this site');
      return;
    }

    const html = `<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR Code - ${session.value.session_name || session.value.title}</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .container {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      text-align: center;
      max-width: 600px;
    }
    h1 {
      color: #1F2937;
      font-size: 28px;
      margin-bottom: 10px;
    }
    .description {
      color: #6B7280;
      font-size: 16px;
      margin-bottom: 30px;
    }
    .qr-image {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      margin: 20px 0;
    }
    .info {
      margin-top: 30px;
      padding-top: 20px;
      border-top: 2px solid #E5E7EB;
    }
    .info p {
      color: #374151;
      margin: 8px 0;
      font-size: 14px;
    }
    .info strong { color: #1F2937; }
    @media print {
      body { background: white; }
      .container { box-shadow: none; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>${session.value.session_name || session.value.title}</h1>
    ${session.value.description ? `<p class="description">${session.value.description}</p>` : ''}
    <img src="${dataUrl}" alt="QR Code" class="qr-image">
    <div class="info">
      <p><strong>Session ID:</strong> ${session.value.id}</p>
      <p><strong>Mode:</strong> ${session.value.qr_mode?.toUpperCase() || 'STATIC'}</p>
      ${session.value.location_lat && session.value.location_lng ? `<p><strong>Lokasi:</strong> ${session.value.location_lat}, ${session.value.location_lng}</p>` : ''}
    </div>
  </div>
</body>
</html>`;

    newWindow.document.open();
    newWindow.document.write(html);
    newWindow.document.close();
  } catch (error) {
    console.error('Failed to open QR in new tab:', error);
    alert('Gagal membuka QR code: ' + error.message);
  }
};

const downloadQR = async () => {
  const qrData = JSON.stringify({
    session_id: session.value.id,
    token: session.value.qr_token,
    timestamp: Date.now()
  });

  try {
    const dataUrl = await QRCode.toDataURL(qrData, {
      width: 800,
      margin: 4
    });

    const link = document.createElement('a');
    link.href = dataUrl;
    link.download = `qr-session-${session.value.id}.png`;
    link.click();
  } catch (error) {
    console.error('Failed to download QR code:', error);
  }
};

const getStatus = () => {
  if (!session.value) return '';

  const now = new Date();
  const start = new Date(session.value.start_at);
  const end = session.value.end_at ? new Date(session.value.end_at) : null;

  if (session.value.no_time_limit && now >= start) {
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

const getStatusClass = () => {
  const status = getStatus();
  if (status === 'Active') return 'bg-green-100 text-green-800';
  if (status === 'Upcoming') return 'bg-blue-100 text-blue-800';
  return 'bg-gray-100 text-gray-800';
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
</script>
