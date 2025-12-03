<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div class="text-center">
        <svg class="mx-auto h-24 w-24 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
          Check Your Email
        </h2>
        <p class="mt-2 text-sm text-gray-600">
          We've sent a verification link to
        </p>
        <p class="mt-1 text-sm font-semibold text-indigo-600">
          {{ email }}
        </p>
      </div>

      <div class="bg-white shadow-md rounded-lg p-6">
        <div class="space-y-4">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-gray-900">What to do next?</h3>
              <div class="mt-2 text-sm text-gray-600">
                <ol class="list-decimal list-inside space-y-1">
                  <li>Open your email inbox</li>
                  <li>Find the email from GABTA Attendance System</li>
                  <li>Click the verification link</li>
                  <li>The link expires in 60 minutes</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="border-t border-gray-200 pt-4">
            <p class="text-sm text-gray-600 mb-3">
              Didn't receive the email?
            </p>
            <button
              @click="resendEmail"
              :disabled="resending || countdown > 0"
              class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
              <span v-if="resending">Sending...</span>
              <span v-else-if="countdown > 0">Resend in {{ countdown }}s</span>
              <span v-else>Resend Verification Email</span>
            </button>
          </div>

          <div v-if="message" :class="[
            'p-3 rounded-md text-sm',
            messageType === 'success' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800'
          ]">
            {{ message }}
          </div>
        </div>
      </div>

      <div class="text-center">
        <router-link
          to="/login"
          class="text-sm font-medium text-indigo-600 hover:text-indigo-500"
        >
          Back to Login
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const email = ref(route.query.email || 'your email')
const name = ref(route.query.name || '')
const resending = ref(false)
const countdown = ref(0)
const message = ref('')
const messageType = ref('success')
let countdownInterval = null

const resendEmail = async () => {
  if (countdown.value > 0 || resending.value) return

  resending.value = true
  message.value = ''

  try {
    const response = await axios.post('/api/email/verify/resend', {
      email: email.value,
      name: name.value
    })

    if (response.data.success) {
      message.value = 'Verification email sent successfully!'
      messageType.value = 'success'
      startCountdown()
    }
  } catch (error) {
    message.value = error.response?.data?.message || 'Failed to resend email. Please try again.'
    messageType.value = 'error'
  } finally {
    resending.value = false
  }
}

const startCountdown = () => {
  countdown.value = 60
  countdownInterval = setInterval(() => {
    countdown.value--
    if (countdown.value <= 0) {
      clearInterval(countdownInterval)
    }
  }, 1000)
}

onMounted(() => {
  // Auto-start countdown on mount
  startCountdown()
})

onUnmounted(() => {
  if (countdownInterval) {
    clearInterval(countdownInterval)
  }
})
</script>
