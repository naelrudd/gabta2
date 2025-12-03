<template>
  <div id="app" class="min-h-screen bg-gray-50">
    <AppHeader v-if="showHeader" />
    <main :class="showHeader ? 'pt-0' : ''">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import { onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import AppHeader from '@/components/AppHeader.vue';

const authStore = useAuthStore();
const route = useRoute();

// Hide header on login and register pages
const showHeader = computed(() => {
  const hideOnRoutes = ['login', 'register', 'check-email', 'verify-email'];
  return !hideOnRoutes.includes(route.name);
});

onMounted(() => {
  // Check if user is already logged in
  const token = localStorage.getItem('token');
  if (token) {
    authStore.fetchUser();
  }
});
</script>

