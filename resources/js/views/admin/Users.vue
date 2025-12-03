<template>
  <div class="min-h-screen bg-gray-50 pb-20">
    <div class="px-4 sm:px-6 lg:px-8 py-6">
      <!-- Page Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
        <p class="text-sm text-gray-600 mt-1">Kelola seluruh pengguna sistem GABTA</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="card hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total User</p>
              <p class="text-3xl font-bold text-gray-900 mt-2">{{ stats.total }}</p>
            </div>
            <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
              <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="card hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Admin</p>
              <p class="text-3xl font-bold text-purple-600 mt-2">{{ stats.admin }}</p>
            </div>
            <div class="w-14 h-14 bg-purple-50 rounded-xl flex items-center justify-center">
              <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="card hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Pengajar</p>
              <p class="text-3xl font-bold text-blue-600 mt-2">{{ stats.teacher }}</p>
            </div>
            <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center">
              <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="card hover:shadow-md transition-shadow">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Mahasiswa</p>
              <p class="text-3xl font-bold text-green-600 mt-2">{{ stats.student }}</p>
            </div>
            <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center">
              <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions Bar -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
          <!-- Search -->
          <div class="flex-1">
            <div class="relative">
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
                            <input
                v-model="searchQuery"
                type="text"
                placeholder="Cari nama, email, atau NIP/NIM..."
                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
              />
            </div>
          </div>

          <!-- Filter Role -->
          <select
            v-model="filterRole"
            class="px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white transition-all"
          >
            <option value="">Semua Role</option>
            <option value="admin">Admin</option>
            <option value="teacher">Pengajar</option>
            <option value="student">Mahasiswa</option>
          </select>

          <!-- Add User Button -->
          <button
            @click="openCreateModal"
            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all whitespace-nowrap inline-flex items-center"
          >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah User
          </button>
        </div>
      </div>

      <!-- Users Table -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div v-if="loading" class="text-center py-16">
          <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"></div>
          <p class="mt-3 text-gray-600 font-medium">Memuat data...</p>
        </div>

        <div v-else-if="filteredUsers.length === 0" class="text-center py-16">
          <svg class="mx-auto w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
          </svg>
          <p class="mt-4 text-gray-600 font-medium">Tidak ada data user</p>
        </div>

        <!-- Mobile View (Cards) -->
        <template v-else>
          <div class="block sm:hidden">
          <div
            v-for="user in filteredUsers"
            :key="user.id"
            class="border-b border-gray-200 last:border-0 p-4"
          >
            <div class="flex items-start justify-between mb-2">
              <div class="flex-1">
                <h3 class="font-semibold text-gray-900">{{ user.name }}</h3>
                <p class="text-sm text-gray-600">{{ user.email }}</p>
                <p v-if="user.nip_nim" class="text-sm text-gray-600">{{ user.nip_nim }}</p>
              </div>
              <span :class="getRoleBadgeClass(user.role)" class="px-2 py-1 text-xs rounded-full whitespace-nowrap ml-2">
                {{ getRoleLabel(user.role) }}
              </span>
            </div>

            <div class="flex items-center gap-2 mt-3">
              <button
                @click="openEditModal(user)"
                class="flex-1 py-2 text-sm text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50"
              >
                Edit
              </button>
              <button
                @click="confirmDelete(user)"
                class="flex-1 py-2 text-sm text-red-600 border border-red-600 rounded-lg hover:bg-red-50"
              >
                Hapus
              </button>
            </div>
          </div>
          </div>

          <!-- Desktop View (Table) -->
          <div class="hidden sm:block overflow-x-auto">
            <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIP/NIM</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white">
              <tr v-for="user in filteredUsers" :key="user.id" class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 w-11 h-11 rounded-full flex items-center justify-center text-white font-semibold text-sm" :class="getAvatarColor(user.role)">
                      {{ user.name.charAt(0).toUpperCase() }}
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-semibold text-gray-900">{{ user.name }}</div>
                      <div class="text-sm text-gray-500">{{ user.email }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                  {{ user.nip_nim || '-' }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                  {{ user.phone || '-' }}
                </td>
                <td class="px-6 py-4">
                  <span :class="getRoleBadgeClass(user.role)" class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-full">
                    {{ getRoleLabel(user.role) }}
                  </span>
                </td>
                <td class="px-6 py-4 text-right">
                  <button
                    @click="openEditModal(user)"
                    class="text-blue-600 hover:text-blue-800 font-medium text-sm mr-4 transition-colors"
                  >
                    Edit
                  </button>
                  <button
                    @click="confirmDelete(user)"
                    class="text-red-600 hover:text-red-800 font-medium text-sm transition-colors"
                  >
                    Hapus
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
        </template>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <div
      v-if="showModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
      @click.self="closeModal"
    >
      <div class="bg-white rounded-lg max-w-md w-full max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
          <h3 class="text-lg font-semibold">{{ modalMode === 'create' ? 'Tambah User Baru' : 'Edit User' }}</h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <form @submit.prevent="saveUser" class="p-6 space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input
              v-model="formData.name"
              type="text"
              required
              class="input-field"
              placeholder="Masukkan nama lengkap"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input
              v-model="formData.email"
              type="email"
              required
              class="input-field"
              placeholder="email@example.com"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIP/NIM (Opsional)</label>
            <input
              v-model="formData.nip_nim"
              type="text"
              class="input-field"
              placeholder="Masukkan NIP atau NIM"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
            <input
              v-model="formData.phone"
              type="tel"
              required
              class="input-field"
              placeholder="08xxxxxxxxxx"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
            <select
              v-model="formData.role"
              required
              class="input-field"
            >
              <option value="">Pilih Role</option>
              <option value="admin">Administrator</option>
              <option value="teacher">Pengajar</option>
              <option value="student">Mahasiswa</option>
            </select>
          </div>

          <div v-if="modalMode === 'create'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input
              v-model="formData.password"
              type="password"
              :required="modalMode === 'create'"
              class="input-field"
              placeholder="Minimal 8 karakter"
            />
          </div>

          <div v-if="modalMode === 'edit'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Opsional)</label>
            <input
              v-model="formData.password"
              type="password"
              class="input-field"
              placeholder="Kosongkan jika tidak ingin mengubah"
            />
          </div>

          <div v-if="formError" class="p-3 bg-red-50 text-red-800 text-sm rounded-lg">
            {{ formError }}
          </div>

          <div class="flex gap-3 pt-2">
            <button
              type="button"
              @click="closeModal"
              class="flex-1 py-2 border border-gray-300 rounded-lg hover:bg-gray-50"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="saving"
              class="flex-1 btn-primary"
            >
              {{ saving ? 'Menyimpan...' : 'Simpan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteConfirm"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50"
      @click.self="showDeleteConfirm = false"
    >
      <div class="bg-white rounded-lg max-w-sm w-full p-6">
        <div class="text-center">
          <div class="mx-auto w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
          </div>
          <h3 class="text-lg font-semibold mb-2">Hapus User?</h3>
          <p class="text-sm text-gray-600 mb-1">{{ userToDelete?.name }}</p>
          <p class="text-sm text-gray-600 mb-6">Tindakan ini tidak dapat dibatalkan.</p>

          <div class="flex gap-3">
            <button
              @click="showDeleteConfirm = false"
              class="flex-1 py-2 border border-gray-300 rounded-lg hover:bg-gray-50"
            >
              Batal
            </button>
            <button
              @click="deleteUser"
              :disabled="deleting"
              class="flex-1 btn-danger"
            >
              {{ deleting ? 'Menghapus...' : 'Hapus' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const users = ref([])
const loading = ref(true)
const searchQuery = ref('')
const filterRole = ref('')

const showModal = ref(false)
const modalMode = ref('create') // 'create' or 'edit'
const formData = ref({
  id: null,
  name: '',
  email: '',
  nip_nim: '',
  phone: '',
  role: '',
  password: ''
})
const formError = ref('')
const saving = ref(false)

const showDeleteConfirm = ref(false)
const userToDelete = ref(null)
const deleting = ref(false)

// Stats
const stats = computed(() => ({
  total: users.value.length,
  admin: users.value.filter(u => u.role === 'admin').length,
  teacher: users.value.filter(u => u.role === 'teacher').length,
  student: users.value.filter(u => u.role === 'student').length
}))

// Filtered users
const filteredUsers = computed(() => {
  let filtered = users.value

  // Filter by role
  if (filterRole.value) {
    filtered = filtered.filter(u => u.role === filterRole.value)
  }

  // Filter by search query
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(u =>
      u.name.toLowerCase().includes(query) ||
      u.email.toLowerCase().includes(query) ||
      (u.nip_nim && u.nip_nim.toLowerCase().includes(query))
    )
  }

  return filtered
})

const getRoleLabel = (role) => {
  const labels = {
    admin: 'Administrator',
    teacher: 'Pengajar',
    student: 'Mahasiswa'
  }
  return labels[role] || role
}

const getRoleBadgeClass = (role) => {
  const classes = {
    admin: 'bg-purple-100 text-purple-800',
    teacher: 'bg-blue-100 text-blue-800',
    student: 'bg-green-100 text-green-800'
  }
  return classes[role] || 'bg-gray-100 text-gray-800'
}

const getAvatarColor = (role) => {
  const colors = {
    admin: 'bg-purple-600',
    teacher: 'bg-blue-600',
    student: 'bg-green-600'
  }
  return colors[role] || 'bg-gray-600'
}

const fetchUsers = async () => {
  try {
    loading.value = true
    const response = await axios.get('/api/users')
    users.value = response.data.data
  } catch (error) {
    console.error('Error fetching users:', error)
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  modalMode.value = 'create'
  formData.value = {
    id: null,
    name: '',
    email: '',
    nip_nim: '',
    phone: '',
    role: '',
    password: ''
  }
  formError.value = ''
  showModal.value = true
}

const openEditModal = (user) => {
  modalMode.value = 'edit'
  formData.value = {
    id: user.id,
    name: user.name,
    email: user.email,
    nip_nim: user.nip_nim || '',
    phone: user.phone || '',
    role: user.role,
    password: ''
  }
  formError.value = ''
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  formError.value = ''
}

const saveUser = async () => {
  try {
    saving.value = true
    formError.value = ''

    const payload = {
      name: formData.value.name,
      email: formData.value.email,
      nip_nim: formData.value.nip_nim,
      phone: formData.value.phone,
      role: formData.value.role
    }

    if (formData.value.password) {
      payload.password = formData.value.password
      payload.password_confirmation = formData.value.password
    }

    if (modalMode.value === 'create') {
      await axios.post('/api/users', payload)
    } else {
      await axios.put(`/api/users/${formData.value.id}`, payload)
    }

    await fetchUsers()
    closeModal()
  } catch (error) {
    formError.value = error.response?.data?.message || 'Gagal menyimpan user'
    console.error('Error saving user:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (user) => {
  userToDelete.value = user
  showDeleteConfirm.value = true
}

const deleteUser = async () => {
  try {
    deleting.value = true
    await axios.delete(`/api/users/${userToDelete.value.id}`)
    await fetchUsers()
    showDeleteConfirm.value = false
    userToDelete.value = null
  } catch (error) {
    alert(error.response?.data?.message || 'Gagal menghapus user')
    console.error('Error deleting user:', error)
  } finally {
    deleting.value = false
  }
}

onMounted(() => {
  fetchUsers()
})
</script>
