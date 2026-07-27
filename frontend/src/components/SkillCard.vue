<script setup>
defineProps({
  skill: {
    type: Object,
    required: true,
  },
});

const classificationColors = {
  Frontend: "bg-blue-50 text-blue-700",
  Backend: "bg-purple-50 text-purple-700",
  DevOps: "bg-orange-50 text-orange-700",
  Data: "bg-teal-50 text-teal-700",
  "Soft Skills": "bg-pink-50 text-pink-700",
};
</script>

<template>
  <div
    class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-sm transition-shadow"
  >
    <div class="flex items-start justify-between mb-2">
      <h5 class="font-semibold text-gray-900 text-sm">{{ skill.name }}</h5>
      <span
        class="text-xs px-2 py-0.5 rounded-full font-medium"
        :class="
          classificationColors[skill.classification] ||
          'bg-gray-50 text-gray-700'
        "
      >
        {{ skill.classification }}
      </span>
    </div>
    <p class="text-xs text-gray-500 leading-relaxed">{{ skill.description }}</p>
    <div
      v-if="skill.frequency !== undefined"
      class="mt-2 text-xs text-gray-400"
    >
      Found in {{ skill.frequency }}/{{ skill.total_jobs }} jobs
    </div>
  </div>
</template>
