<script setup>
import { onMounted, ref } from "vue";
import { usePathwiseStore } from "../stores/pathwise";
import SkillCard from "../components/SkillCard.vue";

const store = usePathwiseStore();
const planDetail = ref(null);

onMounted(() => {
  store.fetchPastPlans();
});

const demandLabels = {
  common: {
    label: "Common — Learn First",
    color: "bg-green-100 text-green-800 border-green-200",
  },
  mostly_required: {
    label: "Mostly Required — Learn Early",
    color: "bg-amber-100 text-amber-800 border-amber-200",
  },
  rare: {
    label: "Rare — Learn Later",
    color: "bg-gray-100 text-gray-700 border-gray-200",
  },
};

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

function viewPlan(plan) {
  store.currentPlan = plan.generated_plan;
  store.selectedPlanTitle = plan.user_input.title;
  setTimeout(() => {
    planDetail.value?.scrollIntoView({ behavior: "smooth", block: "start" });
  }, 50);
}
</script>

<template>
  <div>
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Pathwise History</h1>

    <div v-if="store.loading" class="text-center py-12">
      <div
        class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"
      ></div>
      <p class="mt-2 text-gray-500">Loading...</p>
    </div>

    <div
      v-else-if="store.pastPlans.length === 0"
      class="text-center py-12 bg-white rounded-lg border border-gray-200"
    >
      <p class="text-gray-500">No pathwise generated yet. Go create one!</p>
    </div>

    <div v-else class="space-y-4 mb-8">
      <div
        v-for="plan in store.pastPlans"
        :key="plan.id"
        class="bg-white rounded-lg border border-gray-200 p-4 hover:shadow-md transition-shadow cursor-pointer"
        @click="viewPlan(plan)"
      >
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-semibold text-gray-900">
              {{ plan.user_input.title }}
            </h3>
            <p class="text-sm text-gray-500">
              {{ formatDate(plan.created_at) }}
            </p>
          </div>
          <span class="text-sm text-indigo-600 font-medium">View Plan →</span>
        </div>
      </div>
    </div>

    <div v-if="store.currentPlan" ref="planDetail">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-900">
          {{ store.selectedPlanTitle }}
        </h2>
        <button
          @click="store.currentPlan = null"
          class="text-sm text-gray-500 hover:text-gray-700 underline"
        >
          ← Back to list
        </button>
      </div>

      <div class="mb-6 flex gap-3">
        <div
          v-for="(count, demand) in store.currentPlan.summary"
          :key="demand"
          class="px-3 py-1 rounded-full text-sm font-medium border"
          :class="demandLabels[demand]?.color"
        >
          {{ demandLabels[demand]?.label }}: {{ count }}
        </div>
      </div>

      <div
        v-for="(demand, demandKey) in store.currentPlan.grouped"
        :key="demandKey"
        class="mb-8"
      >
        <h3
          class="text-lg font-semibold mb-3 px-3 py-1 rounded-lg inline-block"
          :class="demandLabels[demandKey]?.color"
        >
          {{ demandLabels[demandKey]?.label }}
        </h3>

        <div
          v-for="(skills, classification) in demand"
          :key="classification"
          class="ml-4 mb-4"
        >
          <h4
            class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2"
          >
            {{ classification }}
          </h4>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <SkillCard
              v-for="skill in skills"
              :key="skill.name"
              :skill="skill"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
