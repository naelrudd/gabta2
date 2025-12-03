<template>
  <div class="min-h-screen bg-gray-50 pb-20">
    <div class="px-4 sm:px-6 lg:px-8 py-6">
      <!-- Welcome Section -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Selamat Datang, {{ authStore.user?.name }}!</h1>
        <p class="text-sm text-gray-600 mt-1">
          <span :class="getRoleBadgeClass()" class="inline-block px-2 py-1 text-xs rounded-full">
            {{ getRoleLabel() }}
          </span>
          <span class="ml-2">{{ getCurrentDate() }}</span>
        </p>
      </div>

      <!-- Admin Dashboard -->
      <div v-if="authStore.isAdmin">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Total User</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ adminStats.users }}</p>
              </div>
              <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Total Sesi</p>
                <p class="text-2xl font-bold text-purple-600 mt-1">{{ adminStats.sessions }}</p>
              </div>
              <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Presensi Hari Ini</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ adminStats.attendanceToday }}</p>
              </div>
              <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Sesi Aktif</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ adminStats.activeSessions }}</p>
              </div>
              <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="card">
            <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
            <div class="space-y-2">
              <router-link to="/admin/users" class="block p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <p class="font-medium text-blue-900">Kelola User</p>
                <p class="text-sm text-blue-700">CRUD user management</p>
              </router-link>
              <router-link to="/sessions" class="block p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                <p class="font-medium text-purple-900">Kelola Sesi</p>
                <p class="text-sm text-purple-700">Lihat semua sesi presensi</p>
              </router-link>
              <router-link to="/dev-tools" class="block p-3 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <p class="font-medium text-yellow-900">🛠️ Developer Tools</p>
                <p class="text-sm text-yellow-700">Tools untuk development</p>
              </router-link>
            </div>
          </div>

          <div class="card">
            <h2 class="text-lg font-semibold mb-4">System Info</h2>
            <div class="space-y-3">
              <div class="flex justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm text-gray-600">Database</span>
                <span class="text-sm font-medium text-gray-900">MySQL (gabta_db)</span>
              </div>
              <div class="flex justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm text-gray-600">Laravel Version</span>
                <span class="text-sm font-medium text-gray-900">11.x</span>
              </div>
              <div class="flex justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm text-gray-600">Vue Version</span>
                <span class="text-sm font-medium text-gray-900">3.x</span>
              </div>
              <div class="flex justify-between p-2 bg-gray-50 rounded">
                <span class="text-sm text-gray-600">Auth Method</span>
                <span class="text-sm font-medium text-gray-900">Laravel Sanctum</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Teacher Dashboard -->
      <div v-else-if="authStore.isTeacher">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Sesi Saya</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ teacherStats.mySessions }}</p>
              </div>
              <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Sesi Aktif</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ teacherStats.activeSessions }}</p>
              </div>
              <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Total Presensi</p>
                <p class="text-2xl font-bold text-purple-600 mt-1">{{ teacherStats.totalAttendance }}</p>
              </div>
              <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="card">
            <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
            <div class="space-y-2">
              <router-link to="/sessions/create" class="block p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <div class="flex items-center">
                  <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                  </svg>
                  <div>
                    <p class="font-medium text-blue-900">Buat Sesi Baru</p>
                    <p class="text-sm text-blue-700">Buat sesi presensi dengan QR code</p>
                  </div>
                </div>
              </router-link>
              <router-link to="/sessions" class="block p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                <div class="flex items-center">
                  <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                  </svg>
                  <div>
                    <p class="font-medium text-green-900">Lihat Semua Sesi</p>
                    <p class="text-sm text-green-700">Kelola sesi presensi Anda</p>
                  </div>
                </div>
              </router-link>
            </div>
          </div>

          <div class="card">
            <h2 class="text-lg font-semibold mb-4">Sesi Terbaru</h2>
            <div v-if="recentSessions.length > 0" class="space-y-2 text-sm">
              <div v-for="session in recentSessions" :key="session.id" class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 cursor-pointer"
                @click="$router.push({ name: 'sessions.show', params: { id: session.id } })">
                <p class="font-medium text-gray-900">{{ session.session_name || session.title }}</p>
                <p class="text-gray-600 text-xs mt-1">{{ formatDate(session.start_at) }}</p>
              </div>
            </div>
            <div v-else class="text-center py-8 text-gray-500 text-sm">
              Belum ada sesi
            </div>
          </div>
        </div>
      </div>

      <!-- Student Dashboard -->
      <div v-else-if="authStore.isStudent">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Sesi Tersedia</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ studentStats.availableSessions }}</p>
              </div>
              <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Presensi Saya</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ studentStats.myAttendance }}</p>
              </div>
              <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600">Tingkat Kehadiran</p>
                <p class="text-2xl font-bold text-purple-600 mt-1">{{ studentStats.attendanceRate }}%</p>
              </div>
              <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="card">
            <h2 class="text-lg font-semibold mb-4">Scan QR Presensi</h2>
            <div class="text-center py-8">
              <div class="mx-auto w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>
              </div>
              <p class="text-gray-600 mb-4">Scan QR code untuk melakukan presensi</p>
              <router-link to="/attendance/submit" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                Mulai Scan
              </router-link>
            </div>
          </div>

          <div class="card">
            <h2 class="text-lg font-semibold mb-4">Riwayat Presensi</h2>
            <div v-if="recentAttendance.length > 0" class="space-y-2 text-sm">
              <div v-for="attendance in recentAttendance" :key="attendance.id" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                  <p class="font-medium text-gray-900">{{ attendance.session?.session_name || attendance.session?.title }}</p>
                  <p class="text-gray-600 text-xs">{{ formatDate(attendance.created_at) }}</p>
                </div>
                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Hadir</span>
              </div>
            </div>
            <div v-else class="text-center py-8 text-gray-500 text-sm">
              Belum ada riwayat presensi
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import axios from 'axios'

