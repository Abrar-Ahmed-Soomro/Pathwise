<script setup>
import JobInput from "../components/JobInput.vue";
</script>

<template>
  <div>
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900 mb-2">
        Generate Your Learning Path
      </h1>
      <p class="text-gray-600">
        Enter a job description and our AI will extract the required skills,
        classify them, and create a prioritized learning path for you.
      </p>
    </div>
    <JobInput />
  </div>
</template>
