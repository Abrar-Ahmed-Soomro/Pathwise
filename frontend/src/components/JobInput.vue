<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { usePathwiseStore } from "../stores/pathwise";

const store = usePathwiseStore();
const router = useRouter();

const form = ref({
  title: "",
  description: "",
  requirements: "",
});

const submitted = ref(false);

async function handleSubmit() {
  submitted.value = true;
  try {
    await store.generatePathwise(form.value);
    router.push("/pathwise");
  } catch {
    // error is handled by the store
  }
}
</script>

<template>
  <form
    @submit.prevent="handleSubmit"
    class="bg-white rounded-lg border border-gray-200 p-6 space-y-5"
  >
    <div
      v-if="store.error"
      class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm"
    >
      {{ store.error }}
      <button type="button" class="ml-2 underline" @click="store.clearError">
        Dismiss
      </button>
    </div>

    <div>
      <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
        Job Title
      </label>
      <input
        id="title"
        v-model="form.title"
        type="text"
        required
        placeholder="e.g. Senior Frontend Developer"
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      />
    </div>

    <div>
      <label
        for="description"
        class="block text-sm font-medium text-gray-700 mb-1"
      >
        Job Description
      </label>
      <textarea
        id="description"
        v-model="form.description"
        required
        rows="5"
        placeholder="Describe the role, responsibilities, and what the person will be doing..."
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      ></textarea>
    </div>

    <div>
      <label
        for="requirements"
        class="block text-sm font-medium text-gray-700 mb-1"
      >
        Requirements
      </label>
      <textarea
        id="requirements"
        v-model="form.requirements"
        required
        rows="4"
        placeholder="List the skills, technologies, and experience required..."
        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
      ></textarea>
    </div>

    <button
      type="submit"
      :disabled="store.loading"
      class="w-full bg-indigo-600 text-white py-2.5 px-4 rounded-lg font-medium text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
    >
      <span v-if="store.loading" class="flex items-center justify-center gap-2">
        <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24">
          <circle
            class="opacity-25"
            cx="12"
            cy="12"
            r="10"
            stroke="currentColor"
            stroke-width="4"
            fill="none"
          ></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        Generating pathwise...
      </span>
      <span v-else>Generate Learning Path</span>
    </button>
  </form>
</template>
