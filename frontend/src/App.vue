<script setup>
import { RouterView, RouterLink } from "vue-router";
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow-sm border-b border-gray-200">
      <div
        class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between"
      >
        <RouterLink
          to="/"
          class="text-xl font-bold text-indigo-600 tracking-tight"
        >
          Pathwise
        </RouterLink>
        <div class="flex gap-4 text-sm">
          <RouterLink
            to="/"
            class="text-gray-600 hover:text-indigo-600 transition-colors"
          >
            New Pathwise
          </RouterLink>
          <RouterLink
            to="/pathwise"
            class="text-gray-600 hover:text-indigo-600 transition-colors"
          >
            History
          </RouterLink>
        </div>
      </div>
    </nav>
    <main class="max-w-5xl mx-auto px-4 py-8">
      <RouterView />
    </main>
  </div>
</template>
