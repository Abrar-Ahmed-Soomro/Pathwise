<script setup>
import { onMounted } from 'vue'
import { RouterView, RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

onMounted(() => {
  auth.fetchUser()
})

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
        <RouterLink :to="{ name: 'home' }" class="text-xl font-bold text-indigo-600 tracking-tight">
          Pathwise
        </RouterLink>
        <div class="flex items-center gap-4 text-sm">
          <RouterLink :to="{ name: 'home' }" class="text-gray-600 hover:text-indigo-600 transition-colors">
            Dashboard
          </RouterLink>
          <RouterLink :to="{ name: 'pathwise' }" class="text-gray-600 hover:text-indigo-600 transition-colors">
            History
          </RouterLink>
          <RouterLink :to="{ name: 'create' }" class="text-gray-600 hover:text-indigo-600 transition-colors">
            New Pathwise
          </RouterLink>
          <RouterLink :to="{ name: 'profile' }" class="text-gray-600 hover:text-indigo-600 transition-colors">
            Profile
          </RouterLink>
          <div class="flex items-center gap-3 pl-3 border-l border-gray-200">
            <span class="text-gray-500">{{ auth.user?.name }}</span>
            <button @click="handleLogout" class="text-gray-400 hover:text-red-500 transition-colors">
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>
    <main class="max-w-5xl mx-auto px-4 py-8">
      <RouterView />
    </main>
  </div>
</template>
