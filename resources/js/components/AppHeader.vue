<template>
  <header class="bg-blue-600 text-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
      <div class="flex items-center justify-between h-16">
        <!-- Logo -->
        <router-link to="/" class="flex items-center space-x-2">
          <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
          </svg>
          <div class="flex flex-col">
            <span class="font-bold text-lg leading-none">GABTA</span>
            <span class="text-xs opacity-90">v2.0</span>
          </div>
        </router-link>

        <!-- Mobile Menu Button -->
        <button
          @click="mobileMenuOpen = !mobileMenuOpen"
          class="lg:hidden p-2 rounded-lg hover:bg-blue-700 transition-colors"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center space-x-1">
          <router-link
            v-if="authStore.isAuthenticated"
            to="/dashboard"
            class="px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            Dashboard
          </router-link>

          <router-link
            v-if="authStore.canManageSessions"
            to="/sessions"
            class="px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            Sesi Presensi
          </router-link>

          <router-link
            v-if="authStore.isStudent"
            to="/attendance/submit"
            class="px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            Scan QR
          </router-link>

          <router-link
            v-if="authStore.isAdmin"
            to="/admin/users"
            class="px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            User Management
          </router-link>

          <router-link
            v-if="authStore.isAdmin"
            to="/dev-tools"
            class="px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            🛠️ Dev Tools
          </router-link>
        </nav>

        <!-- User Menu -->
        <div v-if="authStore.isAuthenticated" class="hidden lg:block relative">
          <button
            @click="userMenuOpen = !userMenuOpen"
            class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-blue-700 transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="text-sm">{{ authStore.user?.name }}</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <!-- Dropdown Menu -->
          <div
            v-if="userMenuOpen"
            @click="userMenuOpen = false"
            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 text-gray-800"
          >
            <div class="px-4 py-2 border-b border-gray-200">
              <p class="text-sm font-medium">{{ authStore.user?.name }}</p>
              <p class="text-xs text-gray-500">{{ authStore.user?.email }}</p>
              <span class="inline-block mt-1 px-2 py-1 text-xs rounded-full" :class="getRoleBadgeClass()">
                {{ getRoleLabel() }}
              </span>
            </div>
            <router-link
              to="/profile"
              class="block px-4 py-2 text-sm hover:bg-gray-100"
            >
              Profil
            </router-link>
            <button
              @click="handleLogout"
              class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"
            >
              Logout
            </button>
          </div>
        </div>

        <!-- Login Button (Not Authenticated) -->
        <router-link
          v-if="!authStore.isAuthenticated"
          to="/login"
          class="hidden lg:block px-4 py-2 bg-white text-blue-600 rounded-lg font-medium hover:bg-blue-50 transition-colors"
        >
          Login
        </router-link>
      </div>

      <!-- Mobile Menu -->
      <div
        v-if="mobileMenuOpen && authStore.isAuthenticated"
        class="lg:hidden border-t border-blue-700 py-2"
      >
        <router-link
          @click="mobileMenuOpen = false"
          to="/dashboard"
          class="block px-4 py-2 hover:bg-blue-700 rounded-lg transition-colors"
        >
          Dashboard
        </router-link>

        <router-link
          v-if="authStore.canManageSessions"
          @click="mobileMenuOpen = false"
          to="/sessions"
          class="block px-4 py-2 hover:bg-blue-700 rounded-lg transition-colors"
        >
          Sesi Presensi
        </router-link>

        <router-link
          v-if="authStore.isStudent"
          @click="mobileMenuOpen = false"
          to="/attendance/submit"
          class="block px-4 py-2 hover:bg-blue-700 rounded-lg transition-colors"
        >
          Scan QR
        </router-link>

        <router-link
          v-if="authStore.isAdmin"
          @click="mobileMenuOpen = false"
          to="/admin/users"
          class="block px-4 py-2 hover:bg-blue-700 rounded-lg transition-colors"
        >
          User Management
        </router-link>

        <router-link
          v-if="authStore.isAdmin"
          @click="mobileMenuOpen = false"
          to="/dev-tools"
          class="block px-4 py-2 hover:bg-blue-700 rounded-lg transition-colors"
        >
          🛠️ Dev Tools
        </router-link>

        <div class="border-t border-blue-700 mt-2 pt-2">
          <div class="px-4 py-2">
            <p class="text-sm font-medium">{{ authStore.user?.name }}</p>
            <p class="text-xs opacity-90">{{ authStore.user?.email }}</p>
            <span class="inline-block mt-1 px-2 py-1 text-xs rounded-full bg-blue-500">
              {{ getRoleLabel() }}
            </span>
          </div>
          <router-link
            @click="mobileMenuOpen = false"
            to="/profile"
            class="block px-4 py-2 hover:bg-blue-700 rounded-lg transition-colors"
          >
            Profil
          </router-link>
          <button
            @click="handleLogout"
            class="w-full text-left px-4 py-2 text-red-200 hover:bg-blue-700 rounded-lg transition-colors"
          >
            Logout
          </button>
        </div>
      </div>

      <!-- Mobile Login (Not Authenticated) -->
      <div
        v-if="mobileMenuOpen && !authStore.isAuthenticated"
        class="lg:hidden border-t border-blue-700 py-2"
      >
        <router-link
          @click="mobileMenuOpen = false"
          to="/login"
          class="block px-4 py-2 bg-white text-blue-600 rounded-lg font-medium text-center mx-4"
        >
          Login
        </router-link>
        <router-link
          @click="mobileMenuOpen = false"
          to="/register"
          class="block px-4 py-2 mt-2 mx-4 text-center hover:bg-blue-700 rounded-lg transition-colors"
        >
          Register
        </router-link>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()
const router = useRouter()
const mobileMenuOpen = ref(false)
const userMenuOpen = ref(false)

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
  mobileMenuOpen.value = false
  userMenuOpen.value = false
}

const getRoleLabel = () => {
  const role = authStore.user?.role
  const labels = {
    admin: 'Administrator',
    teacher: 'Pengajar',
    student: 'Mahasiswa'
  }
  return labels[role] || role
}

const getRoleBadgeClass = () => {
  const role = authStore.user?.role
  const classes = {
    admin: 'bg-purple-100 text-purple-800',
    teacher: 'bg-blue-100 text-blue-800',
    student: 'bg-green-100 text-green-800'
  }
  return classes[role] || 'bg-gray-100 text-gray-800'
}

// Close dropdowns when clicking outside
const handleClickOutside = (event) => {
  if (!event.target.closest('.relative')) {
    userMenuOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
