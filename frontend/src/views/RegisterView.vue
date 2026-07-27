<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
  career_role: '',
})

async function handleRegister() {
  try {
    await auth.register(form.value)
    router.push({ name: 'home' })
  } catch {
    // error handled by store
  }
}
</script>

<template>
  <div class="text-center mb-8">
    <h1 class="text-3xl font-bold text-indigo-600">Pathwise</h1>
    <h2 class="mt-4 text-xl font-semibold text-gray-900">Create your account</h2>
    <p class="mt-1 text-sm text-gray-500">Start building your personalized learning path</p>
  </div>

  <form @submit.prevent="handleRegister" class="space-y-5 bg-white p-8 rounded-lg border border-gray-200 shadow-sm">
    <div v-if="auth.error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
      {{ auth.error }}
    </div>

    <div>
      <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
      <input
        id="name"
        v-model="form.name"
        type="text"
        required
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      />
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
      <label for="career_role" class="block text-sm font-medium text-gray-700 mb-1">Career Role (optional)</label>
      <input
        id="career_role"
        v-model="form.career_role"
        type="text"
        placeholder="e.g. Frontend Developer, Data Scientist"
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
        minlength="8"
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      />
    </div>

    <div>
      <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
      <input
        id="password_confirmation"
        v-model="form.password_confirmation"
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
      {{ auth.loading ? 'Creating account...' : 'Sign Up' }}
    </button>

    <p class="text-center text-sm text-gray-500">
      Already have an account?
      <router-link :to="{ name: 'login' }" class="text-indigo-600 font-medium hover:text-indigo-500">Sign in</router-link>
    </p>
  </form>
</template>
