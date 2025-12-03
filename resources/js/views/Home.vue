<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600">
    <div class="max-w-4xl mx-auto px-4 py-16 text-center text-white">
      <h1 class="text-6xl font-bold mb-6">GABTA</h1>
      <p class="text-2xl mb-8">Sistem Absensi Modern untuk Kampus</p>
      <div class="space-x-4">
        <router-link
          to="/login"
          class="inline-block px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition"
        >
          Login
        </router-link>
        <router-link
          to="/register"
          class="inline-block px-8 py-3 bg-transparent border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-600 transition"
        >
          Register
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>
