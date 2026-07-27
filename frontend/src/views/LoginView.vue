<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const form = ref({
  email: '',
  password: '',
})

async function handleLogin() {
  try {
    await auth.login(form.value)
    router.push({ name: 'home' })
  } catch {
    // error handled by store
  }
}
</script>

<template>
  <div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-indigo-600">Pathwise</h1>
    <h2 class="mt-4 text-xl font-semibold text-gray-900">Welcome back</h2>
    <p class="mt-1 text-sm text-gray-500">Sign in to continue your learning journey</p>
  </div>

  <form @submit.prevent="handleLogin" class="space-y-5 bg-white p-8 rounded-lg border border-gray-200 shadow-sm">
    <div v-if="auth.error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
      {{ auth.error }}
    </div>

    <div>
      <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
      <input
        id="email"
        v-model="form.email"
        type="email"
        required
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      />
    </div>

    <div>
      <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
      <input
        id="password"
        v-model="form.password"
        type="password"
        required
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      />
    </div>

    <button
      type="submit"
      :disabled="auth.loading"
      class="w-full bg-indigo-600 text-white py-2.5 px-4 rounded-lg font-medium text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
    >
      {{ auth.loading ? 'Signing in...' : 'Sign In' }}
    </button>

    <p class="text-center text-sm text-gray-500">
      Don't have an account?
      <router-link :to="{ name: 'register' }" class="text-indigo-600 font-medium hover:text-indigo-500">Create one</router-link>
    </p>
  </form>
</template>
