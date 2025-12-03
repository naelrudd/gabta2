<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4">
    <div class="w-full sm:max-w-md md:max-w-lg lg:max-w-xl space-y-8">
      <div>
        <h2 class="text-center text-4xl font-extrabold text-gray-900">Sign in</h2>
        <p class="mt-2 text-center text-sm text-gray-600">GABTA Attendance System</p>
      </div>

      <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
        <div v-if="error" class="rounded-md bg-red-50 p-4">
          <p class="text-sm text-red-800">{{ error }}</p>
        </div>

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input v-model="form.email" type="email" autocomplete="email" required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input v-model="form.password" type="password" autocomplete="current-password" required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" />
          </div>
        </div>

        <div class="flex items-center">
          <input id="remember" v-model="form.remember" type="checkbox"
            class="h-4 w-4 text-indigo-600 border-gray-300 rounded" />
          <label for="remember" class="ml-2 text-sm text-gray-900">Remember me</label>
        </div>

        <button type="submit" :disabled="loading"
          class="w-full py-2 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md disabled:opacity-50">
          {{ loading ? 'Signing in...' : 'Sign in' }}
        </button>

        <div class="text-center">
          <router-link to="/register" class="text-indigo-600 hover:text-indigo-500">
            Don't have an account? Register
          </router-link>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const authStore = useAuthStore();

const form = ref({
  email: '',
  password: '',
  remember: false,
});

const loading = ref(false);
const error = ref('');

onMounted(() => {
  // Auto-fill from localStorage if remember me was checked
  const savedEmail = localStorage.getItem('rememberedEmail');
  if (savedEmail) {
    form.value.email = savedEmail;
    form.value.remember = true;
  }
});

const handleLogin = async () => {
  try {
    loading.value = true;
    error.value = '';

    await authStore.login(form.value.email, form.value.password);

    // Save email if remember me is checked
    if (form.value.remember) {
      localStorage.setItem('rememberedEmail', form.value.email);
    } else {
      localStorage.removeItem('rememberedEmail');
    }

    // Redirect based on role
    if (authStore.isStudent) {
      router.push({ name: 'attendance.submit' });
    } else {
      router.push({ name: 'dashboard' });
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Login failed';
  } finally {
    loading.value = false;
  }
};
</script>
