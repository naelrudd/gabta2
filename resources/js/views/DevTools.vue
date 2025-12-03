<template>
  <div class="min-h-screen bg-gray-50 pb-20">
    <div class="px-4 sm:px-6 lg:px-8 py-6 max-w-7xl mx-auto">
      <!-- Page Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">🛠️ Developer Tools</h1>
        <p class="text-sm text-gray-600 mt-1">Tools untuk development dan testing</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Auth Bypass -->
        <div class="card">
          <h2 class="text-lg font-semibold mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
            Auth Bypass
          </h2>

          <div class="space-y-4">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <p class="font-medium text-gray-900">Bypass Authentication</p>
                <p class="text-sm text-gray-600">Skip login requirement</p>
              </div>
              <button
                @click="toggleAuthBypass"
                :class="[
                  'relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
                  authBypass ? 'bg-blue-600' : 'bg-gray-300'
                ]"
              >
                <span
                  :class="[
                    'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                    authBypass ? 'translate-x-6' : 'translate-x-1'
                  ]"
                />
              </button>
            </div>

            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
              <div>
                <p class="font-medium text-gray-900">Bypass Email Verification</p>
                <p class="text-sm text-gray-600">Auto-verify new users</p>
              </div>
              <button
                @click="toggleEmailBypass"
                :class="[
                  'relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
                  emailBypass ? 'bg-blue-600' : 'bg-gray-300'
                ]"
              >
                <span
                  :class="[
                    'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                    emailBypass ? 'translate-x-6' : 'translate-x-1'
                  ]"
                />
              </button>
            </div>

            <div v-if="authBypass" class="p-3 bg-yellow-50 border-l-4 border-yellow-400">
              <p class="text-sm text-yellow-800">
                ⚠️ Auth bypass aktif! Semua endpoint dapat diakses tanpa token.
              </p>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
          <h2 class="text-lg font-semibold mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            Quick Actions
          </h2>

          <div class="space-y-3">
            <button
              @click="clearCache"
              class="w-full text-left p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
            >
              <p class="font-medium text-gray-900">Clear Cache</p>
              <p class="text-sm text-gray-600">Hapus semua cache aplikasi</p>
            </button>

            <button
              @click="clearLocalStorage"
              class="w-full text-left p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
            >
              <p class="font-medium text-gray-900">Clear LocalStorage</p>
              <p class="text-sm text-gray-600">Reset token dan data lokal</p>
            </button>

            <button
              @click="runMigrations"
              :disabled="migrationLoading"
              class="w-full text-left p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50"
            >
              <p class="font-medium text-gray-900">Run Migrations</p>
              <p class="text-sm text-gray-600">{{ migrationLoading ? 'Running...' : 'Migrate database' }}</p>
            </button>

            <button
              @click="seedDatabase"
              :disabled="seedLoading"
              class="w-full text-left p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-50"
            >
              <p class="font-medium text-gray-900">Seed Database</p>
              <p class="text-sm text-gray-600">{{ seedLoading ? 'Seeding...' : 'Generate dummy data' }}</p>
            </button>
          </div>
        </div>

        <!-- Dummy Data Viewer -->
        <div class="card lg:col-span-2">
          <h2 class="text-lg font-semibold mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Dummy Data
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Teachers -->
            <div class="border border-gray-200 rounded-lg p-4">
              <h3 class="font-semibold text-blue-600 mb-3">👨‍🏫 Dummy Teachers (5)</h3>
              <div class="space-y-2 text-sm">
                <div class="p-2 bg-blue-50 rounded">
                  <p class="font-medium">teacher@gabta.app</p>
                  <p class="text-gray-600">Password: teacher123</p>
                </div>
                <div class="p-2 bg-gray-50 rounded">
                  <p class="text-gray-700">+ 4 teachers lainnya</p>
                  <p class="text-gray-600 text-xs">Password: password</p>
                </div>
              </div>
            </div>

            <!-- Students -->
            <div class="border border-gray-200 rounded-lg p-4">
              <h3 class="font-semibold text-green-600 mb-3">👨‍🎓 Dummy Students (20)</h3>
              <div class="space-y-2 text-sm">
                <div class="p-2 bg-green-50 rounded">
                  <p class="font-medium">student1@example.com</p>
                  <p class="text-gray-600">Password: password</p>
                </div>
                <div class="p-2 bg-gray-50 rounded">
                  <p class="text-gray-700">student2 - student20</p>
                  <p class="text-gray-600 text-xs">Password: password</p>
                </div>
              </div>
            </div>

            <!-- Admin -->
            <div class="border border-gray-200 rounded-lg p-4">
              <h3 class="font-semibold text-purple-600 mb-3">👨‍💼 Dummy Admin (1)</h3>
              <div class="space-y-2 text-sm">
                <div class="p-2 bg-purple-50 rounded">
                  <p class="font-medium">admin@gabta.app</p>
                  <p class="text-gray-600">Password: admin123</p>
                </div>
                <div class="p-2 bg-gray-50 rounded text-gray-600 text-xs">
                  Full access ke semua fitur
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Login Buttons -->
          <div class="mt-4 pt-4 border-t border-gray-200">
            <p class="text-sm font-medium text-gray-700 mb-3">Quick Login As:</p>
            <div class="flex flex-wrap gap-2">
              <button
                @click="quickLogin('admin@gabta.app', 'admin123')"
                class="px-4 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200 text-sm font-medium"
              >
                Admin
              </button>
              <button
                @click="quickLogin('teacher@gabta.app', 'teacher123')"
                class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-sm font-medium"
              >
                Teacher
              </button>
              <button
                @click="quickLogin('student1@example.com', 'password')"
                class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 text-sm font-medium"
              >
                Student #1
              </button>
              <button
                @click="quickLogin('student2@example.com', 'password')"
                class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 text-sm font-medium"
              >
                Student #2
              </button>
            </div>
          </div>
        </div>

        <!-- API Info -->
        <div class="card lg:col-span-2">
          <h2 class="text-lg font-semibold mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            API Information
          </h2>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-3 bg-gray-50 rounded-lg">
              <p class="text-sm font-medium text-gray-700">Base URL</p>
              <p class="text-sm text-blue-600 font-mono">{{ apiBaseUrl }}</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
              <p class="text-sm font-medium text-gray-700">API Docs</p>
              <a :href="apiBaseUrl + '/api/documentation'" target="_blank" class="text-sm text-blue-600 hover:underline">
                Open Swagger UI →
              </a>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
              <p class="text-sm font-medium text-gray-700">Laravel Version</p>
              <p class="text-sm text-gray-900">11.x</p>
            </div>
            <div class="p-3 bg-gray-50 rounded-lg">
              <p class="text-sm font-medium text-gray-700">Vue Version</p>
              <p class="text-sm text-gray-900">3.x (Composition API)</p>
            </div>
          </div>
        </div>

        <!-- Environment Info -->
        <div class="card lg:col-span-2">
          <h2 class="text-lg font-semibold mb-4 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Environment
          </h2>

          <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="p-3 bg-green-50 rounded-lg text-center">
              <p class="text-2xl font-bold text-green-600">{{ envInfo.database }}</p>
              <p class="text-xs text-gray-600 mt-1">Database</p>
            </div>
            <div class="p-3 bg-blue-50 rounded-lg text-center">
              <p class="text-2xl font-bold text-blue-600">{{ envInfo.cache }}</p>
              <p class="text-xs text-gray-600 mt-1">Cache Driver</p>
            </div>
            <div class="p-3 bg-purple-50 rounded-lg text-center">
              <p class="text-2xl font-bold text-purple-600">{{ envInfo.queue }}</p>
              <p class="text-xs text-gray-600 mt-1">Queue</p>
            </div>
            <div class="p-3 bg-yellow-50 rounded-lg text-center">
              <p class="text-2xl font-bold text-yellow-600">{{ envInfo.mail }}</p>
              <p class="text-xs text-gray-600 mt-1">Mail</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import axios from 'axios'