const authStore = useAuthStore()

// Stats
const adminStats = ref({
  users: 0,
  sessions: 0,
  attendanceToday: 0,
  activeSessions: 0
})

const teacherStats = ref({
  mySessions: 0,
  activeSessions: 0,
  totalAttendance: 0
})

const studentStats = ref({
  availableSessions: 0,
  myAttendance: 0,
  attendanceRate: 0
})

const recentSessions = ref([])
const recentAttendance = ref([])

onMounted(async () => {
  await fetchDashboardData()
})

const fetchDashboardData = async () => {
  try {
    // Fetch sessions
    const sessionsRes = await axios.get('/api/sessions')
    const sessions = sessionsRes.data.data || []

    if (authStore.isAdmin) {
      // Admin stats
      const usersRes = await axios.get('/api/users')
      adminStats.value.users = usersRes.data.length || 0
      adminStats.value.sessions = sessions.length

      const now = new Date()
      adminStats.value.activeSessions = sessions.filter(s => {
        const start = new Date(s.start_at)
        const end = s.end_at ? new Date(s.end_at) : null
        return (s.no_time_limit && now >= start) || (end && now >= start && now <= end)
      }).length

    } else if (authStore.isTeacher) {
      // Teacher stats
      const mySessions = sessions.filter(s => s.created_by === authStore.user?.id)
      teacherStats.value.mySessions = mySessions.length

      const now = new Date()
      teacherStats.value.activeSessions = mySessions.filter(s => {
        const start = new Date(s.start_at)
        const end = s.end_at ? new Date(s.end_at) : null
        return (s.no_time_limit && now >= start) || (end && now >= start && now <= end)
      }).length

      recentSessions.value = mySessions.slice(0, 3)

    } else if (authStore.isStudent) {
      // Student stats
      studentStats.value.availableSessions = sessions.length

      try {
        const attendanceRes = await axios.get(`/api/attendance/user/${authStore.user?.id}`)
        const attendance = attendanceRes.data.data || []
        studentStats.value.myAttendance = attendance.length

        if (sessions.length > 0) {
          studentStats.value.attendanceRate = Math.round((attendance.length / sessions.length) * 100)
        }

        recentAttendance.value = attendance.slice(0, 5)
      } catch (err) {
        console.error('Failed to fetch attendance:', err)
      }
    }
  } catch (err) {
    console.error('Failed to fetch dashboard data:', err)
  }
}

const getRoleLabel = () => {
  const labels = {
    admin: 'Administrator',
    teacher: 'Pengajar',
    student: 'Mahasiswa'
  }
  return labels[authStore.user?.role] || authStore.user?.role
}

const getRoleBadgeClass = () => {
  const classes = {
    admin: 'bg-purple-100 text-purple-800',
    teacher: 'bg-blue-100 text-blue-800',
    student: 'bg-green-100 text-green-800'
  }
  return classes[authStore.user?.role] || 'bg-gray-100 text-gray-800'
}

const getCurrentDate = () => {
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }
  return new Date().toLocaleDateString('id-ID', options)
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
}
</script>
