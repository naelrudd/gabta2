<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <!-- Loading State -->
      <div v-if="verifying" class="text-center">
        <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-2 border-indigo-600"></div>
        <h2 class="mt-6 text-2xl font-bold text-gray-900">
          Verifying your email...
        </h2>
        <p class="mt-2 text-sm text-gray-600">
          Please wait while we verify your email address.
        </p>
      </div>

      <!-- Success State -->
      <div v-else-if="verified" class="text-center">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100">
          <svg class="h-16 w-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
          Email Verified!
        </h2>
        <p class="mt-2 text-sm text-gray-600">
          Your email has been successfully verified.
        </p>
        <p class="mt-1 text-sm font-semibold text-indigo-600">
          {{ verifiedEmail }}
        </p>

        <div class="mt-6">
          <p class="text-sm text-gray-600 mb-4">
            Redirecting to login in {{ countdown }} seconds...
          </p>
          <router-link
            to="/login"
            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Go to Login Now
          </router-link>
        </div>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center">
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-red-100">
          <svg class="h-16 w-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </div>
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
          Verification Failed
        </h2>
        <div class="mt-4 bg-red-50 rounded-lg p-4">
          <p class="text-sm text-red-800">
            {{ errorMessage }}
          </p>
        </div>

        <div class="mt-6 space-y-3">
          <router-link
            to="/register"
            class="block w-full px-4 py-2 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Register Again
          </router-link>
          <router-link
            to="/login"
            class="block w-full px-4 py-2 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Back to Login
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()

const verifying = ref(true)
const verified = ref(false)
const error = ref(false)
const errorMessage = ref('')
const verifiedEmail = ref('')
const countdown = ref(5)
let countdownInterval = null

const verifyEmail = async () => {
  const token = route.query.token

  if (!token) {
    error.value = true
    errorMessage.value = 'No verification token provided.'
    verifying.value = false
    return
  }

  try {
    const response = await axios.get(`/api/email/verify/${token}`)

    if (response.data.success) {
      verified.value = true
      verifiedEmail.value = response.data.data.email
      startCountdown()
    }
  } catch (err) {
    error.value = true

    if (err.response?.data?.message) {
      errorMessage.value = err.response.data.message
    } else {
      errorMessage.value = 'An error occurred while verifying your email. Please try again.'
    }
  } finally {
    verifying.value = false
  }
}

const startCountdown = () => {
  countdownInterval = setInterval(() => {
    countdown.value--
    if (countdown.value <= 0) {
      clearInterval(countdownInterval)
      router.push('/login')
    }
  }, 1000)
}

onMounted(() => {
  verifyEmail()
})

onUnmounted(() => {
  if (countdownInterval) {
    clearInterval(countdownInterval)
  }
})
</script>