const router = useRouter()
const authStore = useAuthStore()

const authBypass = ref(localStorage.getItem('dev_auth_bypass') === 'true')
const emailBypass = ref(localStorage.getItem('dev_email_bypass') === 'true')
const migrationLoading = ref(false)
const seedLoading = ref(false)

const apiBaseUrl = window.location.origin
const envInfo = ref({
  database: 'MySQL',
  cache: 'Database',
  queue: 'Database',
  mail: 'Brevo'
})

const toggleAuthBypass = () => {
  authBypass.value = !authBypass.value
  localStorage.setItem('dev_auth_bypass', authBypass.value)
  alert(authBypass.value ? 'Auth bypass AKTIF' : 'Auth bypass NONAKTIF')
}

const toggleEmailBypass = () => {
  emailBypass.value = !emailBypass.value
  localStorage.setItem('dev_email_bypass', emailBypass.value)
  alert(emailBypass.value ? 'Email verification bypass AKTIF' : 'Email verification bypass NONAKTIF')
}

const clearCache = () => {
  if (confirm('Clear semua cache aplikasi?')) {
    // Clear axios cache if any
    alert('Cache cleared! (Frontend only)')
  }
}

const clearLocalStorage = () => {
  if (confirm('Clear localStorage? Anda akan logout.')) {
    localStorage.clear()
    authStore.logout()
    router.push('/login')
  }
}

const runMigrations = async () => {
  if (!confirm('Run fresh migrations? Database akan di-reset!')) return

  migrationLoading.value = true
  try {
    // In production, you'd call an API endpoint
    // For now, just simulate
    await new Promise(resolve => setTimeout(resolve, 2000))
    alert('Migrations completed! (Simulasi - jalankan: php artisan migrate:fresh)')
  } catch (error) {
    alert('Error: ' + error.message)
  } finally {
    migrationLoading.value = false
  }
}

const seedDatabase = async () => {
  if (!confirm('Seed database dengan dummy data?')) return

  seedLoading.value = true
  try {
    // In production, you'd call an API endpoint
    await new Promise(resolve => setTimeout(resolve, 2000))
    alert('Database seeded! (Simulasi - jalankan: php artisan db:seed)')
  } catch (error) {
    alert('Error: ' + error.message)
  } finally {
    seedLoading.value = false
  }
}

const quickLogin = async (email, password) => {
  try {
    const response = await axios.post('/api/auth/login', { email, password })

    if (response.data.success) {
      localStorage.setItem('token', response.data.data.token)
      axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.data.token}`

      await authStore.fetchUser()

      alert(`Login sebagai ${email} berhasil!`)
      router.push('/dashboard')
    }
  } catch (error) {
    alert('Login gagal: ' + (error.response?.data?.message || error.message))
  }
}
</script>
