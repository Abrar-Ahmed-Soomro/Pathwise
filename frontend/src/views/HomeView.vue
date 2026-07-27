<script setup>
import { useRouter } from "vue-router";
import JobInput from "../components/JobInput.vue";

const router = useRouter();
</script>

<template>
  <div>
    <div class="mb-8">
      <button
        @click="router.push({ name: 'home' })"
        class="text-sm text-gray-500 hover:text-gray-700 mb-3 inline-block"
      >
        ← Back to Dashboard
      </button>
      <h1 class="text-3xl font-bold text-gray-900 mb-2">
        Generate Your Learning Path
      </h1>
      <p class="text-gray-600">
        Paste a job description and AI will extract the required skills,
        classify them, and create a prioritized learning path for you.
      </p>
    </div>
    <JobInput />
  </div>
</template>
